#!/usr/bin/env python3
"""Build a staging-only e107 theme package, never deploy or publish it."""
import argparse
import hashlib
from pathlib import Path
import re
import xml.etree.ElementTree as ET
import zipfile

ROOT = Path(__file__).resolve().parents[1]
FILES = (
    "theme.xml", "theme.php", "admin_theme.php", "branding_admin.php",
    "components/layout.php", "components/dashboard.php",
    "components/color-scheme.php", "components/branding.php",
    "templates/admin_template.php", "assets/css/admin.css",
    "assets/js/color-scheme.js", "assets/images/branding/README.md",
    "README.md", "LICENSE", "CHANGELOG.md", "docs/INSTALL-BETA.md",
    "docs/TESTING.md", "docs/BRANDING.md", "docs/MODULE-INTEGRATION.md",
    "docs/TECHNICAL-AUDIT.md", "docs/DASHBOARD.md", "docs/DESIGN-SYSTEM.md",
    "docs/ROADMAP.md",
)

def build(output, preview):
    version = ET.parse(ROOT / "theme.xml").getroot().attrib["version"]
    if not re.fullmatch(r"[0-9]+\.[0-9]+\.[0-9]+-beta\.[0-9]+", version):
        raise SystemExit("Only explicit beta versions may be packaged by this script")
    if not preview.is_file() or preview.is_symlink():
        raise SystemExit("Generate the schematic preview first")
    image = preview.read_bytes()
    if not image.startswith(b"\x89PNG\r\n\x1a\n") or len(image) > 1024 * 1024:
        raise SystemExit("Invalid preview PNG or size exceeds 1 MiB")
    output.mkdir(parents=True, exist_ok=True)
    target = output / f"probg_admin-{version}.zip"
    entries = {}
    for rel in FILES:
        path = ROOT / rel
        if not path.is_file() or path.is_symlink() or not path.resolve().is_relative_to(ROOT):
            raise SystemExit(f"Missing or unsafe package entry: {rel}")
        entries[rel] = path.read_bytes()
    entries["preview.png"] = image
    with zipfile.ZipFile(target, "w", compression=zipfile.ZIP_DEFLATED, compresslevel=9) as archive:
        for rel, data in sorted(entries.items()):
            info = zipfile.ZipInfo("probg_admin/" + rel, (2026, 12, 10, 0, 0, 0))
            info.create_system = 3
            info.external_attr = 0o100644 << 16
            archive.writestr(info, data, compress_type=zipfile.ZIP_DEFLATED, compresslevel=9)
    with zipfile.ZipFile(target) as archive:
        assert archive.testzip() is None
        assert archive.namelist() == ["probg_admin/" + p for p in sorted(entries)]
        for rel, data in entries.items():
            assert archive.read("probg_admin/" + rel) == data
    digest = hashlib.sha256(target.read_bytes()).hexdigest()
    target.with_suffix(".zip.sha256").write_text(f"{digest}  {target.name}\n", encoding="ascii")
    print(f"{target.name}: {len(entries)} files, {target.stat().st_size} bytes, SHA-256 {digest}")

if __name__ == "__main__":
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument("--preview", type=Path, required=True)
    parser.add_argument("--output", type=Path, default=ROOT / "dist")
    args = parser.parse_args()
    build(args.output, args.preview)
