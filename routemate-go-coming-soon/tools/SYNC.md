# Sinhronizacija sa Figmom

Kad dizajner promeni boju ili dimenziju, u Claude chatu napiši: **„sinhronizuj tokene iz Figme“**.
Claude preko Figma MCP-a čita sve lokalne **color stilove** (boje u ovom fajlu nisu varijable) i **varijable** dugmadi,
upisuje ih u `tools/figma-tokens.json`, pokreće `python3 tools/build_tokens.py` i pravi novu verziju teme.
Sinhronizacija nije automatska: WordPress nema vezu sa Figmom.

`shop.css` koristi samo `--rm-*` promenljive, pa se promena boje prenosi bez izmene koda.
Izuzetak: ikonice i mapa (SVG) imaju upisane boje i moraju ponovo da se izvezu.
