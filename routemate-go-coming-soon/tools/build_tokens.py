#!/usr/bin/env python3
"""Figma color stilovi + varijable -> assets/css/tokens.css.
Upotreba: python3 tools/build_tokens.py  (čita tools/figma-tokens.json)"""
import json, re, pathlib
root = pathlib.Path(__file__).resolve().parent.parent
data = json.loads((root / "tools/figma-tokens.json").read_text())
slug = lambda n: re.sub(r"[^a-z0-9]+", "-", n.lower().replace("%", "")).strip("-")
lines = ["/* AUTOGENERISANO iz Figme (tools/build_tokens.py). Ne menjaj ručno. */", ":root{"]
lines += [f"  --rm-{slug(n)}:{v};" for n, v in data["colors"].items()]
lines += [f"  --rm-{slug(n)}:{v}px;" for n, v in data["numbers"].items()]
(root / "assets/css/tokens.css").write_text("\n".join(lines + ["}"]) + "\n")
print(len(data["colors"]), "boja,", len(data["numbers"]), "dimenzija")
