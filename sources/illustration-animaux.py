"""Illustration « esprit dessin » de la page Animaux : un chat et un chien vus de dos,
assis face à la lumière d'une clairière. Génère assets/img/animaux-clairiere.svg."""
import math

CARTE = '#22332A'      # fond de l'illustration
TRAIT = '#EEF0E6'      # trait crème
BEIGE = '#D4B896'      # lumière (couleur d'accent du site)

W, H = 420, 460
sol = 384

def etoile(x, y, r, op=1):
    k = r * .28
    return (f'<path d="M{x} {y-r}Q{x+k} {y-k} {x+r} {y}Q{x+k} {y+k} {x} {y+r}Q{x-k} {y+k} {x-r} {y}Q{x-k} {y-k} {x} {y-r}Z" '
            f'fill="{BEIGE}" opacity="{op}"/>')

rayons = []
cx, cy = 210, 268
for i in range(16):
    a = math.radians(-180 + i * 180 / 15)
    r1, r2 = 74, 74 + (14 if i % 2 else 22)
    rayons.append(f'M{cx + r1*math.cos(a):.1f} {cy + r1*math.sin(a):.1f}L{cx + r2*math.cos(a):.1f} {cy + r2*math.sin(a):.1f}')

# Chat (à gauche), vu de dos
chat = ('M141 {s}C134 331 136 304 150 284C153 279 154 275 152 270C146 264 144 255 146 247'
        'L148 222L161 235C166 233 172 233 177 235L190 222L191 247C193 255 191 264 185 270'
        'C183 275 184 280 188 285C201 303 203 331 196 {s}').format(s=352)
chat_queue = f'M143 {sol-2}C124 {sol+3} 102 {sol} 98 {sol-12}C95 {sol-22} 103 {sol-27} 108 {sol-21}'
chat_details = 'M153 229L157 236M186 229L182 236M168 282C169 300 169 318 167 336'

# Chien (à droite), vu de dos, oreilles tombantes
chien = ('M228 {s}C219 324 221 296 234 278C238 272 240 266 239 259'
         'C238 250 238 236 239 224C241 206 273 206 275 224C276 236 276 250 275 259'
         'C274 266 276 272 280 278C293 296 295 324 286 {s}').format(s=352)
oreille_g = 'M239 224C227 222 221 238 225 250C227 257 234 258 237 252'
oreille_d = 'M275 224C287 222 293 238 289 250C287 257 280 258 277 252'
chien_queue = f'M286 {sol-4}C306 {sol+1} 322 {sol-6} 330 {sol-22}C333 {sol-29} 331 {sol-34} 327 {sol-36}'
chien_details = 'M257 290C258 306 258 322 256 338'

# Lisière : arbres au loin
def b(y): return sol - (352 - y)   # coordonnées dessinées pour un sol à 352
arbres = (f'M44 {sol}C42 {b(318)} 58 {b(306)} 70 {b(314)}C76 {b(294)} 102 {b(292)} 106 {b(314)}C118 {b(308)} 132 {b(318)} 128 {sol}'
          f'M90 {sol}L90 {b(324)}'
          f'M300 {sol}C298 {b(322)} 312 {b(312)} 322 {b(318)}C328 {b(300)} 352 {b(298)} 356 {b(318)}C368 {b(314)} 380 {b(326)} 376 {sol}'
          f'M338 {sol}L338 {b(328)}')
sapins = (f'M120 {sol}L120 {b(296)}M110 {b(322)}L120 {b(300)}L130 {b(322)}M112 {b(336)}L120 {b(318)}L128 {b(336)}'
          f'M392 {sol}L392 {b(300)}M383 {b(324)}L392 {b(306)}L401 {b(324)}M385 {b(338)}L392 {b(322)}L399 {b(338)}')
herbes = ''.join(f'M{x} {sol}l2.5 -{h}l2 {h}l3 -{h+3}l2 {h+3}' for x, h in
                 [(60, 6), (104, 8), (150, 5), (212, 7), (250, 5), (306, 8), (350, 6), (372, 5)])
sol_ligne = f'M30 {sol}C110 {sol-6} 190 {sol-2} 250 {sol-3}C310 {sol-4} 360 {sol-1} 392 {sol+1}'
sentier = ''

def branche(x0, y0, x1, y1, x2, y2, n, cote):
    # tige courbe (quadratique) + feuilles alternées
    tige = f'M{x0} {y0}Q{x1} {y1} {x2} {y2}'
    f = []
    for i in range(1, n + 1):
        t = i / (n + .6)
        x = (1-t)**2*x0 + 2*(1-t)*t*x1 + t*t*x2
        y = (1-t)**2*y0 + 2*(1-t)*t*y1 + t*t*y2
        dx = 2*(1-t)*(x1-x0) + 2*t*(x2-x1); dy = 2*(1-t)*(y1-y0) + 2*t*(y2-y1)
        m = math.hypot(dx, dy); dx, dy = dx/m, dy/m
        k = 1 if i % 2 else -1
        nx, ny = -dy*k*cote, dx*k*cote
        L = 17 - i*0.6; w = 5.2
        ax, ay = dx*.55 + nx*.85, dy*.55 + ny*.85
        mm = math.hypot(ax, ay); ax, ay = ax/mm, ay/mm
        px, py = -ay, ax
        tx, ty = x + ax*L, y + ay*L
        f.append(f'M{x:.1f} {y:.1f}Q{x+ax*L*.5+px*w:.1f} {y+ay*L*.5+py*w:.1f} {tx:.1f} {ty:.1f}Q{x+ax*L*.5-px*w:.1f} {y+ay*L*.5-py*w:.1f} {x:.1f} {y:.1f}Z')
    return tige, ''.join(f)

