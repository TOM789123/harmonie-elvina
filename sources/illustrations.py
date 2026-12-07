"""Illustrations « esprit dessin » des pages Séances, Références bibliographiques, Témoignages
et Contact, dans le même style que animaux-clairiere.svg (sources/illustration-animaux.py) :
carte vert sous-bois aux coins « feuille », trait crème au crayon, lumière beige.
Génère assets/img/illu-*.svg.   Usage : python3 sources/illustrations.py"""
import math, os

CARTE = '#22332A'      # fond de l'illustration
TRAIT = '#EEF0E6'      # trait crème
BEIGE = '#D4B896'      # lumière (couleur d'accent du site)
W, H = 420, 460
DOSSIER = os.path.join(os.path.dirname(__file__), '..', 'assets', 'img')


# ---------- Briques communes ----------
def etoile(x, y, r, op=1):
    k = r * .28
    return (f'<path d="M{x} {y-r}Q{x+k} {y-k} {x+r} {y}Q{x+k} {y+k} {x} {y+r}Q{x-k} {y+k} {x-r} {y}Q{x-k} {y-k} {x} {y-r}Z" '
            f'fill="{BEIGE}" opacity="{op}"/>')


def poussieres(points):
    return ''.join(f'<circle cx="{x}" cy="{y}" r="{r}" fill="{BEIGE}" opacity="{o}"/>' for x, y, r, o in points)


def soleil(cx, cy, r, n=16):
    """Disque + rayons alternés (demi-cercle supérieur)."""
    ray = []
    for i in range(n):
        a = math.radians(-180 + i * 180 / (n - 1))
        r1, r2 = r + 12, r + 12 + (14 if i % 2 else 22)
        ray.append(f'M{cx + r1*math.cos(a):.1f} {cy + r1*math.sin(a):.1f}L{cx + r2*math.cos(a):.1f} {cy + r2*math.sin(a):.1f}')
    return (f'<circle cx="{cx}" cy="{cy}" r="{r}" stroke="{BEIGE}" stroke-width="1.6" opacity=".85"/>'
            f'<path d="{"".join(ray)}" stroke="{BEIGE}" stroke-width="1.4" opacity=".55"/>')


def feuille(x, y, angle, L=16, w=5.2):
    a = math.radians(angle)
    ax, ay = math.cos(a), math.sin(a)
    px, py = -ay, ax
    tx, ty = x + ax*L, y + ay*L
    return (f'M{x:.1f} {y:.1f}Q{x+ax*L*.5+px*w:.1f} {y+ay*L*.5+py*w:.1f} {tx:.1f} {ty:.1f}'
            f'Q{x+ax*L*.5-px*w:.1f} {y+ay*L*.5-py*w:.1f} {x:.1f} {y:.1f}Z')


def _bezier(p0, p1, p2, t):
    x = (1-t)**2*p0[0] + 2*(1-t)*t*p1[0] + t*t*p2[0]
    y = (1-t)**2*p0[1] + 2*(1-t)*t*p1[1] + t*t*p2[1]
    dx = 2*(1-t)*(p1[0]-p0[0]) + 2*t*(p2[0]-p1[0]); dy = 2*(1-t)*(p1[1]-p0[1]) + 2*t*(p2[1]-p1[1])
    m = math.hypot(dx, dy)
    return x, y, dx/m, dy/m


def branche(p0, p1, p2, n, cote, L0=17, w=5.2):
    """Tige courbe (quadratique) + feuilles alternées. Retourne (tige, feuilles)."""
    tige = f'M{p0[0]} {p0[1]}Q{p1[0]} {p1[1]} {p2[0]} {p2[1]}'
    f = []
    for i in range(1, n + 1):
        x, y, dx, dy = _bezier(p0, p1, p2, i / (n + .6))
        k = 1 if i % 2 else -1
        nx, ny = -dy*k*cote, dx*k*cote
        ax, ay = dx*.55 + nx*.85, dy*.55 + ny*.85
        f.append(feuille(x, y, math.degrees(math.atan2(ay, ax)), L0 - i*.6, w))
    return tige, ''.join(f)


