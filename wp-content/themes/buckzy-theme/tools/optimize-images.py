"""Generate optimized WebP copies of the theme's content images and a manifest.

Run from the theme folder: python tools/optimize-images.py .   (needs Python 3 + Pillow)
- Originals in assets/img/ are never modified.
- Copies go to assets/img/optimized/<same sub path>.webp, scaled to at most 2x
  the size shown at 1440px (measured in the browser), only when the copy is at
  least 15% smaller than the original.
- manifest.json maps each original (path relative to the theme) to
  {"src": optimized path or "", "w": width attr, "h": height attr}; w/h are the
  1440px display width and the image's own proportions.
"""
import json
import os
import sys

from PIL import Image

theme = sys.argv[1]
img_root = os.path.join(theme, 'assets', 'img')
out_root = os.path.join(img_root, 'optimized')

# path relative to assets/img : (display width, display height) at 1440px,
# from the browser audit (bounding box of the <img>).
DISPLAY = {
    # Card Issuing Solutions (uploaded 2026-12-01; icons are 2x, large graphics 2-3x)
    'card-issuing-solutions/card-dashboard-img.png': (705, 470),
    'card-issuing-solutions/secured-credit-card.png': (480, 352),
    'card-issuing-solutions/prepaid-card.png': (473, 369),
    'card-issuing-solutions/secured-transactions-rightimg.png': (672, 538),
    'card-issuing-solutions/physical-cards.png': (47, 32),
    'card-issuing-solutions/virtual-cards.png': (32, 32),
    'card-issuing-solutions/digital-payments.png': (34, 32),
    'card-issuing-solutions/grow-revenue.png': (37, 38),
    'card-issuing-solutions/enhancing.png': (32, 32),
    'card-issuing-solutions/API-first.png': (34, 24),
    'card-issuing-solutions/stablecoin-enabled.png': (32, 32),
    'card-issuing-solutions/PCI-icon.png': (20, 20),
    'card-issuing-solutions/dynamic-tokenization.png': (20, 20),
    'card-issuing-solutions/AI-fraud.png': (20, 20),
    # FX & Treasury Services (uploaded 2026-12-01; icons are 2x exports)
    'fx-treasury-services/FX-banner.png': (689, 450),
    'fx-treasury-services/instant-right-img.png': (655, 393),
    'fx-treasury-services/maximize-right-img.png': (722, 531),
    'fx-treasury-services/forward-contract.png': (552, 410),
    'fx-treasury-services/operations-1.png': (40, 40),
    'fx-treasury-services/operations-2.png': (40, 40),
    'fx-treasury-services/operations-3.png': (40, 40),
    'fx-treasury-services/instant-icon1.png': (23, 24),
    'fx-treasury-services/instant-icon2.png': (25, 24),
    'fx-treasury-services/instant-icon3.png': (24, 24),
    'fx-treasury-services/maximize-icon1.png': (24, 24),
    'fx-treasury-services/maximize-icon2.png': (24, 24),
    'fx-treasury-services/maximize-icon3.png': (24, 24),
    'fx-treasury-services/rates-icon1.png': (24, 24),
    'fx-treasury-services/rates-icon2.png': (22, 26),
    'fx-treasury-services/rates-icon3.png': (24, 24),
    # Stablecoins & Digital Assets (uploaded 2026-12-01; icons are 2x exports)
    'stablecoins-digital-assets/stable-banner.png': (509, 395),
    'stablecoins-digital-assets/traditional-img.png': (542, 381),
    'stablecoins-digital-assets/instant-icon.png': (35, 24),
    'stablecoins-digital-assets/wallet-icon.png': (33, 38),
    'stablecoins-digital-assets/global-liquidity.png': (38, 38),
    'stablecoins-digital-assets/Institutional-icon.png': (36, 36),
    # Global Accounts (uploaded 2026-12-01)
    'global-acc/global-img.png': (585, 418),
    'global-acc/fiat-img.png': (674, 537),
    'global-acc/usd.png': (20, 19),
    'global-acc/eur.png': (20, 19),
    'global-acc/sgd.png': (20, 19),
    'global-acc/gbp.png': (20, 19),
    'global-acc/thumb-up.png': (20, 20),
    'global-acc/thumb-down.png': (20, 20),
    'global-acc/optimized-icon.png': (24, 24),
    'global-acc/virtual-img.png': (41, 41),
    'global-acc/copy-icon.png': (13, 15),
    'global-acc/stablecoin-1.png': (42, 43),
    'global-acc/stablecoin-2.png': (41, 42),
    'global-acc/stablecoin-3.png': (59, 60),
    'global-acc/stablecoin-4.png': (41, 42),
    'global-acc/stablecoin-5.png': (52, 54),
    # Home
    'home/hero-hex-graphic.png': (463, 474),
    'icons/global-section-icon.png': (33, 33),
    'home/payments-world-map.png': (738, 442),
    'home/tile-global-clearing.png': (312, 312),
    'home/tile-embedded-banking.png': (294, 288),
    'home/tile-stablecoins.png': (308, 250),
    'home/tile-fx-treasury.png': (274, 242),
    'home/tile-card-issuing.png': (294, 261),
    'home/feature-api-integration.png': (571, 279),
    'home/feature-web-portal.png': (575, 282),
    'icons/icon-bank.png': (35, 35),
    'icons/digital-marketplace.png': (35, 36),
    'icons/gig-economy.png': (37, 40),
    'icons/corporates.png': (39, 34),
    'icons/Fintechs.png': (33, 35),
    'icons/icon-crypto.png': (25, 41),
    'icons/global-trade-icon.png': (39, 41),
    'icons/icon-remit.png': (37, 39),
    'icons/icon-studen.png': (33, 38),
    'home/blue-bg-map.png': (771, 508),
    # Footer award badges (widgets)
    'global/footer-image-1.png': (169, 67),
    'global/footer-image-2.png': (164, 65),
    'global/footer-image-3.png': (164, 65),
    'global/footer-image-4.png': (155, 62),
    # Products
    'product/payout-right.png': (140, 122),
    'product/payout-handicon.png': (41, 41),
    'product/payout-section-map.png': (870, 432),
    'product/embedded-Vector1.png': (26, 26),
    'product/embedded-icon-2.png': (26, 26),
    'product/embedded-icon-3.png': (26, 26),
    'product/embedded-icon-4.png': (26, 26),
    'product/embedded-section-rightimg.png': (797, 584),
    'product/frontier-icon1.png': (23, 23),
    'product/frontier-icon2.png': (27, 18),
    'product/frontier-icon3.png': (25, 25),
    'product/frontier-icon4.png': (26, 26),
    'product/FX-right-img.png': (584, 554),
    'product/unified-left-img.png': (584, 554),
    # Clearing and Settlement (team's Figma exports, 2026-12-01)
    'clearing-settlement/banner-img.png': (590, 408),
    'clearing-settlement/pay-in-network.png': (609, 483),
    'clearing-settlement/tokenized-img.png': (331, 294),
    'clearing-settlement/global-acc-img.png': (305, 292),
    'clearing-settlement/payment-routing-img-3.png': (217, 217),
    'clearing-settlement/payment-routing-img-2.png': (186, 178),
    'clearing-settlement/payment-routing-img-1.png': (150, 130),
    'clearing-settlement/network-signal-img.png': (198, 151),
    'clearing-settlement/real-time-icon.png': (32, 32),
    'clearing-settlement/payout-s-icon.png': (30, 30),
    # Industry Solutions
    'industries/infra-img.png': (501, 372),
    'industries/payin-payout.png': (638, 525),
    'industries/global-workforce.png': (601, 443),
    'industries/treasury.png': (598, 385),
    'industries/buckzy.png': (612, 525),
    'industries/bridge-img.png': (515, 515),
    'industries/borders-img.png': (653, 345),
    'industries/real-time-remit.png': (607, 453),
    'industries/student-land.png': (509, 415),
    'industries/whyBuckzy-map.png': (485, 287),
    # About Us (slot sizes from assets/css/about.css; icons/flags under 20 KB keep
    # their original file and only get width/height)
    'about-us/our-vision.png': (646, 516),
    'about-us/our-mission.png': (645, 515),
    'about-us/abdul-k-naushad.png': (306, 248),
    'about-us/marcelo.png': (306, 248),
    'about-us/carlos.png': (306, 248),
    'about-us/sha-kader.png': (306, 248),
    'about-us/cross-border-img.png': (37, 38),
    'about-us/banking-service.png': (38, 38),
    'about-us/API-first.png': (38, 26),
    'about-us/digital-asset.png': (38, 38),
    'about-us/canada-img.png': (25, 30),
    'about-us/united-states.png': (30, 30),
    'about-us/united-kindom.png': (30, 30),
    'about-us/brazil.png': (30, 30),
    'about-us/india.png': (30, 30),
    'about-us/united-arab.png': (30, 30),
}
# Industry icons: all shown in a 24 x 24 box.
for f in sorted(os.listdir(os.path.join(img_root, 'industries'))):
    if f.endswith('.png') and f'industries/{f}' not in DISPLAY:
        DISPLAY[f'industries/{f}'] = (24, 24)

