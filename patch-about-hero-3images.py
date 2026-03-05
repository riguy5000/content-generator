#!/usr/bin/env python3
"""Patch SlideAboutUs to split single banner into 3 separately overridable images."""

results = []

# ─── 1. Update styled components ───
f = "/var/www/new-bravojewellers/frontend/src/widgets/hero-slider/components/slide-about-us/SlideAboutUs.styled.ts"
content = open(f, "r").read()
original = content

# Replace single BannerImage with 3-image grid layout
content = content.replace(
    """export const BannerImage = styled(Image)`
  object-fit: contain;
  width: 100%;
  height: 100%;
  position: relative;
  z-index: 1;
`;""",
    """export const BannerGrid = styled.div`
  position: relative;
  z-index: 1;
  width: 100%;
  height: 100%;
  display: grid;
  grid-template-columns: 38% 60%;
  grid-template-rows: 34% 2% 64%;
  gap: 0;

  @media (min-width: 768px) and (max-width: 1024px) {
    grid-template-columns: 36% 62%;
    grid-template-rows: 33% 2% 65%;
  }
`;

export const BannerCellA = styled.div`
  position: relative;
  grid-column: 1;
  grid-row: 1;
  border-radius: 50%;
  overflow: hidden;
`;

export const BannerCellB = styled.div`
  position: relative;
  grid-column: 1;
  grid-row: 3;
  border-radius: 999px;
  overflow: hidden;
`;

export const BannerCellC = styled.div`
  position: relative;
  grid-column: 2;
  grid-row: 1 / 4;
  border-radius: 999px;
  overflow: hidden;
`;

export const BannerImg = styled(Image)`
  object-fit: cover;
  width: 100%;
  height: 100%;
`;"""
)

if content != original:
    open(f, "w").write(content)
    results.append("OK: SlideAboutUs.styled.ts - replaced BannerImage with 3-image grid")
else:
    results.append("SKIP: SlideAboutUs.styled.ts - no changes")

# ─── 2. Update component ───
f = "/var/www/new-bravojewellers/frontend/src/widgets/hero-slider/components/slide-about-us/SlideAboutUs.tsx"
content = open(f, "r").read()
original = content

# Update imports
content = content.replace(
    """  BannerWrapper,
  BannerImage,""",
    """  BannerWrapper,
  BannerGrid,
  BannerCellA,
  BannerCellB,
  BannerCellC,
  BannerImg,"""
)

# Replace desktop banner rendering
content = content.replace(
    """          <BannerWrapper>
            <BannerImage
              data-slot="banner_image"
              src={imageOverrides?.banner_image || '/images/about-us/hero-slider/Banner.png'}
              alt='Banner'
              fill
              priority
              sizes='(min-width: 1440px) 632px, (min-width: 1024px) 550px, (min-width: 768px) 500px, 100vw'
            />
          </BannerWrapper>""",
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
          </BannerWrapper>"""
)

# Replace mobile banner rendering
content = content.replace(
    """          <MobileBannerWrapper>
            <MobileBannerImage
              data-slot="banner_image"
              src={imageOverrides?.banner_image || '/images/about-us/hero-slider/Banner.png'}
              alt='Banner'
              fill
              priority
              sizes='(max-width: 767px) 100vw, 0px'
            />
          </MobileBannerWrapper>""",
    """          <MobileBannerWrapper>
            <MobileBannerImage
              src={imageOverrides?.banner_image_c || '/images/about-us/hero-slider/Banner_c.png'}
              alt='Banner'
              fill
              priority
              sizes='(max-width: 767px) 100vw, 0px'
            />
          </MobileBannerWrapper>"""
)

if content != original:
    open(f, "w").write(content)
    results.append("OK: SlideAboutUs.tsx - split banner into 3 images")
else:
    results.append("SKIP: SlideAboutUs.tsx - no changes")

print("\n".join(results))
