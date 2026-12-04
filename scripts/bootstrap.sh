#!/usr/bin/env bash
# Sobe o datacenter simulado e gera as chaves de API do usuario admin.
# Resultado: .env.local com CLOUDSTACK_API_URL, CLOUDSTACK_API_KEY e CLOUDSTACK_SECRET_KEY.
set -euo pipefail

ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
cd "$ROOT"

# Carrega .env se existir (valores padrao abaixo).
if [ -f .env ]; then set -a; . ./.env; set +a; fi
PORT="${CLOUDSTACK_PORT:-8080}"
PROFILE="${CLOUDSTACK_ZONE_PROFILE:-basic}"
ADMIN_USER="${CLOUDSTACK_ADMIN_USER:-admin}"
ADMIN_PASSWORD="${CLOUDSTACK_ADMIN_PASSWORD:-password}"
CONTAINER="cloudstack-simulator"
API="http://localhost:${PORT}/client/api"

json_get() { # json_get '<json>' 'a.b.c'  -> imprime o valor ou vazio
  python3 -I -c '
import json, sys
try:
    data = json.loads(sys.argv[1])
    for key in sys.argv[2].split("."):
        data = data[key]
    print(data)
except Exception:
    pass
' "$1" "$2"
}

echo "==> Aguardando a API em ${API} (a primeira subida pode levar alguns minutos)..."
for i in $(seq 1 120); do
  # listCapabilities exige sessao nesta versao (HTTP 401): qualquer resposta HTTP
  # (exceto 000, que indica conexao recusada/timeout) ja mostra que a API esta no ar.
  CODE="$(curl -s -o /dev/null -w '%{http_code}' --max-time 5 "${API}?command=listCapabilities&response=json" 2>/dev/null || true)"
  if [ -n "$CODE" ] && [ "$CODE" != "000" ]; then break; fi
  if [ "$i" -eq 120 ]; then echo "A API nao respondeu a tempo. Veja: docker logs ${CONTAINER}" >&2; exit 1; fi
  sleep 5
done
echo "    API no ar."

echo "==> Login como ${ADMIN_USER}..."
COOKIES="$(mktemp)"; trap 'rm -f "$COOKIES"' EXIT
LOGIN="$(curl -fsS -c "$COOKIES" -X POST "$API" \
  --data-urlencode "command=login" \
  --data-urlencode "username=${ADMIN_USER}" \
  --data-urlencode "password=${ADMIN_PASSWORD}" \
  --data-urlencode "domain=" \
  --data-urlencode "response=json")"
SESSIONKEY="$(json_get "$LOGIN" loginresponse.sessionkey)"
USERID="$(json_get "$LOGIN" loginresponse.userid)"
if [ -z "$SESSIONKEY" ] || [ -z "$USERID" ]; then
  echo "Login falhou: $LOGIN" >&2; exit 1
fi

authed() { # authed command [key=value ...]
  local cmd="$1"; shift
  local args=(--data-urlencode "command=${cmd}" --data-urlencode "response=json" --data-urlencode "sessionkey=${SESSIONKEY}")
  for kv in "$@"; do args+=(--data-urlencode "$kv"); done
  curl -sS -b "$COOKIES" -X POST "$API" "${args[@]}"
}

echo "==> Verificando zonas existentes..."
ZONES="$(authed listZones)"
if [ -n "$(json_get "$ZONES" listzonesresponse.count)" ] && [ "$(json_get "$ZONES" listzonesresponse.count)" != "0" ]; then
  echo "    Ja existe datacenter, pulando o deploy."
else
  echo "==> Criando datacenter simulado (perfil: ${PROFILE}). Isso demora alguns minutos..."
  docker exec "$CONTAINER" bash -c \
    "PY=\$(command -v python || command -v python3); \$PY /root/tools/marvin/marvin/deployDataCenter.py -i /root/setup/dev/${PROFILE}.cfg"
fi

echo "==> Gerando chaves de API..."
KEYS="$(authed registerUserKeys "id=${USERID}")"
APIKEY="$(json_get "$KEYS" registeruserkeysresponse.userkeys.apikey)"
SECRET="$(json_get "$KEYS" registeruserkeysresponse.userkeys.secretkey)"
if [ -z "$APIKEY" ]; then
  # Se o usuario ja tinha chaves, tenta ler as existentes.
  KEYS="$(authed getUserKeys "id=${USERID}")"
  APIKEY="$(json_get "$KEYS" getuserkeysresponse.userkeys.apikey)"
  SECRET="$(json_get "$KEYS" getuserkeysresponse.userkeys.secretkey)"
fi
if [ -z "$APIKEY" ] || [ -z "$SECRET" ]; then
  echo "Nao consegui obter as chaves. Resposta: $KEYS" >&2; exit 1
fi

umask 077
cat > .env.local <<EOF
CLOUDSTACK_API_URL=${API}
CLOUDSTACK_API_KEY=${APIKEY}
CLOUDSTACK_SECRET_KEY=${SECRET}
EOF

echo "==> Pronto. Chaves salvas em .env.local (ignorado pelo git)."
echo "    UI: http://localhost:${PORT}/  (${ADMIN_USER} / ${ADMIN_PASSWORD})"
echo "    Teste: scripts/cs_call.py listZones"
