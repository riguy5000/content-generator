#!/bin/bash
# Update About page components to accept dynamic slot content props
# Run this on the production server from the frontend directory:
#   cd /var/www/new-bravojewellers/frontend
#   bash /var/www/wordpress/wp-content/plugins/content-generator/scripts/update-about-components.sh

set -e

FRONTEND="/var/www/new-bravojewellers/frontend"

echo "=== Updating About page components for dynamic content ==="

# ─── 1. HeroSlider dispatcher ─────────────────────────────────────────────────
echo "[1/8] Updating HeroSlider.tsx..."
cat > "$FRONTEND/src/widgets/hero-slider/components/HeroSlider.tsx" << 'COMPONENT_EOF'
import React from 'react';
import clsx from 'clsx';
import SlideAbout from './slide-about/SlideAbout';
import SlideRings from './slide-rings/SlideRings';
import SlideCustom from './slide-custom/HeroSlider';
import SlideDiamonds from './slide-diamonds/SlideDiamonds';
import SlideAboutUs from './slide-about-us/SlideAboutUs';
import SlideServices from './slide-services/SlideServices';
import SlideContacts from './slide-contacts/SlideContacts';

type HeroSliderProps = {
  page: string;
  className?: string;
  [key: string]: any;
};

const pageComponents: Record<string, React.ComponentType<any>> = {
  default: SlideAbout,
  rings: SlideRings,
  custom: SlideCustom,
  diamonds: SlideDiamonds,
  about: SlideAboutUs,
  services: SlideServices,
  contacts: SlideContacts,
};

export default function HeroSlider({ page, className, ...slotProps }: HeroSliderProps) {
  const SlideComponent = pageComponents[page as keyof typeof pageComponents];
  if (!SlideComponent) return null;
  return (
    <div className={clsx('relative z-0', className)}>
      <SlideComponent {...slotProps} />
    </div>
  );
}
COMPONENT_EOF

# ─── 2. SlideAboutUs ──────────────────────────────────────────────────────────
echo "[2/8] Updating SlideAboutUs.tsx..."
cat > "$FRONTEND/src/widgets/hero-slider/components/slide-about-us/SlideAboutUs.tsx" << 'COMPONENT_EOF'
'use client';

import React from 'react';
import Image from 'next/image';

import { SvgChevronRight, SvgChevronDown, SvgHome } from '@shared/svg';

import {
  SlideSection,
  MainContainer,
  LeftSide,
  ContentWrapper,
  Breadcrumb,
  BreadcrumbLink,
  TitleWrapper,
  Title,
  Description,
  TagsWrapper,
  Tag,
  TagIcon,
  TagText,
  RightSide,
  BannerWrapper,
  BannerImage,
  ScrollIndicator,
  ScrollLine,
  ScrollArrow,
  MobileContainer,
  MobileContent,
  MobileTitleWrapper,
  MobileTitle,
  MobileDescription,
  MobileTagsWrapper,
  MobileBannerWrapper,
  MobileBannerImage,
} from './SlideAboutUs.styled';

type SlideAboutUsProps = {
  heading?: string;
  subheading?: string;
  [key: string]: any;
};

