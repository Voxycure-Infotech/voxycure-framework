<?php

declare(strict_types=1);

namespace Voxyframe\Gutenberg;

/**
 * Shared state container for Gutenberg editor traits.
 */
trait DataStoreTrait
{
    /**
     * Holds block data for localization.
     *
     * @var array<string, array<string, mixed>>
     */
    protected static array $block_js_data = [];

    /**
     * Stores the default SVG icon used by custom blocks.
     */
    protected static string $default_icon = '';

    protected static function set_block_js_entry(string $block_id, array $data): void
    {
        self::$block_js_data[$block_id] = $data;
    }

    protected static function get_block_js_data(): array
    {
        return self::$block_js_data;
    }

    protected static function set_default_icon(string $icon_svg): void
    {
        self::$default_icon = $icon_svg;
    }

    protected static function get_default_icon(): string
    {
        return self::$default_icon;
    }
}
