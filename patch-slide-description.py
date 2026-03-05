#!/usr/bin/env python3
"""Patch SlideDescription to forward data-* attributes to the DOM."""

f = "/var/www/new-bravojewellers/frontend/src/widgets/hero-slider/components/slide/SlideDescription.tsx"
content = open(f, "r").read()
original = content

content = content.replace(
    "export default function SlideDescription({ className, children }: SlideDescriptionProps) {\n  return <div className={clsx('text-xs xl:text-base 2xl:text-lg', className)}>{children}</div>;",
    "export default function SlideDescription({ className, children, ...rest }: SlideDescriptionProps) {\n  return <div className={clsx('text-xs xl:text-base 2xl:text-lg', className)} {...rest}>{children}</div>;"
)

if content != original:
    open(f, "w").write(content)
    print("OK: SlideDescription - now forwards data-* attributes")
else:
    print("SKIP: no changes")
