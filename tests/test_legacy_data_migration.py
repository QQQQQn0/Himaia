import json
import sqlite3
import tempfile
import unittest
from pathlib import Path

from legacy_compat import migrate_legacy_chat_settings


class LegacyDataMigrationTests(unittest.TestCase):
    def test_imports_known_group_settings_and_roles_once(self):
        with tempfile.TemporaryDirectory() as temp:
            root = Path(temp) / "data"
            folder = root / "-100123"
            folder.mkdir(parents=True)
            payload = {
                "lock": {
                    "link": "مقفول", "photo": "مفتوح", "kaf": "مقفول",
                    "fshar": "مقفول", "taf": "مقفول", "farsi": "مقفول",
                    "getlink": "مقفول", "iduser": "مقفول",
                    "rdodsg": "مفعله", "gamess": "مفعله", "kickme": "مفتوح",
                },
                "information": {
                    "added": "true", "welcome": "مفتوح", "textwelcome": "أهلاً {name}",
                    "addurl": "https://t.me/example", "rules": "احترم الجميع",
                    "setwarn": "4", "pluscharacter": "200", "downcharacter": "5",
                },
                "-100123": {
                    "admin": [111, 222], "manger": [333],
                    "mmaiz": [444], "developer": [555],
                },
            }
            (folder / "-100123.json").write_text(json.dumps(payload, ensure_ascii=False), encoding="utf-8")
            (root / "admin_user").mkdir(parents=True)
            (root / "admin_user" / "-100123.txt").write_text("666\n777", encoding="utf-8")
            (root / "addrd" / "-100123").mkdir(parents=True)
            (root / "addrd" / "-100123" / "مرحبا.txt").write_text("أهلاً بك", encoding="utf-8")
            (root / "addrd" / "-100123" / "media" / "audio").mkdir(parents=True)
            (root / "addrd" / "-100123" / "media" / "audio" / "نشيد.txt").write_text("AUDIO_FILE_ID", encoding="utf-8")
            (root / "addrd" / "رد_عام.txt").write_text("رد عام قديم", encoding="utf-8")
            (root / "addrd" / "media" / "audio").mkdir(parents=True)
            (root / "addrd" / "media" / "audio" / "صوت_عام.txt").write_text("GLOBAL_AUDIO_ID", encoding="utf-8")
            db_path = Path(temp) / "bot.sqlite3"

            first = migrate_legacy_chat_settings(db_path, root)
            with sqlite3.connect(db_path) as db:
                settings = json.loads(db.execute("SELECT settings FROM chats WHERE chat_id=-100123").fetchone()[0])
                roles = set(db.execute("SELECT user_id,role FROM roles WHERE chat_id=-100123").fetchall())
                rules = db.execute("SELECT rules FROM group_settings WHERE chat_id=-100123").fetchone()[0]
                text_reply = db.execute("SELECT response FROM custom_replies WHERE chat_id=-100123 AND trigger='مرحبا'").fetchone()[0]
                media_reply = db.execute("SELECT media_type,payload FROM custom_reply_media WHERE chat_id=-100123 AND trigger='نشيد'").fetchone()
                global_reply = db.execute("SELECT response FROM global_custom_commands WHERE trigger='رد_عام'").fetchone()[0]
                global_media = db.execute("SELECT chat_id,media_type,payload FROM custom_reply_media WHERE chat_id=0 AND trigger='صوت_عام'").fetchone()

            self.assertEqual(settings["enabled"], 1)
            self.assertTrue(settings["locks"]["links"])
            self.assertTrue(settings["locks"]["blasphemy"])
            self.assertTrue(settings["locks"]["profanity"])
            self.assertTrue(settings["locks"]["sectarian"])
            self.assertTrue(settings["locks"]["persian"])
            self.assertFalse(settings["locks"]["photo"])
            self.assertEqual(settings["getlink_enabled"], 0)
            self.assertEqual(settings["id_enabled"], 0)
            self.assertEqual(settings["custom_replies_enabled"], 1)
            self.assertEqual(settings["games"], 1)
            self.assertEqual(settings["kickme_enabled"], 1)
            self.assertEqual(settings["character_min"], 5)
            self.assertEqual(settings["character_max"], 200)
            self.assertIn((111, "admin"), roles)
            self.assertIn((333, "manager"), roles)
            self.assertIn((444, "vip"), roles)
            self.assertIn((555, "developer"), roles)
            self.assertEqual(rules, "احترم الجميع")
            self.assertEqual(text_reply, "أهلاً بك")
            self.assertEqual(media_reply[0], "audio")
            self.assertEqual(json.loads(media_reply[1])["file_id"], "AUDIO_FILE_ID")
            self.assertEqual(global_reply, "رد عام قديم")
            self.assertEqual(global_media[0], 0)
            self.assertEqual(global_media[1], "audio")
            self.assertEqual(json.loads(global_media[2])["file_id"], "GLOBAL_AUDIO_ID")
            self.assertEqual(first["global_custom_replies_migrated"], 1)
            self.assertEqual(first["chats_migrated"], 1)
            self.assertEqual(first["roles_migrated"], 7)
            self.assertEqual(first["custom_replies_migrated"], 1)
            self.assertEqual(first["media_replies_migrated"], 2)

            second = migrate_legacy_chat_settings(db_path, root)
            self.assertEqual(second["chats_migrated"], 0)
            self.assertEqual(second["roles_migrated"], 0)
            self.assertEqual(second["rules_migrated"], 0)

    def test_existing_python_chat_settings_are_never_overwritten(self):
        with tempfile.TemporaryDirectory() as temp:
            root = Path(temp) / "data"
            root.mkdir()
            payload = {"lock": {"link": "مقفول"}, "information": {"added": "true"}}
            (root / "-100987.json").write_text(json.dumps(payload), encoding="utf-8")
            db_path = Path(temp) / "bot.sqlite3"
            with sqlite3.connect(db_path) as db:
                db.execute("CREATE TABLE chats(chat_id INTEGER PRIMARY KEY, settings TEXT NOT NULL)")
                db.execute("INSERT INTO chats VALUES(-100987, ?)", ('{"enabled":0,"locks":{}}',))
            migrate_legacy_chat_settings(db_path, root)
            with sqlite3.connect(db_path) as db:
                value = json.loads(db.execute("SELECT settings FROM chats WHERE chat_id=-100987").fetchone()[0])
            self.assertEqual(value["enabled"], 0)


if __name__ == "__main__":
    unittest.main()
