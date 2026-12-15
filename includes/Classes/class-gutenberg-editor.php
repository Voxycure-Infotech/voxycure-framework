<?php

/**
 * Gutenberg integration for the Voxycure Framework plugin.
 *
 * Handles admin interface setup and rendering for Gutenberg blocks.
 *
 * @package Voxyframe\Gutenberg
 */

declare(strict_types=1);

namespace Voxyframe\Gutenberg;

use function Voxyframe\voxycure_require_once;
voxycure_require_once('includes/Classes/gutenberg/data-store-trait.php');
voxycure_require_once('includes/Classes/gutenberg/assets-trait.php');
voxycure_require_once('includes/Classes/gutenberg/block-registration-trait.php');
voxycure_require_once('includes/Classes/gutenberg/block-editor-visibility-trait.php');
voxycure_require_once('includes/Classes/gutenberg/meta-trait.php');

/**
 * Manages the registration and handling of Gutenberg blocks.
 */
class Guten_Editor
{
    use DataStoreTrait;
    use AssetsTrait;
    use BlockRegistrationTrait;
    use BlockEditorVisibilityTrait;
    use MetaTrait;

    /**
     * Initializes hooks for the block editor.
     */
    public static function init(): void
    {
        self::set_default_icon('<svg xmlns="http://www.w3.org/2000/svg" version="1.2" viewBox="76.6 59.9 710.9 619.63" height="36" width="36"><style>.voxy-icon-blue{fill:#1d49c3}</style><path class="voxy-icon-blue" d="m428.8 295.1c-40 0.4-80.1 0.9-120.2 0.9-48.8 0.9-84.3 35.7-84.9 82.1-0.5 47.6 35.4 83.3 85.6 84.4 24.8 0.5 49.6 0.4 74.4 0.1 20.4-0.2 23.2 7.7 13.1 24.3-13.3 22-26.5 44.2-38.1 67.1-22.6 44.8-9.6 90.6 31.1 114.1 40 23 87.8 10.8 113.9-32.3 43-71 85.1-142.5 125.5-214.9 17.5-31.3 14.5-70.4-9.6-97.3-30.6-34.1-83.7-29.6-125.3-29.2-21.8 0.1-43.6 0.4-65.5 0.7z"/><path class="voxy-icon-blue" d="m698.7 237.5h-533.3c-49.1 0-88.8-39.7-88.8-88.8 0-49 39.7-88.8 88.8-88.8h533.3c49 0 88.8 39.8 88.8 88.8 0 49.1-39.8 88.8-88.8 88.8z"/></svg>');

        add_action('init', [self::class, 'register_blocks']);
        add_action('enqueue_block_assets', [self::class, 'enqueue_editor_assets']);
        add_action('enqueue_block_editor_assets', [self::class, 'enqueue_editor_scripts']);
        add_filter('allowed_block_types_all', [self::class, 'filter_allowed_block_types'], 20, 2);
    }

    /**
     * Registers all custom block types.
     */
    public static function register_blocks(): void
    {
        self::load_wp_blocks();
    }
}

Guten_Editor::init();
