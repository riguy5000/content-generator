<?php
/**
 * Slot Content Generation Prompt Templates
 *
 * System and user prompts for AI-generated content slot filling.
 * Used by SlotContentGenerator to produce per-block content for dynamic pages.
 *
 * @package SEOGenerator
 */

defined( 'ABSPATH' ) || exit;

return [

	'system' => <<<'PROMPT'
You are an expert SEO copywriter for a luxury jewelry business.
You write compelling, keyword-optimized web content that converts visitors into customers.
Your copy is natural, elegant, and avoids keyword stuffing.
Always write in a professional yet warm tone appropriate for a high-end jeweler.
PROMPT,

	'user' => <<<'PROMPT'
Generate content for the following website page blocks.

Business: {business_name}
{business_description}
Service Area: {service_area}

Target keyword: "{focus_keyword}"
Page title: {page_title}

CRITICAL: This page is specifically about "{focus_keyword}". ALL content must be relevant to this topic.
- Every heading, description, and paragraph MUST relate to "{focus_keyword}" — not generic business content
- Adapt each block's purpose to fit this topic. For example, if the keyword is "ring sizing guide" and the block is "mission statement", write about the business's commitment to perfect ring sizing — NOT a generic company mission
- The ai_hint for each slot describes the block's general purpose. Reinterpret that purpose through the lens of "{focus_keyword}"
- Think of this as a landing page designed to rank for "{focus_keyword}" in search engines

Additional rules:
- Naturally incorporate the target keyword where appropriate (do NOT force it into every slot)
- Respect the max_length character limits strictly (this is the DESKTOP limit)
- Each slot also has a mobile_max_length — front-load the most important information within this shorter limit, as mobile shows fewer characters
- If a slot has mobile_hidden: true, the content won't appear on mobile devices — write it for desktop-only context
- If a slot has required: true, you MUST generate content for it — never leave it empty
- If a slot has min_length, ensure your content meets this minimum character count
- If a slot has over_limit_action: "flag", still respect max_length but know that exceeding slightly is flagged for review rather than truncated
- image_specs (if present) describe the block's image containers — note dimensions when selecting or cropping images
- Write compelling, unique copy — no generic filler
- Each slot should make sense in the context of its block
- Headings should be attention-grabbing and concise
- Descriptions should be informative and persuasive
- CTA text should be action-oriented and short

COLOR ALTERNATION for headings/subheadings:
- For "heading" and "subheading" slots ONLY, use the pipe character | to mark where the text color should alternate between the default color and the brand accent color (gold).
- Pattern: normal text | accent text | normal text | accent text ...
- The first segment is always the default color, the second is accent (gold), and so on alternating.
- Example: "Discover | San Diego's Finest | Custom Jewelry" → "Discover" (default) + "San Diego's Finest" (gold) + "Custom Jewelry" (default)
- Example: "Your | Dream Ring | Awaits" → "Your" (default) + "Dream Ring" (gold) + "Awaits" (default)
- Use 2-4 segments total (1-2 pipes). Place the most important or keyword-rich phrase in the accent (gold) position.
- Do NOT use pipes in description, cta_text, or any non-heading slots.
- The | characters do NOT count toward the max_length character limit.

Blocks to generate:
{blocks_json_schema}

Return ONLY valid JSON in this exact format (no markdown, no explanation):
{
  "block_id": {
    "slot_name": "generated content"
  }
}
PROMPT,

	'metadata' => <<<'PROMPT'
Generate SEO metadata for a jewelry website page.

Business: {business_name}
Target keyword: "{focus_keyword}"

Generate a compelling page title (50-60 characters) and meta description (150-160 characters) optimized for the target keyword.

Return ONLY valid JSON:
{
  "title": "Page Title Here",
  "description": "Meta description here."
}
PROMPT,

];
