"""Checks for the pure (no-Telegram) logic. Run: python tests/test_pure.py"""
import os
import sys
from unittest import mock

sys.path.insert(0, os.path.dirname(os.path.dirname(os.path.abspath(__file__))))
os.environ.setdefault("DB_PATH", ":memory:")
try:
    import telegram  # noqa: F401
except ImportError:
    for n in ("telegram", "telegram.constants", "telegram.ext", "telegram.error"):
        sys.modules[n] = mock.MagicMock()

from maya.modules.converters import convert  # noqa: E402
from maya.modules.mathtools import MATH1, MATHN, from_roman, is_prime, safe_eval, to_roman  # noqa: E402
from maya.modules.texttools import TEXT  # noqa: E402
from maya.utils import chunks, parse_duration  # noqa: E402
from maya.arabic import ARABIC_COMMANDS, resolve_text  # noqa: E402
from maya.registry import COMMANDS  # noqa: E402

assert safe_eval("2+3*4") == 14
assert safe_eval("2^10") == 1024
assert abs(safe_eval("sqrt(16)+pi") - (4 + 3.141592653589793)) < 1e-9
for bad in ("__import__('os')", "9**9**9", "open('x')"):
    try:
        safe_eval(bad)
        raise SystemExit(f"unsafe expression accepted: {bad}")
    except (ValueError, SyntaxError, TypeError):
        pass

assert abs(convert(10, "km", "mi") - 6.2137119) < 1e-5
assert convert(1, "gb", "mb") == 1024
assert to_roman(1994) == "MCMXCIV" and from_roman("MCMXCIV") == 1994
assert is_prime(97) and not is_prime(100)
assert MATH1["factorial"](5) == 120 and MATH1["fib"](10) == 55
assert MATHN["gcd"][1](12, 18) == 6 and MATHN["lcm"][1](4, 6) == 12

assert TEXT["md5"]("abc") == "900150983cd24fb0d6963f7d28e17f72"
assert TEXT["unmorse"](TEXT["morse"]("sos maya")) == "sos maya"
assert TEXT["unb64"](TEXT["b64"]("Maya")) == "Maya"
assert TEXT["unbinary"](TEXT["binary"]("hi")) == "hi"
assert TEXT["snake"]("helloWorld Maya") == "hello_world_maya"
assert TEXT["palindrome"]("A man, a plan, a canal: Panama").startswith("✅")

assert parse_duration("10m") == 600 and parse_duration("2h") == 7200 and parse_duration("x") is None
assert resolve_text("حظر 12345") == ("ban", ["12345"])
assert resolve_text("طرد") == ("kick", [])
assert resolve_text("الغاء حظر") == ("unban", [])
assert resolve_text("وضع_التحذيرات كتم") == ("setwarnmode", ["mute"])
assert resolve_text("رفع مشرف") == ("promote", [])
assert resolve_text("قفل الروابط") == ("lock", ["url"])
assert resolve_text("/ban@otherbot 123", "mybot") == (None, [])
assert resolve_text("/ban@mybot 123", "mybot") == ("ban", ["123"])
assert all(len(c) <= 4096 for c in chunks("line\n" * 5000))
assert len(COMMANDS) == 696
for alias, expected in ARABIC_COMMANDS.items():
    actual, _ = resolve_text(alias)
    assert actual == expected, (alias, expected, actual)
import maya.main  # noqa: E402,F401  # startup module must import cleanly
print("all checks passed;", len(COMMANDS), "commands and", len(ARABIC_COMMANDS), "Arabic aliases")

# First private interaction is tracked separately from earlier group activity.
from types import SimpleNamespace  # noqa: E402
from maya import db  # noqa: E402
_test_user = SimpleNamespace(id=901, username="tester", first_name="Test")
_test_group = SimpleNamespace(id=-1001, type="supergroup", title="Test Group")
_test_private = SimpleNamespace(id=901, type="private", title=None)
assert db.track_update(_test_user, _test_group) is False
assert db.track_update(_test_user, _test_private) is True
assert db.track_update(_test_user, _test_private) is False
assert db.dashboard_stats()["groups"] >= 1
