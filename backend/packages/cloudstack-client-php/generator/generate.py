#!/usr/bin/env python3
"""Gera Request/Response PHP a partir de um snapshot do listApis do CloudStack.

Uso:
    python3 generator/generate.py

Le generator/fixtures/listApis.json, filtra pelos comandos listados em
generator/commands.txt e escreve:
    src/Request/{Comando}Request.php
    src/Response/{Comando}Response.php

Os arquivos gerados tem um cabecalho avisando que nao devem ser editados a
mao. Para adicionar um comando novo, inclua o nome em commands.txt (e
atualize o fixture, se necessario) e rode este script de novo.
"""
import json
import re
import sys
from pathlib import Path

ROOT = Path(__file__).resolve().parent.parent
GENERATOR_DIR = ROOT / "generator"
FIXTURE = GENERATOR_DIR / "fixtures" / "listApis.json"
COMMANDS_FILE = GENERATOR_DIR / "commands.txt"
REQUEST_DIR = ROOT / "src" / "Request"
RESPONSE_DIR = ROOT / "src" / "Response"
NAMESPACE_REQUEST = "Cloudstack\\Client\\Request"
NAMESPACE_RESPONSE = "Cloudstack\\Client\\Response"

PARAM_TYPE_MAP = {
    "string": "string",
    "uuid": "string",
    "boolean": "bool",
    "integer": "int",
    "short": "int",
    "long": "int",
    "float": "float",
    "double": "float",
    "date": "string",
    "list": "array",
    "map": "array",
}

RESPONSE_SCALAR_TYPE_MAP = {
    "string": "string",
    "uuid": "string",
    "date": "string",
    "url": "string",
    "boolean": "bool",
    "integer": "int",
    "int": "int",
    "short": "int",
    "long": "int",
    "float": "float",
    "double": "float",
}

HEADER = """<?php

// GERADO AUTOMATICAMENTE por generator/generate.py a partir de listApis.
// Nao edite a mao: ajuste o gerador e rode `python3 generator/generate.py`.

declare(strict_types=1);

"""


def load_commands() -> list[str]:
    names = [
        line.strip()
        for line in COMMANDS_FILE.read_text().splitlines()
        if line.strip() and not line.strip().startswith("#")
    ]
    return names


def load_apis() -> dict:
    data = json.loads(FIXTURE.read_text())
    return {api["name"]: api for api in data["listapisresponse"]["api"]}


def pascal_case(name: str) -> str:
    # listVirtualMachines -> ListVirtualMachines
    return name[0].upper() + name[1:]


def camel_to_php_prop(name: str) -> str:
    # os nomes de parametro do CloudStack ja vem em camelCase/lowercase simples.
    name = re.sub(r"[^A-Za-z0-9]", " ", name)
    parts = name.split()
    if not parts:
        return "value"
    first, *rest = parts
    return first.lower() + "".join(p.capitalize() for p in rest)


def php_param_type(cs_type: str) -> str:
    return PARAM_TYPE_MAP.get(cs_type, "mixed")


def php_response_type(cs_type: str) -> str:
    return RESPONSE_SCALAR_TYPE_MAP.get(cs_type, "array")


def is_map_type(cs_type: str) -> bool:
    return cs_type == "map"


