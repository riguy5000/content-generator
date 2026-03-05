#!/usr/bin/env python3
"""Patch Discover to split each banner into 2 separate overridable images."""

results = []

# ─── 1. Update Discover.styled.ts ───
f = "/var/www/new-bravojewellers/frontend/src/widgets/contacts-page/discover/Discover.styled.ts"
content = open(f, "r").read()
original = content

# Replace ImageOuter and the 3 BannerImage variants with a 2-image grid layout
content = content.replace(
    """export const ImageOuter = styled.div`
  position: relative;
  width: 100%;
  max-width: 720px;
  min-height: 714px;

  @media (max-width: 1440px) {
    max-width: 532px;
    min-height: 528px;
  }
  @media (max-width: 1024px) {
    max-width: 372px;
    min-height: 368px;
  }
  @media (max-width: 768px) {
    min-height: 442px;
    width: 100%;
    max-width: 100%;
  }
`;

export const BannerImageL = styled(Image)`
  object-fit: contain;
  position: absolute !important;
  inset: 0;
  z-index: 1;

  @media (max-width: 1439px) {
    display: none !important;
  }
`;

export const BannerImageM = styled(Image)`
  object-fit: contain;
  position: absolute !important;
  inset: 0;
  z-index: 1;

  @media (min-width: 1440px) {
    display: none !important;
  }
  @media (max-width: 1023px) {
    display: none !important;
  }
`;

export const BannerImageS = styled(Image)`
  object-fit: contain;
  position: absolute !important;
  inset: 0;
  z-index: 1;

  @media (min-width: 1024px) {
    display: none !important;
  }
`;""",
    """export const ImageOuter = styled.div`
  position: relative;
  width: 100%;
  max-width: 720px;
  min-height: 714px;
  display: grid;
  grid-template-columns: 1fr 1fr;
  grid-template-rows: 1fr 1fr;
  gap: 12px;

  @media (max-width: 1440px) {
    max-width: 532px;
    min-height: 528px;
    gap: 8px;
  }
  @media (max-width: 1024px) {
    max-width: 372px;
    min-height: 368px;
    gap: 6px;
  }
  @media (max-width: 768px) {
    min-height: 442px;
    width: 100%;
    max-width: 100%;
    gap: 6px;
  }
`;

export const BannerImageA = styled.div<{ $mirror?: boolean }>`
  position: relative;
  grid-column: ${({ $mirror }) => ($mirror ? '2' : '1')};
  grid-row: 1 / 3;
  align-self: start;
  height: 85%;
  z-index: 1;
  border-radius: 4px;
  overflow: hidden;
`;

export const BannerImageB = styled.div<{ $mirror?: boolean }>`
  position: relative;
  grid-column: ${({ $mirror }) => ($mirror ? '1' : '2')};
  grid-row: 1 / 3;
  align-self: end;
  height: 85%;
  z-index: 1;
  border-radius: 4px;
  overflow: hidden;
`;"""
)

if content != original:
    open(f, "w").write(content)
    results.append("OK: Discover.styled.ts - replaced single banner with 2-image grid")
else:
    results.append("SKIP: Discover.styled.ts - no changes")

# ─── 2. Update Discover.tsx ───
f = "/var/www/new-bravojewellers/frontend/src/widgets/contacts-page/discover/Discover.tsx"
content = open(f, "r").read()
original = content

# Update imports
content = content.replace(
    """  ImageCell,
  ImageOuter,
  BannerImageL,
  BannerImageM,
  BannerImageS,""",
    """  ImageCell,
  ImageOuter,
  BannerImageA,
  BannerImageB,"""
)

# Replace the ImageOuter rendering with 2 separate images
content = content.replace(
    """            <ImageCell>
              <ImageOuter data-slot={`banner_${section.id}`}>
                <BannerImageL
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
                />
              </ImageOuter>
            </ImageCell>""",
    """            <ImageCell>
              <ImageOuter>
                <BannerImageA $mirror={section.reverse} data-slot={`banner_${section.id}a`}>
                  <Image
                    src={imageOverrides?.[`banner_${section.id}a`] || `${basePath}/${section.banner}L_a.webp`}
                    alt=''
                    fill
                    style={{ objectFit: 'cover' }}
                    sizes='(min-width: 1024px) 360px, 180px'
                  />
                </BannerImageA>
                <BannerImageB $mirror={section.reverse} data-slot={`banner_${section.id}b`}>
                  <Image
                    src={imageOverrides?.[`banner_${section.id}b`] || `${basePath}/${section.banner}L_b.webp`}
                    alt=''
                    fill
                    style={{ objectFit: 'cover' }}
                    sizes='(min-width: 1024px) 360px, 180px'
                  />
                </BannerImageB>
              </ImageOuter>
            </ImageCell>"""
)

if content != original:
    open(f, "w").write(content)
    results.append("OK: Discover.tsx - split banner into 2 images")
else:
    results.append("SKIP: Discover.tsx - no changes")

print("\n".join(results))