export default function SlideAboutUs({ heading, subheading }: SlideAboutUsProps) {
  const defaultDescription = (
    <>
      A family-owned business, Bravo Jewellers was{' '}
      <span className='highlight'>started by two brothers</span> — Edward and Eugene
      Notovich, one a <span className='highlight'>jeweler</span> and the other a jewelry{' '}
      <span className='highlight'>designer</span>
    </>
  );

  return (
    <SlideSection>
      {/* Desktop/Tablet version (768px and above) */}
      <MainContainer>
        {/* LEFT SIDE */}
        <LeftSide>
          <ContentWrapper>
            <Breadcrumb>
              <BreadcrumbLink href='/'>
                <SvgHome className='h-4 w-auto' />
              </BreadcrumbLink>
              <SvgChevronRight className='h-3 w-auto' />
              <span>About us</span>
            </Breadcrumb>

            <TitleWrapper>
              <Title level={1}>
                <span>{heading || 'Bravo jewellers '}</span>
              </Title>

              <Description>
                {subheading ? (
                  <>
                    <div>{subheading}</div>
                    <div>{subheading}</div>
                  </>
                ) : (
                  <>
                    <div>{defaultDescription}</div>
                    <div>{defaultDescription}</div>
                  </>
                )}
              </Description>
            </TitleWrapper>
          </ContentWrapper>

          <TagsWrapper>
            <Tag>
              <TagIcon>
                <Image
                  src='/images/about-us/hero-slider/Flag.svg'
                  alt='Flag'
                  width={24}
                  height={24}
                />
              </TagIcon>
              <TagText>Made in USA</TagText>
            </Tag>

            <Tag>
              <TagIcon>
                <Image
                  src='/images/about-us/hero-slider/Crown.svg'
                  alt='Crown'
                  width={24}
                  height={24}
                />
              </TagIcon>
              <TagText>Best Quality</TagText>
            </Tag>
          </TagsWrapper>
        </LeftSide>

        {/* RIGHT SIDE */}
        <RightSide>
          <BannerWrapper>
            <BannerImage
              src='/images/about-us/hero-slider/Banner.png'
              alt='Banner'
              fill
              priority
              sizes='(min-width: 1440px) 632px, (min-width: 1024px) 550px, (min-width: 768px) 500px, 100vw'
            />
          </BannerWrapper>
        </RightSide>
      </MainContainer>

      {/* Scroll Indicator */}
      <ScrollIndicator>
        <ScrollLine>
          <Image
            src='/images/diamonds/hero-slider/scroll-line.svg'
            alt=''
            width={1074}
            height={1}
            style={{ width: '100%', height: 'auto' }}
          />
          <ScrollArrow>
            <Image
              src='/images/diamonds/hero-slider/scroll-arrow.svg'
              alt='Scroll down'
              width={22}
              height={12}
            />
          </ScrollArrow>
        </ScrollLine>
      </ScrollIndicator>

      {/* Mobile version (767px and below) */}
      <MobileContainer>
        <MobileContent>
          <MobileTitleWrapper>
            <MobileTitle level={1}>
              <span>{heading || <>Bravo<br />jewellers {' '}</>}</span>
            </MobileTitle>

            <MobileDescription>
              <div>{subheading || defaultDescription}</div>
            </MobileDescription>
          </MobileTitleWrapper>

          <MobileTagsWrapper>
            <Tag>
              <TagIcon>
                <Image
                  src='/images/about-us/hero-slider/Flag.svg'
                  alt='Flag'
                  width={24}
                  height={24}
                />
              </TagIcon>
              <TagText>Made in USA</TagText>
            </Tag>

            <Tag>
              <TagIcon>
                <Image
                  src='/images/about-us/hero-slider/Crown.svg'
                  alt='Crown'
                  width={24}
                  height={24}
                />
              </TagIcon>
              <TagText>Best Quality</TagText>
            </Tag>
          </MobileTagsWrapper>

          <MobileBannerWrapper>
            <MobileBannerImage
              src='/images/about-us/hero-slider/Banner.png'
              alt='Banner'
              fill
              priority
              sizes='(max-width: 767px) 100vw, 0px'
            />
          </MobileBannerWrapper>
        </MobileContent>
      </MobileContainer>
    </SlideSection>
  );
}
COMPONENT_EOF

# ─── 3. MissionStatement ──────────────────────────────────────────────────────
echo "[3/8] Updating MissionStatement.tsx..."
cat > "$FRONTEND/src/widgets/about-us/mission-statement/MissionStatement.tsx" << 'COMPONENT_EOF'
'use client';

