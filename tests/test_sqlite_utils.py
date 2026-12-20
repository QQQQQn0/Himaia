import sqlite3
import tempfile
import unittest
from pathlib import Path
from sqlite_utils import connect_sqlite

class SQLiteConnectionTests(unittest.TestCase):
    def test_context_manager_closes_connection_and_commits(self):
        with tempfile.TemporaryDirectory() as tmp:
            path = Path(tmp) / "db.sqlite3"
            with connect_sqlite(path, sqlite3.Row) as db:
                db.execute("CREATE TABLE sample(value INTEGER)")
                db.execute("INSERT INTO sample VALUES(7)")
                raw = db
            with self.assertRaises(sqlite3.ProgrammingError):
                raw.execute("SELECT 1")
            with sqlite3.connect(path) as verify:
                self.assertEqual(verify.execute("SELECT value FROM sample").fetchone()[0], 7)

if __name__ == "__main__":
    unittest.main()
