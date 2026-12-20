#!/usr/bin/env bash
set -euo pipefail
cd "$(dirname "$0")"
if [[ ! -x .venv/bin/python ]]; then
  echo "نفّذ ./install.sh أولاً لتثبيت المتطلبات."
  exit 2
fi
exec .venv/bin/python factory.py
