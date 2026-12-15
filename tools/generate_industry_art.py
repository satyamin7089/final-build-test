#!/usr/bin/env python3
"""Generate local industry illustrations; --raster also writes PNG/WebP (resvg-py + Pillow)."""
from pathlib import Path
import argparse
import io

ROOT = Path(__file__).resolve().parents[1]
OUT = ROOT / 'build4u' / 'assets' / 'industries'

# Each motif is deliberately distinct; the shared frame keeps the gallery cohesive.
MOTIFS = {
    'manufacturing': '''
<path d="M103 215V143l52 29v-29l52 29v-32l64 34v41z" fill="url(#panel)"/>
<path d="M103 215l28 14h140l-0-14M271 215l27-14v-37l-27 10M131 229v-14m27 14v-14m28 14v-14m28 14v-14m28 14v-14"/>
<path d="M122 190h13v12h-13zm28 0h13v12h-13zm28 0h13v12h-13zm28 0h13v12h-13zm28 0h13v12h-13z" fill="#d9edf7"/>
<path d="M224 161v-65l18-8 17 8v74m-35-74 18 8 17-8m-17 8v65" fill="url(#panel)"/>
<path d="M237 79c-12-15 14-22 3-35m11 34c-8-13 17-19 10-32" opacity=".65"/>
<path d="M297 140v-20h18v-11h23v11h18v37m-59-17h59m-50 10h41m-32 8h23" opacity=".75"/>
<path d="M99 234h183m-161 9h60m13 0h34" opacity=".48"/>''',
    'trading-distribution': '''
<path d="M102 166l42-23 43 23-43 24zM102 166v48l42 24 43-24v-48m-43 24v48m-42-58 42 24 43-24" fill="url(#panel)"/>
<path d="M205 138l43-24 44 24-44 25zM205 138v49l43 25 44-25v-49m-44 25v49m-43-60 43 24 44-24" fill="url(#panel)"/>
<path d="M147 109l42-24 43 24-43 24zM147 109v36m42-12v18m-42-22 42 24 43-24m0-20v36" fill="url(#panel)"/>
<path d="M276 199l32-18 36 20-36 20zM276 199v29l32 18 36-19v-27m-36 20v26m-32-53 32 18 36-20" fill="url(#panel)"/>
<path d="M118 160v-13m14 4v-13m182 22v-13m13 6v-13" opacity=".6"/>''',
    'export-import': '''
<circle cx="228" cy="151" r="76" fill="url(#panel)"/><ellipse cx="228" cy="151" rx="36" ry="76"/><path d="M154 151h148m-138-36h129m-129 72h129m-73-112v152" opacity=".7"/>
<path d="M120 199c44 29 111 35 162 9 33-17 55-45 72-76" stroke-dasharray="5 8"/><path d="M116 194l7 11 13-3m210-79 9-8 2 13"/>
<path d="M278 79l39 19-39 18 7-18z" fill="url(#panel)"/><path d="M285 98h24"/>
<path d="M108 113l20-11 20 11-20 11zm0 0v23l20 11 20-11v-23m-20 11v23m-10-28 20-11" fill="url(#panel)"/>''',
    'professional-services': '''
<path d="M148 111h125a9 9 0 0 1 9 9v82a9 9 0 0 1-9 9H148a9 9 0 0 1-9-9v-82a9 9 0 0 1 9-9Z" fill="url(#panel)"/>
<path d="M180 111V94a9 9 0 0 1 9-9h43a9 9 0 0 1 9 9v17m-52 0V98h43v13m-84 31h125m-125 4h125"/>
<path d="M202 151h18v17h-18zm-2 17h22m-60 41h102"/>
<path d="M303 86v38m-18-19h36m-24 4 6 6 6-6" opacity=".75"/>
<circle cx="126" cy="171" r="21" fill="url(#panel)"/><path d="M117 170l7 7 12-13"/>
<path d="M301 163h36m-36 10h24m-24 10h15" opacity=".65"/>''',
    'retail': '''
<path d="M134 139h151v78H134z" fill="url(#panel)"/><path d="M134 139l-13-26 15-12h146l15 12-12 26m-164-26h176m-146 0-4 26m30-26-2 26m29-26 1 26m27-26 3 26m22-26 7 26"/>
<path d="M134 139c0 13 17 13 17 0 0 13 18 13 18 0 0 13 18 13 18 0 0 13 18 13 18 0 0 13 18 13 18 0 0 13 18 13 18 0 0 13 18 13 18 0 0 13 18 13 18 0" fill="url(#panel)"/>
<path d="M151 163h53v36h-53zm76 0h41v54h-41zm11 24h3m-36 30h81"/>
<path d="M151 105V88h111v17m-83-17v10m28-10v10m28-10v10" opacity=".65"/>''',
    'e-commerce': '''
<path d="M108 116h24l21 77h112l25-62H141m19 62-9 16h110m-92-16 3 16m58-16-3 16" fill="url(#panel)"/>
<circle cx="172" cy="222" r="11"/><circle cx="251" cy="222" r="11"/>
<path d="M194 145l21 11v24l-21 11-21-11v-24zm-21 11 21 11 21-11m-21 11v13m29-26 19 10v21l-19 10-19-10v-21zm-19 10 19 10 19-10m-19 10v11" fill="url(#panel)"/>
<path d="M250 91h27m-13-13v26m37 8h14m-7-7v14" opacity=".7"/>''',
    'real-estate': '''
<path d="M117 194l90-66 89 66m-161-14v48h145v-48m-109 48v-43h34v43m22-43h35v26h-35zm-8 43v-13m-76-60 46-34 47 34" fill="url(#panel)"/>
<path d="M145 165v-33h26m76 45v-45h25v65m-14-52h-11m11 13h-11" opacity=".8"/>
<path d="M201 132v-25l15-10 15 10v25m-15-34V79m0 0h26l-5 8 5 8h-26"/>
<path d="M107 228h198m-183 10h66m12 0h33" opacity=".5"/>''',
    'education': '''
<path d="M109 132l99-45 100 45-100 46z" fill="url(#panel)"/><path d="M143 150v44c34 28 93 28 129 0v-44m-111 9v29m21-20v31m25-27v31m24-34v30m22-42v32"/>
<path d="M208 133l90 8v49m-6 0h12l5 19h-22z"/><circle cx="208" cy="133" r="4" fill="#087e9c" stroke="none"/>
<path d="M105 215h44m-35 9h53m133-11h42m-28 10h43" opacity=".55"/>''',
    'healthcare': '''
<path d="M190 83h36v41h41v36h-41v41h-36v-41h-41v-36h41z" fill="url(#panel)"/>
<path d="M202 96h12v41h41v12h-41v40h-12v-40h-41v-12h41z" opacity=".72"/>
<path d="M124 152h25l13-19 17 43 18-55 19 62 13-31h19m21 0h37" fill="none"/>
<circle cx="294" cy="152" r="43" opacity=".4"/><path d="M121 208l11 11m-11 0 11-11m163-95 10 10m-10 0 10-10" opacity=".6"/>''',
    'local-businesses': '''
<path d="M251 140c0 41-43 83-43 83s-43-42-43-83a43 43 0 1 1 86 0Z" fill="url(#panel)"/><circle cx="208" cy="139" r="17"/><circle cx="208" cy="139" r="5" fill="#087e9c" stroke="none"/>
<path d="M125 199h-17v-30h32v30m-29-30 13-13 14 13m145 12h29v40h-49v-25m26 25v-18h11v18m-35-40 26-18 26 18" fill="url(#panel)"/>
<path d="M115 214h40m108 13h48m-138 9h53m11 0h28" opacity=".55"/>''',
    'hospitality-hotels': '''
<path d="M151 216V99h93v117m0-89h41v89m-134 0h149" fill="url(#panel)"/>
<path d="M142 99h111m-90-11v11m22-11v11m22-11v11m22-11v11m-78 21h14v14h-14zm26 0h14v14h-14zm26 0h14v14h-14zm-52 28h14v14h-14zm26 0h14v14h-14zm26 0h14v14h-14zm-52 28h14v14h-14zm26 0h14v14h-14zm26 0h14v14h-14zm43-34h13v12h-13zm0 24h13v12h-13z"/>
<path d="M125 216v-30h21v30m150 0v-30h17v30m-97-9v9m-7-9h14" opacity=".8"/><path d="M184 88V73h29v15m-14-15V61"/>''',
    'restaurants-cafes': '''
<path d="M117 170h151m-137 0c0 36 23 60 60 60s60-24 60-60m-60 60v13m-30 0h59" fill="url(#panel)"/>
<path d="M135 146h112a8 8 0 0 1 8 8v11H127v-11a8 8 0 0 1 8-8Zm55-15v15m-5-15h10m-85 91h162"/>
<path d="M286 125v59m-12-59v27c0 10 24 10 24 0v-27m-18 0v25m12-25v25m-6 32v42"/>
<path d="M157 118c-9-13 10-17 2-30m33 30c-9-13 10-17 2-30m33 30c-9-13 10-17 2-30" opacity=".65"/>''',
    'travel-tourism': '''
<path d="M103 164l72-20 49-66 15 4-24 53 54-14c10-3 20 0 24 8-17 10-33 15-54 21l-38 12 9 33-14 4-28-30-34 9-12 19-10-2 3-24-16-6z" fill="url(#panel)"/>
<path d="M174 145l40 9m18-34 18 5m-103 43 21-6" opacity=".8"/>
<path d="M293 99c21-8 42 0 42 15 0 21-36 36-68 27" stroke-dasharray="5 7" opacity=".65"/>
<path d="M112 211h44m-34 10h57m129-17h25m-15 10h32" opacity=".5"/>''',
    'automotive': '''
<path d="M110 169l18-43a15 15 0 0 1 14-9h72a15 15 0 0 1 13 8l26 39 24 9a10 10 0 0 1 7 10v22H101v-27a10 10 0 0 1 9-9Z" fill="url(#panel)"/>
<path d="M127 160l13-30h70a8 8 0 0 1 7 4l17 26zm-21 22h23m124 0h25m-88-8h18m-25 14h44m-69-25v23m-27-56h76"/>
<circle cx="145" cy="203" r="20" fill="#d9edf7"/><circle cx="145" cy="203" r="8"/><circle cx="249" cy="203" r="20" fill="#d9edf7"/><circle cx="249" cy="203" r="8"/>
<path d="M93 219h204m-170 11h33m13 0h60" opacity=".5"/>''',
    'logistics-transportation': '''
<path d="M105 121h98v83h-98zM203 150h43l35 35v19h-78z" fill="url(#panel)"/>
<path d="M215 160h23l25 25h-48zm-89-23h56m-56 12h43m-43 12h29m-41 43h112m-91 0h2"/>
<circle cx="140" cy="207" r="16" fill="#d9edf7"/><circle cx="140" cy="207" r="6"/><circle cx="247" cy="207" r="16" fill="#d9edf7"/><circle cx="247" cy="207" r="6"/>
<path d="M297 139h29m-17 12h31m-42 13h19m-13 14h30" opacity=".7"/><path d="M101 233h184m-151 10h60" opacity=".5"/>''',
    'construction-architecture': '''
<path d="M165 216V98h61v118m-73 0h127m-105-91h41m-41 21h41m-41 21h41m-41 21h41m-41 21h41" fill="url(#panel)"/>
<path d="M177 99V84h35v15m-26-15V60m0 0h12v9m-6-9v24m78 132V83h17v133m-21-128h37m-33 0 18-13 18 13"/>
<path d="M114 99h180l-13-10H128zm99 0v52m0 0 7 7-7 7-7-7 7-7m-55 0h25"/>
<path d="M128 216v-38h24v38m-13-38v-13m-7 13h15" opacity=".65"/>''',
    'finance-insurance': '''
<path d="M126 124l82-39 82 39zm0 0h164m-143 12h13v69h-13zm53 0h13v69h-13zm53 0h13v69h-13zm-70 69h100m-112 10h124m-134 10h144" fill="url(#panel)"/>
<circle cx="208" cy="113" r="5" fill="#087e9c" stroke="none"/>
<path d="M276 151v21c0 19 11 33 22 39 11-6 22-20 22-39v-21l-22-8z" fill="url(#panel)"/><path d="M286 176l8 8 15-16"/>
<path d="M122 163h-13m13 11h-13m13 11h-13" opacity=".6"/>''',
    'legal-services': '''
<path d="M204 99v109m-36 0h72m-63 0h54l7 13h-68zM146 129h117m-55-30v30m-9-30h18m-63 0-28 56m28-56 28 56m80-56-28 56m28-56 28 56"/>
<path d="M126 185h56c-2 15-12 23-28 23s-26-8-28-23zm80 0h56c-2 15-12 23-28 23s-26-8-28-23z" fill="url(#panel)"/>
<circle cx="208" cy="109" r="7"/><path d="M115 226h186m-140 10h45m11 0h29" opacity=".5"/>''',
    'beauty-wellness': '''
<path d="M142 111h29v15h-29zm0 15h29v73a13 13 0 0 1-13 13h-3a13 13 0 0 1-13-13zM157 109V92h34l9 11m-37 43h28m-28 12h28" fill="url(#panel)"/>
<path d="M209 143h34l7 62h-49zm5 0v-16h24v16m-33 58h45m-34-75h22m-18 29 10 8 10-8" fill="url(#panel)"/>
<path d="M275 115c24 4 36 21 34 40-23 0-38-14-34-40zm0 0c-5 30-14 48-36 62m36-62c-6-18-20-25-33-24 1 16 10 25 24 29m5 21c13 1 26-2 34-11" opacity=".75"/>''',
    'fitness-gyms': '''
<path d="M146 132h13v49h-13zm-18 8h13v33h-13zm31 16h88m24-24h13v49h-13zm18 8h13v33h-13z" fill="url(#panel)"/>
<path d="M174 151h58m-58 10h58m-46-11v12m34-12v12m-14-43v18m-7-9h14m-7 65v18m-7-9h14"/>
<path d="M111 199h181m-158 11h36m11 0h41m-80-99h25m76 0h25" opacity=".55"/>
<path d="M294 105l8 8 13-15"/>''',
    'agriculture-agritech': '''
<path d="M207 216v-78m0 45c-42 0-65-27-64-57 34 0 59 20 64 57zm0-23c0-35 19-57 54-65 4 31-11 57-54 65z" fill="url(#panel)"/>
<path d="M207 185l-43-40m43 15 36-45m-99 89c22 18 61 24 91 11m-44 14h68m-138 5h47m12 0h21"/>
<circle cx="133" cy="103" r="15"/><path d="M133 78v-9m0 68v-8m25-26h9m-68 0h9m43-18 6-6m-48 48 6-6m36 0 6 6m-48-48 6 6" opacity=".65"/>''',
    'it-saas': '''
<path d="M135 109h146a9 9 0 0 1 9 9v83a9 9 0 0 1-9 9H135a9 9 0 0 1-9-9v-83a9 9 0 0 1 9-9Z" fill="url(#panel)"/>
<path d="M126 130h164m-152-10h2m7 0h2m7 0h2m-10 98v13m-25 0h72m-36-13v13"/>
<path d="M181 156l-13 13 13 13m54-26 13 13-13 13m-20-32-13 38"/>
<path d="M299 137h20m-10-10v20m-15 42h32m-23 10h14m-199-60h-16m8-8v16" opacity="65%"/>''',
    'ngos-nonprofits': '''
<path d="M208 198c-21-16-54-39-54-65 0-19 23-30 39-17l15 12 15-12c16-13 39-2 39 17 0 26-33 49-54 65Z" fill="url(#panel)"/>
<path d="M151 181c-10 2-17 8-22 14l-16 18 25 18 20-19m107-31c10 2 17 8 22 14l16 18-25 18-20-19m-50-8 18 8 18-8m-61 12 23 17 20-7 18-13"/>
<path d="M109 124l8 8 13-15m173-2 8 8 13-15m-75-29v-13m-7 6h14" opacity=".65"/>''',
    'media-entertainment': '''
<path d="M145 119h124a8 8 0 0 1 8 8v76a8 8 0 0 1-8 8H145a8 8 0 0 1-8-8v-76a8 8 0 0 1 8-8Z" fill="url(#panel)"/>
<path d="M137 137h140m-127-9h3m8 0h3m8 0h3m-22 72v13m-24 0h72m-36-13v13m-7-72 35 20-35 20z"/>
<path d="M301 111l13 7v42l-13 7m-7-49v42m-14-36v30m-7-23v16m-151-27-13 7v42l13 7m7-49v42m14-36v30m7-23v16" opacity=".72"/>''',
}


