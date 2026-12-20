"""Pure safety helpers for the Himaia child-bot factory."""
from __future__ import annotations

import os
from pathlib import Path


DEFAULT_MAX_CHILD_BOTS = 25
HARD_MAX_CHILD_BOTS = 500


def parse_child_bot_limit(value: str | int | None) -> int:
    """Parse a conservative factory-wide child bot limit."""
    if value in (None, ""):
        return DEFAULT_MAX_CHILD_BOTS
    try:
        limit = int(value)
    except (TypeError, ValueError) as exc:
        raise ValueError("FACTORY_MAX_CHILD_BOTS must be an integer") from exc
    if not 1 <= limit <= HARD_MAX_CHILD_BOTS:
        raise ValueError(
            f"FACTORY_MAX_CHILD_BOTS must be between 1 and {HARD_MAX_CHILD_BOTS}"
        )
    return limit


def registered_bot_count(bots_dir: str | Path) -> int:
    root = Path(bots_dir)
    if not root.exists():
        return 0
    return sum(
        1 for entry in root.iterdir()
        if entry.is_dir() and not entry.name.startswith(".") and (entry / ".env").is_file()
    )


def can_register_bot(
    bots_dir: str | Path, user_id: int | str, limit: int
) -> bool:
    """Return false for invalid IDs, existing user folders, or a full factory."""
    try:
        uid = int(user_id)
    except (TypeError, ValueError):
        return False
    if uid <= 0 or limit < 1:
        return False
    folder = Path(bots_dir) / str(uid)
    return not folder.exists() and registered_bot_count(bots_dir) < limit


def child_process_matches(pid: int, folder: str | Path) -> bool:
    """Verify a PID still runs this folder's app.py, not an unrelated reused PID."""
    if not isinstance(pid, int) or pid <= 0:
        return False
    expected = Path(folder).resolve()
    proc = Path("/proc") / str(pid)
    if not proc.exists():
        # On non-Linux systems /proc may not exist; retain the basic liveness check.
        try:
            os.kill(pid, 0)
            return True
        except OSError:
            return False
    try:
        cwd = (proc / "cwd").resolve()
        argv = [
            item.decode("utf-8", errors="replace")
            for item in (proc / "cmdline").read_bytes().split(b"\\0")
            if item
        ]
        if cwd != expected or not argv:
            return False
        return any(
            item == "app.py" or Path(item).name == "app.py"
            for item in argv[1:]
        )
    except (OSError, PermissionError, RuntimeError):
        return False
