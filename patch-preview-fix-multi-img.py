#!/usr/bin/env python3
"""Fix preview DOM override to swap ALL img elements inside a data-slot container,
not just the first one. This handles Discover's responsive L/M/S images."""

f = "/var/www/new-bravojewellers/frontend/src/app/preview/page.tsx"
content = open(f, "r").read()
original = content

# Replace single img swap with multi-img swap
content = content.replace(
    """        // Standard slot: find the data-slot element and swap img src
        const slotEl = blockEl.querySelector(`[data-slot="${slot}"]`);
        if (!slotEl) return;

        // Find Next.js Image (renders as <img>) inside the slot element
        const img = slotEl.querySelector('img') || (slotEl.tagName === 'IMG' ? slotEl : null);
        if (img && img instanceof HTMLImageElement) {
          img.src = url;
          img.srcset = url;
        }""",
    """        // Standard slot: find the data-slot element and swap img src
        const slotEl = blockEl.querySelector(`[data-slot="${slot}"]`);
        if (!slotEl) return;

        // Swap ALL img elements inside the slot (handles responsive variants like L/M/S)
        const imgs = slotEl.tagName === 'IMG' ? [slotEl] : Array.from(slotEl.querySelectorAll('img'));
        imgs.forEach(img => {
          if (img instanceof HTMLImageElement) {
            img.src = url;
            img.srcset = url;
          }
        });""")

if content != original:
    open(f, "w").write(content)
    print("OK: preview/page.tsx - fixed multi-img swap for responsive slots")
else:
    print("SKIP: no changes needed")
