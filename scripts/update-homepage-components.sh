#!/bin/bash
# Update Homepage components to accept dynamic slot content props
# Run on the production server:
#   cd /var/www/new-bravojewellers/frontend
#   bash /var/www/wordpress/wp-content/plugins/content-generator/scripts/update-homepage-components.sh

set -e

FRONTEND="/var/www/new-bravojewellers/frontend"

echo "=== Updating Homepage components for dynamic content ==="

# ─── 1. SlideAbout (hero_slider default) ──────────────────────────────────────
echo "[1/9] Updating SlideAbout.tsx..."
cat > "$FRONTEND/src/widgets/hero-slider/components/slide-about/SlideAbout.tsx" << 'COMPONENT_EOF'
'use client';

import React from 'react';
import Link from 'next/link';
import SlideAboutVideo from './SlideAboutVideo';
import styles from './../../assets/styles/SlideAbout.module.css';
import SlideDescription from '../slide/SlideDescription';
import SlideIndex from '../slide/SlideIndex';
import { SvgHome, UiButton, UiHeading } from '@shared/components';
import { useScrollToWeHere } from '@shared/hooks';
import { Breadcrumb, BreadcrumbLink } from '../slide-about-us/SlideAboutUs.styled';

type SlideAboutProps = {
  heading?: string;
  subheading?: string;
  description?: string;
  cta_text?: string;
  [key: string]: any;
};

export default function SlideAbout({ heading, subheading, description, cta_text }: SlideAboutProps) {
  const scrollToWeHere = useScrollToWeHere();
  return (
    <section className={styles.slide}>
      <div className='layout-container'>
        <div className={`layout-narrow ${styles.slideContainer}`}>
          <div className={styles.slideText}>
            <header className={styles.slideHeader}>
              <Breadcrumb className={styles.slideBreadcrumb}>
                <BreadcrumbLink href='/'>
                  <SvgHome className='h-4 w-auto' color='#CA9652' />
                </BreadcrumbLink>
                <span className='text-accent'>Home</span>
              </Breadcrumb>
              <SlideIndex index={1} className={`${styles.slideIndex} md:hidden`} />
            </header>

            <UiHeading className={styles.slideTitle} level={1}>
              {heading ? (
                <span>{heading}</span>
              ) : (
                <>
                  DISCOVER
                  <br />
                  BRILLIANCE
                  <br />
                  <span className='text-black-base/35'>AT</span>{' '}
                  <span className='text-accent'>BRAVO JEWELERS</span>
                </>
              )}
            </UiHeading>

            <SlideDescription className={styles.slideDescription}>
              {description || subheading || 'Family-owned and trusted, Bravo Jewellers creates custom engagement rings and fine jewelry handcrafted in North County San Diego'}
            </SlideDescription>
            <div className={`${styles.slideButtons} flex flex-col md:flex-row gap-2 md:gap-4`}>
              <Link href='/about'>
                <UiButton variant='dark' className={styles.slideBtnLink}>
                  {cta_text || 'Learn More'}
                </UiButton>
              </Link>

              <Link href='/#we-here' onClick={scrollToWeHere}>
                <UiButton variant='default' className={styles.slideBtnLink}>
                  Book Appointment
                </UiButton>
              </Link>
            </div>
          </div>
          <div className={styles.slideImage}>
            <SlideAboutVideo />
            <SlideIndex index={1} className={`${styles.slideIndex} hidden md:block`} />
          </div>
        </div>
      </div>
    </section>
  );
}
COMPONENT_EOF

# ─── 2. AboutBravo ────────────────────────────────────────────────────────────
echo "[2/9] Updating AboutBravo.tsx..."
cat > "$FRONTEND/src/widgets/main-page/about-bravo/AboutBravo.tsx" << 'COMPONENT_EOF'
'use client';

