from pathlib import Path
import ast

ROOT = Path(__file__).resolve().parents[1]
FACTORY = (ROOT / "factory.py").read_text(encoding="utf-8")
APP = (ROOT / "app.py").read_text(encoding="utf-8")

# Every first-party module imported by app.py must be copied into child bot folders.
required = (
    "app.py", "ui_3mh.py", "legacy_quran.py", "scheduled_locks.py", "legacy_compat.py", "legacy_runtime.py",
    "legacy_features.py", "legacy_content_filters.py", "legacy_command_adapter.py", "legacy_help_settings.py", "legacy_flash_protection.py", "legacy_ban_registry.py", "source_symbols.py", "verification.py", "custom_replies.py",
    "game_logic.py", "sqlite_utils.py", "text_styler.py",
)
for filename in required:
    assert f'"{filename}"' in FACTORY, f"factory does not ship {filename}"
    assert (ROOT / filename).is_file(), f"missing runtime module {filename}"

# Ensure the primary application imports can be parsed and runtime config is connected.
tree = ast.parse(APP)
imported = set()
for node in ast.walk(tree):
    if isinstance(node, ast.Import):
        imported.update(alias.name.split(".", 1)[0] + ".py" for alias in node.names)
    elif isinstance(node, ast.ImportFrom) and node.module:
        imported.add(node.module.split(".", 1)[0] + ".py")
local_modules = {name for name in imported if (ROOT / name).is_file()}
for filename in sorted(local_modules):
    assert f'"{filename}"' in FACTORY, f"factory misses app dependency {filename}"
assert "build_runtime_config" in (ROOT / "legacy_compat.py").read_text(encoding="utf-8")
print("FACTORY_RUNTIME_FILES_OK")
