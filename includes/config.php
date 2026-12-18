<?php
declare(strict_types=1);

if (!defined('YOLANDA_ROOT')) {
    define('YOLANDA_ROOT', dirname(__DIR__));
}

/** @return array<int, array<string, mixed>> */
function yolanda_posts(): array
{
    static $posts = null;
    if ($posts === null) {
        $posts = require YOLANDA_ROOT . '/includes/posts.php';
    }
    return $posts;
}

/** @return array<string, mixed>|null */
function yolanda_find_post(string $slug): ?array
{
    foreach (yolanda_posts() as $post) {
        if (($post['slug'] ?? '') === $slug) {
            return $post;
        }
    }
    return null;
}

/** @return array<int, array<string, mixed>> */
function yolanda_posts_newest(): array
{
    $posts = yolanda_posts();
    usort($posts, static function (array $a, array $b): int {
        return strcmp((string) ($b['date'] ?? ''), (string) ($a['date'] ?? ''));
    });
    return $posts;
}

function yolanda_e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Asset / page base path.
 * $depth: 0 = site root, 1 = blogs/
 */
function yolanda_base(int $depth = 0): string
{
    return $depth > 0 ? str_repeat('../', $depth) : '';
}
