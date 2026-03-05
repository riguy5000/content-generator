#!/usr/bin/env python3
"""Patch preview page to support live text overrides and send default text back to parent."""

f = "/var/www/new-bravojewellers/frontend/src/app/preview/page.tsx"
content = open(f, "r").read()
original = content

# 1. Add textOverrides state alongside imageOverrides
content = content.replace(
    "  const [imageOverrides, setImageOverrides] = React.useState<Record<string, Record<string, string>>>({});",
    "  const [imageOverrides, setImageOverrides] = React.useState<Record<string, Record<string, string>>>({});\n  const [textOverrides, setTextOverrides] = React.useState<Record<string, Record<string, string>>>({});"
)

# 2. Add text-overrides message handler
content = content.replace(
    """      if (e.data.type === 'image-overrides') {
        setImageOverrides(e.data.data || {});
      } else if (e.data.type === 'highlight-slot') {""",
    """      if (e.data.type === 'image-overrides') {
        setImageOverrides(e.data.data || {});
      } else if (e.data.type === 'text-overrides') {
        setTextOverrides(e.data.data || {});
      } else if (e.data.type === 'highlight-slot') {"""
)

# 3. Add useEffect to send default slot text to parent after render
# Insert after the highlight useEffect (find the closing of the highlight effect)
content = content.replace(
    """  const blocksParam = searchParams.get('blocks') || '';""",
    """  // Send default text from all data-slot elements to parent window
  React.useEffect(() => {
    const timer = setTimeout(() => {
      const defaults: Record<string, Record<string, string>> = {};
      document.querySelectorAll('[data-block-id]').forEach(blockEl => {
        const blockId = (blockEl as HTMLElement).dataset.blockId!;
        blockEl.querySelectorAll('[data-slot]').forEach(slotEl => {
          const slot = (slotEl as HTMLElement).dataset.slot!;
          const text = (slotEl.textContent || '').trim();
          if (text) {
            if (!defaults[blockId]) defaults[blockId] = {};
            defaults[blockId][slot] = text;
          }
        });
      });
      if (window.parent && window.parent !== window) {
        window.parent.postMessage({ type: 'slot-defaults', data: defaults }, '*');
      }
    }, 1500); // Wait for all components to render
    return () => clearTimeout(timer);
  }, []);

  const blocksParam = searchParams.get('blocks') || '';"""
)

# 4. Update component rendering to spread textOverrides as props
content = content.replace(
    "              <Component imageOverrides={imageOverrides[id] || {}} />",
    "              <Component imageOverrides={imageOverrides[id] || {}} {...(textOverrides[id] || {})} />"
)

if content != original:
    open(f, "w").write(content)
    print("OK: preview/page.tsx - added text overrides support")
else:
    print("SKIP: preview/page.tsx - no changes")
