<?php
/**
 * Bulk Publish Service
 *
 * Orchestrates the CSV → AI slot generation → dynamic page publish pipeline.
 *
 * @package SEOGenerator
 */

namespace SEOGenerator\Services;

defined( 'ABSPATH' ) || exit;

use SEOGenerator\Repositories\TemplateRepository;

class BulkPublishService {

	/**
	 * @var SlotContentGenerator
	 */
	private SlotContentGenerator $slot_generator;

	/**
	 * @var NextJSPageGenerator
	 */
	private NextJSPageGenerator $page_generator;

	/**
	 * @var TemplateService|null
	 */
	private ?TemplateService $template_service;

	/**
	 * @var ValidationService|null
	 */
	private ?ValidationService $validation_service;

	/**
	 * Constructor.
	 *
	 * @param SlotContentGenerator    $slot_generator      Slot content generator.
	 * @param NextJSPageGenerator     $page_generator      Page generator.
	 * @param TemplateService|null    $template_service    Template service (optional).
	 * @param ValidationService|null  $validation_service  Validation service (optional).
	 */
	public function __construct( SlotContentGenerator $slot_generator, NextJSPageGenerator $page_generator, ?TemplateService $template_service = null, ?ValidationService $validation_service = null ) {
		$this->slot_generator     = $slot_generator;
		$this->page_generator     = $page_generator;
		$this->template_service   = $template_service;
		$this->validation_service = $validation_service;
	}

	/**
	 * Process a single row from a CSV and publish a dynamic page.
	 *
	 * @param array $row            Parsed CSV row with keys: keyword, slug, page_template, blocks (optional).
	 * @param array $global_context Business settings and overrides.
	 * @return array { success: bool, message: string, slug?: string }
	 */
	public function processRow( array $row, array $global_context = [] ): array {
		$keyword       = trim( $row['keyword'] ?? '' );
		$slug          = sanitize_title( $row['slug'] ?? '' );
		$page_template = sanitize_key( $row['page_template'] ?? 'homepage' );

		if ( empty( $keyword ) ) {
			return [ 'success' => false, 'message' => 'Missing keyword.' ];
		}

		if ( empty( $slug ) ) {
			$slug = sanitize_title( $keyword );
		}

		if ( ! $this->page_generator->isSlugSafe( $slug ) ) {
			return [ 'success' => false, 'message' => "Slug \"{$slug}\" is reserved." ];
		}

		// Determine block order: try DB template first, then config fallback.
		$template_id = null;
		if ( ! empty( $row['blocks'] ) ) {
			$block_order = array_map( 'trim', explode( ',', $row['blocks'] ) );
		} else {
			$block_order = [];

			// Try DB template.
			if ( $this->template_service ) {
				$db_template = $this->template_service->getBySlug( $page_template );
				if ( $db_template ) {
					$block_order = $db_template['block_order'] ?? [];
					$template_id = (int) $db_template['id'];
				}
			}

			// Fallback to config.
			if ( empty( $block_order ) ) {
				$block_order = $this->page_generator->getDefaultOrder( $page_template );
			}
		}

		if ( empty( $block_order ) ) {
			$block_order = $this->page_generator->getDefaultOrder( 'homepage' );
		}

		// Build generation context.
		$context = array_merge( $global_context, [
			'focus_keyword' => $keyword,
			'page_title'    => ucwords( $keyword ),
		] );

		// Generate slot content via AI (passes template_id for rule overrides).
		try {
			$slot_content = $this->slot_generator->generateForPage( $block_order, $context, $template_id );
		} catch ( \Exception $e ) {
			error_log( "[SEO Generator] Slot generation failed for '{$keyword}': " . $e->getMessage() );
			$slot_content = [];
		}

		// Bail if AI generation returned nothing.
		if ( empty( $slot_content ) ) {
			return [ 'success' => false, 'message' => "AI content generation returned empty results for \"{$keyword}\"." ];
		}

		// Post-generation auto-fix + validation (if ValidationService available).
		$validation_issues = [];
		if ( $this->validation_service ) {
			// Auto-fix: truncate over-limit slots where over_limit_action = 'truncate'.
			$fix_result   = $this->validation_service->autoFix( $slot_content, $block_order, $template_id );
			$slot_content = $fix_result['fixed'];

			// Validate the fixed content.
			$validation_result = $this->validation_service->validatePage(
				$slot_content,
				$block_order,
				$template_id,
				$keyword
			);

			if ( $validation_result->hasErrors() ) {
				return [
					'success'           => false,
					'message'           => 'Validation failed: content violates block rules.',
					'validation_issues' => $validation_result->toArray()['issues'],
				];
			}

			if ( ! empty( $validation_result->issues ) ) {
				$validation_issues = $validation_result->toArray()['issues'];
			}
		}

		// Generate SEO metadata via AI.
		try {
			$metadata = $this->slot_generator->generateMetadata( $context );
		} catch ( \Exception $e ) {
			error_log( "[SEO Generator] Metadata generation failed for '{$keyword}': " . $e->getMessage() );
			$metadata = null;
		}

		// Resolve image overrides from block rules.
		$image_content = [];
		if ( $template_id ) {
			$rule_service = new BlockRuleService(
				new \SEOGenerator\Repositories\BlockRuleProfileRepository(),
				new \SEOGenerator\Repositories\TemplateBlockOverrideRepository()
			);
			foreach ( $block_order as $bid ) {
				$img_specs = $rule_service->getResolvedImageSpecs( $bid, $template_id );
				foreach ( $img_specs as $key => $spec ) {
					if ( ! empty( $spec['url'] ) ) {
						if ( ! isset( $image_content[ $bid ] ) ) {
							$image_content[ $bid ] = [];
						}
						$image_content[ $bid ][ $key ] = $spec['url'];
					}
				}
			}
		}

		// Publish the dynamic page.
		$result = $this->page_generator->publish(
			$page_template,
			$block_order,
			$slug,
			$slot_content,
			$metadata,
			$image_content
		);

		if ( $result['success'] ) {
			$result['slug'] = $slug;

			// Create a WordPress seo-page post so it appears in the admin list.
			$post_id = $this->createWordPressPost( $keyword, $slug, $page_template, $slot_content, $metadata, $template_id );
			if ( $post_id ) {
				$result['post_id'] = $post_id;
			}
		}

		if ( ! empty( $validation_issues ) ) {
			$result['validation_issues'] = $validation_issues;
		}

		return $result;
	}

