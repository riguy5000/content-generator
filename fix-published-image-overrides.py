#!/usr/bin/env python3
"""Re-add imageOverrides prop to About hero and Discover for published page support.
Uses the prop for whole-image swaps only (no structural DOM changes)."""

results = []

# ─── 1. About hero: accept imageOverrides, use for banner_image swap ───
f = "/var/www/new-bravojewellers/frontend/src/widgets/hero-slider/components/slide-about-us/SlideAboutUs.tsx"
content = open(f, "r").read()
original = content

# Add imageOverrides back to props type
content = content.replace(
    """type SlideAboutUsProps = {
  heading?: string;
  subheading?: string;
  [key: string]: any;
};""",
    """type SlideAboutUsProps = {
  heading?: string;
  subheading?: string;
  imageOverrides?: Record<string, string>;
  [key: string]: any;
};""")

# Add imageOverrides to destructuring
content = content.replace(
    "export default function SlideAboutUs({ heading, subheading }: SlideAboutUsProps) {",
    "export default function SlideAboutUs({ heading, subheading, imageOverrides }: SlideAboutUsProps) {")

# Use imageOverrides for desktop banner
content = content.replace(
    """              src='/images/about-us/hero-slider/Banner.png'
              alt='Banner'
              fill
              priority
              sizes='(min-width: 1440px) 632px, (min-width: 1024px) 550px, (min-width: 768px) 500px, 100vw'""",
    """              src={imageOverrides?.banner_image || '/images/about-us/hero-slider/Banner.png'}
              alt='Banner'
              fill
              priority
              sizes='(min-width: 1440px) 632px, (min-width: 1024px) 550px, (min-width: 768px) 500px, 100vw'""")

# Use imageOverrides for mobile banner
content = content.replace(
    """            <MobileBannerImage
              data-slot="banner_image"
              src='/images/about-us/hero-slider/Banner.png'
              alt='Banner'""",
    """            <MobileBannerImage
              data-slot="banner_image"
              src={imageOverrides?.banner_image || '/images/about-us/hero-slider/Banner.png'}
              alt='Banner'""")

if content != original:
    open(f, "w").write(content)
    results.append("OK: SlideAboutUs.tsx - re-added imageOverrides for published pages")
else:
    results.append("SKIP: SlideAboutUs.tsx - no changes needed")

# ─── 2. Discover: accept imageOverrides, use for whole banner swap per section ───
f = "/var/www/new-bravojewellers/frontend/src/widgets/contacts-page/discover/Discover.tsx"
content = open(f, "r").read()
original = content

# Add imageOverrides back to props type
content = content.replace(
    """type DiscoverProps = {
  heading?: string;
  description?: string;
  headline_1?: string; title_1?: string; body_1?: string;
  headline_2?: string; title_2?: string; body_2?: string;
  headline_3?: string; title_3?: string; body_3?: string;
  [key: string]: any;
};

export const Discover = ({
  headline_1, title_1, body_1,
  headline_2, title_2, body_2,
  headline_3, title_3, body_3,
}: DiscoverProps) => {""",
    """type DiscoverProps = {
  heading?: string;
  description?: string;
  headline_1?: string; title_1?: string; body_1?: string;
  headline_2?: string; title_2?: string; body_2?: string;
  headline_3?: string; title_3?: string; body_3?: string;
  imageOverrides?: Record<string, string>;
  [key: string]: any;
};

export const Discover = ({
  headline_1, title_1, body_1,
  headline_2, title_2, body_2,
  headline_3, title_3, body_3,
  imageOverrides,
}: DiscoverProps) => {""")

# Use imageOverrides for each responsive banner image
# Replace each BannerImageL/M/S src with override fallback
content = content.replace(
    """                <BannerImageL
                  src={`${basePath}/${section.banner}L.webp`}
                  alt=''
                  fill
                  sizes='(min-width: 1440px) 520px, 0px'
                />
                <BannerImageM
                  src={`${basePath}/${section.banner}M.webp`}
                  alt=''
                  fill
                  sizes='(min-width: 1024px) and (max-width: 1439px) 420px, 0px'
                />
                <BannerImageS
                  src={`${basePath}/${section.banner}S.webp`}
                  alt=''
                  fill
                  sizes='(max-width: 1023px) 100vw, 0px'
                />""",
    """                <BannerImageL
                  src={imageOverrides?.[`banner_${section.id}`] || `${basePath}/${section.banner}L.webp`}
                  alt=''
                  fill
                  sizes='(min-width: 1440px) 520px, 0px'
                />
                <BannerImageM
                  src={imageOverrides?.[`banner_${section.id}`] || `${basePath}/${section.banner}M.webp`}
                  alt=''
                  fill
                  sizes='(min-width: 1024px) and (max-width: 1439px) 420px, 0px'
                />
                <BannerImageS
                  src={imageOverrides?.[`banner_${section.id}`] || `${basePath}/${section.banner}S.webp`}
                  alt=''
                  fill
                  sizes='(max-width: 1023px) 100vw, 0px'
                />""")

if content != original:
    open(f, "w").write(content)
    results.append("OK: Discover.tsx - re-added imageOverrides for published pages")
else:
    results.append("SKIP: Discover.tsx - no changes needed")

print("\n".join(results))
