import os, tempfile, unittest
import legacy_compat
from pathlib import Path
from legacy_compat import runtime_config, safe_legacy_path, import_legacy_json_tree, import_legacy_text_tree, LEGACY_COMMAND_ALIASES, normalize_command

class LegacyCompatTests(unittest.TestCase):
    def test_missing_php_configs_have_python_env_replacement(self):
        cfg=runtime_config()
        self.assertIn('sudo_ids', cfg)
        self.assertIn('developer_id', cfg)
    def test_sudo_ids_environment_is_parsed_safely(self):
        old=os.environ.get('SUDO_IDS')
        os.environ['SUDO_IDS']='123, 456,invalid,123,-1,0'
        try:
            self.assertEqual(runtime_config()['sudo_ids'], [123,456])
        finally:
            if old is None: os.environ.pop('SUDO_IDS',None)
            else: os.environ['SUDO_IDS']=old
    def test_path_traversal_rejected(self):
        with self.assertRaises(ValueError): safe_legacy_path('../../outside.txt')
    def test_legacy_command_registry(self):
        self.assertEqual(LEGACY_COMMAND_ALIASES[normalize_command('قفل الكل')], 'lock_all')
    def test_json_import_is_idempotent(self):
        with tempfile.TemporaryDirectory() as td:
            old=Path(td)/'legacy_data'; old.mkdir()
            p=old/'_migration_test.json'; p.write_text('{"ok": true}',encoding='utf-8')
            previous=legacy_compat.DATA; legacy_compat.DATA=old
            try:
                db=Path(td)/'test.sqlite3'
                self.assertEqual(import_legacy_json_tree(db), 1)
                self.assertEqual(import_legacy_json_tree(db), 1)
            finally:
                legacy_compat.DATA=previous
    def test_text_import_is_idempotent(self):
        with tempfile.TemporaryDirectory() as td:
            old=Path(td)/'legacy_data'; old.mkdir()
            (old/'welcome.txt').write_text('اهلاً',encoding='utf-8')
            previous=legacy_compat.DATA; legacy_compat.DATA=old
            try:
                db=Path(td)/'test.sqlite3'
                self.assertEqual(import_legacy_text_tree(db), 1)
                self.assertEqual(import_legacy_text_tree(db), 1)
            finally:
                legacy_compat.DATA=previous

if __name__=='__main__': unittest.main()