def frame(motif, index):
    tint = ('#087e9c', '#2866a8', '#087f78')[index % 3]
    return f'''<svg xmlns="http://www.w3.org/2000/svg" width="480" height="300" viewBox="0 0 480 300" fill="none">
<defs>
  <linearGradient id="bg" x1="30" y1="0" x2="450" y2="300" gradientUnits="userSpaceOnUse"><stop stop-color="#f2f9fd"/><stop offset=".58" stop-color="#e8f4fb"/><stop offset="1" stop-color="#deeff9"/></linearGradient>
  <linearGradient id="panel" x1="130" y1="90" x2="295" y2="230" gradientUnits="userSpaceOnUse"><stop stop-color="#d8eff9" stop-opacity=".94"/><stop offset=".55" stop-color="#c4e6f5" stop-opacity=".87"/><stop offset="1" stop-color="#b4dcef" stop-opacity=".98"/></linearGradient>
  <linearGradient id="stroke" x1="106" y1="82" x2="316" y2="224" gradientUnits="userSpaceOnUse"><stop stop-color="#087e9c"/><stop offset=".48" stop-color="{tint}"/><stop offset="1" stop-color="#2866a8"/></linearGradient>
  <radialGradient id="halo" cx="0" cy="0" r="1" gradientTransform="translate(232 151) rotate(90) scale(144 178)" gradientUnits="userSpaceOnUse"><stop stop-color="{tint}" stop-opacity=".15"/><stop offset=".62" stop-color="{tint}" stop-opacity=".04"/><stop offset="1" stop-color="{tint}" stop-opacity="0"/></radialGradient>
  <pattern id="grid" width="30" height="30" patternUnits="userSpaceOnUse"><path d="M30 0H0v30" stroke="#6299b6" stroke-opacity=".15" stroke-width=".65"/></pattern>
  <filter id="glow" x="-60%" y="-60%" width="220%" height="220%"><feGaussianBlur stdDeviation="1.1" result="blur"/><feMerge><feMergeNode in="blur"/><feMergeNode in="SourceGraphic"/></feMerge></filter>
</defs>
<path fill="url(#bg)" d="M0 0h480v300H0z"/><path fill="url(#grid)" d="M0 0h480v300H0z"/><path fill="url(#halo)" d="M0 0h480v300H0z"/>
<g stroke="#4b8da9" stroke-opacity=".32" stroke-width="1"><path d="M29 80V53h29m364 0h29v27M29 220v27h29m364 0h29v-27"/><path d="M71 218v13h25m277-158h26v23M87 89h18m251 136h22"/><circle cx="408" cy="75" r="2"/><circle cx="78" cy="226" r="2"/></g>
<g stroke="#4b8da9" stroke-opacity=".32" stroke-width="1"><ellipse cx="230" cy="241" rx="132" ry="22"/><path d="M89 242h282M114 229h232m-203 26h174" stroke-dasharray="3 7"/><path d="M83 147h23m261 9h25m-12-12v24"/></g>
<g stroke="url(#stroke)" stroke-width="4" stroke-linecap="round" stroke-linejoin="round" filter="url(#glow)">{motif}</g>
<g fill="#087e9c"><circle cx="351" cy="89" r="2" opacity=".8"/><circle cx="107" cy="126" r="1.5" opacity=".65"/><circle cx="323" cy="224" r="1.5" opacity=".65"/></g>
</svg>
'''


def rasterize(svg, slug):
    import resvg_py
    from PIL import Image

    png = resvg_py.svg_to_bytes(svg_string=svg, width=640, height=400)
    image = Image.open(io.BytesIO(png)).convert('RGB')
    image.save(OUT / f'{slug}.png', format='PNG', optimize=True)
    image.save(OUT / f'{slug}.webp', format='WEBP', quality=84, method=6)


def main():
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument('--raster', action='store_true', help='also generate 640x400 PNG and WebP fallbacks (requires resvg-py and pillow)')
    args = parser.parse_args()
    OUT.mkdir(parents=True, exist_ok=True)
    for index, (slug, motif) in enumerate(MOTIFS.items()):
        svg = frame(motif, index)
        (OUT / f'{slug}.svg').write_text(svg, encoding='utf-8')
        if args.raster:
            rasterize(svg, slug)
    print(f'Generated {len(MOTIFS)} illustrations in {OUT}' + (' (SVG, PNG and WebP)' if args.raster else ' (SVG)'))


if __name__ == '__main__':
    main()