	/**
	 * Create a WordPress seo-page post to track the published dynamic page.
	 *
	 * @param string     $keyword       Focus keyword (used as title).
	 * @param string     $slug          URL slug.
	 * @param string     $page_template Template slug.
	 * @param array      $slot_content  AI-generated slot content.
	 * @param array|null $metadata      SEO metadata.
	 * @param int|null   $template_id   Template ID.
	 * @return int|false Post ID on success, false on failure.
	 */
	private function createWordPressPost( string $keyword, string $slug, string $page_template, array $slot_content, ?array $metadata, ?int $template_id ): int|false {
		// Check if a post with this slug already exists.
		$existing = get_page_by_path( $slug, OBJECT, 'seo-page' );
		if ( $existing ) {
			// Update existing post meta and return its ID.
			update_post_meta( $existing->ID, '_seo_dynamic_slug', $slug );
			update_post_meta( $existing->ID, '_seo_page_template', $page_template );
			if ( $template_id ) {
				update_post_meta( $existing->ID, '_seo_template_id', $template_id );
			}
			if ( $metadata ) {
				if ( ! empty( $metadata['title'] ) ) {
					update_post_meta( $existing->ID, '_seo_meta_title', $metadata['title'] );
				}
				if ( ! empty( $metadata['description'] ) ) {
					update_post_meta( $existing->ID, '_seo_meta_description', $metadata['description'] );
				}
			}
			return $existing->ID;
		}

		$title = ucwords( $keyword );

		$post_data = [
			'post_type'   => 'seo-page',
			'post_status' => 'publish',
			'post_title'  => $title,
			'post_name'   => $slug,
			'post_author' => get_current_user_id() ?: 1,
		];

		$post_id = wp_insert_post( $post_data, true );

		if ( is_wp_error( $post_id ) ) {
			error_log( "[SEO Generator] Failed to create WP post for '{$keyword}': " . $post_id->get_error_message() );
			return false;
		}

		// Store metadata on the post for reference.
		update_post_meta( $post_id, '_seo_dynamic_slug', $slug );
		update_post_meta( $post_id, '_seo_page_template', $page_template );
		if ( $template_id ) {
			update_post_meta( $post_id, '_seo_template_id', $template_id );
		}
		if ( $metadata ) {
			if ( ! empty( $metadata['title'] ) ) {
				update_post_meta( $post_id, '_seo_meta_title', $metadata['title'] );
			}
			if ( ! empty( $metadata['description'] ) ) {
				update_post_meta( $post_id, '_seo_meta_description', $metadata['description'] );
			}
		}

		return $post_id;
	}

	/**
	 * Queue a batch of CSV rows for background processing.
	 *
	 * @param array $rows           Array of parsed CSV rows.
	 * @param array $global_context Business settings.
	 * @return array { queued: int, errors: string[] }
	 */
	public function queueBatch( array $rows, array $global_context = [] ): array {
		$queue  = new GenerationQueue();
		$queued = 0;
		$errors = [];

		foreach ( $rows as $index => $row ) {
			$keyword = trim( $row['keyword'] ?? '' );
			$slug    = sanitize_title( $row['slug'] ?? '' );

			if ( empty( $keyword ) ) {
				$errors[] = "Row " . ( $index + 1 ) . ": Missing keyword.";
				continue;
			}

			if ( empty( $slug ) ) {
				$slug = sanitize_title( $keyword );
			}

			$success = $queue->queueDynamicPublish( $index, [
				'keyword'       => $keyword,
				'slug'          => $slug,
				'page_template' => $row['page_template'] ?? 'homepage',
				'blocks'        => $row['blocks'] ?? '',
				'context'       => $global_context,
			] );

			if ( $success ) {
				$queued++;
			} else {
				$errors[] = "Row " . ( $index + 1 ) . ": Already queued.";
			}
		}

		return [
			'queued' => $queued,
			'errors' => $errors,
		];
	}

	/**
	 * Process a single queued dynamic publish job (called by cron).
	 *
	 * @param array $job_data The job data from the queue item.
	 * @return array Result with success/error.
	 */
	public function processQueuedJob( array $job_data ): array {
		return $this->processRow( $job_data, $job_data['context'] ?? [] );
	}
}
