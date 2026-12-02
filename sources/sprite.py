"""Génère includes/sprite.php à partir de sources/icones.json (lancer depuis la racine du projet)."""
import json
I = json.load(open('sources/icones.json'))
sym = []
for nom, v in I.items():
    if isinstance(v, dict):
        sym.append(f'<symbol id="i-{nom}" viewBox="{v["viewBox"]}"><path fill="currentColor" stroke="currentColor" stroke-width="4" stroke-linejoin="round" d="{v["d"]}"/></symbol>')
    else:
        sym.append(f'<symbol id="i-{nom}" viewBox="0 0 48 48">{v.replace(" class=\"plein\"", " fill=\"currentColor\" stroke=\"none\"")}</symbol>')
util = open('sources/icones-utilitaires.txt').read()
php = '<?php /* Sprite des pictogrammes (généré par sources/sprite.py — ne pas modifier à la main). */ ?>\n'
php += '<svg xmlns="http://www.w3.org/2000/svg" class="sprite" aria-hidden="true" focusable="false">\n' + '\n'.join(sym) + '\n' + util + '</svg>\n'
open('includes/sprite.php', 'w').write(php)
print(len(sym), 'pictogrammes')