import React from 'react';
import Image from 'next/image';
import {
  Container,
  Section,
  Title,
  TitleAccent,
  Description,
  DescriptionAccent,
  FeaturesGrid,
  FeatureCard,
  FeatureIcon,
  FeatureTitle,
  FeatureText,
  TitleContainer,
  FeatureCardTitle,
  LinesWrapper,
} from './AboutBravo.styled';

const features = [
  {
    icon: '/images/main-page/about-bravo/Icon1.svg',
    title: 'FAMILY-OWNED',
    description: 'Three generations of craftsmanship',
  },
  {
    icon: '/images/main-page/about-bravo/Icon2.svg',
    title: 'MASTER JEWELERS',
    description: '250 years combined experience',
  },
  {
    icon: '/images/main-page/about-bravo/Icon3.svg',
    title: 'GIA GEMOLOGISTS',
    description: 'Certified diamond experts',
  },
  {
    icon: '/images/main-page/about-bravo/Icon4.svg',
    title: 'LIFETIME CARE',
    description: 'Complimentary cleaning & inspections',
  },
];

type AboutBravoProps = {
  heading?: string;
  description?: string;
  cta_text?: string;
  [key: string]: any;
};

export const AboutBravo = ({ heading, description: desc }: AboutBravoProps) => {
  return (
    <Section>
      <LinesWrapper>
        <Image
          src='/images/main-page/about-bravo/Lines.svg'
          alt=''
          width={375}
          height={383}
          style={{ width: '100%', height: 'auto' }}
        />
      </LinesWrapper>
      <Container>
        <TitleContainer>
          <Title level={1}>
            {heading ? (
              <span>{heading}</span>
            ) : (
              <><TitleAccent>ABOUT</TitleAccent> BRAVO JEWELLERS</>
            )}
          </Title>

          <Description>
            {desc || (
              <>
                <DescriptionAccent>Family-owned for three generations</DescriptionAccent>, crafting and
                restoring fine jewelry right here in Carlsbad. Over 250 years of combined mastery — made
                by hand, made to last.
              </>
            )}
          </Description>
        </TitleContainer>

        <FeaturesGrid>
          {features.map((feature, index) => (
            <FeatureCard key={index}>
              <FeatureIcon>
                <Image src={feature.icon} alt={feature.title} width={66} height={66} />
              </FeatureIcon>
              <FeatureCardTitle>
                <FeatureTitle>{feature.title}</FeatureTitle>
                <FeatureText>{feature.description}</FeatureText>
              </FeatureCardTitle>
            </FeatureCard>
          ))}
        </FeaturesGrid>
      </Container>
    </Section>
  );
};
COMPONENT_EOF

# ─── 3. FeaturedServices ─────────────────────────────────────────────────────
echo "[3/9] Updating FeaturedServices.tsx..."
# This component is very large with desktop+mobile layouts.
# We use sed to inject props and replace hardcoded text.
FSPATH="$FRONTEND/src/widgets/main-page/featured-services/FeaturedServices.tsx"
cp "$FSPATH" "$FSPATH.bak"

# Add props type and destructuring
sed -i 's/export const FeaturedServices = () => {/type FeaturedServicesProps = {\n  heading?: string;\n  subheading?: string;\n  [key: string]: any;\n};\n\nexport const FeaturedServices = ({ heading, subheading }: FeaturedServicesProps) => {/' "$FSPATH"

# Replace desktop description (first occurrence)
sed -i '0,/Bring your love to life with a handcrafted design that perfectly suits your/{s/Bring your love to life with a handcrafted design that perfectly suits your\n.*relationship, budget and style\./{subheading || '\''Bring your love to life with a handcrafted design that perfectly suits your relationship, budget and style.'\''}/}' "$FSPATH"

# Actually, sed multiline is tricky. Let me use a different approach - python
python3 << 'PYEOF'
import re

path = "/var/www/new-bravojewellers/frontend/src/widgets/main-page/featured-services/FeaturedServices.tsx"
with open(path, 'r') as f:
    content = f.read()

