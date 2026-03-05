#!/usr/bin/env python3
"""Revert Discover component back to original responsive BannerImageL/M/S.
Keeps text override props and data-slot attributes on text elements.
Removes imageOverrides prop and structural 2-image grid split.
"""

results = []

# ─── 1. Revert styled components ───
f = "/var/www/new-bravojewellers/frontend/src/widgets/contacts-page/discover/Discover.styled.ts"
content = open(f, "r").read()
original = content

# Replace the grid ImageOuter with original (no grid)
content = content.replace(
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
`;""",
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
`;""")

if content != original:
    open(f, "w").write(content)
    results.append("OK: Discover.styled.ts - reverted to BannerImageL/M/S")
else:
    results.append("SKIP: Discover.styled.ts - no changes needed")

# ─── 2. Revert component ───
f = "/var/www/new-bravojewellers/frontend/src/widgets/contacts-page/discover/Discover.tsx"
content = open(f, "r").read()
original = content

# Fix imports
content = content.replace(
    """  ImageCell,
  ImageOuter,
  BannerImageA,
  BannerImageB,
  TextColumn,""",
    """  ImageCell,
  ImageOuter,
  BannerImageL,
  BannerImageM,
  BannerImageS,
  TextColumn,""")

# Remove imageOverrides from props type
content = content.replace(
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
}: DiscoverProps) => {""",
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
}: DiscoverProps) => {""")

# Replace the 2-image grid rendering with original responsive images
# We need to handle each section's banner rendering
content = content.replace(
    """              <ImageOuter>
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
              </ImageOuter>""",
    """              <ImageOuter data-slot={`banner_${section.id}`}>
                <BannerImageL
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
                />
              </ImageOuter>""")

if content != original:
    open(f, "w").write(content)
    results.append("OK: Discover.tsx - reverted to responsive BannerImageL/M/S")
else:
    results.append("SKIP: Discover.tsx - no changes needed")

print("\n".join(results))