def fougere(p0, p1, p2, n, L0=15):
    """Fronde : tige courbe + folioles des deux côtés, de plus en plus petites."""
    tige = f'M{p0[0]} {p0[1]}Q{p1[0]} {p1[1]} {p2[0]} {p2[1]}'
    f = []
    for i in range(1, n + 1):
        t = i / (n + .4)
        x, y, dx, dy = _bezier(p0, p1, p2, t)
        L = L0 * (1 - t*.75)
        for s in (1, -1):
            ax, ay = dx*.45 - dy*s, dy*.45 + dx*s
            f.append(feuille(x, y, math.degrees(math.atan2(ay, ax)), L, L*.3))
    return tige, ''.join(f)


def herbes(sol, pts):
    return ''.join(f'M{x} {sol}l2.5 -{h}l2 {h}l3 -{h+3}l2 {h+3}' for x, h in pts)


def touffes(pts):
    return ''.join(f'M{x} {y}C{x+2} {y-14} {x+6} {y-24} {x+10} {y-30}M{x+4} {y}C{x+4} {y-10} {x+2} {y-18} {x-3} {y-24}'
                   f'M{x+8} {y}C{x+10} {y-8} {x+14} {y-14} {x+20} {y-17}' for x, y in pts)


def lisiere(sol, gauche=True, droite=True):
    """Arbres ronds et sapins au loin, posés sur la ligne d'horizon."""
    def b(y): return sol - (352 - y)
    d = ''
    if gauche:
        d += (f'M44 {sol}C42 {b(318)} 58 {b(306)} 70 {b(314)}C76 {b(294)} 102 {b(292)} 106 {b(314)}C118 {b(308)} 132 {b(318)} 128 {sol}'
              f'M90 {sol}L90 {b(324)}M120 {sol}L120 {b(296)}M110 {b(322)}L120 {b(300)}L130 {b(322)}M112 {b(336)}L120 {b(318)}L128 {b(336)}')
    if droite:
        d += (f'M300 {sol}C298 {b(322)} 312 {b(312)} 322 {b(318)}C328 {b(300)} 352 {b(298)} 356 {b(318)}C368 {b(314)} 380 {b(326)} 376 {sol}'
              f'M338 {sol}L338 {b(328)}M392 {sol}L392 {b(300)}M383 {b(324)}L392 {b(306)}L401 {b(324)}M385 {b(338)}L392 {b(322)}L399 {b(338)}')
    return d


def carte(nom, titre, halos, dessin, lumieres, seed=7):
    """Assemble la carte : fond, halos, dessin au crayon (filtre), puis étoiles et poussières nettes."""
    defs = ''.join(
        f'<radialGradient id="h{i}" cx="{x}" cy="{y}" r="{r}" gradientUnits="userSpaceOnUse">'
        f'<stop offset="0" stop-color="{BEIGE}" stop-opacity="{o}"/>'
        f'<stop offset=".45" stop-color="{BEIGE}" stop-opacity="{o*.29:.2f}"/>'
        f'<stop offset="1" stop-color="{BEIGE}" stop-opacity="0"/></radialGradient>'
        for i, (x, y, r, o) in enumerate(halos))
    fonds = ''.join(f'<circle cx="{x}" cy="{y}" r="{r}" fill="url(#h{i})"/>' for i, (x, y, r, o) in enumerate(halos))
    svg = f'''<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 {W} {H}" role="img" aria-labelledby="t">
<title id="t">{titre}</title>
<defs>
  {defs}
  <filter id="crayon" x="-5%" y="-5%" width="110%" height="110%">
    <feTurbulence type="fractalNoise" baseFrequency=".035" numOctaves="2" seed="{seed}" result="bruit"/>
    <feDisplacementMap in="SourceGraphic" in2="bruit" scale="2.6" xChannelSelector="R" yChannelSelector="G"/>
  </filter>
  <clipPath id="cadre"><path d="M0 120A120 120 0 0 1 120 0H{W-8}A8 8 0 0 1 {W} 8V{H-120}A120 120 0 0 1 {W-120} {H}H8A8 8 0 0 1 0 {H-8}Z"/></clipPath>
</defs>
<g clip-path="url(#cadre)">
  <rect width="{W}" height="{H}" fill="{CARTE}"/>
  {fonds}
  <g filter="url(#crayon)" fill="none" stroke-linecap="round" stroke-linejoin="round">
{dessin}
  </g>
  {lumieres}
</g>
<path d="M.75 120A119.25 119.25 0 0 1 120 .75H{W-8}A7.25 7.25 0 0 1 {W-.75} 8V{H-120}A119.25 119.25 0 0 1 {W-120} {H-.75}H8A7.25 7.25 0 0 1 .75 {H-8}Z" fill="none" stroke="{BEIGE}" stroke-opacity=".35" stroke-width="1.5"/>
</svg>'''
    with open(os.path.join(DOSSIER, nom), 'w', encoding='utf-8') as fh:
        fh.write(svg)
    print(nom, len(svg), 'octets')


