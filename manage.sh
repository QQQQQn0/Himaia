#!/usr/bin/env bash
set -euo pipefail
ROOT="$(cd "$(dirname "$0")" && pwd)"
cd "$ROOT"
PY="$ROOT/.venv/bin/python"
ACTION="${1:-status}"
SERVICE="${2:-bot}"

case "$SERVICE" in
  bot) SCRIPT="$ROOT/app.py"; PIDFILE="$ROOT/data/himaia-bot.pid"; LOG="$ROOT/data/himaia-bot.log"; PREFLIGHT=() ;;
  factory) SCRIPT="$ROOT/factory.py"; PIDFILE="$ROOT/data/himaia-factory.pid"; LOG="$ROOT/data/himaia-factory.log"; PREFLIGHT=(--factory) ;;
  *) echo "الاستخدام: ./manage.sh {start|stop|restart|status|logs} {bot|factory}"; exit 2 ;;
esac

mkdir -p "$ROOT/data" "$ROOT/bots" "$ROOT/logs"

is_ours() {
  local pid="$1" cwd cmd
  [[ "$pid" =~ ^[0-9]+$ ]] || return 1
  [[ -r "/proc/$pid/cmdline" && -e "/proc/$pid/cwd" ]] || return 1
  cwd="$(readlink -f "/proc/$pid/cwd" 2>/dev/null || true)"
  cmd="$(tr '\0' ' ' < "/proc/$pid/cmdline" 2>/dev/null || true)"
  [[ "$cwd" == "$ROOT" && "$cmd" == *"$SCRIPT"* ]]
}

read_pid() {
  [[ -f "$PIDFILE" ]] || return 1
  local pid
  pid="$(cat "$PIDFILE" 2>/dev/null || true)"
  if is_ours "$pid"; then echo "$pid"; return 0; fi
  rm -f "$PIDFILE"
  return 1
}

start_service() {
  [[ -x "$PY" ]] || { echo "نفّذ ./install.sh أولاً."; exit 2; }
  "$PY" "$ROOT/preflight.py" "${PREFLIGHT[@]}"
  if pid="$(read_pid)"; then echo "الخدمة تعمل بالفعل (PID $pid)."; return; fi
  nohup "$PY" "$SCRIPT" >> "$LOG" 2>&1 </dev/null &
  pid=$!
  echo "$pid" > "$PIDFILE"
  sleep 2
  if is_ours "$pid"; then
    echo "تم تشغيل $SERVICE بنجاح (PID $pid). السجل: $LOG"
  else
    rm -f "$PIDFILE"
    echo "فشل بدء $SERVICE. آخر السجل:"
    tail -n 40 "$LOG" 2>/dev/null || true
    exit 1
  fi
}

stop_service() {
  if ! pid="$(read_pid)"; then echo "$SERVICE متوقف."; return; fi
  kill -TERM "$pid" 2>/dev/null || true
  for _ in {1..20}; do
    if ! is_ours "$pid"; then rm -f "$PIDFILE"; echo "تم إيقاف $SERVICE."; return; fi
    sleep 0.5
  done
  if is_ours "$pid"; then kill -KILL "$pid" 2>/dev/null || true; fi
  rm -f "$PIDFILE"
  echo "تم إيقاف $SERVICE."
}

case "$ACTION" in
  start) start_service ;;
  stop) stop_service ;;
  restart) stop_service; start_service ;;
  status)
    if pid="$(read_pid)"; then echo "$SERVICE يعمل (PID $pid)."; else echo "$SERVICE متوقف."; fi
    ;;
  logs)
    touch "$LOG"
    tail -n 80 -f "$LOG"
    ;;
  *) echo "الاستخدام: ./manage.sh {start|stop|restart|status|logs} {bot|factory}"; exit 2 ;;
esac
