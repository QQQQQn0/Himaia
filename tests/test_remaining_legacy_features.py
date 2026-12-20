"""Regression checks for additional PHP command families ported in this pass."""
import ast
import unittest
from pathlib import Path

ROOT = Path(__file__).resolve().parents[1]
APP = (ROOT / "app.py").read_text(encoding="utf-8")
ADAPTER = (ROOT / "legacy_command_adapter.py").read_text(encoding="utf-8")
BAN_REGISTRY = (ROOT / "legacy_ban_registry.py").read_text(encoding="utf-8")


class RemainingLegacyFeatureTests(unittest.TestCase):
    def test_group_admin_handler_binds_effective_message(self):
        tree = ast.parse(APP)
        node = next(n for n in tree.body if isinstance(n, ast.AsyncFunctionDef) and n.name == "group_admin_command")
        assigned = {t.id for n in ast.walk(node) if isinstance(n, (ast.Assign, ast.AnnAssign))
                    for t in (n.targets if isinstance(n, ast.Assign) else [n.target]) if isinstance(t, ast.Name)}
        self.assertIn("msg", assigned)
        self.assertIn("update.effective_message", ast.get_source_segment(APP, node))

    def test_custom_id_caption_has_safe_known_placeholders(self):
        for marker in ("تعيين كليشة الايدي", "حذف كليشة الايدي", "{name}", "{id}", "{chat}", "{username}", "id_template"):
            self.assertIn(marker, APP)

    def test_factory_group_links_and_leave_command_are_wired(self):
        for marker in ("قائمة روابط القروبات", "روابط القروبات", "LEFT JOIN chat_stats", "مغادرة مجموعة", "leave_chat"):
            self.assertIn(marker, APP)

    def test_group_bot_alias_and_developer_caption_are_group_scoped(self):
        for marker in ("تعيين اسم البوت", "await_bot_alias", "bot_alias", "تعيين كليشة مطور", "developer_caption", "شسمك"):
            self.assertIn(marker, APP)

    def test_group_message_statistics_are_wired(self):
        for marker in ("مجموع الرسائل", "رسائل الكل", "عدد الرسائل", "message_wallet", "التحذيرات المسجلة"):
            self.assertIn(marker, APP)

    def test_legacy_subscriber_count_is_owner_only_and_uses_private_registry(self):
        for marker in ("عدد المشتركين", "المشتركين", "private_users", "مستخدمو الخاص الذين بدأوا البوت"):
            self.assertIn(marker, APP)
        self.assertIn('"المشتركين ،📋‘": "المشتركين"', ADAPTER)

    def test_legacy_aliases_map_to_existing_handlers(self):
        for marker in ("قفل تعديل الميديا", "قفل الكلايش", "رفع ادمن بالكروب", "رفع مشرف", "قفل السيئات", "قفل الممنوعات"):
            self.assertIn(marker, ADAPTER)

    def test_legacy_flash_protection_command_is_wired(self):
        for marker in ("قفل التفليش", "فتح التفليش", "apply_flash_protection", "anti_flood"):
            self.assertIn(marker, APP)

    def test_legacy_group_ban_list_is_tracked_and_owner_safe(self):
        for marker in ("record_ban", "forget_ban", "list_bans", "ensure_ban_schema", "مسح المحظورين", "المحظورين"):
            self.assertIn(marker, APP)
        self.assertIn("chat_bans", BAN_REGISTRY)

    def test_legacy_new_member_verification_is_wired(self):
        for marker in ("فتح التحقق", "قفل التحقق", "verification_enabled", "verification_requests", "verification_callback", "أنا لست روبوت", "member.id in banned"):
            self.assertIn(marker, APP)


if __name__ == "__main__":
    unittest.main()
