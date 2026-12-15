<?php
/** php includes/migrate.php post.html mapping.json [new-file.html] */
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    exit;
}
if ($argc < 3 || $argc > 4) {
    fwrite(STDERR, "Usage: php includes/migrate.php post.html mapping.json [new-file.html]\n");
    exit(1);
}
define('DISABLE_WP_CRON', true);
require dirname(__DIR__, 4) . '/wp-load.php';
try {
    $plan = \Voxyframe\Core\Migration::plan(file_get_contents($argv[1]),
        json_decode(file_get_contents($argv[2]), true, 32, JSON_THROW_ON_ERROR));
    echo wp_json_encode($plan['changes'], JSON_PRETTY_PRINT), PHP_EOL;
    if (isset($argv[3])) {
        $out = fopen($argv[3], 'xb');
        if (!$out || fwrite($out, $plan['content']) !== strlen($plan['content'])) {
            throw new RuntimeException('Could not create the output. Use a new writable filename.');
        }
        fclose($out);
    }
} catch (Throwable $e) {
    fwrite(STDERR, $e->getMessage() . PHP_EOL);
    exit(1);
}
