import unittest

from scheduled_locks import parse_timed_lock_command


class ScheduledLockParserTests(unittest.TestCase):
    def setUp(self):
        self.labels = {
            "links": "الروابط",
            "photo": "الصور",
            "animations": "المتحركة",
        }

    def test_parse_arabic_digits_and_minutes(self):
        self.assertEqual(
            parse_timed_lock_command("قفل الروابط لمدة ١٠ دقائق", self.labels),
            (1, "links", 600),
        )

    def test_parse_open_lock(self):
        self.assertEqual(
            parse_timed_lock_command("فتح الصور لمدة 5 دقائق", self.labels),
            (0, "photo", 300),
        )

    def test_reject_unknown_lock_and_unsafe_duration(self):
        self.assertIsNone(parse_timed_lock_command("قفل شيء لمدة 10 دقائق", self.labels))
        self.assertIsNone(parse_timed_lock_command("قفل الروابط لمدة 2 دقائق", self.labels))
        self.assertIsNone(parse_timed_lock_command("قفل الروابط لمدة 8 أيام", self.labels))

    def test_accept_seconds_and_days(self):
        self.assertEqual(
            parse_timed_lock_command("قفل الروابط لمدة ٣٠ ثانية", self.labels),
            (1, "links", 30),
        )
        self.assertEqual(
            parse_timed_lock_command("فتح الروابط لمدة 2 أيام", self.labels),
            (0, "links", 172800),
        )


if __name__ == "__main__":
    unittest.main()
