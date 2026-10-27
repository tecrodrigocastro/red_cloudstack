#!/usr/bin/env python3
"""Chamada assinada na API do CloudStack (so biblioteca padrao).

Uso:
    scripts/cs_call.py listZones
    scripts/cs_call.py listVirtualMachines listall=true
    scripts/cs_call.py deployVirtualMachine zoneid=... templateid=... serviceofferingid=...

Le CLOUDSTACK_API_URL, CLOUDSTACK_API_KEY e CLOUDSTACK_SECRET_KEY do ambiente
(ou do arquivo .env.local na raiz do repo).

Assinatura (mesma regra que o SDK PHP vai implementar):
  1. adicione command e response=json aos parametros;
  2. ordene os parametros pelo nome, em minusculas;
  3. monte a query com valores url-encoded (%20 para espaco);
  4. converta a query inteira para minusculas;
  5. HMAC-SHA1 com a secret key, em base64;
  6. envie o resultado url-encoded no parametro signature.
"""
import base64
import hashlib
import hmac
import json
import os
import sys
import urllib.error
import urllib.parse
import urllib.request
from pathlib import Path


def load_env_file(path: Path) -> None:
    if not path.exists():
        return
    for line in path.read_text().splitlines():
        line = line.strip()
        if not line or line.startswith("#") or "=" not in line:
            continue
        key, value = line.split("=", 1)
        os.environ.setdefault(key.strip(), value.strip().strip('"').strip("'"))


def sign(params: dict, secret: str) -> str:
    items = sorted(params.items(), key=lambda kv: kv[0].lower())
    query = "&".join(
        f"{k.lower()}={urllib.parse.quote(str(v), safe='')}" for k, v in items
    ).lower()
    digest = hmac.new(secret.encode(), query.encode(), hashlib.sha1).digest()
    return base64.b64encode(digest).decode()


def call(url: str, api_key: str, secret: str, command: str, extra: dict) -> dict:
    params = {"command": command, "response": "json", "apikey": api_key, **extra}
    signature = sign(params, secret)
    body = urllib.parse.urlencode({**params, "signature": signature}).encode()
    request = urllib.request.Request(url, data=body, method="POST")
    try:
        with urllib.request.urlopen(request, timeout=60) as response:
            return json.load(response)
    except urllib.error.HTTPError as error:
        # O CloudStack devolve o erro em JSON com status 4xx/5xx.
        try:
            return json.load(error)
        except Exception:
            raise SystemExit(f"HTTP {error.code}: {error.reason}")


def main() -> None:
    if len(sys.argv) < 2:
        raise SystemExit(__doc__)

    load_env_file(Path(__file__).resolve().parent.parent / ".env.local")
    url = os.environ.get("CLOUDSTACK_API_URL", "http://localhost:8080/client/api")
    api_key = os.environ.get("CLOUDSTACK_API_KEY")
    secret = os.environ.get("CLOUDSTACK_SECRET_KEY")
    if not api_key or not secret:
        raise SystemExit("Defina CLOUDSTACK_API_KEY e CLOUDSTACK_SECRET_KEY (rode `make bootstrap`).")

    extra = dict(arg.split("=", 1) for arg in sys.argv[2:] if "=" in arg)
    print(json.dumps(call(url, api_key, secret, sys.argv[1], extra), indent=2))


if __name__ == "__main__":
    main()
