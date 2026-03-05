#!/usr/bin/env python3
"""Patch all components with CTA buttons to support cta_link prop for button href."""

import os

results = []

# ─── 1. SlideAbout (HeroSlider default page) ───
f = "/var/www/new-bravojewellers/frontend/src/widgets/hero-slider/components/slide-about/SlideAbout.tsx"
content = open(f, "r").read()
original = content

# Add cta_link to props type
content = content.replace(
    "  cta_text?: string;\n  [key: string]: any;\n};",
    "  cta_text?: string;\n  cta_link?: string;\n  [key: string]: any;\n};"
)

# Add cta_link to destructuring
content = content.replace(
    "export default function SlideAbout({ heading, subheading, description, cta_text }: SlideAboutProps) {",
    "export default function SlideAbout({ heading, subheading, description, cta_text, cta_link }: SlideAboutProps) {"
)

# Update Link href
content = content.replace(
    "              <Link href='/about'>\n                <UiButton data-slot=\"cta_text\" variant='dark' className={styles.slideBtnLink}>\n                  {cta_text || 'Learn More'}\n                </UiButton>\n              </Link>",
    "              <Link href={cta_link || '/about'} data-slot=\"cta_link\">\n                <UiButton data-slot=\"cta_text\" variant='dark' className={styles.slideBtnLink}>\n                  {cta_text || 'Learn More'}\n                </UiButton>\n              </Link>"
)

if content != original:
    open(f, "w").write(content)
    results.append("OK: SlideAbout - added cta_link")
else:
    results.append("SKIP: SlideAbout - no changes")

# ─── 2. AboutBravo ───
f = "/var/www/new-bravojewellers/frontend/src/widgets/main-page/about-bravo/AboutBravo.tsx"
content = open(f, "r").read()
original = content

# Add cta_link to props type
content = content.replace(
    "  cta_text?: string;",
    "  cta_text?: string;\n  cta_link?: string;"
)

# Add cta_link to destructuring
content = content.replace(
    "export const AboutBravo = ({ heading, description: desc, cta_text, imageOverrides }: AboutBravoProps) => {",
    "export const AboutBravo = ({ heading, description: desc, cta_text, cta_link, imageOverrides }: AboutBravoProps) => {"
)

# Replace the non-clickable text with a link
content = content.replace(
    "        <div data-slot=\"cta_text\" style={{ textAlign: 'center', marginTop: '2rem', display: cta_text ? 'block' : 'none' }}>\n          {cta_text && <span style={{ color: '#ca9652', fontSize: '1.1rem', letterSpacing: '0.05em', textTransform: 'uppercase' }}>{cta_text}</span>}",
    "        <div data-slot=\"cta_text\" style={{ textAlign: 'center', marginTop: '2rem', display: cta_text ? 'block' : 'none' }}>\n          {cta_text && (cta_link ? <a href={cta_link} data-slot=\"cta_link\" style={{ color: '#ca9652', fontSize: '1.1rem', letterSpacing: '0.05em', textTransform: 'uppercase', textDecoration: 'none' }}>{cta_text}</a> : <span style={{ color: '#ca9652', fontSize: '1.1rem', letterSpacing: '0.05em', textTransform: 'uppercase' }}>{cta_text}</span>)}"
)

if content != original:
    open(f, "w").write(content)
    results.append("OK: AboutBravo - added cta_link")
else:
    results.append("SKIP: AboutBravo - no changes")

# ─── 3. OwnDesign ───
f = "/var/www/new-bravojewellers/frontend/src/widgets/own-design/components/OwnDesign.tsx"
content = open(f, "r").read()
original = content

# Add cta_link to props type
content = content.replace(
    "  cta_text?: string;",
    "  cta_text?: string;\n  cta_link?: string;"
)

# Add cta_link to destructuring
content = content.replace(
    "export function OwnDesign({ heading, description: desc, cta_text, imageOverrides }: OwnDesignProps) {",
    "export function OwnDesign({ heading, description: desc, cta_text, cta_link, imageOverrides }: OwnDesignProps) {"
)

# Update Link href
content = content.replace(
    "            <Link href='/rings' className={styles.designLink}>\n              <UiButton className={styles.designBtn} data-slot=\"cta_text\">{cta_text || 'Start Your Design'}</UiButton>\n            </Link>",
    "            <Link href={cta_link || '/rings'} data-slot=\"cta_link\" className={styles.designLink}>\n              <UiButton className={styles.designBtn} data-slot=\"cta_text\">{cta_text || 'Start Your Design'}</UiButton>\n            </Link>"
)

