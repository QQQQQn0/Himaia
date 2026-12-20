import sqlite3
import unittest

from legacy_ban_registry import ensure_schema, forget_ban, list_bans, record_ban


class LegacyBanRegistryTests(unittest.TestCase):
    def setUp(self):
        self.db = sqlite3.connect(":memory:")
        ensure_schema(self.db)

    def tearDown(self):
        self.db.close()

    def test_records_and_lists_bans_per_group(self):
        record_ban(self.db, -1001, 11, 100)
        record_ban(self.db, -1001, 22, 200)
        record_ban(self.db, -1002, 33, 300)
        self.assertEqual(list_bans(self.db, -1001), [22, 11])
        self.assertEqual(list_bans(self.db, -1002), [33])

    def test_repeated_ban_updates_timestamp_without_duplicates(self):
        record_ban(self.db, -1001, 11, 100)
        record_ban(self.db, -1001, 11, 200)
        self.assertEqual(list_bans(self.db, -1001), [11])
        row = self.db.execute("SELECT created_at FROM chat_bans WHERE chat_id=? AND user_id=?", (-1001, 11)).fetchone()
        self.assertEqual(row[0], 200)

    def test_unban_removes_only_matching_group_record(self):
        record_ban(self.db, -1001, 11, 100)
        record_ban(self.db, -1002, 11, 100)
        forget_ban(self.db, -1001, 11)
        self.assertEqual(list_bans(self.db, -1001), [])
        self.assertEqual(list_bans(self.db, -1002), [11])


if __name__ == "__main__":
    unittest.main()