import React from 'react';
import {
  BoxText,
  Container,
  Description,
  Section,
  Signature,
  Tag,
  Title,
} from './MissionStatement.styled';

type MissionStatementProps = {
  heading?: string;
  mission?: string;
  description?: string;
  [key: string]: any;
};

export const MissionStatement = ({ heading, mission, description }: MissionStatementProps) => {
  return (
    <Container>
      <Section>
        <Tag>mission statement</Tag>
        <BoxText>
          <Title>{heading || 'Our mission is crystal clear'}</Title>
          {mission ? (
            <Description>{mission}</Description>
          ) : (
            <Description>
              Our mission is crystal clear: crafting exquisite jewelry that captures and radiates
              timeless elegance and significance in every piece.
            </Description>
          )}
          {description ? (
            <Description>{description}</Description>
          ) : (
            <>
              <Description>
                We&apos;re not just jewelers; we are creators of cherished memories, dedicating our
                passion and expertise to providing a personalized and unforgettable jewelry experience.
              </Description>
              <Description>
                Your journey with us transcends mere adornment; it&apos;s about capturing moments,
                celebrating milestones,
              </Description>
            </>
          )}
        </BoxText>
        <Signature>And Leaving Indelible Impressions</Signature>
      </Section>
    </Container>
  );
};
COMPONENT_EOF

# ─── 4. PieceMind ─────────────────────────────────────────────────────────────
echo "[4/8] Updating PieceMind.tsx..."
cat > "$FRONTEND/src/widgets/about-us/piece-of-mind/PieceMind.tsx" << 'COMPONENT_EOF'
'use client';

import React from 'react';
import Image from 'next/image';

import {
  BannerWrapper,
  Container,
  Feature,
  FeatureIcon,
  FeatureText,
  DesktopContent,
  MobileContent,
  MobileGrid,
  FeaturesColumn,
  Section,
  TextLine,
  Title,
  TitleAccent,
  TitleMuted,
} from './PieceMind.styled';

type PieceMindProps = {
  heading?: string;
  description?: string;
  [key: string]: any;
};

