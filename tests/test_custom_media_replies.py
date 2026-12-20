import sys
import unittest
from pathlib import Path
from types import SimpleNamespace

sys.path.insert(0, str(Path(__file__).resolve().parents[1]))
from custom_replies import custom_reply_media_payload, send_custom_media_reply


class CustomMediaReplyTests(unittest.IsolatedAsyncioTestCase):
    def test_photo_payload(self):
        msg = SimpleNamespace(
            photo=[SimpleNamespace(file_id="photo-file")], video=None, animation=None,
            audio=None, voice=None, video_note=None, document=None, sticker=None,
            contact=None, caption="caption",
        )
        kind, payload = custom_reply_media_payload(msg)
        self.assertEqual(kind, "photo")
        self.assertEqual(payload["file_id"], "photo-file")
        self.assertEqual(payload["caption"], "caption")

    def test_contact_payload(self):
        msg = SimpleNamespace(
            photo=None, video=None, animation=None, audio=None, voice=None,
            video_note=None, document=None, sticker=None,
            contact=SimpleNamespace(phone_number="+100000000", first_name="Test", last_name="User", vcard=""),
            caption=None,
        )
        kind, payload = custom_reply_media_payload(msg)
        self.assertEqual(kind, "contact")
        self.assertEqual(payload["first_name"], "Test")

    async def test_send_photo(self):
        class FakeBot:
            def __init__(self): self.sent = None
            async def send_photo(self, **kwargs): self.sent = kwargs
        bot = FakeBot()
        ctx = SimpleNamespace(bot=bot)
        result = await send_custom_media_reply(ctx, -100123, "photo", {"file_id":"fid", "caption":"hello"})
        self.assertTrue(result)
        self.assertEqual(bot.sent["photo"], "fid")
        self.assertEqual(bot.sent["caption"], "hello")


if __name__ == "__main__":
    unittest.main()
