#!/usr/bin/env python3
"""Revert About hero banner back to single composite Banner.png.
Keeps text override props (heading, subheading) and data-slot attributes on text.
Removes imageOverrides prop and structural 3-image split.
"""

results = []

# ─── 1. Revert styled components ───
f = "/var/www/new-bravojewellers/frontend/src/widgets/hero-slider/components/slide-about-us/SlideAboutUs.styled.ts"
content = open(f, "r").read()
original = content

# Replace the 3-cell grid with original single BannerImage
content = content.replace(
    """export const BannerGrid = styled.div`
  position: relative;
  z-index: 1;
  width: 100%;
  height: 100%;
`;

export const BannerCellA = styled.div`
  position: absolute;
  left: 0;
  top: 0;
  width: 37.43%;
  height: 38.28%;
`;

export const BannerCellB = styled.div`
  position: absolute;
  left: 0;
  top: 38.28%;
  width: 37.43%;
  height: 61.72%;
`;

export const BannerCellC = styled.div`
  position: absolute;
  left: 40.60%;
  top: 0;
  width: 59.40%;
  height: 100%;
`;

export const BannerImg = styled(Image)`
  object-fit: contain;
`;""",
    """export const BannerImage = styled(Image)`
  object-fit: contain;
  width: 100%;
  height: 100%;
  position: relative;
  z-index: 1;
`;""")

if content != original:
    open(f, "w").write(content)
    results.append("OK: SlideAboutUs.styled.ts - reverted to single BannerImage")
else:
    results.append("SKIP: SlideAboutUs.styled.ts - no changes needed")

# ─── 2. Revert component ───
f = "/var/www/new-bravojewellers/frontend/src/widgets/hero-slider/components/slide-about-us/SlideAboutUs.tsx"
content = open(f, "r").read()
original = content

# Fix imports - replace grid imports with BannerImage
content = content.replace(
    """  BannerWrapper,
  BannerGrid,
  BannerCellA,
  BannerCellB,
  BannerCellC,
  BannerImg,""",
    """  BannerWrapper,
  BannerImage,""")

# Remove imageOverrides from props type
content = content.replace(
    """type SlideAboutUsProps = {
  heading?: string;
  subheading?: string;
  imageOverrides?: Record<string, string>;
  [key: string]: any;
};""",
    """type SlideAboutUsProps = {
  heading?: string;
  subheading?: string;
  [key: string]: any;
};""")

# Remove imageOverrides from destructuring
content = content.replace(
    "export default function SlideAboutUs({ heading, subheading, imageOverrides }: SlideAboutUsProps) {",
    "export default function SlideAboutUs({ heading, subheading }: SlideAboutUsProps) {")

# Replace desktop 3-image grid with single BannerImage
content = content.replace(
    """          <BannerWrapper>
            <BannerGrid>
              <BannerCellA data-slot="banner_image_a">
                <BannerImg
                  src={imageOverrides?.banner_image_a || '/images/about-us/hero-slider/Banner_a.png'}
                  alt=''
                  fill
                  sizes='(min-width: 1024px) 240px, 190px'
                />
              </BannerCellA>
              <BannerCellB data-slot="banner_image_b">
                <BannerImg
                  src={imageOverrides?.banner_image_b || '/images/about-us/hero-slider/Banner_b.png'}
                  alt=''
                  fill
                  sizes='(min-width: 1024px) 240px, 190px'
                />
              </BannerCellB>
              <BannerCellC data-slot="banner_image_c">
                <BannerImg
                  src={imageOverrides?.banner_image_c || '/images/about-us/hero-slider/Banner_c.png'}
                  alt=''
                  fill
                  priority
                  sizes='(min-width: 1024px) 400px, 320px'
                />
              </BannerCellC>
            </BannerGrid>
          </BannerWrapper>""",
    """          <BannerWrapper>
            <BannerImage
              data-slot="banner_image"
              src='/images/about-us/hero-slider/Banner.png'
              alt='Banner'
              fill
              priority
              sizes='(min-width: 1440px) 632px, (min-width: 1024px) 550px, (min-width: 768px) 500px, 100vw'
            />
          </BannerWrapper>""")

# Revert mobile banner to original Banner.png
content = content.replace(
    """            <MobileBannerImage
              src={imageOverrides?.banner_image_c || '/images/about-us/hero-slider/Banner_c.png'}
              alt='Banner'""",
    """            <MobileBannerImage
              data-slot="banner_image"
              src='/images/about-us/hero-slider/Banner.png'
              alt='Banner'""")

if content != original:
    open(f, "w").write(content)
    results.append("OK: SlideAboutUs.tsx - reverted to single Banner.png")
else:
    results.append("SKIP: SlideAboutUs.tsx - no changes needed")

print("\n".join(results))