def trait(d, w=2.3, op=1, fill='none'):
    o = f' opacity="{op}"' if op != 1 else ''
    return f'    <path d="{d}" fill="{fill}" stroke="{TRAIT}" stroke-width="{w}"{o}/>\n'


# ---------- Séances : méditation face au soleil ----------
def seances():
    sol = 384
    cx, cy = 210, 262
    silhouette = ('M144 384C140 368 154 354 176 350C184 348 186 344 186 338C182 322 176 306 178 296'
                  'C180 286 192 281 203 279C205 275 205 271 204 268L216 268C215 271 215 275 217 279'
                  'C228 281 240 286 242 296C244 306 238 322 234 338C234 344 236 348 244 350'
                  'C266 354 280 368 276 384Z')
    details = 'M210 290C211 306 211 322 210 338M190 300C192 314 194 326 196 340M230 300C228 314 226 326 224 340'
    b1, f1 = branche((-6, 92), (70, 36), (170, 44), 9, 1)
    b2, f2 = branche((426, 66), (380, 28), (300, 34), 7, -1)
    fg1, ff1 = fougere((30, 458), (40, 410), (110, 390), 9, 14)
    fg2, ff2 = '', ''
    dessin = (f'    {soleil(cx, cy, 62)}\n'
              + trait(lisiere(sol), 1.6, .5)
              + trait(f'M30 {sol}C110 {sol-6} 190 {sol-2} 250 {sol-3}C310 {sol-4} 360 {sol-1} 392 {sol+1}'
                      + herbes(sol, [(60, 6), (104, 8), (300, 7), (350, 6), (372, 5)]), 1.7, .8)
              + trait(silhouette, 2.3, 1, CARTE)
              + f'    <circle cx="210" cy="250" r="17.5" fill="{CARTE}" stroke="{TRAIT}" stroke-width="2.3"/>\n'
              + f'    <circle cx="210" cy="228.5" r="6.5" fill="{CARTE}" stroke="{TRAIT}" stroke-width="2.1"/>\n'
              + trait(details, 1.3, .5)
              + trait(b1 + b2, 1.6, .75) + trait(f1 + f2, 1.5, .75, CARTE)
              + trait(fg1 + fg2, 1.6, .7) + trait(ff1 + ff2, 1.3, .7, CARTE)
              + trait(touffes([(292, 446), (322, 438)]), 1.7, .7))
    lumieres = (etoile(150, 152, 7, .9) + etoile(210, 128, 9, .95) + etoile(270, 152, 7, .9)
                + etoile(70, 236, 5, .6) + etoile(356, 222, 5, .7)
                + poussieres([(118, 196, 1.4, .6), (300, 108, 1.2, .5), (244, 186, 1, .5), (176, 186, 1.1, .5),
                              (336, 170, 1.5, .6), (92, 150, 1.2, .5), (262, 92, 1, .4)]))
    carte('illu-seances.svg',
          'Dessin : une personne assise en tailleur, de dos, en méditation face au soleil, sous trois étoiles',
          [(cx, cy, 190, .42)], dessin, lumieres, seed=11)


