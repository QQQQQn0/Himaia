"""Per-group registry of bans issued by this bot (not all Telegram admin bans)."""
from __future__ import annotations


def ensure_schema(db) -> None:
    db.execute(
        "CREATE TABLE IF NOT EXISTS chat_bans ("
        "chat_id INTEGER NOT NULL, user_id INTEGER NOT NULL, created_at INTEGER NOT NULL, "
        "PRIMARY KEY(chat_id,user_id))"
    )


def record_ban(db, chat_id: int, user_id: int, created_at: int) -> None:
    ensure_schema(db)
    db.execute(
        "INSERT INTO chat_bans(chat_id,user_id,created_at) VALUES(?,?,?) "
        "ON CONFLICT(chat_id,user_id) DO UPDATE SET created_at=excluded.created_at",
        (chat_id, user_id, created_at),
    )


def forget_ban(db, chat_id: int, user_id: int) -> None:
    ensure_schema(db)
    db.execute("DELETE FROM chat_bans WHERE chat_id=? AND user_id=?", (chat_id, user_id))


def list_bans(db, chat_id: int) -> list[int]:
    ensure_schema(db)
    return [
        int(row[0])
        for row in db.execute(
            "SELECT user_id FROM chat_bans WHERE chat_id=? ORDER BY created_at DESC",
            (chat_id,),
        ).fetchall()
    ]