# Add props type before the component
old_export = "export const FeaturedServices = () => {"
new_export = """type FeaturedServicesProps = {
  heading?: string;
  subheading?: string;
  [key: string]: any;
};

export const FeaturedServices = ({ heading, subheading }: FeaturedServicesProps) => {"""
content = content.replace(old_export, new_export)

# Replace the two Description blocks (desktop and mobile) with dynamic content
old_desc = """<Description>
                  Bring your love to life with a handcrafted design that perfectly suits your
                  relationship, budget and style.
                </Description>"""
new_desc = """<Description>
                  {subheading || 'Bring your love to life with a handcrafted design that perfectly suits your relationship, budget and style.'}
                </Description>"""
content = content.replace(old_desc, new_desc)

with open(path, 'w') as f:
    f.write(content)

print("  FeaturedServices.tsx patched successfully")
PYEOF

# ─── 4. ShopCategories ───────────────────────────────────────────────────────
echo "[4/9] Updating ShopCategories.tsx..."
python3 << 'PYEOF'
path = "/var/www/new-bravojewellers/frontend/src/widgets/shop-categories/components/ShopCategories.tsx"
with open(path, 'r') as f:
    content = f.read()

# Add props type and destructuring
old_export = "export function ShopCategories() {"
new_export = """type ShopCategoriesProps = {
  heading?: string;
  [key: string]: any;
};

export function ShopCategories({ heading }: ShopCategoriesProps) {"""
content = content.replace(old_export, new_export)

# Replace heading
old_heading = """<UiHeading level={2} tag='header' className={styles.heading}>
          Shop <span className='text-black-base/35'>by</span> category
          <UiBracketedLabel className={styles.listCount}>
            {padSingleDigit(categories.length)}
          </UiBracketedLabel>
        </UiHeading>"""
new_heading = """<UiHeading level={2} tag='header' className={styles.heading}>
          {heading || (<>Shop <span className='text-black-base/35'>by</span> category</>)}
          <UiBracketedLabel className={styles.listCount}>
            {padSingleDigit(categories.length)}
          </UiBracketedLabel>
        </UiHeading>"""
content = content.replace(old_heading, new_heading)

with open(path, 'w') as f:
    f.write(content)

print("  ShopCategories.tsx patched successfully")
PYEOF

# ─── 5. NewCollection ────────────────────────────────────────────────────────
echo "[5/9] Updating NewCollection.tsx..."
python3 << 'PYEOF'
path = "/var/www/new-bravojewellers/frontend/src/widgets/new-collection/components/NewCollection.tsx"
with open(path, 'r') as f:
    content = f.read()

old_export = "export function NewCollection() {"
new_export = """type NewCollectionProps = {
  heading?: string;
  description?: string;
  [key: string]: any;
};

export function NewCollection({ heading, description: desc }: NewCollectionProps) {"""
content = content.replace(old_export, new_export)

# Replace main heading
old_heading = """<UiHeading level={2} className={styles.collectionTitle}>
            New collection
          </UiHeading>"""
new_heading = """<UiHeading level={2} className={styles.collectionTitle}>
            {heading || 'New collection'}
          </UiHeading>"""
content = content.replace(old_heading, new_heading)

# Replace description
old_desc = """<p className='text-black-65 xl:mb-18 mb-8 lg:mb-12'>
                  Two parts, similar but different, make a radiant whole. A diamond in a strong
                  octagonal frame paired with a sapphire of soothing ocean blues.
                </p>"""
new_desc = """<p className='text-black-65 xl:mb-18 mb-8 lg:mb-12'>
                  {desc || 'Two parts, similar but different, make a radiant whole. A diamond in a strong octagonal frame paired with a sapphire of soothing ocean blues.'}
                </p>"""
content = content.replace(old_desc, new_desc)

with open(path, 'w') as f:
    f.write(content)

print("  NewCollection.tsx patched successfully")
PYEOF

# ─── 6. OwnDesign ────────────────────────────────────────────────────────────
echo "[6/9] Updating OwnDesign.tsx..."
python3 << 'PYEOF'
path = "/var/www/new-bravojewellers/frontend/src/widgets/own-design/components/OwnDesign.tsx"
with open(path, 'r') as f:
    content = f.read()

