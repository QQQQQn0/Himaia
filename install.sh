#!/usr/bin/env bash
set -euo pipefail
cd "$(dirname "$0")"
PYTHON_BIN="${PYTHON_BIN:-python3}"
command -v "$PYTHON_BIN" >/dev/null 2>&1 || { echo "Python 3 غير مثبت"; exit 1; }
"$PYTHON_BIN" -m venv .venv
source .venv/bin/activate
python -m pip install --upgrade pip
python -m pip install -r requirements.txt
if [[ ! -f .env ]]; then
  cp .env.example .env
  chmod 600 .env
  echo "تم إنشاء .env من النموذج. افتحه وأضف BOT_TOKEN وDEVELOPER_ID قبل التشغيل."
else
  echo ".env موجود؛ لم يتم تغييره."
fi
mkdir -p data bots
chmod +x run_bot.sh run_factory.sh manage.sh
python -m compileall -q .
python tests/smoke_check.py
python tests/test_3mh_ui.py
python tests/test_main_panel.py
python tests/test_security_extensions.py
python tests/test_legacy_keyboard_fallback.py
python tests/test_legacy_command_extensions.py
python -m unittest discover -s tests -v
echo "اكتمل التثبيت والفحص المحلي. اضبط .env ثم شغّل ./manage.sh start bot"
