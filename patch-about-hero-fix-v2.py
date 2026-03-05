#!/usr/bin/env python3
"""Fix About hero banner — preserve alpha masks, no border-radius, object-fit contain."""

f = "/var/www/new-bravojewellers/frontend/src/widgets/hero-slider/components/slide-about-us/SlideAboutUs.styled.ts"
content = open(f, "r").read()
original = content

content = content.replace(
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
`;""",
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
`;""")

if content != original:
    open(f, "w").write(content)
    print("OK: Fixed banner — alpha masks preserved, no border-radius")
else:
    print("SKIP: no changes")
