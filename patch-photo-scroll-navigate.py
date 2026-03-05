#!/usr/bin/env python3
"""Patch PhotoScroll to scroll to the target photo when slot is highlighted."""

f = "/var/www/new-bravojewellers/frontend/src/widgets/engagement-rings/photo-scroll/PhotoScroll.tsx"
content = open(f, "r").read()
original = content

# Add useEffect to listen for tb-navigate-slot and scroll Embla to the target slide
content = content.replace(
    """  const scrollNext = React.useCallback(() => {
    if (emblaApi) emblaApi.scrollNext();
  }, [emblaApi]);""",
    """  const scrollNext = React.useCallback(() => {
    if (emblaApi) emblaApi.scrollNext();
  }, [emblaApi]);

  // Listen for highlight navigation — scroll carousel to the target photo
  React.useEffect(() => {
    function onNavigateSlot(e: Event) {
      if (!emblaApi) return;
      const detail = (e as CustomEvent).detail;
      if (!detail?.slot) return;
      const match = detail.slot.match(/^scroll_photo_(\\d+)$/);
      if (match) {
        const targetIndex = parseInt(match[1], 10) - 1;
        emblaApi.scrollTo(targetIndex);
      }
    }
    window.addEventListener('tb-navigate-slot', onNavigateSlot);
    return () => window.removeEventListener('tb-navigate-slot', onNavigateSlot);
  }, [emblaApi]);"""
)

if content != original:
    open(f, "w").write(content)
    print("OK: PhotoScroll - added scroll-to on slot highlight")
else:
    print("SKIP: PhotoScroll - no changes")
