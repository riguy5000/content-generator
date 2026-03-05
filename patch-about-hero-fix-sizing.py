#!/usr/bin/env python3
"""Fix About hero banner sizing — use absolute positioning matching original composite proportions."""

f = "/var/www/new-bravojewellers/frontend/src/widgets/hero-slider/components/slide-about-us/SlideAboutUs.styled.ts"
content = open(f, "r").read()
original = content

# Replace the grid layout with absolute positioning that matches the original composite
content = content.replace(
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
`;""",
    """export const BannerGrid = styled.div`
  position: relative;
  z-index: 1;
  width: 100%;
  height: 100%;
`;

export const BannerCellA = styled.div`
  position: absolute;
  left: 1.5%;
  top: 0.5%;
  width: 34.5%;
  height: 34%;
  border-radius: 50%;
  overflow: hidden;
`;

export const BannerCellB = styled.div`
  position: absolute;
  left: 1%;
  top: 38.3%;
  width: 34.7%;
  height: 61.2%;
  border-radius: 999px;
  overflow: hidden;
`;

export const BannerCellC = styled.div`
  position: absolute;
  right: 0;
  top: 0;
  width: 59.2%;
  height: 99.4%;
  border-radius: 999px;
  overflow: hidden;
`;

export const BannerImg = styled(Image)`
  object-fit: cover;
`;"""
)

if content != original:
    open(f, "w").write(content)
    print("OK: Fixed banner sizing to match original proportions")
else:
    print("SKIP: no changes")
