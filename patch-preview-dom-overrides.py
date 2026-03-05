#!/usr/bin/env python3
"""Update preview page to use DOM-based image overrides instead of component props.
This way no production components need imageOverrides prop changes.
"""

f = "/var/www/new-bravojewellers/frontend/src/app/preview/page.tsx"
content = open(f, "r").read()
original = content

# Replace the component rendering to NOT pass imageOverrides
content = content.replace(
    """              <Component imageOverrides={imageOverrides[id] || {}} {...(textOverrides[id] || {})} />""",
    """              <Component {...(textOverrides[id] || {})} />""")

# Add DOM-based image override effect after the highlight effect
# Find the slot-defaults useEffect and add the image override effect before it
OLD_SLOT_DEFAULTS = """  // Send default text from all data-slot elements to parent window
  React.useEffect(() => {"""

NEW_IMAGE_EFFECT_PLUS_SLOT_DEFAULTS = """  // Apply image overrides via DOM manipulation (no component prop changes needed)
  React.useEffect(() => {
    // Clean up previous overlays
    document.querySelectorAll('.tb-image-override').forEach(el => el.remove());

    // Composite image overlay definitions: slot -> position within parent [data-slot] container
    const compositeOverlays: Record<string, Record<string, { left: string; top: string; width: string; height: string; objectFit: string }>> = {
      // About hero banner: single Banner.png split into 3 oval regions
      banner_image_a: { banner_image: { left: '0', top: '0', width: '37.43%', height: '38.28%', objectFit: 'contain' } },
      banner_image_b: { banner_image: { left: '0', top: '38.28%', width: '37.43%', height: '61.72%', objectFit: 'contain' } },
      banner_image_c: { banner_image: { left: '40.60%', top: '0', width: '59.40%', height: '100%', objectFit: 'contain' } },
    };

    Object.entries(imageOverrides).forEach(([blockId, overrides]) => {
      const blockEl = document.querySelector(`[data-block-id="${blockId}"]`);
      if (!blockEl) return;

      Object.entries(overrides as Record<string, string>).forEach(([slot, url]) => {
        if (!url) return;

        // Check if this is a composite overlay slot
        const compositeConfig = compositeOverlays[slot];
        if (compositeConfig) {
          // Find the parent composite container and overlay the image
          for (const [parentSlot, pos] of Object.entries(compositeConfig)) {
            const parentEl = blockEl.querySelector(`[data-slot="${parentSlot}"]`) as HTMLElement;
            if (!parentEl) continue;
            // Ensure parent is positioned
            const parentWrapper = parentEl.closest('[style]') || parentEl.parentElement;
            if (parentWrapper && parentWrapper instanceof HTMLElement) {
              if (getComputedStyle(parentWrapper).position === 'static') {
                parentWrapper.style.position = 'relative';
              }
            }
            const overlay = document.createElement('div');
            overlay.className = 'tb-image-override';
            overlay.style.cssText = `position:absolute;left:${pos.left};top:${pos.top};width:${pos.width};height:${pos.height};z-index:5;pointer-events:none;`;
            const img = document.createElement('img');
            img.src = url;
            img.alt = '';
            img.style.cssText = `width:100%;height:100%;object-fit:${pos.objectFit};display:block;`;
            overlay.appendChild(img);
            // Append to the parent slot's container
            const container = parentEl.parentElement;
            if (container) container.appendChild(overlay);
          }
          return;
        }

        // Standard slot: find the data-slot element and swap img src
        const slotEl = blockEl.querySelector(`[data-slot="${slot}"]`);
        if (!slotEl) return;

        // Find Next.js Image (renders as <img>) inside the slot element
        const img = slotEl.querySelector('img') || (slotEl.tagName === 'IMG' ? slotEl : null);
        if (img && img instanceof HTMLImageElement) {
          img.src = url;
          img.srcset = url;
        }
      });
    });
  }, [imageOverrides]);

  // Send default text from all data-slot elements to parent window
  React.useEffect(() => {"""

content = content.replace(OLD_SLOT_DEFAULTS, NEW_IMAGE_EFFECT_PLUS_SLOT_DEFAULTS)

if content != original:
    open(f, "w").write(content)
    print("OK: preview/page.tsx - switched to DOM-based image overrides")
else:
    print("SKIP: preview/page.tsx - no changes needed")
