<?php
/** Shared blog data helpers. */
$blogDataPath = dirname(__DIR__) . '/data/blog.json';
$blogPosts = [];
if (is_readable($blogDataPath)) {
    $blogJson = file_get_contents($blogDataPath);
    $decodedBlogPosts = json_decode($blogJson, true);
    if (is_array($decodedBlogPosts)) {
        $blogPosts = $decodedBlogPosts;
    }
}

function blog_h($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function blog_url($post)
{
    return 'blog-detail.php?slug=' . rawurlencode(isset($post['slug']) ? $post['slug'] : '');
}

function blog_find_post($posts, $slug)
{
    foreach ($posts as $post) {
        if (isset($post['slug']) && $post['slug'] === $slug) {
            return $post;
        }
    }
    return null;
}
?>
