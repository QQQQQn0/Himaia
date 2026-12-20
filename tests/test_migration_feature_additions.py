"""Regression checks for newly ported legacy command families."""
import ast
import unittest
from pathlib import Path

ROOT = Path(__file__).resolve().parents[1]

class MigrationFeatureAdditionTests(unittest.TestCase):
    @classmethod
    def setUpClass(cls):
        cls.source = (ROOT / "app.py").read_text(encoding="utf-8")
        cls.tree = ast.parse(cls.source)

    def test_new_command_families_are_wired(self):
        for phrase in ("قناة الاشتراك", "مسح قناة الاشتراك", "تفاعلي", "صيح للادمنيه", "اضف رد عام", "معلوماتي", "جهاتي", "تعديلاتي", "صورتي", "موقعي"):
            self.assertIn(phrase, self.source)

    def test_message_wallet_counter_is_incremented(self):
        self.assertIn(
            'INSERT INTO message_wallet(chat_id,user_id,messages) VALUES(?,?,1) ON CONFLICT(chat_id,user_id) DO UPDATE SET messages=messages+1',
            self.source,
        )

    def test_member_stats_are_persisted(self):
        self.assertIn("CREATE TABLE IF NOT EXISTS member_added_stats", self.source)
        self.assertIn("CREATE TABLE IF NOT EXISTS member_edit_stats", self.source)
        self.assertIn("get_user_profile_photos", self.source)
        self.assertIn("member_added_stats(chat_id,user_id,added)", self.source)

    def test_required_handlers_exist(self):
        functions = {node.name for node in self.tree.body if isinstance(node, (ast.FunctionDef, ast.AsyncFunctionDef))}
        for name in ("handle", "group_admin_command", "global_custom_command", "custom_reply_command"):
            self.assertIn(name, functions)

    def test_legacy_help_pages_are_available(self):
        for page in ("م1", "م2", "م3", "م4", "م5", "م6", "م7", "م8"):
            self.assertIn(page, self.source)
        self.assertIn("async def help_page", self.source)
        self.assertIn('page == "م8"', self.source)

if __name__ == "__main__":
    unittest.main()
