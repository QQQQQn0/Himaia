import os
from pathlib import Path


def _load_env():
    p = Path(__file__).resolve().parent.parent / ".env"
    if not p.exists():
        return
    for line in p.read_text().splitlines():
        line = line.strip()
        if line and not line.startswith("#") and "=" in line:
            k, v = line.split("=", 1)
            os.environ.setdefault(k.strip(), v.strip().strip('"').strip("'"))


_load_env()

BOT_NAME = os.getenv("BOT_NAME", "راوي")
OWNER_ID = int(os.getenv("OWNER_ID", "1736915282"))
BOT_TOKEN = os.getenv("BOT_TOKEN", "")
SUDO_USERS = {OWNER_ID} | {int(x) for x in os.getenv("SUDO_USERS", "").replace(" ", "").split(",") if x.isdigit()}
DB_PATH = os.getenv("DB_PATH", "raawi.db")
REPO_URL = os.getenv("REPO_URL", "غير منشور بعد")
DEVELOPER_USERNAME = "cv3zw"
DEVELOPER_URL = "https://t.me/cv3zw"
CHANNEL_URL = "https://t.me/LaaEooo"
WELCOME_VIDEO_URL = os.getenv("WELCOME_VIDEO_URL", "https://files.catbox.moe/xvxan0.mp4")