if content != original:
    open(f, "w").write(content)
    results.append("OK: OwnDesign - added cta_link")
else:
    results.append("SKIP: OwnDesign - no changes")

# ─── 4. WhyCustom ───
f = "/var/www/new-bravojewellers/frontend/src/widgets/custom-page/why-custom/WhyCustom.tsx"
content = open(f, "r").read()
original = content

# Add cta_link to props type
content = content.replace(
    "  cta_text?: string;\n  imageOverrides?: Record<string, string>;",
    "  cta_text?: string;\n  cta_link?: string;\n  imageOverrides?: Record<string, string>;"
)

# Add cta_link to destructuring
content = content.replace(
    "  cta_text,\n  imageOverrides,\n}: WhyCustomProps) => {",
    "  cta_text,\n  cta_link,\n  imageOverrides,\n}: WhyCustomProps) => {"
)

# Check if Link is imported
if "import Link from 'next/link'" not in content:
    # Add Link import after the first import line
    content = content.replace(
        "import { UiButton } from '@shared/components';",
        "import { UiButton } from '@shared/components';\nimport Link from 'next/link';"
    )

# Wrap button in Link when cta_link is provided
content = content.replace(
    "          <ButtonWrapper>\n            <UiButton data-slot=\"cta_text\" variant='dark'>{cta_text || 'START YOUR CUSTOM DESIGN'}</UiButton>\n          </ButtonWrapper>",
    "          <ButtonWrapper>\n            {cta_link ? (\n              <Link href={cta_link} data-slot=\"cta_link\">\n                <UiButton data-slot=\"cta_text\" variant='dark'>{cta_text || 'START YOUR CUSTOM DESIGN'}</UiButton>\n              </Link>\n            ) : (\n              <UiButton data-slot=\"cta_text\" variant='dark'>{cta_text || 'START YOUR CUSTOM DESIGN'}</UiButton>\n            )}\n          </ButtonWrapper>"
)

if content != original:
    open(f, "w").write(content)
    results.append("OK: WhyCustom - added cta_link")
else:
    results.append("SKIP: WhyCustom - no changes")

# ─── 5. PerfectDiamond ───
f = "/var/www/new-bravojewellers/frontend/src/widgets/diamonds/perfect-diamond/PerfectDiamond.tsx"
content = open(f, "r").read()
original = content

# Add cta_link to props type
content = content.replace(
    "  cta_text?: string;",
    "  cta_text?: string;\n  cta_link?: string;"
)

# Add cta_link to destructuring
content = content.replace(
    "export const PerfectDiamond = ({ description: desc, cta_text }: PerfectDiamondProps) => {",
    "export const PerfectDiamond = ({ description: desc, cta_text, cta_link }: PerfectDiamondProps) => {"
)

# Replace the non-clickable text with a link
content = content.replace(
    """            <div data-slot="cta_text" style={{ marginTop: '1.5rem', display: cta_text ? 'block' : 'none' }}>
              {cta_text && <span style={{ color: '#ca9652', fontSize: '1rem', letterSpacing: '0.05em', textTransform: 'uppercase' }}>{cta_text}</span>}""",
    """            <div data-slot="cta_text" style={{ marginTop: '1.5rem', display: cta_text ? 'block' : 'none' }}>
              {cta_text && (cta_link ? <a href={cta_link} data-slot="cta_link" style={{ color: '#ca9652', fontSize: '1rem', letterSpacing: '0.05em', textTransform: 'uppercase', textDecoration: 'none' }}>{cta_text}</a> : <span style={{ color: '#ca9652', fontSize: '1rem', letterSpacing: '0.05em', textTransform: 'uppercase' }}>{cta_text}</span>)}"""
)

if content != original:
    open(f, "w").write(content)
    results.append("OK: PerfectDiamond - added cta_link")
else:
    results.append("SKIP: PerfectDiamond - no changes")

# ─── 6. EngagementRings (ShopEngagementRings) ───
f = "/var/www/new-bravojewellers/frontend/src/widgets/diamonds/shop-engagement-rings/EngagementRings.tsx"
content = open(f, "r").read()
original = content

# Add cta_link to props type
content = content.replace(
    "  cta_text?: string;",
    "  cta_text?: string;\n  cta_link?: string;"
)

# Add cta_link to destructuring
content = content.replace(
    "export const EngagementRings = ({ cta_text }: EngagementRingsProps) => {",
    "export const EngagementRings = ({ cta_text, cta_link }: EngagementRingsProps) => {"
)

