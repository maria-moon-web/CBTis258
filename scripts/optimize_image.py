#!/usr/bin/env python3
"""Optimize an input image and write outputs to img/ and docs/ folders.

Usage:
    python scripts/optimize_image.py --src img/cbtiso.jpg --out img/organigrama.jpg --copy docs/organigrama.jpg --width 1600 --quality 80
"""
import argparse
from pathlib import Path


def optimize(src, out_path, width=None, quality=80):
    try:
        from PIL import Image
    except Exception:
        raise RuntimeError('Pillow is required. Install with: pip install pillow')

    src = Path(src)
    out_path = Path(out_path)
    if not src.exists():
        raise FileNotFoundError(f"Source image not found: {src}")
    out_path.parent.mkdir(parents=True, exist_ok=True)

    with Image.open(src) as im:
        orig_w, orig_h = im.size
        if width and orig_w > width:
            new_h = int((width / orig_w) * orig_h)
            im = im.resize((width, new_h), Image.LANCZOS)
        # Convert to RGB for JPEG
        if im.mode in ('RGBA', 'P'):
            im = im.convert('RGB')
        im.save(out_path, format='JPEG', quality=quality, optimize=True)


def main():
    parser = argparse.ArgumentParser()
    parser.add_argument('--src', required=True)
    parser.add_argument('--out', required=True)
    parser.add_argument('--copy', required=False)
    parser.add_argument('--width', type=int, default=1600)
    parser.add_argument('--quality', type=int, default=80)
    args = parser.parse_args()

    optimize(args.src, args.out, width=args.width, quality=args.quality)
    if args.copy:
        from shutil import copy2
        Path(args.copy).parent.mkdir(parents=True, exist_ok=True)
        copy2(args.out, args.copy)

    print(f'Optimized {args.src} -> {args.out} (w={args.width}, q={args.quality})')
    if args.copy:
        print(f'Also copied to {args.copy}')


if __name__ == '__main__':
    main()