# Large graphics that must never be downscaled (saved lossless, or quality 95):
# list their paths here when they are added to DISPLAY. Empty for now: the
# product detail page exports were removed on 2026-12-01 (the team exports and
# uploads them).
NATIVE = {
    'clearing-settlement/banner-img.png',
    'clearing-settlement/pay-in-network.png',
    'clearing-settlement/tokenized-img.png',
    'clearing-settlement/global-acc-img.png',
    'clearing-settlement/payment-routing-img-3.png',
    'clearing-settlement/payment-routing-img-2.png',
}

# Exports that are already exactly 2x their display size: high-quality lossy WebP
# (lossless would keep 60 % of the PNG size).
LOSSY_2X = {
    'card-issuing-solutions/prepaid-card.png',
    'card-issuing-solutions/secured-credit-card.png',
}

manifest = {}
report = []
for rel, (dw, dh) in sorted(DISPLAY.items()):
    src = os.path.join(img_root, rel)
    im = Image.open(src)
    nw, nh = im.size
    orig_bytes = os.path.getsize(src)
    entry = {'src': '', 'w': dw, 'h': max(1, round(dw * nh / nw))}

    # Scale so the copy is still >= 2x the display box in both directions.
    scale = 1.0 if rel in NATIVE else min(1.0, 2 * max(dw / nw, dh / nh))
    tw, th = max(1, round(nw * scale)), max(1, round(nh * scale))
    if orig_bytes > 20_000:
        out = os.path.join(out_root, os.path.splitext(rel)[0] + '.webp')
        os.makedirs(os.path.dirname(out), exist_ok=True)
        im2 = im.convert('RGBA') if im.mode in ('P', 'LA', 'RGBA') or 'transparency' in im.info else im.convert('RGB')
        if (tw, th) != (nw, nh):
            im2 = im2.resize((tw, th), Image.LANCZOS)
        if rel in NATIVE:
            im2.save(out, 'WEBP', lossless=True, method=6)
            if os.path.getsize(out) > 0.85 * orig_bytes:
                im2.save(out, 'WEBP', quality=95, method=6, alpha_quality=100)
        elif rel in LOSSY_2X:
            im2.save(out, 'WEBP', quality=92, method=6, alpha_quality=100)
        elif (tw, th) == (nw, nh):
            # Shown at about its own size (1x): lossless when that saves enough,
            # otherwise high-quality lossy, so small text and lines stay crisp.
            im2.save(out, 'WEBP', lossless=True, method=6)
            if os.path.getsize(out) > 0.85 * orig_bytes:
                im2.save(out, 'WEBP', quality=95, method=6, alpha_quality=100)
        else:
            im2.save(out, 'WEBP', quality=88, method=6, alpha_quality=95)
        new_bytes = os.path.getsize(out)
        if new_bytes <= 0.85 * orig_bytes:
            entry['src'] = 'assets/img/optimized/' + os.path.splitext(rel)[0].replace(os.sep, '/') + '.webp'
            report.append((rel, f'{nw}x{nh}', f'{tw}x{th}', orig_bytes, new_bytes))
        else:
            os.remove(out)
            report.append((rel, f'{nw}x{nh}', 'kept', orig_bytes, orig_bytes))
    manifest['assets/img/' + rel] = entry

with open(os.path.join(out_root, 'manifest.json'), 'w', encoding='utf-8') as fh:
    json.dump(manifest, fh, indent=1, sort_keys=True)

total_o = sum(r[3] for r in report)
total_n = sum(r[4] for r in report)
for r in report:
    print(f'{r[0]:45} {r[1]:>10} -> {r[2]:>10}  {r[3] / 1024:8.0f} KB -> {r[4] / 1024:7.0f} KB')
print(f'converted set: {total_o / 1e6:.1f} MB -> {total_n / 1e6:.1f} MB; manifest entries: {len(manifest)}')
