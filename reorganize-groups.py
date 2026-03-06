#!/usr/bin/env python3
"""Reorganize block groups from page-based to functional categories."""

import re

f = "config/nextjs-block-definitions.php"
content = open(f, "r", encoding="utf-8").read()

# New group assignments: block_id -> new_group_key
NEW_GROUPS = {
    'hero': {
        'label': 'Hero',
        'blocks': ['hero_slider', 'about_hero_slider'],
    },
    'about_story': {
        'label': 'About & Story',
        'blocks': ['about_bravo', 'mission_statement', 'why_custom_founders', 'about_menu', 'bravo_difference'],
    },
    'products_shop': {
        'label': 'Products & Shop',
        'blocks': ['featured_services', 'new_collection', 'shop_categories', 'diamond_explore', 'shop_engagement_rings', 'currently_trending'],
    },
    'diamonds': {
        'label': 'Diamonds',
        'blocks': ['cs_of_diamonds', 'diamond_shapes', 'natural_vs_labgrown', 'perfect_diamond', 'diamonds_price', 'beyond_the_five'],
    },
    'custom_design': {
        'label': 'Custom Design',
        'blocks': ['why_custom', 'crafts_manship', 'process_section', 'master_piece', 'comparison_rings', 'describe_your_design', 'own_design', 'custom_design_cta', 'calculator'],
    },
    'ring_selection': {
        'label': 'Ring Selection',
        'blocks': ['choose_ring_styles', 'choose_your_diamond', 'choose_diamond_color', 'metals_selector'],
    },
    'assurance': {
        'label': 'Assurance',
        'blocks': ['piece_mind', 'assurance_block', 'rings_why_choose', 'simple_buying'],
    },
    'reviews': {
        'label': 'Reviews',
        'blocks': ['top_rated', 'loves_us'],
    },
    'gallery_media': {
        'label': 'Gallery & Media',
        'blocks': ['intro_gallery', 'photo_scroll', 'our_instagram', 'video_block', 'handcrafted', 'lifestyle'],
    },
    'team': {
        'label': 'Team',
        'blocks': ['our_team', 'our_experts', 'beyond_adornment', 'beyond_adornment_gem'],
    },
    'cta_contact': {
        'label': 'CTA & Contact',
        'blocks': ['book_appointment', 'financing_available', 'complete_experience', 'we_here', 'contact_form_with_map', 'covered', 'need_us', 'discover'],
    },
    'faq': {
        'label': 'FAQ',
        'blocks': ['bravo_faq'],
    },
}

# Known block IDs (from our group definitions)
all_block_ids = set()
for g in NEW_GROUPS.values():
    all_block_ids.update(g['blocks'])

# Extract block definitions from the PHP source
# Blocks are at specific tab depths inside 'blocks' => [ ... ]
# Strategy: find each block_id => [ ... ], by matching known IDs
block_defs = {}
for block_id in all_block_ids:
    # Find the block definition: '<tabs>'block_id' => ['
    pattern = re.compile(r"(\t+'" + re.escape(block_id) + r"'\s*=>\s*\[)")
    match = pattern.search(content)
    if not match:
        print(f"WARNING: Block '{block_id}' not found in file")
        continue

    start = match.start()

    # Find matching closing bracket by counting brackets
    pos = match.end()
    depth = 1
    while pos < len(content) and depth > 0:
        if content[pos] == '[':
            depth += 1
        elif content[pos] == ']':
            depth -= 1
        pos += 1

    # Include trailing comma and newline
    while pos < len(content) and content[pos] in (',', ' ', '\t'):
        pos += 1
    if pos < len(content) and content[pos] == '\n':
        pos += 1

    block_text = content[start:pos]

    # Normalize indentation to 4 tabs (block level inside 'blocks' => [)
    lines = block_text.split('\n')
    # Find the current indentation of the first line
    first_line = lines[0]
    current_indent = len(first_line) - len(first_line.lstrip('\t'))
    target_indent = 4  # blocks should be at 4 tabs inside groups

    new_lines = []
    for line in lines:
        if not line.strip():
            new_lines.append(line)
            continue
        line_indent = len(line) - len(line.lstrip('\t'))
        adjustment = target_indent - current_indent
        new_indent = max(0, line_indent + adjustment)
        new_lines.append('\t' * new_indent + line.lstrip('\t'))

    block_defs[block_id] = '\n'.join(new_lines)

print(f"Extracted {len(block_defs)} block definitions")

# Find the groups section boundaries
groups_match = re.search(r"\t'groups'\s*=>\s*\[", content)
pages_match = re.search(r"\t'pages'\s*=>\s*\[", content)

if not groups_match or not pages_match:
    print("ERROR: Could not find groups or pages section")
    exit(1)

# Build new groups section
new_groups = "\t'groups' => [\n"
for group_key, group_info in NEW_GROUPS.items():
    new_groups += f"\n\t\t'{group_key}' => [\n"
    new_groups += f"\t\t\t'label'  => __( '{group_info['label']}', 'seo-generator' ),\n"
    new_groups += "\t\t\t'blocks' => [\n"

    for block_id in group_info['blocks']:
        if block_id in block_defs:
            new_groups += block_defs[block_id]
        else:
            print(f"WARNING: Block '{block_id}' definition missing, skipped")

    new_groups += "\t\t\t],\n"
    new_groups += "\t\t],\n"

new_groups += "\n\t],\n"

# Replace everything between groups start and pages start
groups_start = groups_match.start()
pages_start = pages_match.start()

# Find the end of groups section (the line before 'pages')
# Walk backwards from pages_match to find clean boundary
boundary = pages_start
while boundary > 0 and content[boundary-1] in ('\n', '\r', '\t', ' '):
    boundary -= 1
boundary += 1  # keep one newline

new_content = content[:groups_start] + new_groups + "\n\t" + content[pages_match.start():]

open(f, "w", encoding="utf-8").write(new_content)
print(f"OK: Reorganized into {len(NEW_GROUPS)} functional groups")