export const PieceMind = ({ heading }: PieceMindProps) => {
  const desktopLeft = [
    {
      icon: '/images/about-us/piece-of-mind/Icon2.svg',
      lines: [
        { text: 'EXPERT', tone: 'base' as const },
        { text: 'CRAFTSMANSHIP', tone: 'accent' as const },
      ],
    },
    {
      icon: '/images/about-us/piece-of-mind/Icon1.svg',
      lines: [
        { text: 'ETHICAL', tone: 'accent' as const },
        { text: 'SOURCING', tone: 'base' as const },
      ],
    },
    {
      icon: '/images/about-us/piece-of-mind/Icon8.svg',
      lines: [
        { text: 'COMPLIMENTARY', tone: 'accent' as const },
        { text: 'AFTERCARE', tone: 'base' as const },
      ],
    },
    {
      icon: '/images/about-us/piece-of-mind/Icon7.svg',
      lines: [
        { text: 'CERTIFIED', tone: 'base' as const },
        { text: 'GEMS', tone: 'accent' as const },
      ],
    },
  ];

  const desktopRight = [
    {
      icon: '/images/about-us/piece-of-mind/Icon6.svg',
      lines: [
        { text: 'CRAFTED', tone: 'base' as const },
        { text: 'IN CARLSBAD', tone: 'accent' as const },
      ],
    },
    {
      icon: '/images/about-us/piece-of-mind/Icon5.svg',
      lines: [
        { text: 'LIFETIME', tone: 'accent' as const },
        { text: 'WARRANTY*', tone: 'base' as const },
      ],
    },
    {
      icon: '/images/about-us/piece-of-mind/Icon4.svg',
      lines: [
        { text: 'ACCREDITED', tone: 'accent' as const },
        { text: 'GOLDSMITHS', tone: 'base' as const },
      ],
    },
    {
      icon: '/images/about-us/piece-of-mind/Icon3.svg',
      lines: [
        { text: 'PERSONALIZED', tone: 'accent' as const },
        { text: 'SERVICE', tone: 'base' as const },
      ],
    },
  ];

  // <=768 layout exactly like screenshot (two rows above ring, two rows below ring)
  const mobileGrid = [
    // row 1
    { ...desktopLeft[0], side: 'left' as const, mirror: false },
    { ...desktopLeft[2], side: 'right' as const, mirror: true },
    // row 2
    { ...desktopLeft[1], side: 'left' as const, mirror: false },
    { ...desktopLeft[3], side: 'right' as const, mirror: true },
    // row 4 (after banner)
    { ...desktopRight[0], side: 'left' as const, mirror: false },
    { ...desktopRight[2], side: 'right' as const, mirror: true },
    // row 5
    { ...desktopRight[1], side: 'left' as const, mirror: false },
    { ...desktopRight[3], side: 'right' as const, mirror: true },
  ];

  return (
    <Container>
      <Section>
        <Title>
          {heading || (
            <>FOR YOUR PIECE <TitleMuted>OF</TitleMuted> <TitleAccent>MIND</TitleAccent></>
          )}
        </Title>

        <DesktopContent>
          <FeaturesColumn $side='left'>
            {desktopLeft.map((item) => (
              <Feature key={item.icon} $side='left'>
                <FeatureIcon>
                  <Image src={item.icon} alt='' width={34} height={85} />
                </FeatureIcon>
                <FeatureText>
                  {item.lines.map((line) => (
                    <TextLine key={line.text} $tone={line.tone}>
                      {line.text}
                    </TextLine>
                  ))}
                </FeatureText>
              </Feature>
            ))}
          </FeaturesColumn>

          <BannerWrapper>
            <Image
              src='/images/about-us/piece-of-mind/Banner.png'
              alt='Ring'
              fill
              sizes='(max-width: 768px) 360px, (max-width: 1024px) 420px, 520px'
              style={{ objectFit: 'cover' }}
              priority
            />
          </BannerWrapper>

          <FeaturesColumn $side='right'>
            {desktopRight.map((item) => (
              <Feature key={item.icon} $side='right'>
                <FeatureIcon>
                  <Image src={item.icon} alt='' width={34} height={85} />
                </FeatureIcon>
                <FeatureText>
                  {item.lines.map((line) => (
                    <TextLine key={line.text} $tone={line.tone}>
                      {line.text}
                    </TextLine>
                  ))}
                </FeatureText>
              </Feature>
            ))}
          </FeaturesColumn>
        </DesktopContent>

        <MobileContent>
          <MobileGrid>
            {mobileGrid.slice(0, 4).map((item) => (
              <Feature key={`${item.icon}-top`} $side={item.side}>
                <FeatureIcon>
                  <Image src={item.icon} alt='' width={34} height={85} />
                </FeatureIcon>
                <FeatureText>
                  {item.lines.map((line) => (
                    <TextLine key={line.text} $tone={line.tone}>
                      {line.text}
                    </TextLine>
                  ))}
                </FeatureText>
              </Feature>
            ))}

            <BannerWrapper>
              <Image
                src='/images/about-us/piece-of-mind/Banner.png'
                alt='Ring'
                fill
                sizes='(max-width: 768px) 360px, 360px'
                style={{ objectFit: 'cover' }}
                priority
              />
            </BannerWrapper>

            {mobileGrid.slice(4).map((item) => (
              <Feature key={`${item.icon}-bottom`} $side={item.side}>
                <FeatureIcon>
                  <Image src={item.icon} alt='' width={34} height={85} />
                </FeatureIcon>
                <FeatureText>
                  {item.lines.map((line) => (
                    <TextLine key={line.text} $tone={line.tone}>
                      {line.text}
                    </TextLine>
                  ))}
                </FeatureText>
              </Feature>
            ))}
          </MobileGrid>
        </MobileContent>
      </Section>
    </Container>
  );
};
COMPONENT_EOF

