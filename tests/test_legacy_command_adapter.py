import sys
import unittest
from pathlib import Path
sys.path.insert(0, str(Path(__file__).resolve().parents[1]))
from legacy_command_adapter import adapt_legacy_text, command_catalog


class LegacyAdapterTests(unittest.TestCase):
    def test_old_slash_commands(self):
        self.assertEqual(adapt_legacy_text('/ban'), 'حظر')
        self.assertEqual(adapt_legacy_text('/kick@SomeBot'), 'طرد')
        self.assertEqual(adapt_legacy_text('/lock photo'), 'قفل الصور')
        self.assertEqual(adapt_legacy_text('/open fwd'), 'فتح التوجيه')
        self.assertEqual(adapt_legacy_text('/setname New Group'), '__legacy_setname__ New Group')
        self.assertEqual(adapt_legacy_text('/add'), 'تفعيل')
        self.assertEqual(adapt_legacy_text('/silent 15'), 'تقييد لمدة 15')
        self.assertEqual(adapt_legacy_text('/unsilent'), 'الغاء تقييد')
        self.assertEqual(adapt_legacy_text('/channel on'), 'تفعيل الاشتراك الاجباري')
        self.assertEqual(adapt_legacy_text('/leave'), 'مغادرة مجموعة')
        self.assertEqual(adapt_legacy_text('/pin'), 'تثبيت')
        self.assertEqual(adapt_legacy_text('/unmute'), 'حذف المقيدين')

    def test_arabic_aliases(self):
        self.assertEqual(adapt_legacy_text('رفع المدير'), 'رفع مدير')
        self.assertEqual(adapt_legacy_text('الغاء الحظر'), 'الغاء حظر')
        self.assertEqual(adapt_legacy_text('قفل الملصقات المتحركه'), 'قفل الملصقات المتحركة')
        self.assertEqual(adapt_legacy_text('تعطيل اضافة الاعضاء'), 'تعطيل الاعضاء')
        self.assertEqual(adapt_legacy_text('قائمة الممنوعات'), 'قائمة المنع')
        self.assertEqual(adapt_legacy_text('قفل الردود'), 'تعطيل الردود')
        self.assertEqual(adapt_legacy_text('رفع المنشئ'), 'رفع منشئ')
        self.assertEqual(adapt_legacy_text('تنزيل منشىء'), 'تنزيل منشئ')
        self.assertEqual(adapt_legacy_text('رفع مطور اساسي'), 'رفع مطور')
        self.assertEqual(adapt_legacy_text('تعيين قناة الاشتراك'), 'وضع قناة')
        self.assertEqual(adapt_legacy_text('تعيين قناة الاشتراك @news'), 'وضع قناة @news')
        self.assertEqual(adapt_legacy_text('حذف الاشتراك الاجباري'), 'مسح قناة الاشتراك')
        self.assertEqual(adapt_legacy_text('نسبة تفاعلي'), 'تفاعلي')
        self.assertEqual(adapt_legacy_text('اذاعه بلمجموعات'), 'اذاعه بالمجموعات')
        self.assertEqual(adapt_legacy_text('اذاعة خاص بالتوجيه'), 'توجيه بالخاص')
        self.assertEqual(adapt_legacy_text('تعيين الرابط'), 'وضع رابط')
        self.assertEqual(adapt_legacy_text('فتح االملصقات المتحركة'), 'فتح الملصقات المتحركة')

    def test_dynamic_payload_is_preserved(self):
        self.assertEqual(adapt_legacy_text('منع كلمة سيئة'), 'منع كلمة سيئة')
        self.assertEqual(adapt_legacy_text('ضبط مدة الكتم 45'), 'ضبط مدة الكتم 45')

    def test_unknown_commands_are_not_guessed(self):
        self.assertEqual(adapt_legacy_text('ترقية وزير'), 'ترقية وزير')
        self.assertEqual(adapt_legacy_text('leave'), 'مغادرة مجموعة')
        self.assertEqual(adapt_legacy_text('unmute all'), 'حذف المقيدين')
        self.assertIn('aliases', command_catalog())


if __name__ == '__main__':
    unittest.main()
