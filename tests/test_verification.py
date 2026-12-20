import unittest

from verification import (
    default_member_permissions_snapshot,
    parse_verification_callback_data,
    verification_callback_data,
    verification_restriction_permissions,
)


class VerificationHelpersTests(unittest.TestCase):
    def test_callback_data_round_trip(self):
        value = verification_callback_data(-1001234567890, 123456789)
        self.assertEqual(parse_verification_callback_data(value), (-1001234567890, 123456789))
        self.assertLessEqual(len(value.encode("utf-8")), 64)

    def test_invalid_callback_data_is_rejected(self):
        for value in ("", "verify:abc:12", "verify:100:12", "verify:-100:0", "other:-100:12", "verify:-100:12:extra"):
            self.assertIsNone(parse_verification_callback_data(value))

    def test_default_permissions_are_preserved(self):
        class Permissions:
            def to_dict(self):
                return {"can_send_messages": False, "can_send_photos": True}
        self.assertEqual(default_member_permissions_snapshot(Permissions()), {
            "can_send_messages": False, "can_send_photos": True
        })

    def test_missing_permissions_use_safe_allow_all_fallback(self):
        snapshot = default_member_permissions_snapshot()
        self.assertTrue(snapshot["can_send_messages"])
        self.assertTrue(snapshot["can_send_photos"])

    def test_restriction_disables_all_message_types(self):
        permissions = verification_restriction_permissions()
        self.assertTrue(permissions)
        self.assertTrue(all(value is False for value in permissions.values()))


if __name__ == "__main__":
    unittest.main()
