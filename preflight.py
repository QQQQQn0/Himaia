"""Preflight checks for Himaia VPS deployment; never prints secret values."""
from __future__ import annotations

import argparse
import os
import re
import sys
import tempfile
from pathlib import Path
from dotenv import dotenv_values

TOKEN_RE = re.compile(r"^\d{5,}:[A-Za-z0-9_-]{20,}$")


def positive_int(value: str, key: str) -> str | None:
    try:
        number = int(str(value).strip())
    except (TypeError, ValueError):
        return f"{key} must be a positive Telegram numeric ID."
    if number <= 0:
        return f"{key} must be a positive Telegram numeric ID."
    return None


def validate_config(config: dict, mode: str = "bot", python_version=None) -> list[str]:
    errors: list[str] = []
    version = python_version or sys.version_info
    if tuple(version[:2]) < (3, 10):
        errors.append("Python 3.10 or newer is required (Python 3.11 recommended).")

    if mode in ("bot", "all"):
        token = str(config.get("BOT_TOKEN", "") or "").strip()
        if not TOKEN_RE.fullmatch(token):
            errors.append("BOT_TOKEN is missing or does not look like a valid BotFather token.")
        error = positive_int(config.get("DEVELOPER_ID", ""), "DEVELOPER_ID")
        if error:
            errors.append(error)

    if mode in ("factory", "all"):
        token = str(config.get("FACTORY_BOT_TOKEN", "") or "").strip()
        if not TOKEN_RE.fullmatch(token):
            errors.append("FACTORY_BOT_TOKEN is missing or does not look like a valid BotFather token.")
        error = positive_int(config.get("FACTORY_OWNER_ID", ""), "FACTORY_OWNER_ID")
        if error:
            errors.append(error)

    return errors


def check_database_path(value: str) -> str | None:
    path = Path(value or "data/himaia.sqlite3").expanduser()
    parent = path.parent
    try:
        parent.mkdir(parents=True, exist_ok=True)
        with tempfile.NamedTemporaryFile(prefix=".himaia-write-test-", dir=parent, delete=True):
            pass
    except OSError:
        return f"Database directory is not writable: {parent}"
    return None


def main() -> int:
    parser = argparse.ArgumentParser(description="Check Himaia deployment configuration.")
    group = parser.add_mutually_exclusive_group()
    group.add_argument("--factory", action="store_true", help="validate factory settings")
    group.add_argument("--all", action="store_true", help="validate bot and factory settings")
    args = parser.parse_args()

    root = Path(__file__).resolve().parent
    env_file = root / ".env"
    if not env_file.is_file():
        print("ERROR: .env is missing. Copy .env.example to .env and configure it.")
        return 2
    config = {**dotenv_values(env_file), **os.environ}
    mode = "factory" if args.factory else "all" if args.all else "bot"
    errors = validate_config(config, mode)
    if mode in ("bot", "all"):
        db_error = check_database_path(str(config.get("DATABASE_PATH") or "data/himaia.sqlite3"))
        if db_error:
            errors.append(db_error)
    if errors:
        for error in errors:
            print("ERROR:", error)
        return 2
    print(f"OK: {mode} configuration, Python {sys.version_info.major}.{sys.version_info.minor}, and writable data path.")
    return 0


if __name__ == "__main__":
    raise SystemExit(main())