b1, f1 = branche(-6, 96, 70, 40, 168, 46, 9, 1)
b2, f2 = branche(426, 70, 380, 30, 300, 36, 7, -1)
branches = b1 + b2
feuilles = f1 + f2
avant_plan = ''.join(f'M{x} {y}C{x+2} {y-14} {x+6} {y-24} {x+10} {y-30}M{x+4} {y}C{x+4} {y-10} {x+2} {y-18} {x-3} {y-24}M{x+8} {y}C{x+10} {y-8} {x+14} {y-14} {x+20} {y-17}'
                     for x, y in [(70, 444), (104, 448), (300, 448), (336, 444)])

poussieres = ''.join(f'<circle cx="{x}" cy="{y}" r="{r}" fill="{BEIGE}" opacity="{o}"/>' for x, y, r, o in
                     [(120, 150, 1.6, .7), (300, 132, 1.3, .6), (262, 96, 1.1, .5), (156, 100, 1.2, .5),
                      (336, 196, 1.5, .6), (88, 214, 1.2, .5), (230, 70, 1, .4), (184, 170, 1, .5)])

svg = f'''<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 {W} {H}" role="img" aria-labelledby="t">
<title id="t">Dessin : un chat et un chien assis côte à côte, de dos, face à la lumière d’une clairière</title>
<defs>
  <radialGradient id="halo" cx="{cx}" cy="{cy}" r="190" gradientUnits="userSpaceOnUse">
    <stop offset="0" stop-color="{BEIGE}" stop-opacity=".42"/>
    <stop offset=".45" stop-color="{BEIGE}" stop-opacity=".12"/>
    <stop offset="1" stop-color="{BEIGE}" stop-opacity="0"/>
  </radialGradient>
  <filter id="crayon" x="-5%" y="-5%" width="110%" height="110%">
    <feTurbulence type="fractalNoise" baseFrequency=".035" numOctaves="2" seed="7" result="bruit"/>
    <feDisplacementMap in="SourceGraphic" in2="bruit" scale="2.6" xChannelSelector="R" yChannelSelector="G"/>
  </filter>
  <clipPath id="cadre"><path d="M0 120A120 120 0 0 1 120 0H{W-8}A8 8 0 0 1 {W} 8V{H-120}A120 120 0 0 1 {W-120} {H}H8A8 8 0 0 1 0 {H-8}Z"/></clipPath>
</defs>
<g clip-path="url(#cadre)">
  <rect width="{W}" height="{H}" fill="{CARTE}"/>
  <circle cx="{cx}" cy="{cy}" r="190" fill="url(#halo)"/>
  <g filter="url(#crayon)" fill="none" stroke-linecap="round" stroke-linejoin="round">
    <circle cx="{cx}" cy="{cy}" r="62" stroke="{BEIGE}" stroke-width="1.6" opacity=".85"/>
    <path d="{''.join(rayons)}" stroke="{BEIGE}" stroke-width="1.4" opacity=".55"/>
    <path d="{arbres}{sapins}" stroke="{TRAIT}" stroke-width="1.6" opacity=".5"/>
    <path d="{sol_ligne}{herbes}{sentier}" stroke="{TRAIT}" stroke-width="1.7" opacity=".8"/>
    <path d="{chat_queue}{chien_queue}" stroke="{TRAIT}" stroke-width="2.3"/>
    <g transform="translate(0 32)">
    <path d="{chat}" fill="{CARTE}" stroke="{TRAIT}" stroke-width="2.3"/>
    <path d="{chien}" fill="{CARTE}" stroke="{TRAIT}" stroke-width="2.3"/>
    <path d="{oreille_g}{oreille_d}" fill="{CARTE}" stroke="{TRAIT}" stroke-width="2.3"/>
    <path d="{chat_details}{chien_details}" stroke="{TRAIT}" stroke-width="1.3" opacity=".5"/>
    </g>
    <path d="{branches}" stroke="{TRAIT}" stroke-width="1.6" opacity=".75"/>
    <path d="{feuilles}" fill="{CARTE}" stroke="{TRAIT}" stroke-width="1.5" opacity=".75"/>
    <path d="{avant_plan}" stroke="{TRAIT}" stroke-width="1.7" opacity=".7"/>
  </g>
  {etoile(96, 120, 9, .9)}{etoile(330, 92, 7, .8)}{etoile(358, 250, 5, .7)}{etoile(60, 268, 5, .6)}{etoile(282, 160, 4, .7)}
  {poussieres}
</g>
<path d="M.75 120A119.25 119.25 0 0 1 120 .75H{W-8}A7.25 7.25 0 0 1 {W-.75} 8V{H-120}A119.25 119.25 0 0 1 {W-120} {H-.75}H8A7.25 7.25 0 0 1 .75 {H-8}Z" fill="none" stroke="{BEIGE}" stroke-opacity=".35" stroke-width="1.5"/>
</svg>'''
open('/home/claude/refonte/assets/img/animaux-clairiere.svg', 'w').write(svg)
print(len(svg), 'octets')
