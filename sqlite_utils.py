"""SQLite helpers with deterministic connection cleanup."""
from __future__ import annotations
import sqlite3
from pathlib import Path
from typing import Any


class ClosingSQLiteConnection(sqlite3.Connection):
    """Commit/rollback with the normal context manager, then always close."""
    def __exit__(self, exc_type: Any, exc: Any, traceback: Any) -> bool:
        try:
            return bool(super().__exit__(exc_type, exc, traceback))
        finally:
            self.close()


def connect_sqlite(path: str | Path, row_factory: Any = None) -> ClosingSQLiteConnection:
    db = sqlite3.connect(str(path), factory=ClosingSQLiteConnection)
    if row_factory is not None:
        db.row_factory = row_factory
    return db