# ─── 5. BeyondAdornment ──────────────────────────────────────────────────────
echo "[5/8] Updating BeyondAdornment.tsx..."
cat > "$FRONTEND/src/widgets/about-us/beyond-adornment/BeyondAdornment.tsx" << 'COMPONENT_EOF'
'use client';

import React from 'react';
import Image from 'next/image';
import {
  Container,
  Section,
  Title,
  TitleAccent,
  TitleMain,
  RatingsRow,
  RatingItem,
  RatingValue,
  Separator,
  ImageTopLeft,
  ImageTopRight,
  ImageBottomLeft,
  ImageBottomRight,
} from './BeyondAdornment.styled';

type BeyondAdornmentProps = {
  heading?: string;
  description?: string;
  [key: string]: any;
};

export const BeyondAdornment = ({ heading }: BeyondAdornmentProps) => {
  return (
    <Container>
      <Section>
        <ImageTopLeft>
          <Image
            src='/images/about-us/beyond-adornment/ImageTopLeft.png'
            alt='Beyond adornment'
            fill
            sizes='(max-width: 768px) 120px, 200px'
            style={{ objectFit: 'cover' }}
          />
        </ImageTopLeft>
        <ImageTopRight>
          <Image
            src='/images/about-us/beyond-adornment/ImageTopRight.png'
            alt='Beyond adornment'
            fill
            sizes='(max-width: 768px) 220px, 460px'
            style={{ objectFit: 'cover' }}
          />
        </ImageTopRight>
        <ImageBottomLeft>
          <Image
            src='/images/about-us/beyond-adornment/ImageBottomLeft.png'
            alt='Beyond adornment'
            fill
            sizes='(max-width: 768px) 230px, 460px'
            style={{ objectFit: 'cover' }}
          />
        </ImageBottomLeft>
        <ImageBottomRight>
          <Image
            src='/images/about-us/beyond-adornment/ImageBottomRight.png'
            alt='Beyond adornment'
            fill
            sizes='(max-width: 768px) 120px, 190px'
            style={{ objectFit: 'cover' }}
          />
        </ImageBottomRight>

        <RatingsRow>
          <RatingItem>
            <Image src='/images/about-us/beyond-adornment/star.svg' alt='' width={14} height={14} />
            <RatingValue>5.0</RatingValue>
            <Image
              src='/images/about-us/beyond-adornment/google.svg'
              alt='Google'
              width={24}
              height={24}
            />
          </RatingItem>
          <Separator />
          <RatingItem>
            <Image src='/images/about-us/beyond-adornment/star.svg' alt='' width={14} height={14} />
            <RatingValue>5.0</RatingValue>
            <Image
              src='/images/about-us/beyond-adornment/yelp.svg'
              alt='Yelp'
              width={50}
              height={20}
            />
          </RatingItem>
          <Separator />
          <RatingItem>
            <Image src='/images/about-us/beyond-adornment/star.svg' alt='' width={14} height={14} />
            <RatingValue>5.0</RatingValue>
            <Image
              src='/images/about-us/beyond-adornment/faceebook.svg'
              alt='Facebook'
              width={24}
              height={24}
            />
          </RatingItem>
        </RatingsRow>

        <Title>
          {heading ? (
            <TitleMain>{heading}</TitleMain>
          ) : (
            <>
              <TitleAccent>BEYOND ADORNMENT:</TitleAccent>
              <TitleMain>CRAFTING LEGACY</TitleMain>
            </>
          )}
        </Title>
      </Section>
    </Container>
  );
};
COMPONENT_EOF