def render_request(command: str, api: dict) -> str:
    class_name = f"{pascal_case(command)}Request"
    params = api.get("params", [])
    required = [p for p in params if p.get("required")]
    optional = [p for p in params if not p.get("required")]
    is_async = bool(api.get("isasync"))

    lines = [HEADER.replace("GERADO AUTOMATICAMENTE", f"GERADO AUTOMATICAMENTE ({command})")]
    lines.append(f"namespace {NAMESPACE_REQUEST};\n")
    lines.append("use Cloudstack\\Client\\MapParameter;\n")
    lines.append(f"/**\n * {api.get('description', '').strip()}\n */")
    lines.append(f"final class {class_name} implements RequestInterface")
    lines.append("{")

    # propriedades opcionais
    for p in optional:
        prop = camel_to_php_prop(p["name"])
        ptype = php_param_type(p["type"])
        lines.append(f"    private ?{ptype} ${prop} = null;")
    if optional:
        lines.append("")

    # construtor
    ctor_args = []
    for p in required:
        prop = camel_to_php_prop(p["name"])
        ptype = php_param_type(p["type"])
        ctor_args.append(f"private readonly {ptype} ${prop}")
    if ctor_args:
        lines.append("    public function __construct(")
        lines.append(",\n".join(f"        {arg}" for arg in ctor_args))
        lines.append("    ) {")
        lines.append("    }")
    else:
        lines.append("    public function __construct()")
        lines.append("    {")
        lines.append("    }")
    lines.append("")

    # withers pros opcionais
    for p in optional:
        prop = camel_to_php_prop(p["name"])
        ptype = php_param_type(p["type"])
        method = "with" + prop[0].upper() + prop[1:]
        desc = (p.get("description") or "").strip().replace("*/", "* /")
        lines.append("    /**")
        lines.append(f"     * {desc}")
        lines.append("     */")
        lines.append(f"    public function {method}({ptype} ${prop}): static")
        lines.append("    {")
        lines.append("        $clone = clone $this;")
        lines.append(f"        $clone->{prop} = ${prop};")
        lines.append("        return $clone;")
        lines.append("    }")
        lines.append("")

    # getCommand / isAsync
    lines.append("    public function getCommand(): string")
    lines.append("    {")
    lines.append(f'        return "{command}";')
    lines.append("    }")
    lines.append("")
    lines.append("    public function isAsync(): bool")
    lines.append("    {")
    lines.append(f"        return {'true' if is_async else 'false'};")
    lines.append("    }")
    lines.append("")

    # toArray
    lines.append("    public function toArray(): array")
    lines.append("    {")
    lines.append("        $params = [];")
    all_params = required + optional
    for p in all_params:
        prop = camel_to_php_prop(p["name"])
        raw_name = p["name"]
        if is_map_type(p["type"]):
            lines.append(f'        if ($this->{prop} !== null) {{')
            lines.append(
                f'            foreach (MapParameter::flatten("{raw_name}", $this->{prop}) as $k => $v) {{ $params[$k] = $v; }}'
            )
            lines.append("        }")
        elif p["type"] == "list":
            lines.append(f'        if ($this->{prop} !== null) {{')
            lines.append(f'            $params["{raw_name}"] = implode(",", $this->{prop});')
            lines.append("        }")
        elif p["type"] == "boolean":
            # CloudStack espera a string literal "true"/"false", nao 0/1:
            # (string) false === "" em PHP, o que quebraria a assinatura.
            value_expr = f'($this->{prop} ? "true" : "false")'
            if p.get("required"):
                lines.append(f'        $params["{raw_name}"] = {value_expr};')
            else:
                lines.append(f'        if ($this->{prop} !== null) {{ $params["{raw_name}"] = {value_expr}; }}')
        elif p.get("required"):
            lines.append(f'        $params["{raw_name}"] = $this->{prop};')
        else:
            lines.append(f'        if ($this->{prop} !== null) {{ $params["{raw_name}"] = $this->{prop}; }}')
    lines.append("        return $params;")
    lines.append("    }")
    lines.append("}")
    lines.append("")
    return "\n".join(lines)


def flatten_response_fields(response: list[dict]) -> list[dict]:
    seen = {}
    for field in response:
        if not field:
            continue
        name = field.get("name")
        if not name or name in seen:
            continue
        seen[name] = field
    return list(seen.values())


def items_key_for(command: str) -> str:
    # heuristica: "listVirtualMachines" -> "virtualmachine". O listApis nao
    # diz o nome da chave do array na resposta real, so o formato de cada
    # item; esse naming segue a convencao observada em todos os comandos
    # list* do v1 (singular, minuscula, sem o prefixo "list").
    #
    # "list{Recurso}Metrics" e um caso especial: a resposta reaproveita a
    # chave do recurso base (ex.: listVirtualMachinesMetrics -> "virtualmachine",
    # nao "virtualmachinesmetric"), confirmado contra o simulator.
    body = command[len("list"):]
    if body.endswith("Metrics"):
        body = body[: -len("Metrics")]
    rest = body.lower()
    return rest[:-1] if rest.endswith("s") else rest


