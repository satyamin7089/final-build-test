#!/usr/bin/env python3
"""Optimize the 24 industry photographs and the homepage workshop photo (Pillow)."""

import argparse
import struct
import sys
import zlib
from pathlib import Path

try:
    from PIL import Image, ImageOps
except ImportError:
    Image = ImageOps = None

ROOT = Path(__file__).resolve().parents[1]
INDUSTRIES = ROOT / 'build4u' / 'assets' / 'industries'
HOME_PHOTOS = ROOT / 'build4u' / 'assets' / 'photos'

# slug: (source URL, horizontal focal point, vertical focal point)
PHOTOS = {
    'manufacturing': ('https://www.pexels.com/photo/31251605/', .62, .48),
    'trading-distribution': ('https://www.pexels.com/photo/6169029/', .50, .50),
    'export-import': ('https://unsplash.com/photos/cargo-ship-loaded-with-containers-at-a-port-_FLuF7RYZ1E', .50, .50),
    'professional-services': ('https://www.pexels.com/photo/36765719/', .50, .50),
    'retail': ('https://unsplash.com/photos/a-boutique-clothing-store-interior-with-dresses-and-accessories-wNudbCFp78k', .50, .45),
    'e-commerce': ('https://www.pexels.com/photo/8938676/', .50, .50),
    'real-estate': ('https://images.unsplash.com/photo-1706808849777-96e0d7be3bb7', .50, .50),
    'education': ('https://images.unsplash.com/photo-1524178232363-1fb2b075b655', .50, .50),
    'healthcare': ('https://www.pexels.com/photo/6129195/', .50, .50),
    'local-businesses': ('https://www.pexels.com/photo/19139351/', .50, .48),
    'hospitality-hotels': ('https://www.pexels.com/photo/40624159/', .50, .50),
    'restaurants-cafes': ('https://www.pexels.com/photo/14379063/', .50, .50),
    'travel-tourism': ('https://www.pexels.com/photo/32613721/', .50, .50),
    'automotive': ('https://www.pexels.com/photo/8986029/', .50, .50),
    'logistics-transportation': ('https://www.pexels.com/photo/11087837/', .50, .50),
    'construction-architecture': ('https://www.pexels.com/photo/33041003/', .50, .35),
    'finance-insurance': ('https://www.pexels.com/photo/6694535/', .50, .50),
    'legal-services': ('https://www.pexels.com/photo/30483129/', .50, .50),
    'beauty-wellness': ('https://www.pexels.com/photo/9335971/', .52, .38),
    'fitness-gyms': ('https://www.pexels.com/photo/3916766/', .50, .50),
    'agriculture-agritech': ('https://www.pexels.com/photo/39946785/', .58, .76),
    'it-saas': ('https://www.pexels.com/photo/36496927/', .50, .50),
    'ngos-nonprofits': ('https://www.pexels.com/photo/6646869/', .50, .50),
    'media-entertainment': ('https://www.pexels.com/photo/29043653/', .50, .50),
}
WORKSHOP = ('https://unsplash.com/photos/team-brainstorming-with-colorful-sticky-notes-on-glass-euNzbqwIIUI', .50, .48)
EXTENSIONS = ('.jpg', '.jpeg', '.png', '.webp')


def source_for(directory, slug):
    for extension in EXTENSIONS:
        path = directory / (slug + extension)
        if path.is_file():
            return path
    raise FileNotFoundError(f'Missing source for {slug} in {directory}')


def optimized(source, size, focal):
    if Image is None:
        raise SystemExit('Install Pillow to process photographs: python -m pip install Pillow')
    with Image.open(source) as image:
        image = ImageOps.exif_transpose(image).convert('RGB')
        return ImageOps.fit(image, size, method=Image.Resampling.LANCZOS, centering=focal)


def save_photo(source, slug, size, focal, png=False):
    output = INDUSTRIES if png else HOME_PHOTOS
    output.mkdir(parents=True, exist_ok=True)
    image = optimized(source, size, focal)
    if png:
        image.save(output / f'{slug}.png', format='PNG', optimize=True)
    image.save(output / f'{slug}.webp', format='WEBP', quality=82 if png else 84, method=6)


