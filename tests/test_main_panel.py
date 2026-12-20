import ast
from pathlib import Path

ROOT = Path(__file__).resolve().parents[1]
SOURCE = (ROOT / "app.py").read_text(encoding="utf-8")
tree = ast.parse(SOURCE)

# Execute only the pure keyboard builder with the real LOCKS table.
wanted = {"LOCKS", "BUTTON_ICONS", "panel_button", "panel_keyboard"}
nodes = [n for n in tree.body if (isinstance(n, ast.Assign) and any(isinstance(t, ast.Name) and t.id in wanted for t in n.targets)) or (isinstance(n, ast.FunctionDef) and n.name in wanted)]
ns = {}
exec(compile(ast.Module(body=nodes, type_ignores=[]), str(ROOT / "app.py"), "exec"), ns)

for section in ("main", "locks", "security", "games"):
    markup = ns["panel_keyboard"](section)
    buttons = [b for row in markup["inline_keyboard"] for b in row]
    assert buttons, section
    for button in buttons:
        assert button.get("style") in ("success", "danger", "primary"), button
        assert button.get("icon_custom_emoji_id"), button
        assert button.get("callback_data", "").startswith("p:"), button

assert "panel_callback" in [n.name for n in tree.body if isinstance(n, ast.AsyncFunctionDef)]
assert "panel_command" in [n.name for n in tree.body if isinstance(n, ast.AsyncFunctionDef)]
assert "CallbackQueryHandler(panel_callback" in SOURCE
assert 'CommandHandler("panel",panel_command)' in SOURCE
print("MAIN_PANEL_OK: interactive protection dashboard, all buttons styled and iconed")