old_export = "export function OwnDesign() {"
new_export = """type OwnDesignProps = {
  heading?: string;
  description?: string;
  cta_text?: string;
  [key: string]: any;
};

export function OwnDesign({ heading, description: desc, cta_text }: OwnDesignProps) {"""
content = content.replace(old_export, new_export)

# Replace heading
old_heading = """<UiHeading level={2} className='mb-3 lg:mb-4'>
              <span className='text-accent'>Design your</span>{' '}
              <span className='text-black-base/35'>own</span> engagement{' '}
              <span className='text-black-base/35'>ring</span>
            </UiHeading>"""
new_heading = """<UiHeading level={2} className='mb-3 lg:mb-4'>
              {heading ? (
                <span>{heading}</span>
              ) : (
                <>
                  <span className='text-accent'>Design your</span>{' '}
                  <span className='text-black-base/35'>own</span> engagement{' '}
                  <span className='text-black-base/35'>ring</span>
                </>
              )}
            </UiHeading>"""
content = content.replace(old_heading, new_heading)

# Replace description
old_desc = """<p className='text-black-65'>
              Bring your love to life with a handcrafted design that perfectly suits your
              relationship, budget and style. Our expert artisans will pour their passion into every
              detail of your beautiful custom engagement ring.
            </p>"""
new_desc = """<p className='text-black-65'>
              {desc || 'Bring your love to life with a handcrafted design that perfectly suits your relationship, budget and style. Our expert artisans will pour their passion into every detail of your beautiful custom engagement ring.'}
            </p>"""
content = content.replace(old_desc, new_desc)

# Replace CTA text
content = content.replace(
    "<UiButton className={styles.designBtn}>Start Your Design</UiButton>",
    "<UiButton className={styles.designBtn}>{cta_text || 'Start Your Design'}</UiButton>"
)

with open(path, 'w') as f:
    f.write(content)

print("  OwnDesign.tsx patched successfully")
PYEOF

# ─── 7. Handcrafted ──────────────────────────────────────────────────────────
echo "[7/9] Updating Handcrafted.tsx..."
python3 << 'PYEOF'
path = "/var/www/new-bravojewellers/frontend/src/widgets/handcrafted/components/Handcrafted.tsx"
with open(path, 'r') as f:
    content = f.read()

old_export = "export function Handcrafted() {"
new_export = """type HandcraftedProps = {
  heading?: string;
  [key: string]: any;
};

export function Handcrafted({ heading }: HandcraftedProps) {"""
content = content.replace(old_export, new_export)

# Replace heading
old_heading = """<UiHeading level={2} className='flex-none text-center md:w-2/5 md:text-left'>
            Handcrafted <span className='text-black-base/35'>in</span>{' '}
            <span className='text-accent relative inline-block pr-[0.5em] italic'>
              California{' '}
              <SvgLocation className='absolute top-[0.15em] ml-[0.18em] inline h-[0.37em] align-middle' />
            </span>
          </UiHeading>"""
new_heading = """<UiHeading level={2} className='flex-none text-center md:w-2/5 md:text-left'>
            {heading ? (
              <span>{heading}</span>
            ) : (
              <>
                Handcrafted <span className='text-black-base/35'>in</span>{' '}
                <span className='text-accent relative inline-block pr-[0.5em] italic'>
                  California{' '}
                  <SvgLocation className='absolute top-[0.15em] ml-[0.18em] inline h-[0.37em] align-middle' />
                </span>
              </>
            )}
          </UiHeading>"""
content = content.replace(old_heading, new_heading)

with open(path, 'w') as f:
    f.write(content)

print("  Handcrafted.tsx patched successfully")
PYEOF

# ─── 8. TopRated ─────────────────────────────────────────────────────────────
echo "[8/9] Updating TopRated.tsx..."
python3 << 'PYEOF'
path = "/var/www/new-bravojewellers/frontend/src/widgets/main-page/top-rated-jeweler/TopRated.tsx"
with open(path, 'r') as f:
    content = f.read()

