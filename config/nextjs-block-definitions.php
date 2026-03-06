<?php
/**
 * Next.js Block Definitions Configuration
 *
 * Master catalog of ALL widget blocks organized by group.
 * Both page tabs can use any block from any group.
 * Each page tab has its own default order.
 *
 * content_slots define overridable text content per block for dynamic pages.
 * Slot types: text | textarea | html
 * Each slot has: type, max_length (desktop char limit), mobile_max_length (mobile char limit),
 *                ai_hint (generation instruction), mobile_hidden (optional, true if hidden on mobile)
 *
 * image_slots define the block's image containers with string keys for override support.
 * Each image slot: label, desktop [w, h], mobile [w, h], url (override, empty default)
 *
 * @package SEOGenerator
 */

defined( 'ABSPATH' ) || exit;

return [

	/**
	 * ──────────────────────────────────────────────────────────────
	 * Shared block catalog — every widget available site-wide.
	 * Organized by group for the block picker UI.
	 * ──────────────────────────────────────────────────────────────
	 */
	'groups' => [

		'hero' => [
			'label'  => __( 'Hero', 'seo-generator' ),
			'blocks' => [
				'hero_slider' => [
					'label'       => __( 'Hero Slider', 'seo-generator' ),
					'description' => __( 'Full-width hero with video/image slides', 'seo-generator' ),
					'import_path' => '@widgets/hero-slider',
					'export_name' => 'HeroSlider',
					'props'       => " page='default'",
					'content_slots' => [
					'heading'     => [ 'type' => 'text',     'max_length' => 60,  'mobile_max_length' => 44,  'ai_hint' => 'Hero headline about the jeweler' ],
					'description' => [ 'type' => 'textarea', 'max_length' => 220, 'mobile_max_length' => 176, 'ai_hint' => 'Brief tagline about the business' ],
					'cta_text'    => [ 'type' => 'text',     'max_length' => 25,  'mobile_max_length' => 22,  'ai_hint' => 'CTA button text like "Learn More"' ],
					'cta_link'    => [ 'type' => 'text',     'max_length' => 200, 'mobile_max_length' => 200, 'ai_hint' => 'Button destination URL like "/about" or "/contact"' ],
				],
					'image_slots' => [
						'hero_background' => [ 'label' => 'Hero background',  'desktop' => [ 508, 635 ], 'mobile' => [ 400, 500 ] ],
					],
				],
				'about_hero_slider' => [
					'label'       => __( 'Hero Slider (About)', 'seo-generator' ),
					'description' => __( 'Hero banner for the About Us page', 'seo-generator' ),
					'import_path' => '@/widgets/hero-slider',
					'export_name' => 'HeroSlider',
					'props'       => " page='about' className='-mt-[5.75rem] md:-mt-[6.75rem] lg:-mt-[7.25rem]'",
					'content_slots' => [
					'heading'    => [ 'type' => 'text',     'max_length' => 55,  'mobile_max_length' => 44,  'ai_hint' => 'About page hero heading' ],
					'subheading' => [ 'type' => 'textarea', 'max_length' => 220, 'mobile_max_length' => 176, 'ai_hint' => 'Brief intro about the founders and business' ],
				],
				'image_slots' => [
					'banner_image'   => [ 'label' => 'Banner composite',           'desktop' => [ 1042, 1058 ], 'mobile' => [ 521, 529 ] ],
					'banner_image_a' => [ 'label' => 'Banner — Top left photo',    'desktop' => [ 390, 405 ],  'mobile' => [ 195, 203 ] ],
					'banner_image_b' => [ 'label' => 'Banner — Bottom left photo', 'desktop' => [ 390, 653 ],  'mobile' => [ 195, 327 ] ],
					'banner_image_c' => [ 'label' => 'Banner — Right photo',       'desktop' => [ 619, 1058 ], 'mobile' => [ 310, 529 ] ],
				],
				],
			],
		],

		'about_story' => [
			'label'  => __( 'About & Story', 'seo-generator' ),
			'blocks' => [
				'about_bravo' => [
					'label'       => __( 'About Bravo', 'seo-generator' ),
					'description' => __( 'Family-owned, master jewelers, GIA gemologists, lifetime care', 'seo-generator' ),
					'import_path' => '@/widgets/main-page/about-bravo',
					'export_name' => 'AboutBravo',
					'props'       => '',
					'content_slots' => [
						'heading'     => [ 'type' => 'text',     'max_length' => 55,  'mobile_max_length' => 44,  'ai_hint' => 'Section heading about the jeweler' ],
						'description' => [ 'type' => 'textarea', 'max_length' => 330, 'mobile_max_length' => 275, 'ai_hint' => 'Company story paragraph highlighting expertise, family heritage, and trust' ],
						'cta_text'    => [ 'type' => 'text',     'max_length' => 25,  'mobile_max_length' => 22,  'ai_hint' => 'CTA button text like "Learn More" or "Our Story"' ],
						'cta_link'    => [ 'type' => 'text',     'max_length' => 200, 'mobile_max_length' => 200, 'ai_hint' => 'Button destination URL like "/about" or "/contact"' ],
					],
					'image_slots' => [
						'icon_1' => [ 'label' => 'Icon 1', 'desktop' => [ 66, 66 ], 'mobile' => [ 48, 48 ] ],
						'icon_2' => [ 'label' => 'Icon 2', 'desktop' => [ 66, 66 ], 'mobile' => [ 48, 48 ] ],
						'icon_3' => [ 'label' => 'Icon 3', 'desktop' => [ 66, 66 ], 'mobile' => [ 48, 48 ] ],
						'icon_4' => [ 'label' => 'Icon 4', 'desktop' => [ 66, 66 ], 'mobile' => [ 48, 48 ] ],
					],
				],
				'mission_statement' => [
					'label'       => __( 'Mission Statement', 'seo-generator' ),
					'description' => __( 'Company mission and values section', 'seo-generator' ),
					'import_path' => '@/widgets/about-us/mission-statement',
					'export_name' => 'MissionStatement',
					'props'       => '',
					'content_slots' => [
					'heading'     => [ 'type' => 'text',     'max_length' => 55,  'mobile_max_length' => 44,  'ai_hint' => 'Mission statement heading' ],
					'mission'     => [ 'type' => 'textarea', 'max_length' => 275, 'mobile_max_length' => 220, 'ai_hint' => 'Core mission statement paragraph' ],
					'description' => [ 'type' => 'textarea', 'max_length' => 355, 'mobile_max_length' => 275, 'ai_hint' => 'Extended mission description about the jewelry experience' ],
				],
				],
				'why_custom_founders' => [
					'label'       => __( 'Meet the Founders', 'seo-generator' ),
					'description' => __( 'Why Custom section customized as founders introduction', 'seo-generator' ),
					'import_path' => '@/widgets/custom-page/why-custom/WhyCustom',
					'export_name' => 'WhyCustom',
					'props'       => " titlePart='THE ' titleAccent='FOUNDERS' title='MEET '",
					'content_slots' => [
					'heading'     => [ 'type' => 'text',     'max_length' => 55,  'mobile_max_length' => 44,  'ai_hint' => 'Founders section heading' ],
					'description' => [ 'type' => 'textarea', 'max_length' => 355, 'mobile_max_length' => 275, 'ai_hint' => 'Quote about the founders and their craft' ],
					'cta_text'    => [ 'type' => 'text',     'max_length' => 30,  'mobile_max_length' => 25,  'ai_hint' => 'CTA button text' ],
					'cta_link'    => [ 'type' => 'text',     'max_length' => 200, 'mobile_max_length' => 200, 'ai_hint' => 'Button destination URL' ],
				],
				'image_slots' => [
					'banner_image' => [ 'label' => 'Banner image', 'desktop' => [ 600, 600 ], 'mobile' => [ 375, 375 ] ],
				],
				],
				'about_menu' => [
					'label'       => __( 'Navigation Menu', 'seo-generator' ),
					'description' => __( 'Transparent overlay menu bar', 'seo-generator' ),
					'import_path' => '@/features/menu',
					'export_name' => 'Menu',
					'props'       => " className='relative z-30'",
					'content_slots' => [],
				],
				'bravo_difference' => [
					'label'       => __( 'The Bravo Difference', 'seo-generator' ),
					'description' => __( 'What sets Bravo apart from competitors', 'seo-generator' ),
					'import_path' => '@/widgets/custom-page/bravo-difference',
					'export_name' => 'BravoDifference',
					'props'       => '',
					'content_slots' => [
						'heading'     => [ 'type' => 'text',     'max_length' => 55,  'mobile_max_length' => 44,  'ai_hint' => 'Heading about what makes this jeweler unique' ],
						'description' => [ 'type' => 'textarea', 'max_length' => 355, 'mobile_max_length' => 275, 'ai_hint' => 'Text about differentiators: craftsmanship, service, expertise' ],
					],
					'image_slots' => [
						'main_image'    => [ 'label' => 'Main image',    'desktop' => [ 872, 580 ], 'mobile' => [ 375, 250 ] ],
						'circular_text' => [ 'label' => 'Circular text', 'desktop' => [ 200, 200 ], 'mobile' => [ 150, 150 ] ],
						'small_image'   => [ 'label' => 'Small image',   'desktop' => [ 174, 104 ], 'mobile' => [ 140, 84 ] ],
					],
				],
			],
		],

		'products_shop' => [
			'label'  => __( 'Products & Shop', 'seo-generator' ),
			'blocks' => [
				'featured_services' => [
					'label'       => __( 'Featured Services', 'seo-generator' ),
					'description' => __( 'Custom design, repairs, resizing, watch repairs, gold buying, appraisals', 'seo-generator' ),
					'import_path' => '@/widgets/main-page/featured-services',
					'export_name' => 'FeaturedServices',
					'props'       => '',
					'content_slots' => [
						'heading'     => [ 'type' => 'text', 'max_length' => 55,  'mobile_max_length' => 35, 'ai_hint' => 'Section heading for services offered' ],
						'subheading'  => [ 'type' => 'text', 'max_length' => 110, 'mobile_hidden' => true,   'ai_hint' => 'Brief subtitle about service quality' ],
					],
					'image_slots' => [
						'service_thumbnail_1' => [ 'label' => 'Service thumbnail 1', 'desktop' => [ 148, 80 ], 'mobile' => [ 84, 48 ] ],
						'service_thumbnail_2' => [ 'label' => 'Service thumbnail 2', 'desktop' => [ 148, 80 ], 'mobile' => [ 84, 48 ] ],
						'service_thumbnail_3' => [ 'label' => 'Service thumbnail 3', 'desktop' => [ 148, 80 ], 'mobile' => [ 84, 48 ] ],
						'service_thumbnail_4' => [ 'label' => 'Service thumbnail 4', 'desktop' => [ 148, 80 ], 'mobile' => [ 84, 48 ] ],
						'service_thumbnail_5' => [ 'label' => 'Service thumbnail 5', 'desktop' => [ 148, 80 ], 'mobile' => [ 84, 48 ] ],
						'service_thumbnail_6' => [ 'label' => 'Service thumbnail 6', 'desktop' => [ 148, 80 ], 'mobile' => [ 84, 48 ] ],
					],
				],
				'new_collection' => [
					'label'       => __( 'New Collection', 'seo-generator' ),
					'description' => __( 'Featured collection spotlight with product details', 'seo-generator' ),
					'import_path' => '@widgets/new-collection',
					'export_name' => 'NewCollection',
					'props'       => '',
					'content_slots' => [
					'heading'     => [ 'type' => 'text',     'max_length' => 55,  'mobile_max_length' => 44,  'ai_hint' => 'Collection name or heading' ],
					'description' => [ 'type' => 'textarea', 'max_length' => 220, 'mobile_max_length' => 176, 'ai_hint' => 'Product description for featured collection piece' ],
				],
					'image_slots' => [
						'product_image' => [ 'label' => 'Product image', 'desktop' => [ 872, 872 ], 'mobile' => [ 375, 375 ] ],
					],
				],
				'shop_categories' => [
					'label'       => __( 'Shop Categories', 'seo-generator' ),
					'description' => __( 'Browse jewelry by category with image cards', 'seo-generator' ),
					'import_path' => '@widgets/shop-categories',
					'export_name' => 'ShopCategories',
					'props'       => '',
					'content_slots' => [
					'heading'     => [ 'type' => 'text',     'max_length' => 55,  'mobile_max_length' => 44,  'ai_hint' => 'Section heading for shop categories' ],
					'description' => [ 'type' => 'textarea', 'max_length' => 150, 'mobile_max_length' => 120, 'ai_hint' => 'Brief text about exploring handcrafted jewelry' ],
				],
					'image_slots' => [
						'category_card_1' => [ 'label' => 'Category card 1', 'desktop' => [ 300, 400 ], 'mobile' => [ 280, 370 ] ],
						'category_card_2' => [ 'label' => 'Category card 2', 'desktop' => [ 300, 400 ], 'mobile' => [ 280, 370 ] ],
						'category_card_3' => [ 'label' => 'Category card 3', 'desktop' => [ 300, 400 ], 'mobile' => [ 280, 370 ] ],
						'category_card_4' => [ 'label' => 'Category card 4', 'desktop' => [ 300, 400 ], 'mobile' => [ 280, 370 ] ],
						'category_card_5' => [ 'label' => 'Category card 5', 'desktop' => [ 300, 400 ], 'mobile' => [ 280, 370 ] ],
					],
				],
				'diamond_explore' => [
					'label'       => __( 'Diamond Explorer', 'seo-generator' ),
					'description' => __( 'Interactive diamond shape explorer', 'seo-generator' ),
					'import_path' => '@widgets/diamond-explore',
					'export_name' => 'DiamondExplore',
					'props'       => '',
					'content_slots' => [
						'heading' => [ 'type' => 'text', 'max_length' => 55, 'mobile_max_length' => 44, 'ai_hint' => 'Heading for diamond exploration section' ],
					],
				],
				'shop_engagement_rings' => [
					'label'       => __( 'Shop Engagement Rings', 'seo-generator' ),
					'description' => __( 'Engagement ring shopping CTA', 'seo-generator' ),
					'import_path' => '@/widgets/diamonds/shop-engagement-rings',
					'export_name' => 'EngagementRings',
					'props'       => '',
					'content_slots' => [
						'heading'  => [ 'type' => 'text', 'max_length' => 55, 'mobile_max_length' => 44, 'ai_hint' => 'CTA heading for shopping engagement rings' ],
						'cta_text' => [ 'type' => 'text', 'max_length' => 25, 'mobile_max_length' => 22, 'ai_hint' => 'Button text like "Shop Now" or "Browse Collection"' ],
						'cta_link' => [ 'type' => 'text', 'max_length' => 200, 'mobile_max_length' => 200, 'ai_hint' => 'Button destination URL like "/rings" or "/shop"' ],
					],
				],
				'currently_trending' => [
					'label'       => __( 'Currently Trending', 'seo-generator' ),
					'description' => __( 'Trending ring styles and designs', 'seo-generator' ),
					'import_path' => '@/widgets/engagement-rings/currently-trend',
					'export_name' => 'CurrentlyTrend',
					'props'       => '',
					'content_slots' => [
						'heading'    => [ 'type' => 'text', 'max_length' => 55,  'mobile_max_length' => 44, 'ai_hint' => 'Heading about trending ring styles' ],
						'subheading' => [ 'type' => 'text', 'max_length' => 110, 'mobile_max_length' => 88, 'ai_hint' => 'Subtitle about current jewelry trends' ],
					],
				],
			],
		],

		'diamonds' => [
			'label'  => __( 'Diamonds', 'seo-generator' ),
			'blocks' => [
				'cs_of_diamonds' => [
					'label'       => __( '4 Cs of Diamonds', 'seo-generator' ),
					'description' => __( 'Cut, color, clarity, carat education', 'seo-generator' ),
					'import_path' => '@/widgets/diamonds/cs-of-diamonds',
					'export_name' => 'CsOfDiamonds',
					'props'       => '',
					'content_slots' => [
						'heading'     => [ 'type' => 'text',     'max_length' => 55,  'mobile_max_length' => 44,  'ai_hint' => 'Heading about the 4 Cs of diamond quality' ],
						'description' => [ 'type' => 'textarea', 'max_length' => 355, 'mobile_max_length' => 275, 'ai_hint' => 'Introduction to diamond grading: cut, color, clarity, carat' ],
					],
				],
				'diamond_shapes' => [
					'label'       => __( 'Diamond Shapes', 'seo-generator' ),
					'description' => __( 'Diamond shape selection guide', 'seo-generator' ),
					'import_path' => '@/widgets/diamonds/diamond-shapes',
					'export_name' => 'DiamondShapes',
					'props'       => '',
					'content_slots' => [
						'heading' => [ 'type' => 'text', 'max_length' => 55, 'mobile_max_length' => 44, 'ai_hint' => 'Heading for diamond shapes guide' ],
					],
				],
				'natural_vs_labgrown' => [
					'label'       => __( 'Natural vs Lab-Grown', 'seo-generator' ),
					'description' => __( 'Natural vs lab-grown diamond comparison', 'seo-generator' ),
					'import_path' => '@/widgets/diamonds/natural-vs-labgrown',
					'export_name' => 'NaturalVsLabgrown',
					'props'       => '',
					'content_slots' => [
						'heading'     => [ 'type' => 'text',     'max_length' => 55,  'mobile_max_length' => 44,  'ai_hint' => 'Heading for natural vs lab-grown comparison' ],
						'description' => [ 'type' => 'textarea', 'max_length' => 355, 'mobile_max_length' => 275, 'ai_hint' => 'Balanced comparison of natural and lab-grown diamonds' ],
					],
				],
				'perfect_diamond' => [
					'label'       => __( 'Perfect Diamond', 'seo-generator' ),
					'description' => __( 'Find your perfect diamond section', 'seo-generator' ),
					'import_path' => '@/widgets/diamonds/perfect-diamond',
					'export_name' => 'PerfectDiamond',
					'props'       => '',
					'content_slots' => [
						'heading'     => [ 'type' => 'text',     'max_length' => 55,  'mobile_max_length' => 44,  'ai_hint' => 'Heading about finding the perfect diamond' ],
						'description' => [ 'type' => 'textarea', 'max_length' => 275, 'mobile_max_length' => 220, 'ai_hint' => 'Guide text about selecting the right diamond' ],
						'cta_text'    => [ 'type' => 'text',     'max_length' => 25,  'mobile_max_length' => 22,  'ai_hint' => 'CTA button text' ],
						'cta_link'    => [ 'type' => 'text',     'max_length' => 200, 'mobile_max_length' => 200, 'ai_hint' => 'Button destination URL' ],
					],
				],
				'diamonds_price' => [
					'label'       => __( 'Diamond Pricing', 'seo-generator' ),
					'description' => __( 'Diamond pricing guide and calculator', 'seo-generator' ),
					'import_path' => '@/widgets/diamonds/diamonds-price',
					'export_name' => 'DiamondsPrice',
					'props'       => '',
					'content_slots' => [
						'heading' => [ 'type' => 'text', 'max_length' => 55, 'mobile_max_length' => 44, 'ai_hint' => 'Heading for diamond pricing section' ],
					],
				],
				'beyond_the_five' => [
					'label'       => __( 'Beyond the 5 Cs', 'seo-generator' ),
					'description' => __( 'Advanced diamond quality factors', 'seo-generator' ),
					'import_path' => '@/widgets/diamonds/beyond-the-five',
					'export_name' => 'Beyond',
					'props'       => '',
					'content_slots' => [
						'heading'     => [ 'type' => 'text',     'max_length' => 55,  'mobile_max_length' => 44,  'ai_hint' => 'Heading about advanced diamond quality factors' ],
						'description' => [ 'type' => 'textarea', 'max_length' => 355, 'mobile_max_length' => 275, 'ai_hint' => 'Text about factors beyond the basic 4 Cs' ],
					],
				],
			],
		],

		'custom_design' => [
			'label'  => __( 'Custom Design', 'seo-generator' ),
			'blocks' => [
				'why_custom' => [
					'label'       => __( 'Why Custom', 'seo-generator' ),
					'description' => __( 'Why choose custom jewelry design', 'seo-generator' ),
					'import_path' => '@/widgets/custom-page/why-custom/WhyCustom',
					'export_name' => 'WhyCustom',
					'props'       => '',
					'content_slots' => [
					'heading'     => [ 'type' => 'text',     'max_length' => 55,  'mobile_max_length' => 44,  'ai_hint' => 'Heading about why choose custom jewelry' ],
					'description' => [ 'type' => 'textarea', 'max_length' => 355, 'mobile_max_length' => 275, 'ai_hint' => 'Quote about custom design philosophy' ],
					'cta_text'    => [ 'type' => 'text',     'max_length' => 30,  'mobile_max_length' => 25,  'ai_hint' => 'CTA button text' ],
					'cta_link'    => [ 'type' => 'text',     'max_length' => 200, 'mobile_max_length' => 200, 'ai_hint' => 'Button destination URL' ],
				],
				'image_slots' => [
					'banner_image' => [ 'label' => 'Banner image', 'desktop' => [ 600, 600 ], 'mobile' => [ 375, 375 ] ],
				],
				],
				'crafts_manship' => [
					'label'       => __( 'Craftsmanship', 'seo-generator' ),
					'description' => __( 'Craftsmanship showcase section', 'seo-generator' ),
					'import_path' => '@/widgets/custom-page/crafts-manship',
					'export_name' => 'CraftsManship',
					'props'       => '',
					'content_slots' => [
						'heading'       => [ 'type' => 'text', 'max_length' => 55, 'mobile_max_length' => 44, 'ai_hint' => 'Heading about craftsmanship showcase' ],
						'review_name_1' => [ 'type' => 'text', 'max_length' => 30, 'mobile_max_length' => 30, 'ai_hint' => 'Slide 1 reviewer name' ],
						'review_text_1' => [ 'type' => 'textarea', 'max_length' => 180, 'mobile_max_length' => 150, 'ai_hint' => 'Slide 1 customer review quote' ],
						'review_name_2' => [ 'type' => 'text', 'max_length' => 30, 'mobile_max_length' => 30, 'ai_hint' => 'Slide 2 reviewer name' ],
						'review_text_2' => [ 'type' => 'textarea', 'max_length' => 180, 'mobile_max_length' => 150, 'ai_hint' => 'Slide 2 customer review quote' ],
						'review_name_3' => [ 'type' => 'text', 'max_length' => 30, 'mobile_max_length' => 30, 'ai_hint' => 'Slide 3 reviewer name' ],
						'review_text_3' => [ 'type' => 'textarea', 'max_length' => 180, 'mobile_max_length' => 150, 'ai_hint' => 'Slide 3 customer review quote' ],
					],
					'image_slots' => [
						'slide_image_1'  => [ 'label' => 'Slide 1 image',          'desktop' => [ 520, 650 ], 'mobile' => [ 300, 375 ] ],
						'slide_image_2'  => [ 'label' => 'Slide 2 image',          'desktop' => [ 520, 650 ], 'mobile' => [ 300, 375 ] ],
						'slide_image_3'  => [ 'label' => 'Slide 3 image',          'desktop' => [ 520, 650 ], 'mobile' => [ 300, 375 ] ],
						'review_avatar_1' => [ 'label' => 'Slide 1 reviewer photo', 'desktop' => [ 72, 72 ],   'mobile' => [ 48, 48 ] ],
						'review_avatar_2' => [ 'label' => 'Slide 2 reviewer photo', 'desktop' => [ 72, 72 ],   'mobile' => [ 48, 48 ] ],
						'review_avatar_3' => [ 'label' => 'Slide 3 reviewer photo', 'desktop' => [ 72, 72 ],   'mobile' => [ 48, 48 ] ],
					],
				],
				'process_section' => [
					'label'       => __( 'Design Process', 'seo-generator' ),
					'description' => __( 'Step-by-step custom design process', 'seo-generator' ),
					'import_path' => '@/widgets/custom-page/process-section',
					'export_name' => 'ProcessSection',
					'props'       => '',
					'content_slots' => [
						'heading'     => [ 'type' => 'text',     'max_length' => 55,  'mobile_max_length' => 44,  'ai_hint' => 'Heading about the custom design process' ],
						'description' => [ 'type' => 'textarea', 'max_length' => 275, 'mobile_max_length' => 220, 'ai_hint' => 'Brief intro to the step-by-step design journey' ],
					],
				],
				'master_piece' => [
					'label'       => __( 'Masterpiece', 'seo-generator' ),
					'description' => __( 'Featured custom masterpiece gallery', 'seo-generator' ),
					'import_path' => '@/widgets/custom-page/master-piece',
					'export_name' => 'MasterPiece',
					'props'       => '',
					'content_slots' => [
						'heading' => [ 'type' => 'text', 'max_length' => 55, 'mobile_max_length' => 44, 'ai_hint' => 'Heading for masterpiece gallery section' ],
					],
				],
				'comparison_rings' => [
					'label'       => __( 'Ring Comparison', 'seo-generator' ),
					'description' => __( 'Custom vs mass-produced ring comparison', 'seo-generator' ),
					'import_path' => '@/widgets/custom-page/comparison-rings',
					'export_name' => 'ComparisonRings',
					'props'       => '',
					'content_slots' => [
						'heading'     => [ 'type' => 'text',     'max_length' => 55,  'mobile_max_length' => 44,  'ai_hint' => 'Heading comparing custom vs mass-produced rings' ],
						'description' => [ 'type' => 'textarea', 'max_length' => 275, 'mobile_max_length' => 220, 'ai_hint' => 'Text explaining the advantages of custom over mass-produced' ],
					],
				],
				'describe_your_design' => [
					'label'       => __( 'Describe Your Design', 'seo-generator' ),
					'description' => __( 'Design intake / description form', 'seo-generator' ),
					'import_path' => '@/widgets/custom-page/describe-your-design',
					'export_name' => 'DescribeDesign',
					'props'       => '',
					'content_slots' => [
						'heading'     => [ 'type' => 'text',     'max_length' => 55,  'mobile_max_length' => 44,  'ai_hint' => 'Heading inviting users to describe their dream design' ],
						'description' => [ 'type' => 'textarea', 'max_length' => 220, 'mobile_max_length' => 176, 'ai_hint' => 'Brief text encouraging users to share their vision' ],
					],
				],
				'own_design' => [
					'label'       => __( 'Design Your Own Ring', 'seo-generator' ),
					'description' => __( 'Custom engagement ring design CTA with animated stones', 'seo-generator' ),
					'import_path' => '@widgets/own-design',
					'export_name' => 'OwnDesign',
					'props'       => '',
					'content_slots' => [
						'heading'     => [ 'type' => 'text',     'max_length' => 55,  'mobile_max_length' => 44,  'ai_hint' => 'Compelling heading about designing your own ring' ],
						'description' => [ 'type' => 'textarea', 'max_length' => 220, 'mobile_max_length' => 176, 'ai_hint' => 'Brief description of the custom design experience' ],
						'cta_text'    => [ 'type' => 'text',     'max_length' => 25,  'mobile_max_length' => 22,  'ai_hint' => 'CTA button text like "Start Designing"' ],
						'cta_link'    => [ 'type' => 'text',     'max_length' => 200, 'mobile_max_length' => 200, 'ai_hint' => 'Button destination URL like "/custom" or "/rings"' ],
					],
					'image_slots' => [
						'illustration' => [ 'label' => 'Illustration', 'desktop' => [ 400, 400 ], 'mobile' => [ 300, 300 ] ],
					],
				],
				'custom_design_cta' => [
					'label'       => __( 'Custom Design CTA', 'seo-generator' ),
					'description' => __( 'Custom engagement ring design call-to-action', 'seo-generator' ),
					'import_path' => '@/widgets/engagement-rings/custom-design',
					'export_name' => 'CustomDesign',
					'props'       => '',
					'content_slots' => [
					'heading'     => [ 'type' => 'text',     'max_length' => 55,  'mobile_max_length' => 44,  'ai_hint' => 'Heading about custom ring design' ],
					'description' => [ 'type' => 'textarea', 'max_length' => 275, 'mobile_max_length' => 220, 'ai_hint' => 'Text about creating a custom ring' ],
					'cta_text'    => [ 'type' => 'text',     'max_length' => 25,  'mobile_max_length' => 22,  'ai_hint' => 'CTA button text like "Start Your Design"' ],
					'cta_link'    => [ 'type' => 'text',     'max_length' => 200, 'mobile_max_length' => 200, 'ai_hint' => 'Button destination URL like "/custom"' ],
				],
					'image_slots' => [
						'banner_image' => [ 'label' => 'Banner image', 'desktop' => [ 710, 500 ], 'mobile' => [ 375, 264 ] ],
						'step_icon_1'  => [ 'label' => 'Step icon 1',  'desktop' => [ 48, 48 ],   'mobile' => [ 36, 36 ] ],
						'step_icon_2'  => [ 'label' => 'Step icon 2',  'desktop' => [ 48, 48 ],   'mobile' => [ 36, 36 ] ],
						'step_icon_3'  => [ 'label' => 'Step icon 3',  'desktop' => [ 48, 48 ],   'mobile' => [ 36, 36 ] ],
						'step_icon_4'  => [ 'label' => 'Step icon 4',  'desktop' => [ 48, 48 ],   'mobile' => [ 36, 36 ] ],
					],
				],
				'calculator' => [
					'label'       => __( 'Price Calculator', 'seo-generator' ),
					'description' => __( 'Custom jewelry price estimator', 'seo-generator' ),
					'import_path' => '@/widgets/custom-page/calculator',
					'export_name' => 'CustomCalculator',
					'props'       => '',
					'content_slots' => [
						'heading' => [ 'type' => 'text', 'max_length' => 55, 'mobile_max_length' => 44, 'ai_hint' => 'Heading for the price calculator tool' ],
					],
				],
			],
		],

		'ring_selection' => [
			'label'  => __( 'Ring Selection', 'seo-generator' ),
			'blocks' => [
				'choose_ring_styles' => [
					'label'       => __( 'Choose Ring Styles', 'seo-generator' ),
					'description' => __( 'Engagement ring style guide', 'seo-generator' ),
					'import_path'  => '@/widgets/engagement-rings/choose-ring-styles/RingsByStyles',
					'export_name'  => 'RingsByStyles',
					'import_type'  => 'default',
					'data_imports' => [
						[ 'name' => 'ringsCategories', 'path' => '@/widgets/engagement-rings/choose-ring-styles/ringsCategories' ],
					],
					'props'        => " categories={ringsCategories} viewStoreHref='/shop'",
					'content_slots' => [
						'heading'    => [ 'type' => 'text', 'max_length' => 55,  'mobile_max_length' => 44, 'ai_hint' => 'Heading for ring style selection' ],
						'subheading' => [ 'type' => 'text', 'max_length' => 110, 'mobile_max_length' => 88, 'ai_hint' => 'Subtitle about finding the perfect style' ],
					],
				],
				'choose_your_diamond' => [
					'label'       => __( 'Choose Your Diamond', 'seo-generator' ),
					'description' => __( 'Diamond selection guide for rings', 'seo-generator' ),
					'import_path'  => '@/widgets/engagement-rings/choose-your-diamond/ChooseYourDiamond',
					'export_name'  => 'ChooseYourDiamond',
					'import_type'  => 'default',
					'data_imports' => [
						[ 'name' => 'diamondCategories', 'path' => '@/widgets/engagement-rings/choose-your-diamond/diamond' ],
					],
					'props'        => ' categories={diamondCategories}',
					'content_slots' => [
						'heading' => [ 'type' => 'text', 'max_length' => 55, 'mobile_max_length' => 44, 'ai_hint' => 'Heading for diamond selection guide' ],
					],
				],
				'choose_diamond_color' => [
					'label'       => __( 'Diamond Color Guide', 'seo-generator' ),
					'description' => __( 'Diamond color selection guide', 'seo-generator' ),
					'import_path'  => '@/widgets/engagement-rings/сhoose-diamond-color/ChooseByDiamondColor',
					'export_name'  => 'ChooseByDiamondColor',
					'import_type'  => 'default',
					'data_imports' => [
						[ 'name' => 'diamondColorGroups', 'path' => '@/widgets/engagement-rings/сhoose-diamond-color/colorsData' ],
					],
					'props'        => ' groups={diamondColorGroups}',
					'content_slots' => [
						'heading' => [ 'type' => 'text', 'max_length' => 55, 'mobile_max_length' => 44, 'ai_hint' => 'Heading for diamond color guide' ],
					],
				],
				'metals_selector' => [
					'label'       => __( 'Metal Selector', 'seo-generator' ),
					'description' => __( 'Choose ring metal type', 'seo-generator' ),
					'import_path' => '@/widgets/engagement-rings/metals-selector',
					'export_name'  => 'MetalsSelector',
					'import_type'  => 'default',
					'data_imports' => [
						[ 'name' => 'METALS', 'path' => '@/widgets/engagement-rings/metals-selector/metals' ],
					],
					'props'        => ' metals={METALS}',
					'content_slots' => [
						'heading' => [ 'type' => 'text', 'max_length' => 55, 'mobile_max_length' => 44, 'ai_hint' => 'Heading for metal type selection' ],
					],
				],
			],
		],

		'assurance' => [
			'label'  => __( 'Assurance', 'seo-generator' ),
			'blocks' => [
				'piece_mind' => [
					'label'       => __( 'Piece of Mind', 'seo-generator' ),
					'description' => __( 'Peace of mind / trust section', 'seo-generator' ),
					'import_path' => '@/widgets/about-us/piece-of-mind',
					'export_name' => 'PieceMind',
					'props'       => '',
					'content_slots' => [
						'heading'     => [ 'type' => 'text',     'max_length' => 55,  'mobile_max_length' => 44,  'ai_hint' => 'Trust/assurance section heading' ],
						'description' => [ 'type' => 'textarea', 'max_length' => 355, 'mobile_max_length' => 275, 'ai_hint' => 'Text about quality guarantees, warranties, and customer peace of mind' ],
					],
					'image_slots' => [
						'trust_icon_1' => [ 'label' => 'Trust icon 1',  'desktop' => [ 34, 85 ], 'mobile' => [ 34, 85 ] ],
						'trust_icon_2' => [ 'label' => 'Trust icon 2',  'desktop' => [ 34, 85 ], 'mobile' => [ 34, 85 ] ],
						'trust_icon_3' => [ 'label' => 'Trust icon 3',  'desktop' => [ 34, 85 ], 'mobile' => [ 34, 85 ] ],
						'trust_icon_4' => [ 'label' => 'Trust icon 4',  'desktop' => [ 34, 85 ], 'mobile' => [ 34, 85 ] ],
						'trust_icon_5' => [ 'label' => 'Trust icon 5',  'desktop' => [ 34, 85 ], 'mobile' => [ 34, 85 ] ],
						'trust_icon_6' => [ 'label' => 'Trust icon 6',  'desktop' => [ 34, 85 ], 'mobile' => [ 34, 85 ] ],
						'trust_icon_7' => [ 'label' => 'Trust icon 7',  'desktop' => [ 34, 85 ], 'mobile' => [ 34, 85 ] ],
						'trust_icon_8' => [ 'label' => 'Trust icon 8',  'desktop' => [ 34, 85 ], 'mobile' => [ 34, 85 ] ],
						'banner'       => [ 'label' => 'Banner',        'desktop' => [ 520, 0 ], 'mobile' => [ 360, 0 ] ],
					],
				],
				'assurance_block' => [
					'label'       => __( 'Assurance Block', 'seo-generator' ),
					'description' => __( 'Diamond quality assurance and certification', 'seo-generator' ),
					'import_path' => '@/widgets/diamonds/assurance-block',
					'export_name' => 'Assurance',
					'props'       => '',
					'content_slots' => [
						'heading'     => [ 'type' => 'text',     'max_length' => 55,  'mobile_max_length' => 44,  'ai_hint' => 'Heading about diamond certification and assurance' ],
						'description' => [ 'type' => 'textarea', 'max_length' => 275, 'mobile_max_length' => 220, 'ai_hint' => 'Text about GIA certification, quality guarantees' ],
					],
				],
				'rings_why_choose' => [
					'label'       => __( 'Why Choose Bravo', 'seo-generator' ),
					'description' => __( 'Reasons to choose Bravo for engagement rings', 'seo-generator' ),
					'import_path' => '@/widgets/engagement-rings/rings-why-choose/AdvantagesSection',
					'export_name' => 'AdvantagesSection',
					'import_type' => 'default',
					'props'       => '',
					'content_slots' => [
						'heading'     => [ 'type' => 'text',     'max_length' => 55,  'mobile_max_length' => 44,  'ai_hint' => 'Heading about advantages of choosing this jeweler' ],
						'description' => [ 'type' => 'textarea', 'max_length' => 355, 'mobile_max_length' => 275, 'ai_hint' => 'Text about key advantages: expertise, quality, value' ],
					],
				],
				'simple_buying' => [
					'label'       => __( 'Simple Buying Guide', 'seo-generator' ),
					'description' => __( 'Simplified ring buying process', 'seo-generator' ),
					'import_path' => '@/widgets/engagement-rings/simple-buying',
					'export_name' => 'SimpleBuying',
					'props'       => '',
					'content_slots' => [
						'heading'     => [ 'type' => 'text',     'max_length' => 55,  'mobile_max_length' => 44,  'ai_hint' => 'Heading about easy ring buying' ],
						'description' => [ 'type' => 'textarea', 'max_length' => 275, 'mobile_max_length' => 220, 'ai_hint' => 'Brief text about the simplified buying process' ],
					],
				],
			],
		],

		'reviews' => [
			'label'  => __( 'Reviews', 'seo-generator' ),
			'blocks' => [
				'top_rated' => [
					'label'       => __( 'Top Rated Jeweler', 'seo-generator' ),
					'description' => __( 'Customer reviews with Google, Yelp, and Facebook ratings', 'seo-generator' ),
					'import_path' => '@/widgets/main-page/top-rated-jeweler',
					'export_name' => 'TopRated',
					'props'       => '',
					'content_slots' => [
						'heading'       => [ 'type' => 'text', 'max_length' => 55,  'mobile_max_length' => 44, 'ai_hint' => 'Section heading about top-rated jeweler status' ],
						'subheading'    => [ 'type' => 'text', 'max_length' => 110, 'mobile_max_length' => 88, 'ai_hint' => 'Subtitle about ratings and customer trust' ],
						'review_name_1' => [ 'type' => 'text', 'max_length' => 30,  'mobile_max_length' => 25, 'ai_hint' => 'Reviewer 1 name' ],
						'review_name_2' => [ 'type' => 'text', 'max_length' => 30,  'mobile_max_length' => 25, 'ai_hint' => 'Reviewer 2 name' ],
						'review_name_3' => [ 'type' => 'text', 'max_length' => 30,  'mobile_max_length' => 25, 'ai_hint' => 'Reviewer 3 name' ],
						'review_name_4' => [ 'type' => 'text', 'max_length' => 30,  'mobile_max_length' => 25, 'ai_hint' => 'Reviewer 4 name' ],
						'review_name_5' => [ 'type' => 'text', 'max_length' => 30,  'mobile_max_length' => 25, 'ai_hint' => 'Reviewer 5 name' ],
						'review_name_6' => [ 'type' => 'text', 'max_length' => 30,  'mobile_max_length' => 25, 'ai_hint' => 'Reviewer 6 name' ],
						'review_name_7' => [ 'type' => 'text', 'max_length' => 30,  'mobile_max_length' => 25, 'ai_hint' => 'Reviewer 7 name' ],
						'review_name_8' => [ 'type' => 'text', 'max_length' => 30,  'mobile_max_length' => 25, 'ai_hint' => 'Reviewer 8 name' ],
						'review_text_1' => [ 'type' => 'textarea', 'max_length' => 200, 'mobile_max_length' => 160, 'ai_hint' => 'Review 1 text' ],
						'review_text_2' => [ 'type' => 'textarea', 'max_length' => 200, 'mobile_max_length' => 160, 'ai_hint' => 'Review 2 text' ],
						'review_text_3' => [ 'type' => 'textarea', 'max_length' => 200, 'mobile_max_length' => 160, 'ai_hint' => 'Review 3 text' ],
						'review_text_4' => [ 'type' => 'textarea', 'max_length' => 200, 'mobile_max_length' => 160, 'ai_hint' => 'Review 4 text' ],
						'review_text_5' => [ 'type' => 'textarea', 'max_length' => 200, 'mobile_max_length' => 160, 'ai_hint' => 'Review 5 text' ],
						'review_text_6' => [ 'type' => 'textarea', 'max_length' => 200, 'mobile_max_length' => 160, 'ai_hint' => 'Review 6 text' ],
						'review_text_7' => [ 'type' => 'textarea', 'max_length' => 200, 'mobile_max_length' => 160, 'ai_hint' => 'Review 7 text' ],
						'review_text_8' => [ 'type' => 'textarea', 'max_length' => 200, 'mobile_max_length' => 160, 'ai_hint' => 'Review 8 text' ],
					],
					'image_slots' => [
						'review_avatar_1' => [ 'label' => 'Review avatar 1', 'desktop' => [ 66, 96 ], 'mobile' => [ 66, 96 ] ],
						'review_avatar_2' => [ 'label' => 'Review avatar 2', 'desktop' => [ 66, 96 ], 'mobile' => [ 66, 96 ] ],
						'review_avatar_3' => [ 'label' => 'Review avatar 3', 'desktop' => [ 66, 96 ], 'mobile' => [ 66, 96 ] ],
						'review_avatar_4' => [ 'label' => 'Review avatar 4', 'desktop' => [ 66, 96 ], 'mobile' => [ 66, 96 ] ],
						'review_avatar_5' => [ 'label' => 'Review avatar 5', 'desktop' => [ 66, 96 ], 'mobile' => [ 66, 96 ] ],
						'review_avatar_6' => [ 'label' => 'Review avatar 6', 'desktop' => [ 66, 96 ], 'mobile' => [ 66, 96 ] ],
						'review_avatar_7' => [ 'label' => 'Review avatar 7', 'desktop' => [ 66, 96 ], 'mobile' => [ 66, 96 ] ],
						'review_avatar_8' => [ 'label' => 'Review avatar 8', 'desktop' => [ 66, 96 ], 'mobile' => [ 66, 96 ] ],
					],
				],
				'loves_us' => [
					'label'       => __( 'Loves Us', 'seo-generator' ),
					'description' => __( 'Customer love / testimonials', 'seo-generator' ),
					'import_path' => '@/widgets/contacts-page/loves-us',
					'export_name' => 'LoveUs',
					'props'       => '',
					'content_slots' => [],
				],
			],
		],

		'gallery_media' => [
			'label'  => __( 'Gallery & Media', 'seo-generator' ),
			'blocks' => [
				'intro_gallery' => [
					'label'       => __( 'Instagram Gallery', 'seo-generator' ),
					'description' => __( 'Social media photo grid — "Be part of Something Brilliant"', 'seo-generator' ),
					'import_path' => '@widgets/intro-gallery',
					'export_name' => 'IntroGallery',
					'props'       => '',
					'content_slots' => [
						'heading'     => [ 'type' => 'text',     'max_length' => 55,  'mobile_max_length' => 44,  'ai_hint' => 'Gallery section heading' ],
						'description' => [ 'type' => 'textarea', 'max_length' => 275, 'mobile_max_length' => 220, 'ai_hint' => 'Text inviting followers to engage on social media' ],
					],
					'image_slots' => [
						'gallery_photo_1'  => [ 'label' => 'Photo 1',  'desktop' => [ 400, 500 ], 'mobile' => [ 300, 375 ] ],
						'gallery_photo_2'  => [ 'label' => 'Photo 2',  'desktop' => [ 750, 500 ], 'mobile' => [ 375, 250 ] ],
						'gallery_photo_3'  => [ 'label' => 'Photo 3',  'desktop' => [ 750, 500 ], 'mobile' => [ 375, 250 ] ],
						'gallery_photo_4'  => [ 'label' => 'Photo 4',  'desktop' => [ 750, 500 ], 'mobile' => [ 375, 250 ] ],
						'gallery_photo_5'  => [ 'label' => 'Photo 5',  'desktop' => [ 375, 500 ], 'mobile' => [ 300, 375 ] ],
						'gallery_photo_6'  => [ 'label' => 'Photo 6',  'desktop' => [ 333, 500 ], 'mobile' => [ 300, 375 ] ],
						'gallery_photo_7'  => [ 'label' => 'Photo 7',  'desktop' => [ 333, 500 ], 'mobile' => [ 300, 375 ] ],
						'gallery_photo_8'  => [ 'label' => 'Photo 8',  'desktop' => [ 333, 500 ], 'mobile' => [ 300, 375 ] ],
						'gallery_photo_9'  => [ 'label' => 'Photo 9',  'desktop' => [ 333, 500 ], 'mobile' => [ 300, 375 ] ],
						'gallery_photo_10' => [ 'label' => 'Photo 10', 'desktop' => [ 573, 413 ], 'mobile' => [ 375, 270 ] ],
						'gallery_photo_11' => [ 'label' => 'Photo 11', 'desktop' => [ 333, 500 ], 'mobile' => [ 300, 375 ] ],
						'gallery_photo_12' => [ 'label' => 'Photo 12', 'desktop' => [ 333, 500 ], 'mobile' => [ 300, 375 ] ],
						'gallery_photo_13' => [ 'label' => 'Photo 13', 'desktop' => [ 500, 500 ], 'mobile' => [ 375, 375 ] ],
						'gallery_photo_14' => [ 'label' => 'Photo 14', 'desktop' => [ 750, 500 ], 'mobile' => [ 375, 250 ] ],
						'gallery_photo_15' => [ 'label' => 'Photo 15', 'desktop' => [ 333, 500 ], 'mobile' => [ 300, 375 ] ],
						'gallery_photo_16' => [ 'label' => 'Photo 16', 'desktop' => [ 333, 500 ], 'mobile' => [ 300, 375 ] ],
						'gallery_photo_17' => [ 'label' => 'Photo 17', 'desktop' => [ 333, 500 ], 'mobile' => [ 300, 375 ] ],
						'gallery_photo_18' => [ 'label' => 'Photo 18', 'desktop' => [ 281, 500 ], 'mobile' => [ 281, 500 ] ],
						'gallery_photo_19' => [ 'label' => 'Photo 19', 'desktop' => [ 500, 500 ], 'mobile' => [ 375, 375 ] ],
						'gallery_photo_20' => [ 'label' => 'Photo 20', 'desktop' => [ 375, 500 ], 'mobile' => [ 300, 375 ] ],
						'gallery_photo_21' => [ 'label' => 'Photo 21', 'desktop' => [ 533, 356 ], 'mobile' => [ 375, 250 ] ],
					],
				],
				'photo_scroll' => [
					'label'       => __( 'Photo Scroll', 'seo-generator' ),
					'description' => __( 'Horizontal scrolling photo gallery', 'seo-generator' ),
					'import_path' => '@/widgets/engagement-rings/photo-scroll',
					'export_name' => 'PhotoScroll',
					'props'       => '',
					'content_slots' => [],
					'image_slots' => [
						'scroll_photo_1' => [ 'label' => 'Photo 1', 'desktop' => [ 154, 225 ], 'mobile' => [ 154, 225 ] ],
						'scroll_photo_2' => [ 'label' => 'Photo 2', 'desktop' => [ 154, 225 ], 'mobile' => [ 154, 225 ] ],
						'scroll_photo_3' => [ 'label' => 'Photo 3', 'desktop' => [ 154, 225 ], 'mobile' => [ 154, 225 ] ],
						'scroll_photo_4' => [ 'label' => 'Photo 4', 'desktop' => [ 154, 225 ], 'mobile' => [ 154, 225 ] ],
						'scroll_photo_5' => [ 'label' => 'Photo 5', 'desktop' => [ 154, 225 ], 'mobile' => [ 154, 225 ] ],
						'scroll_photo_6' => [ 'label' => 'Photo 6', 'desktop' => [ 154, 225 ], 'mobile' => [ 154, 225 ] ],
						'scroll_photo_7' => [ 'label' => 'Photo 7', 'desktop' => [ 154, 225 ], 'mobile' => [ 154, 225 ] ],
						'scroll_photo_8' => [ 'label' => 'Photo 8', 'desktop' => [ 154, 225 ], 'mobile' => [ 154, 225 ] ],
					],
				],
				'our_instagram' => [
					'label'       => __( 'Our Instagram', 'seo-generator' ),
					'description' => __( 'Instagram feed integration', 'seo-generator' ),
					'import_path' => '@/widgets/about-us/our-instagram',
					'export_name' => 'OurInst',
					'props'       => '',
					'content_slots' => [
						'heading' => [ 'type' => 'text', 'max_length' => 40, 'mobile_max_length' => 30, 'ai_hint' => 'Instagram gallery heading' ],
					],
					'image_slots' => [
						'photo_1' => [ 'label' => 'Photo 1', 'desktop' => [ 212, 212 ], 'mobile' => [ 212, 212 ] ],
						'photo_2' => [ 'label' => 'Photo 2', 'desktop' => [ 212, 212 ], 'mobile' => [ 212, 212 ] ],
						'photo_3' => [ 'label' => 'Photo 3', 'desktop' => [ 212, 212 ], 'mobile' => [ 212, 212 ] ],
						'photo_4' => [ 'label' => 'Photo 4', 'desktop' => [ 212, 212 ], 'mobile' => [ 212, 212 ] ],
						'photo_5' => [ 'label' => 'Photo 5', 'desktop' => [ 212, 212 ], 'mobile' => [ 212, 212 ] ],
						'photo_6' => [ 'label' => 'Photo 6', 'desktop' => [ 212, 212 ], 'mobile' => [ 212, 212 ] ],
						'photo_7' => [ 'label' => 'Photo 7', 'desktop' => [ 212, 212 ], 'mobile' => [ 212, 212 ] ],
					],
				],
				'video_block' => [
					'label'       => __( 'Video Block', 'seo-generator' ),
					'description' => __( 'Featured video about Bravo Jewellers', 'seo-generator' ),
					'import_path' => '@/widgets/about-us/video-block',
					'export_name' => 'VideoBlock',
					'props'       => '',
					'content_slots' => [],
					'image_slots' => [
						'video_url' => [ 'label' => 'Video file (mp4)', 'desktop' => [ 1920, 1080 ], 'mobile' => [ 375, 211 ] ],
					],
				],
				'handcrafted' => [
					'label'       => __( 'Handcrafted in California', 'seo-generator' ),
					'description' => __( 'Workshop image carousel showcasing craftsmanship', 'seo-generator' ),
					'import_path' => '@widgets/handcrafted',
					'export_name' => 'Handcrafted',
					'props'       => '',
					'content_slots' => [
						'heading' => [ 'type' => 'text', 'max_length' => 55, 'mobile_max_length' => 44, 'ai_hint' => 'Heading about handcrafted jewelry and local craftsmanship' ],
					],
					'image_slots' => [
						'carousel_slide' => [ 'label' => 'Carousel slide', 'desktop' => [ 800, 600 ], 'mobile' => [ 375, 280 ] ],
					],
				],
				'lifestyle' => [
					'label'       => __( 'Lifestyle', 'seo-generator' ),
					'description' => __( 'Lifestyle imagery and context', 'seo-generator' ),
					'import_path' => '@/widgets/engagement-rings/lifestyle/Lifestyle',
					'export_name' => 'Lifestyle',
					'import_type' => 'default',
					'props'       => '',
					'content_slots' => [],
				],
			],
		],

		'team' => [
			'label'  => __( 'Team', 'seo-generator' ),
			'blocks' => [
				'our_team' => [
					'label'       => __( 'Our Team', 'seo-generator' ),
					'description' => __( 'Team member profiles and photos', 'seo-generator' ),
					'import_path' => '@/widgets/about-us/our-team',
					'export_name' => 'OurTeam',
					'props'       => '',
					'content_slots' => [
						'heading'    => [ 'type' => 'text', 'max_length' => 55,  'mobile_max_length' => 44, 'ai_hint' => 'Team section heading' ],
						'subheading' => [ 'type' => 'text', 'max_length' => 110, 'mobile_max_length' => 88, 'ai_hint' => 'Subtitle about the team expertise and dedication' ],
					],
				],
				'our_experts' => [
					'label'       => __( 'Our Experts', 'seo-generator' ),
					'description' => __( 'Expert gemologists and jewelers highlight', 'seo-generator' ),
					'import_path' => '@/widgets/diamonds/our-experts',
					'export_name' => 'OurExperts',
					'props'       => '',
					'content_slots' => [
						'heading'     => [ 'type' => 'text',     'max_length' => 55,  'mobile_max_length' => 44,  'ai_hint' => 'Heading about expert gemologists and jewelers' ],
						'description' => [ 'type' => 'textarea', 'max_length' => 275, 'mobile_max_length' => 220, 'ai_hint' => 'Brief text about expert qualifications and certifications' ],
					],
				],
				'beyond_adornment' => [
					'label'       => __( 'Beyond Adornment', 'seo-generator' ),
					'description' => __( 'Jewelry philosophy and craftsmanship section', 'seo-generator' ),
					'import_path' => '@/widgets/about-us/beyond-adornment',
					'export_name' => 'BeyondAdornment',
					'props'       => '',
					'content_slots' => [
						'heading'     => [ 'type' => 'text',     'max_length' => 55,  'mobile_max_length' => 44,  'ai_hint' => 'Heading about jewelry being more than decoration' ],
						'description' => [ 'type' => 'textarea', 'max_length' => 355, 'mobile_max_length' => 275, 'ai_hint' => 'Philosophical text about jewelry craftsmanship and meaning' ],
					],
					'image_slots' => [
						'corner_image_top_left'     => [ 'label' => 'Corner image top-left',     'desktop' => [ 460, 460 ], 'mobile' => [ 230, 230 ] ],
						'corner_image_top_right'    => [ 'label' => 'Corner image top-right',    'desktop' => [ 200, 300 ], 'mobile' => [ 120, 180 ] ],
						'corner_image_bottom_left'  => [ 'label' => 'Corner image bottom-left',  'desktop' => [ 300, 200 ], 'mobile' => [ 180, 120 ] ],
						'corner_image_bottom_right' => [ 'label' => 'Corner image bottom-right', 'desktop' => [ 400, 400 ], 'mobile' => [ 200, 200 ] ],
					],
				],
				'beyond_adornment_gem' => [
					'label'       => __( 'Beyond Adornment — Gem', 'seo-generator' ),
					'description' => __( 'Gemstone-focused continuation of Beyond Adornment', 'seo-generator' ),
					'import_path' => '@/widgets/about-us/beyond-adornment-gem',
					'export_name' => 'BeyondAdornmentGem',
					'props'       => '',
					'content_slots' => [
						'heading'     => [ 'type' => 'text',     'max_length' => 55,  'mobile_max_length' => 44,  'ai_hint' => 'Heading about gemstone quality and sourcing' ],
						'description' => [ 'type' => 'textarea', 'max_length' => 355, 'mobile_max_length' => 275, 'ai_hint' => 'Text about gemstone expertise, sourcing, and quality standards' ],
					],
				],
			],
		],

		'cta_contact' => [
			'label'  => __( 'CTA & Contact', 'seo-generator' ),
			'blocks' => [
				'book_appointment' => [
					'label'       => __( 'Book Appointment', 'seo-generator' ),
					'description' => __( 'Appointment booking section', 'seo-generator' ),
					'import_path' => '@/widgets/engagement-rings/book-appointment',
					'export_name' => 'BookAppointment',
					'props'       => '',
					'content_slots' => [
						'heading'     => [ 'type' => 'text',     'max_length' => 55,  'mobile_max_length' => 44,  'ai_hint' => 'Heading inviting to book an appointment' ],
						'description' => [ 'type' => 'textarea', 'max_length' => 220, 'mobile_max_length' => 176, 'ai_hint' => 'Text about the in-store consultation experience' ],
						'cta_text'    => [ 'type' => 'text',     'max_length' => 25,  'mobile_max_length' => 22,  'ai_hint' => 'Button text like "Book Now" or "Schedule Visit"' ],
						'cta_link'    => [ 'type' => 'text',     'max_length' => 200, 'mobile_max_length' => 200, 'ai_hint' => 'Button destination URL like "/contact" or "/appointments"' ],
					],
					'image_slots' => [
						'banner_image' => [ 'label' => 'Banner image',  'desktop' => [ 720, 636 ], 'mobile' => [ 375, 331 ] ],
						'step_icon_1'  => [ 'label' => 'Step icon 1',   'desktop' => [ 48, 48 ],   'mobile' => [ 36, 36 ] ],
						'step_icon_2'  => [ 'label' => 'Step icon 2',   'desktop' => [ 48, 48 ],   'mobile' => [ 36, 36 ] ],
						'step_icon_3'  => [ 'label' => 'Step icon 3',   'desktop' => [ 48, 48 ],   'mobile' => [ 36, 36 ] ],
						'step_icon_4'  => [ 'label' => 'Step icon 4',   'desktop' => [ 48, 48 ],   'mobile' => [ 36, 36 ] ],
						'step_icon_5'  => [ 'label' => 'Step icon 5',   'desktop' => [ 48, 48 ],   'mobile' => [ 36, 36 ] ],
						'step_icon_6'  => [ 'label' => 'Step icon 6',   'desktop' => [ 48, 48 ],   'mobile' => [ 36, 36 ] ],
					],
				],
				'financing_available' => [
					'label'       => __( 'Financing Available', 'seo-generator' ),
					'description' => __( 'Financing options section', 'seo-generator' ),
					'import_path' => '@/widgets/engagement-rings/financing-available',
					'export_name' => 'FinancingAvailable',
					'props'       => '',
					'content_slots' => [
						'heading'     => [ 'type' => 'text',     'max_length' => 55,  'mobile_max_length' => 44,  'ai_hint' => 'Heading about financing options' ],
						'description' => [ 'type' => 'textarea', 'max_length' => 275, 'mobile_max_length' => 220, 'ai_hint' => 'Text about flexible payment plans and financing' ],
					],
					'image_slots' => [
						'financing_logo_1' => [ 'label' => 'Financing logo 1', 'desktop' => [ 120, 32 ], 'mobile' => [ 120, 32 ] ],
						'financing_logo_2' => [ 'label' => 'Financing logo 2', 'desktop' => [ 140, 32 ], 'mobile' => [ 140, 32 ] ],
					],
				],
				'complete_experience' => [
					'label'       => __( 'Complete Experience', 'seo-generator' ),
					'description' => __( 'Full engagement ring experience', 'seo-generator' ),
					'import_path' => '@/widgets/engagement-rings/complete-experience',
					'export_name' => 'CompleteExperience',
					'props'       => '',
					'content_slots' => [
					'heading'     => [ 'type' => 'text',     'max_length' => 60,  'mobile_max_length' => 44,  'ai_hint' => 'Heading about the complete ring experience' ],
					'description' => [ 'type' => 'textarea', 'max_length' => 275, 'mobile_max_length' => 220, 'ai_hint' => 'Text about the full experience beyond just a ring' ],
				],
				'image_slots' => [
					'banner_image' => [ 'label' => 'Banner image', 'desktop' => [ 600, 600 ], 'mobile' => [ 375, 375 ] ],
				],
				],
				'we_here' => [
					'label'       => __( "We're Here For You", 'seo-generator' ),
					'description' => __( 'Appointment booking form with business hours', 'seo-generator' ),
					'import_path' => '@widgets/we-heare',
					'export_name' => 'WeHere',
					'props'       => '',
					'content_slots' => [
						'heading'     => [ 'type' => 'text',     'max_length' => 55,  'mobile_max_length' => 44,  'ai_hint' => 'Welcoming heading about availability and service' ],
						'description' => [ 'type' => 'textarea', 'max_length' => 220, 'mobile_max_length' => 176, 'ai_hint' => 'Brief paragraph inviting visitors to book an appointment' ],
					],
				],
				'contact_form_with_map' => [
					'label'       => __( 'Contact Form + Map', 'seo-generator' ),
					'description' => __( 'Contact form with embedded Google Map', 'seo-generator' ),
					'import_path' => '@/widgets/contacts-page/contact-form-with-map',
					'export_name' => 'ContactFormWithMap',
					'props'       => '',
					'content_slots' => [],
				],
				'covered' => [
					'label'       => __( 'Covered Section', 'seo-generator' ),
					'description' => __( 'Services coverage overview', 'seo-generator' ),
					'import_path' => '@/widgets/contacts-page/covered',
					'export_name' => 'Covered',
					'props'       => '',
					'content_slots' => [
						'heading'     => [ 'type' => 'text',     'max_length' => 55,  'mobile_max_length' => 44,  'ai_hint' => 'Heading about services coverage area' ],
						'description' => [ 'type' => 'textarea', 'max_length' => 275, 'mobile_max_length' => 220, 'ai_hint' => 'Text about service areas and coverage' ],
					],
				],
				'need_us' => [
					'label'       => __( 'Need Us', 'seo-generator' ),
					'description' => __( 'Contact info and store location', 'seo-generator' ),
					'import_path' => '@/widgets/contacts-page/need-us',
					'export_name' => 'NeedUs',
					'props'       => '',
					'content_slots' => [
						'heading' => [ 'type' => 'text', 'max_length' => 55, 'mobile_max_length' => 44, 'ai_hint' => 'Heading about how to reach the store' ],
					],
				],
				'discover' => [
					'label'       => __( 'Discover', 'seo-generator' ),
					'description' => __( 'Discover Bravo section', 'seo-generator' ),
					'import_path' => '@/widgets/contacts-page/discover',
					'export_name' => 'Discover',
					'props'       => '',
					'content_slots' => [
						'headline_1'    => [ 'type' => 'text',     'max_length' => 30,  'mobile_max_length' => 25,  'ai_hint' => 'Section 1 small headline above the title' ],
						'title_1'       => [ 'type' => 'text',     'max_length' => 60,  'mobile_max_length' => 44,  'ai_hint' => 'Section 1 main title' ],
						'body_1'        => [ 'type' => 'textarea', 'max_length' => 355, 'mobile_max_length' => 275, 'ai_hint' => 'Section 1 body text' ],
						'headline_2'    => [ 'type' => 'text',     'max_length' => 30,  'mobile_max_length' => 25,  'ai_hint' => 'Section 2 small headline above the title' ],
						'title_2'       => [ 'type' => 'text',     'max_length' => 60,  'mobile_max_length' => 44,  'ai_hint' => 'Section 2 main title' ],
						'body_2'        => [ 'type' => 'textarea', 'max_length' => 355, 'mobile_max_length' => 275, 'ai_hint' => 'Section 2 body text' ],
						'headline_3'    => [ 'type' => 'text',     'max_length' => 30,  'mobile_max_length' => 25,  'ai_hint' => 'Section 3 small headline above the title' ],
						'title_3'       => [ 'type' => 'text',     'max_length' => 60,  'mobile_max_length' => 44,  'ai_hint' => 'Section 3 main title' ],
						'body_3'        => [ 'type' => 'textarea', 'max_length' => 355, 'mobile_max_length' => 275, 'ai_hint' => 'Section 3 body text' ],
					],
					'image_slots' => [
						'banner_1' => [ 'label' => 'Section 1 banner',  'desktop' => [ 720, 714 ], 'mobile' => [ 360, 442 ] ],
						'banner_2' => [ 'label' => 'Section 2 banner',  'desktop' => [ 720, 714 ], 'mobile' => [ 360, 442 ] ],
						'banner_3' => [ 'label' => 'Section 3 banner',  'desktop' => [ 720, 714 ], 'mobile' => [ 360, 442 ] ],
					],
				],
			],
		],

		'faq' => [
			'label'  => __( 'FAQ', 'seo-generator' ),
			'blocks' => [
				'bravo_faq' => [
					'label'       => __( 'FAQ', 'seo-generator' ),
					'description' => __( 'Frequently asked questions accordion', 'seo-generator' ),
					'import_path' => '@/widgets/engagement-rings/bravo-faq',
					'export_name' => 'BravoFAQ',
					'props'       => '',
					'content_slots' => [
						'heading'    => [ 'type' => 'text', 'max_length' => 30, 'mobile_max_length' => 25, 'ai_hint' => 'FAQ section heading' ],
						'faq_q_1'    => [ 'type' => 'text',     'max_length' => 80,  'mobile_max_length' => 60,  'ai_hint' => 'FAQ question 1' ],
						'faq_a_1'    => [ 'type' => 'textarea', 'max_length' => 200, 'mobile_max_length' => 160, 'ai_hint' => 'FAQ answer 1' ],
						'faq_q_2'    => [ 'type' => 'text',     'max_length' => 80,  'mobile_max_length' => 60,  'ai_hint' => 'FAQ question 2' ],
						'faq_a_2'    => [ 'type' => 'textarea', 'max_length' => 200, 'mobile_max_length' => 160, 'ai_hint' => 'FAQ answer 2' ],
						'faq_q_3'    => [ 'type' => 'text',     'max_length' => 80,  'mobile_max_length' => 60,  'ai_hint' => 'FAQ question 3' ],
						'faq_a_3'    => [ 'type' => 'textarea', 'max_length' => 200, 'mobile_max_length' => 160, 'ai_hint' => 'FAQ answer 3' ],
						'faq_q_4'    => [ 'type' => 'text',     'max_length' => 80,  'mobile_max_length' => 60,  'ai_hint' => 'FAQ question 4' ],
						'faq_a_4'    => [ 'type' => 'textarea', 'max_length' => 200, 'mobile_max_length' => 160, 'ai_hint' => 'FAQ answer 4' ],
						'faq_q_5'    => [ 'type' => 'text',     'max_length' => 80,  'mobile_max_length' => 60,  'ai_hint' => 'FAQ question 5' ],
						'faq_a_5'    => [ 'type' => 'textarea', 'max_length' => 200, 'mobile_max_length' => 160, 'ai_hint' => 'FAQ answer 5' ],
						'faq_q_6'    => [ 'type' => 'text',     'max_length' => 80,  'mobile_max_length' => 60,  'ai_hint' => 'FAQ question 6' ],
						'faq_a_6'    => [ 'type' => 'textarea', 'max_length' => 200, 'mobile_max_length' => 160, 'ai_hint' => 'FAQ answer 6' ],
					],
				],
			],
		],

	],

	'pages' => [

		'homepage' => [
			'label'         => __( 'Homepage', 'seo-generator' ),
			'original_path' => 'src/app/page.tsx',
			'preview_route' => '/preview',
			'use_client'    => true,
			'wrapper_open'  => '',
			'wrapper_close' => '',
			'default_order' => [
				'hero_slider',
				'about_bravo',
				'featured_services',
				'shop_categories',
				'new_collection',
				'diamond_explore',
				'top_rated',
				'own_design',
				'handcrafted',
				'intro_gallery',
				'we_here',
			],
		],

		'about' => [
			'label'         => __( 'About Us', 'seo-generator' ),
			'original_path' => 'src/app/about/page.tsx',
			'preview_route' => '/preview',
			'use_client'    => true,
			'wrapper_open'  => "<div className='flex flex-col gap-[200px] max-[1439px]:gap-[132px] max-md:gap-[100px]'>",
			'wrapper_close' => '</div>',
			'default_metadata' => [
				'title'       => 'About Us - Bravo Jewellers | Our Story, Team & Mission',
				'description' => 'Discover the story behind Bravo Jewellers. Meet our expert team of jewelers, gemologists, and designers.',
			],
			'default_order' => [
				'about_menu',
				'about_hero_slider',
				'mission_statement',
				'why_custom_founders',
				'video_block',
				'piece_mind',
				'beyond_adornment',
				'beyond_adornment_gem',
				'our_team',
				'our_experts',
				'our_instagram',
				'we_here',
			],
		],

	],

];