def image_size(path):
    if Image is not None:
        with Image.open(path) as image:
            size = image.size
            image.verify()
            return size
    data = path.read_bytes()
    if path.suffix == '.png':
        if data[:8] != b'\x89PNG\r\n\x1a\n' or data[12:16] != b'IHDR':
            raise ValueError('invalid PNG header')
        width, height = struct.unpack('>II', data[16:24])
        offset = 8
        while offset + 12 <= len(data):
            size = struct.unpack('>I', data[offset:offset + 4])[0]
            chunk = data[offset + 4:offset + 8]
            payload = data[offset + 8:offset + 8 + size]
            crc = struct.unpack('>I', data[offset + 8 + size:offset + 12 + size])[0]
            if zlib.crc32(chunk + payload) & 0xffffffff != crc:
                raise ValueError('invalid PNG checksum')
            if chunk == b'IEND':
                return width, height
            offset += size + 12
        raise ValueError('missing PNG end chunk')
    if data[:4] != b'RIFF' or data[8:12] != b'WEBP':
        raise ValueError('invalid WebP header')
    if struct.unpack('<I', data[4:8])[0] + 8 != len(data):
        raise ValueError('invalid WebP size')
    chunk = data[12:16]
    if chunk == b'VP8 ' and data[23:26] == b'\x9d\x01\x2a':
        return struct.unpack('<H', data[26:28])[0] & 0x3fff, struct.unpack('<H', data[28:30])[0] & 0x3fff
    if chunk == b'VP8X':
        return int.from_bytes(data[24:27], 'little') + 1, int.from_bytes(data[27:30], 'little') + 1
    if chunk == b'VP8L' and data[20] == 0x2f:
        bits = int.from_bytes(data[21:25], 'little')
        return (bits & 0x3fff) + 1, ((bits >> 14) & 0x3fff) + 1
    raise ValueError('unsupported WebP header')


def check():
    failures = []
    seen = set()
    for slug in PHOTOS:
        for extension in ('.png', '.webp'):
            path = INDUSTRIES / (slug + extension)
            if not path.is_file():
                failures.append(f'missing {path.relative_to(ROOT)}')
                continue
            try:
                size = image_size(path)
                if size != (640, 400):
                    failures.append(f'{path.relative_to(ROOT)} has size {size}, expected (640, 400)')
            except (OSError, ValueError) as error:
                failures.append(f'{path.relative_to(ROOT)}: {error}')
        if (INDUSTRIES / f'{slug}.svg').is_file():
            failures.append(f'{slug} still has an obsolete SVG illustration')
        if (INDUSTRIES / f'{slug}.webp').is_file():
            digest = (INDUSTRIES / f'{slug}.webp').read_bytes()
            if digest in seen:
                failures.append(f'{slug} duplicates another WebP')
            seen.add(digest)
    path = HOME_PHOTOS / 'brand-workshop.webp'
    if not path.is_file():
        failures.append(f'missing {path.relative_to(ROOT)}')
    else:
        size = image_size(path)
        if size != (1100, 760):
            failures.append(f'{path.relative_to(ROOT)} has size {size}, expected (1100, 760)')
    if failures:
        print('\n'.join(failures), file=sys.stderr)
        return 1
    print(f'Checked {len(PHOTOS)} distinct industry photos (PNG/WebP) and the homepage workshop photo.')
    return 0


def main():
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument('--source-dir', type=Path, help='directory containing source images named <slug>.jpg/.jpeg/.png/.webp; originals are not required at runtime')
    parser.add_argument('--check', action='store_true', help='validate the bundled photographs without modifying them')
    parser.add_argument('--raster', action='store_true', help='alias for processing when --source-dir is supplied')
    args = parser.parse_args()
    if args.source_dir:
        if not args.source_dir.is_dir():
            parser.error(f'{args.source_dir} is not a directory')
        for slug, (_, x, y) in PHOTOS.items():
            save_photo(source_for(args.source_dir, slug), slug, (640, 400), (x, y), png=True)
        save_photo(source_for(args.source_dir, 'brand-workshop'), 'brand-workshop', (1100, 760), WORKSHOP[1:])
        print(f'Optimized {len(PHOTOS)} industry photos and the homepage workshop photo.')
    elif args.raster:
        parser.error('--raster requires --source-dir')
    return check() if args.check or not args.source_dir else 0


if __name__ == '__main__':
    raise SystemExit(main())
