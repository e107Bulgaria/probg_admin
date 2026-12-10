#!/usr/bin/env python3
"""Read-only preflight; checks the inspected upstream source contracts, not runtime."""
import argparse
from pathlib import Path
import re

parser = argparse.ArgumentParser(description=__doc__)
parser.add_argument("cms_root", type=Path)
args = parser.parse_args()
root = args.cms_root.resolve()
checks = (
    ("class2.php", r"admin_theme\.php", "Admin renderer loader"),
    ("e107_handlers/theme_handler.php", r"function\s+hasAdminSide\s*\(", "Custom admin theme detection"),
    ("e107_handlers/theme_handler.php", r"function\s+getAdminCss\s*\(", "Admin CSS selection"),
    ("e107_admin/header.php", r"getCoreTemplate\(\s*['\"]admin['\"]\s*,\s*['\"]header['\"]\s*,\s*['\"]admin['\"]", "Admin header override"),
    ("e107_admin/header.php", r"getCoreTemplate\(\s*['\"]admin['\"]\s*,\s*['\"]modal['\"]\s*,\s*['\"]admin['\"]", "Admin modal override"),
    ("e107_admin/footer.php", r"getCoreTemplate\(\s*['\"]admin['\"]\s*,\s*['\"]footer['\"]\s*,\s*['\"]admin['\"]", "Admin footer override"),
    ("e107_themes/bootstrap3/admin_style.css", None, "Bundled legacy admin CSS"),
)
failed = False
for path, pattern, label in checks:
    try:
        file = root / path
        valid = file.is_file() and (pattern is None or re.search(pattern, file.read_text(encoding="utf-8", errors="replace")) is not None)
    except OSError:
        valid = False
    print(("PASS" if valid else "FAIL") + " " + label)
    failed |= not valid
print("Source checks only. Runtime, PHP, database and backup checks are still required.")
raise SystemExit(1 if failed else 0)
