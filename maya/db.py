"""Tiny per-chat key/value store on SQLite."""
import sqlite3
import threading

from .config import DB_PATH

_lock = threading.Lock()
_conn = sqlite3.connect(DB_PATH, check_same_thread=False)
_conn.execute(
    "CREATE TABLE IF NOT EXISTS kv (chat_id INTEGER, k TEXT, v TEXT, PRIMARY KEY (chat_id, k))"
)
_conn.commit()


def get(chat_id, k, default=None):
    with _lock:
        row = _conn.execute("SELECT v FROM kv WHERE chat_id=? AND k=?", (chat_id, k)).fetchone()
    return row[0] if row else default


def put(chat_id, k, v):
    with _lock:
        _conn.execute("INSERT OR REPLACE INTO kv VALUES (?,?,?)", (chat_id, k, str(v)))
        _conn.commit()


def delete(chat_id, k):
    with _lock:
        cur = _conn.execute("DELETE FROM kv WHERE chat_id=? AND k=?", (chat_id, k))
        _conn.commit()
        return cur.rowcount > 0


def items(chat_id, prefix):
    """Return [(key_without_prefix, value)] for keys starting with prefix."""
    with _lock:
        rows = _conn.execute(
            "SELECT k, v FROM kv WHERE chat_id=? AND substr(k,1,?)=? ORDER BY k",
            (chat_id, len(prefix), prefix),
        ).fetchall()
    return [(k[len(prefix):], v) for k, v in rows]


def clear(chat_id, prefix):
    with _lock:
        cur = _conn.execute(
            "DELETE FROM kv WHERE chat_id=? AND substr(k,1,?)=?", (chat_id, len(prefix), prefix)
        )
        _conn.commit()
        return cur.rowcount



# Runtime directory for owner dashboard statistics and broadcast targets.
_conn.execute("CREATE TABLE IF NOT EXISTS known_users (user_id INTEGER PRIMARY KEY, username TEXT, first_name TEXT, seen_at TEXT DEFAULT CURRENT_TIMESTAMP)")
_conn.execute("CREATE TABLE IF NOT EXISTS known_chats (chat_id INTEGER PRIMARY KEY, title TEXT, chat_type TEXT, seen_at TEXT DEFAULT CURRENT_TIMESTAMP)")
_conn.execute("CREATE TABLE IF NOT EXISTS known_private_users (user_id INTEGER PRIMARY KEY, first_seen_at TEXT DEFAULT CURRENT_TIMESTAMP)")
_conn.commit()


def track_update(user=None, chat=None):
    """Track an interaction and return True only for a user's first recorded visit."""
    is_new_private_user = False
    with _lock:
        if user:
            if chat and chat.type == "private":
                exists = _conn.execute(
                    "SELECT 1 FROM known_private_users WHERE user_id=?", (user.id,)
                ).fetchone()
                is_new_private_user = exists is None
                _conn.execute(
                    "INSERT OR IGNORE INTO known_private_users(user_id) VALUES(?)", (user.id,)
                )
            _conn.execute(
                "INSERT INTO known_users(user_id, username, first_name, seen_at) VALUES(?,?,?,CURRENT_TIMESTAMP) "
                "ON CONFLICT(user_id) DO UPDATE SET username=excluded.username, first_name=excluded.first_name, seen_at=CURRENT_TIMESTAMP",
                (user.id, user.username or "", user.first_name or ""),
            )
        if chat and chat.type in ("group", "supergroup"):
            _conn.execute(
                "INSERT INTO known_chats(chat_id, title, chat_type, seen_at) VALUES(?,?,?,CURRENT_TIMESTAMP) "
                "ON CONFLICT(chat_id) DO UPDATE SET title=excluded.title, chat_type=excluded.chat_type, seen_at=CURRENT_TIMESTAMP",
                (chat.id, chat.title or "", chat.type),
            )
        _conn.commit()
    return is_new_private_user


def dashboard_stats():
    with _lock:
        users = _conn.execute("SELECT COUNT(*) FROM known_users").fetchone()[0]
        groups = _conn.execute("SELECT COUNT(*) FROM known_chats").fetchone()[0]
        return {"users": users, "groups": groups}


def broadcast_targets():
    with _lock:
        users = [r[0] for r in _conn.execute("SELECT user_id FROM known_users").fetchall()]
        groups = [r[0] for r in _conn.execute("SELECT chat_id FROM known_chats").fetchall()]
        return users + groups


def get_global(key, default=""):
    return get(0, f"owner:{key}", default)


def set_global(key, value):
    put(0, f"owner:{key}", value)