# ---------- Références : livre ouvert sur une souche ----------
def references():
    sol = 384
    cx, cy = 268, 150
    souche = 'M136 334C138 352 136 370 124 384L296 384C284 370 282 352 284 334A74 13 0 0 1 136 334Z'
    racines = 'M124 384C116 386 106 387 96 385M296 384C304 386 314 387 324 385M150 384C146 380 140 378 134 379'
    ecorce = 'M160 348C162 360 160 372 156 382M196 352C197 364 196 374 194 384M232 352C233 364 234 374 236 384M264 346C264 358 266 370 270 382'
    page_g = 'M210 330C188 320 162 318 142 324L150 294C170 288 192 290 210 302Z'
    page_d = 'M210 330C232 320 258 318 278 324L270 294C250 288 228 290 210 302Z'
    couverture = 'M142 324L141 329C163 323 189 325 210 335C231 325 257 323 279 329L278 324'
    lignes = ''.join(f'M{158+k*.8:.1f} {299+k*5}C{172} {296+k*5} {188} {297+k*5} {201} {305+k*5}'
                     f'M{262-k*.8:.1f} {299+k*5}C{248} {296+k*5} {232} {297+k*5} {219} {305+k*5}' for k in range(4))
    envol = [(238, 268, -40, 21), (262, 240, 15, 20), (248, 212, -55, 18), (280, 192, 25, 17), (264, 166, -25, 15), (296, 150, 45, 14)]
    feuilles = ''.join(feuille(x, y, a, L, L*.33) for x, y, a, L in envol)
    nervures = ''.join(f'M{x:.1f} {y:.1f}L{x+math.cos(math.radians(a))*L*.8:.1f} {y+math.sin(math.radians(a))*L*.8:.1f}' for x, y, a, L in envol)
    champi = 'M318 384L318 372M326 384L326 376M308 372C310 360 328 360 330 372ZM318 376C320 368 332 368 334 376Z'
    fg, ff = fougere((84, 386), (70, 344), (98, 314), 8, 13)
    b1, f1 = branche((-6, 80), (60, 30), (150, 40), 8, 1)
    dessin = (f'    {soleil(cx, cy, 48, 14)}\n'
              + trait(lisiere(sol, gauche=False), 1.6, .4)
              + trait(f'M30 {sol}C110 {sol-6} 190 {sol-2} 250 {sol-3}C310 {sol-4} 360 {sol-1} 392 {sol+1}'
                      + herbes(sol, [(50, 6), (364, 6), (384, 5)]), 1.7, .8)
              + trait(souche, 2.3, 1, CARTE) + trait(racines, 2, .9) + trait(ecorce, 1.3, .5)
              + trait('M136 334A74 13 0 0 0 284 334', 2.1, .9)
              + '    <g transform="translate(210 334) scale(1.22) translate(-210 -332)">\n'
              + trait(page_g + page_d, 1.9, 1, CARTE) + trait(couverture, 1.7, .9) + trait(lignes, 1, .45)
              + '    </g>\n'
              + trait(champi, 1.8, .8, CARTE)
              + trait(fg, 1.6, .7) + trait(ff, 1.3, .7, CARTE)
              + trait(b1, 1.6, .75) + trait(f1, 1.5, .75, CARTE)
              + trait(feuilles, 1.6, .9, CARTE) + trait(nervures, 1, .5)
              + trait(touffes([(60, 446), (330, 448), (364, 444)]), 1.7, .7))
    lumieres = (etoile(330, 92, 8, .9) + etoile(120, 132, 6, .8) + etoile(366, 230, 5, .7) + etoile(64, 228, 4, .6)
                + poussieres([(232, 256, 1.4, .7), (270, 232, 1.2, .6), (250, 200, 1.1, .6), (296, 194, 1.3, .6),
                              (226, 172, 1, .5), (182, 210, 1.2, .5), (150, 92, 1, .4), (340, 300, 1.2, .5)]))
    carte('illu-references.svg',
          'Dessin : un livre ouvert posé sur une souche, d’où des feuilles s’envolent vers la lumière',
          [(cx, cy, 200, .4)], dessin, lumieres, seed=5)


