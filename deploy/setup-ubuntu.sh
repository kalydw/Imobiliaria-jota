#!/usr/bin/env bash
#
# Setup do Jota Imoveis (Node.js) em Ubuntu 24.04 — rode como root:
#   sudo bash deploy/setup-ubuntu.sh
#
# A app roda em HTTP numa porta alta (8787). A borda (domínio/HTTPS) fica por
# conta do Nginx Proxy Manager, apontando para http://IP_DA_VPS:8787.
# Banco: SQLite (arquivo em data/jota.db, criado e populado no primeiro start).
#
set -euo pipefail

APP_DIR="${APP_DIR:-/var/www/jota-imoveis}"
APP_PORT="${APP_PORT:-8787}"
SRC_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"

if [[ $EUID -ne 0 ]]; then
  echo "Rode como root: sudo bash deploy/setup-ubuntu.sh" >&2
  exit 1
fi

echo ">> Instalando Node.js 20 LTS e build tools (para better-sqlite3)..."
export DEBIAN_FRONTEND=noninteractive
apt-get update -y
apt-get install -y curl ca-certificates rsync python3 g++ make
if ! command -v node >/dev/null 2>&1; then
  curl -fsSL https://deb.nodesource.com/setup_20.x | bash -
  apt-get install -y nodejs
fi
echo ">> Node: $(node -v)  npm: $(npm -v)"

echo ">> Publicando a aplicação em ${APP_DIR}..."
mkdir -p "${APP_DIR}"
rsync -a --delete \
  --exclude '.git' --exclude 'node_modules' --exclude 'data' \
  "${SRC_DIR}/" "${APP_DIR}/"

echo ">> Instalando dependências (npm ci)..."
cd "${APP_DIR}"
if [[ -f package-lock.json ]]; then npm ci --omit=dev; else npm install --omit=dev; fi

mkdir -p "${APP_DIR}/data" "${APP_DIR}/uploads/imoveis" "${APP_DIR}/uploads/site" "${APP_DIR}/uploads/corretores"
chown -R www-data:www-data "${APP_DIR}/data" "${APP_DIR}/uploads"

echo ">> Instalando serviço systemd..."
install -m 644 "${SRC_DIR}/deploy/jota-imoveis.service" /etc/systemd/system/jota-imoveis.service
systemctl daemon-reload
systemctl enable jota-imoveis.service

cat <<EOF

================================================================
 App instalada. Faltam os passos manuais:
================================================================

1) Edite o serviço e defina SESSION_SECRET e BASE_URL:
   sudo nano /etc/systemd/system/jota-imoveis.service
   # SESSION_SECRET: gere com
   #   node -e "console.log(require('crypto').randomBytes(48).toString('hex'))"
   # BASE_URL: o domínio público que o NPM vai expor (ex.: http://imoveis.seudominio.com)
   sudo systemctl daemon-reload

2) Suba a aplicação:
   sudo systemctl start jota-imoveis
   sudo systemctl status jota-imoveis
   curl -i http://127.0.0.1:${APP_PORT}/__health   # 200 ok

3) Nginx Proxy Manager:
   - Proxy Host -> http -> IP_DA_VPS porta ${APP_PORT}
   - Ative "Websockets Support" e configure o SSL na aba SSL (Let's Encrypt).

4) Firewall: libere a porta ${APP_PORT} apenas para o NPM.
   - NPM na mesma VPS:  sudo ufw allow from 127.0.0.1 to any port ${APP_PORT}
   - NPM em outro host: sudo ufw allow from IP_DO_NPM to any port ${APP_PORT}

5) TROQUE a senha admin padrão (admin / Trocar@123) após o primeiro login.
   (Ou defina SEED_ADMIN_PASSWORD no serviço ANTES do primeiro start.)

Atualizar o código depois: re-rode este script (preserva data/ e uploads/)
e: sudo systemctl restart jota-imoveis

Logs:  sudo journalctl -u jota-imoveis -f
EOF