def render_response(command: str, api: dict) -> str:
    class_name = f"{pascal_case(command)}Response"
    fields = flatten_response_fields(api.get("response", []))
    is_collection = command.startswith("list")

    lines = [HEADER.replace("GERADO AUTOMATICAMENTE", f"GERADO AUTOMATICAMENTE ({command})")]
    lines.append(f"namespace {NAMESPACE_RESPONSE};\n")
    lines.append(f"/**\n * {api.get('description', '').strip()}\n */")
    lines.append(f"final class {class_name}")
    lines.append("{")
    lines.append("    /** @var array<string, mixed> */")
    lines.append("    private array $raw;")
    lines.append("")
    lines.append("    private function __construct(array $raw)")
    lines.append("    {")
    lines.append("        $this->raw = $raw;")
    lines.append("    }")
    lines.append("")
    lines.append(f"    public static function fromArray(array $raw): self")
    lines.append("    {")
    lines.append("        return new self($raw);")
    lines.append("    }")
    lines.append("")
    if is_collection:
        items_key = items_key_for(command)
        lines.append("    /** @return self[] */")
        lines.append("    public static function fromCollection(array $items): array")
        lines.append("    {")
        lines.append("        return array_map(fn (array $item): self => self::fromArray($item), $items);")
        lines.append("    }")
        lines.append("")
        lines.append(f'    public const ITEMS_KEY = "{items_key}";')
        lines.append("")
        lines.append("    /**")
        lines.append(f'     * Extrai "{items_key}" do corpo decodificado da resposta (ex.: o array')
        lines.append("     * devolvido por Client::send() pra este comando).")
        lines.append("     * @return self[]")
        lines.append("     */")
        lines.append("    public static function fromResponseBody(array $body): array")
        lines.append("    {")
        lines.append(f"        return self::fromCollection((array) ($body[self::ITEMS_KEY] ?? []));")
        lines.append("    }")
        lines.append("")

    for field in fields:
        name = field.get("name")
        if not name:
            continue
        prop = camel_to_php_prop(name)
        ptype = php_response_type(field.get("type", ""))
        getter = "get" + prop[0].upper() + prop[1:]
        desc = (field.get("description") or "").strip().replace("*/", "* /")
        lines.append("    /**")
        lines.append(f"     * {desc}")
        lines.append("     */")
        lines.append(f"    public function {getter}(): ?{ptype}")
        lines.append("    {")
        lines.append(f'        $value = $this->raw["{name}"] ?? null;')
        lines.append("        if ($value === null) {")
        lines.append("            return null;")
        lines.append("        }")
        if ptype == "int":
            lines.append("        return (int) $value;")
        elif ptype == "float":
            lines.append("        return (float) $value;")
        elif ptype == "bool":
            lines.append("        return (bool) $value;")
        elif ptype == "string":
            lines.append("        return (string) $value;")
        else:
            lines.append("        return (array) $value;")
        lines.append("    }")
        lines.append("")

    lines.append("    /** @return array<string, mixed> */")
    lines.append("    public function toArray(): array")
    lines.append("    {")
    lines.append("        return $this->raw;")
    lines.append("    }")
    lines.append("}")
    lines.append("")
    return "\n".join(lines)


def main() -> None:
    commands = load_commands()
    apis = load_apis()
    REQUEST_DIR.mkdir(parents=True, exist_ok=True)
    RESPONSE_DIR.mkdir(parents=True, exist_ok=True)

    missing = [c for c in commands if c not in apis]
    if missing:
        sys.exit(f"Comandos nao encontrados no fixture: {missing}")

    for command in commands:
        api = apis[command]
        request_path = REQUEST_DIR / f"{pascal_case(command)}Request.php"
        response_path = RESPONSE_DIR / f"{pascal_case(command)}Response.php"
        request_path.write_text(render_request(command, api))
        response_path.write_text(render_response(command, api))
        print(f"gerado: {request_path.relative_to(ROOT)}, {response_path.relative_to(ROOT)}")


if __name__ == "__main__":
    main()