# ---------- Témoignages : un oiseau qui chante sur une branche ----------
def temoignages():
    sol = 384
    cx, cy = 322, 330
    oiseau = ('M150 292L172 268C176 250 188 232 208 226C214 216 226 210 238 214C246 216 250 222 251 228'
              'L265 231L251 236C252 250 246 266 232 274C218 282 196 284 180 276L158 298Z')
    aile = 'M182 248C198 242 216 250 222 266C206 268 192 266 178 271'
    pattes = 'M204 281L202 296M216 279L216 295'
    p0, p1, p2 = (-10, 326), (120, 290), (262, 306)
    tige, fl = branche(p0, p1, p2, 7, 1, 18)
    rameau, fl2 = branche((96, 302), (100, 330), (70, 352), 4, -1, 15)
    b2, f2 = branche((426, 60), (370, 26), (290, 40), 7, -1)
    dessin = (f'    {soleil(cx, cy, 46, 14)}\n'
              + f'    <rect x="0" y="{sol}" width="{W}" height="{H-sol}" fill="{CARTE}"/>\n'
              + trait(lisiere(sol, droite=False), 1.6, .45)
              + trait(f'M20 {sol}C110 {sol-6} 190 {sol-2} 250 {sol-3}C310 {sol-4} 360 {sol-1} 410 {sol+1}'
                      + herbes(sol, [(60, 6), (150, 5), (250, 7), (360, 6)]), 1.7, .8)
              + trait(tige, 2.6, .9) + trait(fl, 1.5, .8, CARTE)
              + trait(pattes, 2, 1)
              + trait(oiseau, 2.3, 1, CARTE)
              + f'    <circle cx="239" cy="223" r="2.4" fill="{TRAIT}"/>\n'
              + trait(aile, 1.6, .7)
              + trait(b2, 1.6, .75) + trait(f2, 1.5, .75, CARTE)
              + trait(touffes([(70, 446), (110, 450), (300, 448)]), 1.7, .7))
    lumieres = (poussieres([(276, 224, 2.2, .9), (288, 212, 1.8, .85), (296, 198, 1.6, .8), (286, 184, 1.4, .7),
                            (300, 170, 1.3, .7), (150, 120, 1.2, .5), (330, 150, 1.1, .5), (96, 210, 1.2, .5), (210, 150, 1, .45)])
                + etoile(308, 150, 8, .95) + etoile(284, 120, 5, .8) + etoile(112, 94, 7, .85)
                + etoile(60, 250, 5, .6) + etoile(370, 230, 4, .6))
    carte('illu-temoignages.svg',
          'Dessin : un petit oiseau qui chante sur une branche feuillue, face au soleil couchant',
          [(cx, cy, 200, .45)], dessin, lumieres, seed=3)


