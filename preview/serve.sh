#!/usr/bin/env bash
# Lance l'aperçu local du thème Xpress Congo.
#
#   ./preview/serve.sh            # http://0.0.0.0:8000
#   PORT=8080 ./preview/serve.sh
#   ./preview/serve.sh --stop     # arrête les serveurs d'aperçu en cours
#
# La page et les copies de style.css / main.js sont régénérées à chaque fois :
# elles sont volontairement hors Git (voir .gitignore), ce script remet donc
# l'installation à plat après une réinitialisation du workspace.
set -euo pipefail

PORT="${PORT:-8000}"
HERE="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"

stop_servers() {
  pkill -f "http.server ${PORT}" 2>/dev/null && echo "serveur(s) d'aperçu arrêté(s) sur le port ${PORT}" \
    || echo "aucun serveur d'aperçu sur le port ${PORT}"
}

if [[ "${1:-}" == "--stop" ]]; then
  stop_servers
  exit 0
fi

if ! command -v python3 >/dev/null 2>&1; then
  echo "python3 est requis pour régénérer et servir l'aperçu." >&2
  exit 1
fi

# 1. Régénération de preview/index.html + preview/theme/{style.css,main.js}
python3 "${HERE}/build.py"

# 2. Port déjà occupé ? On remplace l'ancien serveur d'aperçu, jamais un
#    autre service (le motif est limité à ce port précis).
if command -v ss >/dev/null 2>&1 && ss -ltn "sport = :${PORT}" 2>/dev/null | grep -q LISTEN; then
  echo "port ${PORT} déjà occupé — arrêt de l'ancien aperçu…"
  stop_servers
  sleep 1
fi

# 3. Serveur ouvert sur toutes les interfaces (nécessaire à l'aperçu à distance).
echo "aperçu : http://0.0.0.0:${PORT}/"
cd "${HERE}"
exec python3 -m http.server "${PORT}" --bind 0.0.0.0