# ─── 6. BeyondAdornmentGem ───────────────────────────────────────────────────
echo "[6/8] Updating BeyondAdornmentGem.tsx..."
cat > "$FRONTEND/src/widgets/about-us/beyond-adornment-gem/BeyondAdornmentGem.tsx" << 'COMPONENT_EOF'
'use client';

import React from 'react';
import {
  Container,
  Section,
  Title,
  TitleAccent,
  TitleMain,
  TitleSub,
  TitleSubMuted,
  CardsGrid,
  Card,
  CardLabel,
  CardValue,
} from './BeyondAdornment.styled';

type BeyondAdornmentGemProps = {
  heading?: string;
  description?: string;
  [key: string]: any;
};

const cards: Array<{
  label: string;
  value: string;
  variant: 'outline' | 'filled';
  valueAlign: 'left' | 'right';
}> = [
  { label: 'SATISFIED\nCLIENTS', value: '2000+', variant: 'outline', valueAlign: 'left' },
  { label: 'SATISFIED\nCLIENTS', value: '2000+', variant: 'outline', valueAlign: 'left' },
  { label: 'SATISFIED\nCLIENTS', value: '120+', variant: 'filled', valueAlign: 'right' },
  { label: 'REVIEWS FROM\nCLIENTS', value: '120+', variant: 'outline', valueAlign: 'right' },
];

export const BeyondAdornmentGem = ({ heading }: BeyondAdornmentGemProps) => {
  return (
    <Container>
      <Section>
        <Title>
          {heading ? (
            <TitleMain>{heading}</TitleMain>
          ) : (
            <>
              <TitleAccent>BEYOND ADORNMENT:</TitleAccent>
              <TitleMain>CRAFTING LEGACY,</TitleMain>
              <TitleSub>
                ONE GEM <TitleSubMuted>AT A</TitleSubMuted> TIME
                <sup>®</sup>
              </TitleSub>
            </>
          )}
        </Title>

        <CardsGrid>
          {cards.map((card, index) => (
            <Card key={`${card.label}-${index}`} $variant={card.variant}>
              <CardLabel>{card.label}</CardLabel>
              <CardValue $align={card.valueAlign}>{card.value}</CardValue>
            </Card>
          ))}
        </CardsGrid>
      </Section>
    </Container>
  );
};
COMPONENT_EOF

# ─── 7. OurTeam ──────────────────────────────────────────────────────────────
echo "[7/8] Updating OurTeam.tsx..."
cat > "$FRONTEND/src/widgets/about-us/our-team/OurTeam.tsx" << 'COMPONENT_EOF'
'use client';

import React from 'react';
import Image from 'next/image';

import {
  Card,
  CardsRow,
  CardsViewport,
  Container,
  GroupLabelBase,
  GroupLabelOverlay,
  GroupLabelWrapper,
  GroupRow,
  Groups,
  Header,
  Name,
  Photo,
  Section,
  Subtitle,
  Title,
  TitleAccent,
  TitleMuted,
} from './OurTeam.styled';

type OurTeamProps = {
  heading?: string;
  subheading?: string;
  [key: string]: any;
};