# ---------- Contact : un sentier éclairé par une lanterne ----------
def contact():
    hz = 318   # horizon
    cx, cy = 214, 300
    bord_g = 'M118 470C156 432 206 420 196 394C188 372 196 350 207 332C209 326 211 322 211 318'
    bord_d = 'M322 470C278 434 238 418 250 394C258 372 238 350 224 332C221 326 219 322 218 318'
    pierres = [(220, 444, 22, 6), (222, 412, 15, 4.5), (224, 388, 10, 3), (222, 366, 7, 2.2), (217, 346, 5, 1.6)]
    pierres_d = ''.join(f'M{x-rx} {y}A{rx} {ry} 0 1 0 {x+rx} {y}A{rx} {ry} 0 1 0 {x-rx} {y}Z' for x, y, rx, ry in pierres)
    tronc_g = 'M-10 470L48 470C36 464 28 456 26 444C32 380 34 300 30 210C28 160 32 100 38 -10L8 -10C12 100 10 170 8 220C6 300 4 380 -10 444Z'
    tronc_d = 'M430 470L372 470C384 464 392 456 394 444C388 380 386 300 390 210C392 160 388 100 382 -10L412 -10C408 100 410 170 412 220C414 300 416 380 430 444Z'
    ecorce = 'M14 300C16 330 15 360 12 390M22 160C24 190 22 220 20 250M406 300C404 330 405 360 408 390M398 160C396 190 398 220 400 250'
    b1, f1 = branche((-6, 170), (84, 70), (190, 66), 9, 1)
    b2, f2 = branche((426, 150), (334, 62), (238, 60), 9, -1)
    b3, f3 = branche((-6, 250), (56, 208), (112, 212), 4, 1, 14)
    sapins = (f'M60 {hz}L60 222M44 270L60 232L76 270M46 296L60 258L74 296M48 {hz-2}L60 284L72 {hz-2}'
              f'M366 {hz}L366 232M352 276L366 242L380 276M354 300L366 266L378 300')
    poteau = 'M92 462L92 330M92 336L130 336M130 336L130 348M86 462L98 462'
    lanterne = 'M117 358L130 348L143 358ZM120 358L121 393L139 393L140 358ZM115 393L145 393'
    lisiere_loin = (f'M150 {hz}C150 306 160 300 168 304C172 294 186 294 188 304C194 302 200 308 198 {hz}'
                    f'M236 {hz}C236 306 246 300 254 304C258 296 270 296 272 306C278 304 284 310 282 {hz}'
                    f'M300 {hz}L300 290M292 310L300 294L308 310M128 {hz}L128 294M121 312L128 298L135 312')
    dessin = (f'    {soleil(cx, cy, 46, 14)}\n'
              + f'    <rect x="0" y="{hz}" width="{W}" height="{H-hz}" fill="{CARTE}"/>\n'
              + trait(lisiere_loin, 1.5, .45)
              + trait(f'M40 {hz}C120 {hz-3} 300 {hz-3} 390 {hz}', 1.6, .7)
              + trait(bord_g + bord_d, 2.1, .9) + trait(pierres_d, 1.5, .55)
              + trait(touffes([(140, 458), (286, 462), (174, 420), (262, 424)]), 1.6, .6)
              + trait(sapins, 1.7, .7)
              + trait(b1 + b2 + b3, 1.7, .8) + trait(f1 + f2 + f3, 1.5, .8, CARTE)
              + trait(poteau, 2.3, .95) + trait(lanterne, 2, 1, CARTE))
    lumieres = (f'<path d="M130 368C134 374 135 379 130 383C125 379 126 374 130 368Z" fill="{BEIGE}" opacity=".95"/>'
                + etoile(214, 150, 8, .95) + etoile(150, 196, 5, .7) + etoile(290, 186, 6, .8) + etoile(330, 120, 4, .6)
                + poussieres([(152, 360, 1.4, .8), (110, 322, 1.2, .7), (156, 404, 1.1, .6), (180, 236, 1.2, .5),
                              (256, 226, 1.1, .5), (214, 200, 1, .5), (110, 120, 1, .4)]))
    carte('illu-contact.svg',
          'Dessin : un sentier de forêt, éclairé par une lanterne, qui mène vers la lumière',
          [(cx, cy, 190, .42), (130, 376, 80, .6)], dessin, lumieres, seed=9)


if __name__ == '__main__':
    seances(); references(); temoignages(); contact()