# Replace the non-clickable text with a link
content = content.replace(
    "        <div data-slot=\"cta_text\" style={{ textAlign: 'center', marginTop: '2rem', display: cta_text ? 'block' : 'none' }}>\n          {cta_text && <span style={{ color: '#ca9652', fontSize: '1.1rem', letterSpacing: '0.05em', textTransform: 'uppercase' }}>{cta_text}</span>}",
    "        <div data-slot=\"cta_text\" style={{ textAlign: 'center', marginTop: '2rem', display: cta_text ? 'block' : 'none' }}>\n          {cta_text && (cta_link ? <a href={cta_link} data-slot=\"cta_link\" style={{ color: '#ca9652', fontSize: '1.1rem', letterSpacing: '0.05em', textTransform: 'uppercase', textDecoration: 'none' }}>{cta_text}</a> : <span style={{ color: '#ca9652', fontSize: '1.1rem', letterSpacing: '0.05em', textTransform: 'uppercase' }}>{cta_text}</span>)}"
)

if content != original:
    open(f, "w").write(content)
    results.append("OK: EngagementRings - added cta_link")
else:
    results.append("SKIP: EngagementRings - no changes")

# ─── 7. CustomDesign (engagement-rings) ───
f = "/var/www/new-bravojewellers/frontend/src/widgets/engagement-rings/custom-design/CustomDesign.tsx"
content = open(f, "r").read()
original = content

# Add cta_link to props type
content = content.replace(
    "  cta_text?: string;",
    "  cta_text?: string;\n  cta_link?: string;"
)

# Add cta_link to destructuring
content = content.replace(
    "export default function CustomDesign({ className, onClick, heading, description: desc, cta_text, imageOverrides }: Props) {",
    "export default function CustomDesign({ className, onClick, heading, description: desc, cta_text, cta_link, imageOverrides }: Props) {"
)

# Update Link href
content = content.replace(
    "            <Link href='/shop'>\n              <UiButton\n                data-slot=\"cta_text\"",
    "            <Link href={cta_link || '/shop'} data-slot=\"cta_link\">\n              <UiButton\n                data-slot=\"cta_text\""
)

if content != original:
    open(f, "w").write(content)
    results.append("OK: CustomDesign - added cta_link")
else:
    results.append("SKIP: CustomDesign - no changes")

# ─── 8. BookAppointment ───
f = "/var/www/new-bravojewellers/frontend/src/widgets/engagement-rings/book-appointment/BookAppointment.tsx"
content = open(f, "r").read()
original = content

# Add cta_text and cta_link to props type
content = content.replace(
    """type Props = {
  className?: string;
  onClick?: () => void;
  imageOverrides?: Record<string, string>;
};""",
    """type Props = {
  className?: string;
  onClick?: () => void;
  cta_text?: string;
  cta_link?: string;
  imageOverrides?: Record<string, string>;
  [key: string]: any;
};"""
)

# Add cta_text and cta_link to destructuring
content = content.replace(
    "export default function BookAppointment({ className, onClick, imageOverrides }: Props) {",
    "export default function BookAppointment({ className, onClick, cta_text, cta_link, imageOverrides }: Props) {"
)

# Update the button to use cta_text and wrap in Link when cta_link is provided
content = content.replace(
    """          <ButtonWrapper data-slot="cta_text">
            <UiButton
              variant='default'
              icon={<SvgDiamond className='h-4 w-auto' />}
              iconPosition='left'
              onClick={handleButtonClick}>
              BOOK AN APPOINTMENT
            </UiButton>
          </ButtonWrapper>""",
    """          <ButtonWrapper data-slot="cta_text">
            {cta_link ? (
              <a href={cta_link} data-slot="cta_link" style={{ textDecoration: 'none' }}>
                <UiButton
                  variant='default'
                  icon={<SvgDiamond className='h-4 w-auto' />}
                  iconPosition='left'>
                  {cta_text || 'BOOK AN APPOINTMENT'}
                </UiButton>
              </a>
            ) : (
              <UiButton
                variant='default'
                icon={<SvgDiamond className='h-4 w-auto' />}
                iconPosition='left'
                onClick={handleButtonClick}>
                {cta_text || 'BOOK AN APPOINTMENT'}
              </UiButton>
            )}
          </ButtonWrapper>"""
)

if content != original:
    open(f, "w").write(content)
    results.append("OK: BookAppointment - added cta_text + cta_link")
else:
    results.append("SKIP: BookAppointment - no changes")

print("\n".join(results))