export const OurTeam = ({ heading, subheading }: OurTeamProps) => {
  const groups = [
    {
      label: 'Jewelers',
      people: [
        { name: 'JAXSON FRANCI', image: '/images/about-us/our-team/Img1.png' },
        { name: 'ADISON MANGO', image: '/images/about-us/our-team/Img2.png' },
        { name: 'GIANA KENTER', image: '/images/about-us/our-team/Img3.png' },
        { name: 'NOLAN PRESS', image: '/images/about-us/our-team/Img4.png' },
        { name: 'JAKOB GOUSE', image: '/images/about-us/our-team/Img5.png' },
      ],
    },
    {
      label: 'Gemologists',
      people: [
        { name: 'KADIN BAPTISTA', image: '/images/about-us/our-team/Img6.png' },
        { name: 'RAYNA CULHANE', image: '/images/about-us/our-team/Img7.png' },
        { name: 'HANNA CULHANE', image: '/images/about-us/our-team/Img8.png' },
        { name: 'JAKOB GOUSE', image: '/images/about-us/our-team/Img9.png' },
        { name: 'MAREN HERWITZ', image: '/images/about-us/our-team/Img1.png' },
      ],
    },
    {
      label: 'Designers',
      people: [
        { name: 'CHEYENNE FRANCI', image: '/images/about-us/our-team/Img2.png' },
        { name: 'CARTER KORSGAARD', image: '/images/about-us/our-team/Img3.png' },
        { name: 'MAREN HERWITZ', image: '/images/about-us/our-team/Img4.png' },
        { name: 'NOLAN PRESS', image: '/images/about-us/our-team/Img5.png' },
        { name: 'JAXSON FRANCI', image: '/images/about-us/our-team/Img6.png' },
      ],
    },
  ];

  return (
    <Section>
      <Container>
        <Header>
          <Title>
            {heading || (
              <>MEET <TitleMuted>OUR</TitleMuted> <TitleAccent>TEAM</TitleAccent></>
            )}
          </Title>
          <Subtitle>{subheading || '15 PEOPLE IN TEAM'}</Subtitle>
        </Header>

        <Groups>
          {groups.map((group) => (
            <GroupRow key={group.label}>
              <GroupLabelWrapper>
                <GroupLabelBase>{group.label}</GroupLabelBase>
                <GroupLabelOverlay>{group.label}</GroupLabelOverlay>
              </GroupLabelWrapper>
              <CardsViewport>
                <CardsRow>
                  {group.people.map((p, idx) => (
                    <Card key={`${group.label}-${idx}-${p.name}`}>
                      <Photo>
                        <Image
                          src={p.image}
                          alt={p.name}
                          fill
                          sizes='300px'
                          style={{ objectFit: 'cover' }}
                        />
                      </Photo>
                      <Name>{p.name}</Name>
                    </Card>
                  ))}
                </CardsRow>
              </CardsViewport>
            </GroupRow>
          ))}
        </Groups>
      </Container>
    </Section>
  );
};
COMPONENT_EOF

# ─── 8. VideoBlock ────────────────────────────────────────────────────────────
echo "[8/8] Updating VideoBlock.tsx..."
cat > "$FRONTEND/src/widgets/about-us/video-block/VideoBlock.tsx" << 'COMPONENT_EOF'
'use client';

import React from 'react';

import { Section, Video, VideoFrame } from './VideoBlock.styled';

type VideoBlockProps = {
  heading?: string;
  [key: string]: any;
};

export const VideoBlock = ({ heading }: VideoBlockProps) => {
  return (
    <Section>
      {heading && (
        <h2 style={{
          textAlign: 'center',
          fontSize: '2rem',
          fontWeight: 300,
          letterSpacing: '0.1em',
          textTransform: 'uppercase',
          marginBottom: '2rem',
          color: 'inherit',
        }}>
          {heading}
        </h2>
      )}
      <VideoFrame>
        <Video
          autoPlay
          muted
          loop
          playsInline
          preload='metadata'
          controls={false}
          disablePictureInPicture
          controlsList='nodownload noplaybackrate noremoteplayback'
          aria-label='Bravo Jewellers workshop video'>
          <source src='/images/about-us/video-block/Video.MP4' type='video/mp4' />
        </Video>
      </VideoFrame>
    </Section>
  );
};
COMPONENT_EOF

echo ""
echo "=== All 8 components updated ==="
echo ""
echo "Now rebuild Next.js:"
echo "  cd $FRONTEND"
echo "  NODE_OPTIONS=\"--max-old-space-size=1536\" pnpm build && \\"
echo "  cp -r .next/static .next/standalone/frontend/.next/static && \\"
echo "  cp -r public .next/standalone/frontend/public && \\"
echo "  pm2 restart bravo-nextjs"