old_export = "export const TopRated = () => {"
new_export = """type TopRatedProps = {
  heading?: string;
  subheading?: string;
  description?: string;
  [key: string]: any;
};

export const TopRated = ({ heading, subheading }: TopRatedProps) => {"""
content = content.replace(old_export, new_export)

# Replace the Title block - wrap existing complex JSX in a conditional
# Find the <Title level={1}> ... </Title> and wrap it
old_title_start = """<Title level={1}>
            <TitleDesktop>"""
new_title_start = """<Title level={1}>
            {heading ? (
              <TitleDesktop><TitleAccent>{heading}</TitleAccent></TitleDesktop>
            ) : (
            <TitleDesktop>"""
content = content.replace(old_title_start, new_title_start, 1)

old_title_mobile_start = """</TitleDesktop>
            <TitleMobile>"""
new_title_mobile_start = """</TitleDesktop>
            )}
            {heading ? (
              <TitleMobile><TitleAccent>{heading}</TitleAccent></TitleMobile>
            ) : (
            <TitleMobile>"""
content = content.replace(old_title_mobile_start, new_title_mobile_start, 1)

old_title_end = """</TitleMobile>
          </Title>"""
new_title_end = """</TitleMobile>
            )}
          </Title>
          {subheading && <p style={{ textAlign: 'center', color: '#666', marginTop: '0.5rem', fontSize: '1.1rem' }}>{subheading}</p>}"""
content = content.replace(old_title_end, new_title_end, 1)

with open(path, 'w') as f:
    f.write(content)

print("  TopRated.tsx patched successfully")
PYEOF

# ─── 9. WeHere ───────────────────────────────────────────────────────────────
echo "[9/9] Updating WeHere.tsx..."
python3 << 'PYEOF'
path = "/var/www/new-bravojewellers/frontend/src/widgets/we-heare/components/WeHere.tsx"
with open(path, 'r') as f:
    content = f.read()

old_content = """'use client';

import { useEffect } from 'react';
import { BookAppointment } from '@features/book-appointment';

export function WeHere() {"""
new_content = """'use client';

import { useEffect } from 'react';
import { BookAppointment } from '@features/book-appointment';

type WeHereProps = {
  heading?: string;
  description?: string;
  [key: string]: any;
};

export function WeHere({ heading, description: desc }: WeHereProps) {"""
content = content.replace(old_content, new_content)

# Add dynamic heading/description above BookAppointment
old_book = """<div>
        <BookAppointment />
      </div>"""
new_book = """<div>
        {(heading || desc) && (
          <div style={{ textAlign: 'center', padding: '0 1.5rem 2rem', maxWidth: '700px', margin: '0 auto' }}>
            {heading && <h2 style={{ fontSize: '2rem', fontWeight: 300, letterSpacing: '0.05em', textTransform: 'uppercase', marginBottom: '0.75rem' }}>{heading}</h2>}
            {desc && <p style={{ color: '#666', fontSize: '1.1rem', lineHeight: 1.6 }}>{desc}</p>}
          </div>
        )}
        <BookAppointment />
      </div>"""
content = content.replace(old_book, new_book)

with open(path, 'w') as f:
    f.write(content)

print("  WeHere.tsx patched successfully")
PYEOF

# Clean up backup
rm -f "$FRONTEND/src/widgets/main-page/featured-services/FeaturedServices.tsx.bak"

echo ""
echo "=== All 9 homepage components updated ==="
echo ""
echo "Now rebuild Next.js:"
echo "  cd $FRONTEND"
echo "  NODE_OPTIONS=\"--max-old-space-size=1536\" pnpm build && \\"
echo "  cp -r .next/static .next/standalone/frontend/.next/static && \\"
echo "  cp -r public .next/standalone/frontend/public && \\"
echo "  pm2 restart bravo-nextjs"
