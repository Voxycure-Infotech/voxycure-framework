<?php

/**
 * Voxycure Framework - Functions
 *
 * Contains global helper functions for the Voxycure Framework plugin.
 *
 */

declare(strict_types=1);

namespace Voxyframe;

defined('ABSPATH') || exit;

/**
 * Namespace-aware require_once helper
 *
 * This function allows including files relative to the plugin root directory.
 *
 * @param string $file Relative path from plugin root.
 *
 * @return void
 */
function voxycure_require_once(string $file): void
{
    $path = VOXYFRAME_DIR . '/' . ltrim(str_replace('\\', '/', $file), '/');
    if (!is_file($path)) {
        return;
    }

    require_once $path;
}
