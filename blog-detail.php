<?php
    require_once(__DIR__ . '/includes/blog-data.php');
    $slug = isset($_GET['slug']) ? preg_replace('/[^a-z0-9-]/', '', strtolower($_GET['slug'])) : '';
    $post = $slug === '' && !empty($blogPosts) ? $blogPosts[0] : blog_find_post($blogPosts, $slug);
    if (!$post) { http_response_code(404); }
    $postTitle = $post ? $post['title'] : 'Article not found';
    $seo = [
        'title' => $postTitle . ' | Devotion Technologies Blog',
        'description' => $post ? $post['excerpt'] : 'The requested article could not be found.',
        'keywords' => $post ? implode(', ', $post['tags']) : 'Devotion Technologies blog',
        'author' => $post ? $post['author'] : 'Devotion Technologies'
    ];
    include_once('elements/header.php');
    if (!$post) {
        echo '<main class="container" style="padding:80px 0"><h1>Article not found</h1><p>This article may have moved or the link may be incorrect.</p><a href="blog.php">Browse all blogs</a></main>';
        include_once('elements/footer.php');
        return;
    }
    $postIndex = 0;
    foreach ($blogPosts as $index => $item) { if ($item['slug'] === $post['slug']) { $postIndex = $index; break; } }
    $previousPost = $blogPosts[($postIndex + count($blogPosts) - 1) % count($blogPosts)];
    $nextPost = $blogPosts[($postIndex + 1) % count($blogPosts)];
    $relatedPosts = array_values(array_filter($blogPosts, function ($item) use ($post) { return $item['slug'] !== $post['slug']; }));
?>

<style>
 
    a {
        text-decoration: none;
        color: inherit;
    }

    img {
        max-width: 100%;
        display: block;
        object-fit: cover;
    }

    /* BREADCRUMB / TITLE BAND */
    .title-band {
        background: #f6f6f8;
        padding: 28px 0;
        border-bottom: 1px solid #e8e8ee;
    }

    .breadcrumb {
        font-size: 1rem;
        color: #6b7280;
        margin-bottom: 14px;
    }

    .breadcrumb a {
        color: #6b7280;
    }

    .breadcrumb a:hover {
        color: #ab8139;
    }

    .breadcrumb .sep {
        margin: 0 8px;
        color: #c7c9d4;
    }

    .breadcrumb .current {
        color: #ab8139;
        font-weight: 600;
    }

    .post-cat {
        display: inline-block;
        background: #ab8139;
        color: #fff;
        font-size: 0.8rem;
        font-weight: 800;
        padding: 5px 14px;
        border-radius: 20px;
        margin-bottom: 16px;
        letter-spacing: 0.4px;
    }

    .title-band h1 {
        font-size: 34px;
        font-weight: 800;
        max-width: 820px;
        line-height: 1.3;
        margin-bottom: 18px;
    }

    .post-meta-row {
        display: flex;
        align-items: center;
        gap: 16px;
        flex-wrap: wrap;
    }

    .post-meta-row .author {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: #ab8139;
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        font-size: 14px;
    }

    .author-name {
        font-size: 1rem;
        font-weight: 700;
    }

    .author-role {
        font-size: 0.7rem;
        color: #6b7280;
    }

    .meta-sep {
        color: #ab8139;
        font-size: 2rem;
    }

    .meta-item {
        font-size: 1rem;
        color: #6b7280;
    }

    /* FEATURED IMAGE */
    .featured-image {
        margin: 36px 0 8px;
        border-radius: 14px;
        overflow: hidden;
    }

    .featured-image img {
        width: 100%;
        height: 420px;
        object-fit: cover;
    }

    .image-caption {
        font-size: 1rem;
        color: #6b7280;
        text-align: center;
        margin-bottom: 40px;
        font-style: italic;
    }

    /* LAYOUT */
    .layout {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 52px;
        padding-bottom: 80px;
        align-items: start;
    }

    /* ARTICLE BODY */
    .article-body p {
        font-size: 1rem;
        color: #33384a;
        margin-bottom: 22px;
    }

    .article-body h2 {
        font-size: 24px;
        font-weight: 800;
        margin: 38px 0 16px;
    }

    .article-body h3 {
        font-size: 19px;
        font-weight: 800;
        margin: 30px 0 14px;
    }

    .article-body ul,
    .article-body ol {
        margin: 0 0 22px 22px;
        color: #33384a;
        font-size: 1rem;
    }

    .article-body li {
        margin-bottom: 10px;
    }

    .article-body blockquote {
        border-left: 4px solid #ab8139;
        background: #f6f6f8;
        padding: 22px 26px;
        border-radius: 0 10px 10px 0;
        margin: 30px 0;
        font-size: 17.5px;
        font-weight: 600;
        font-style: italic;
        color: #1a1d29;
    }

    .article-body blockquote span {
        display: block;
        margin-top: 10px;
        font-size: 1rem;
        font-weight: 600;
        color: #ab8139;
        font-style: normal;
    }

    .inline-image {
        margin: 32px 0;
        border-radius: 12px;
        overflow: hidden;
    }

    .inline-image img {
        width: 100%;
        height: 280px;
        object-fit: cover;
    }

    .highlight-box {
        background: #fbf6ee;
        border: 1px solid #ecd9b6;
        border-radius: 12px;
        padding: 24px 26px;
        margin: 32px 0;
    }

    .highlight-box h4 {
        font-size: 15px;
        font-weight: 800;
        color: #8a672c;
        margin-bottom: 12px;
    }

    .highlight-box p {
        margin-bottom: 0;
        font-size: 1rem;
    }

    /* TAGS + SHARE */
    .tags-share {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 20px;
        padding: 28px 0;
        margin-top: 10px;
        border-top: 1px solid #e8e8ee;
        border-bottom: 1px solid #e8e8ee;
    }

    .post-tags {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    .tag {
        font-size: 12.5px;
        font-weight: 600;
        padding: 7px 14px;
        border-radius: 20px;
        background: #f6f6f8;
        border: 1px solid #e8e8ee;
        color: #1a1d29;
    }

    .tag:hover {
        background: #ab8139;
        border-color: #ab8139;
        color: #fff;
    }

    .share-row {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .share-row span {
        font-size: 13px;
        color: #6b7280;
        font-weight: 600;
        margin-right: 4px;
    }

    .share-icon {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: #f6f6f8;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        font-weight: 700;
        color: #1a1d29;
        border: 1px solid #e8e8ee;
    }

    .share-icon:hover {
        background: #ab8139;
        color: #fff;
        border-color: #ab8139;
    }

    /* AUTHOR BOX */
    .author-box {
        display: flex;
        gap: 22px;
        background: #f6f6f8;
        border-radius: 14px;
        padding: 28px;
        margin: 36px 0;
        align-items: flex-start;
    }

    .author-box .avatar {
        width: 64px;
        height: 64px;
        font-size: 20px;
        flex-shrink: 0;
    }

    .author-box h4 {
        font-size: 16.5px;
        font-weight: 800;
        margin-bottom: 4px;
    }

    .author-box .role {
        font-size: 13px;
        color: #ab8139;
        font-weight: 700;
        margin-bottom: 10px;
    }

    .author-box p {
        font-size: 1rem;
        color: #6b7280;
        margin-bottom: 0;
    }

    /* PREV/NEXT NAV */
    .post-nav {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        margin: 40px 0;
    }

    .post-nav a {
        border: 1px solid #e8e8ee;
        border-radius: 12px;
        padding: 20px;
        display: block;
    }

    .post-nav a:hover {
        border-color: #ab8139;
    }

    .post-nav .direction {
        font-size: 12px;
        color: #ab8139;
        font-weight: 800;
        margin-bottom: 8px;
        letter-spacing: 0.4px;
    }

    .post-nav .title {
        font-size: 0.9rem;
        font-weight: 700;
        line-height: 1.4;
    }

    .post-nav.next {
        text-align: right;
    }

    /* COMMENTS */
    .comments-section h3 {
        font-size: 20px;
        font-weight: 800;
        margin-bottom: 24px;
    }

    .comment {
        display: flex;
        gap: 16px;
        margin-bottom: 26px;
    }

    .comment-body {
        flex: 1;
        border-bottom: 1px solid #e8e8ee;
        padding-bottom: 22px;
    }

    .comment-head {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 8px;
    }

    .comment-head strong {
        font-size: 1rem;
    }

    .comment-head span {
        font-size: 1rem;
        color: #6b7280;
    }

    .comment-body p {
        font-size: 1rem;
        color: #33384a;
        margin-bottom: 8px;
    }

    .comment-reply {
        font-size: 12.5px;
        font-weight: 700;
        color: #ab8139;
    }

    .comment-form {
        margin-top: 32px;
    }

    .comment-form h4 {
        font-size: 16px;
        font-weight: 800;
        margin-bottom: 16px;
    }

    .comment-form textarea,
    .comment-form input {
        width: 100%;
        border: 1px solid #e8e8ee;
        border-radius: 8px;
        padding: 13px 16px;
        font-size: 14px;
        font-family: inherit;
        margin-bottom: 14px;
        outline: none;
    }

    .comment-form textarea {
        min-height: 110px;
        resize: vertical;
    }

    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 14px;
    }

    .comment-form button {
        background: #ab8139;
        color: #fff;
        border: none;
        padding: 13px 28px;
        border-radius: 8px;
        font-weight: 700;
        font-size: 14px;
        cursor: pointer;
    }

    .comment-form button:hover {
        background: #8a672c;
    }

    /* SIDEBAR (reuse) */
    .sidebar-block {
        background: #f6f6f8;
        border-radius: 12px;
        padding: 26px;
        margin-bottom: 28px;
    }

    .sidebar-block h4 {
        font-size: 15.5px;
        font-weight: 800;
        margin-bottom: 18px;
    }

    .cat-list {
        list-style: none;
        display: flex;
        flex-direction: column;
        gap: 2px;
        padding-left: 0px;
    }

    .cat-list li a {
        display: flex;
        justify-content: space-between;
        padding: 10px 0;
        font-size: 1rem;
        border-bottom: 1px solid #e8e8ee;
    }

    .cat-list li:last-child a {
        border-bottom: none;
    }

    .cat-list li a:hover {
        color: #ab8139;
    }

    .cat-list li a span {
        color: #6b7280;
        font-size: 1rem;
    }

    .popular-post {
        display: flex;
        gap: 14px;
        margin-bottom: 18px;
    }

    .popular-post:last-child {
        margin-bottom: 0;
    }

    .popular-post img {
        width: 70px;
        height: 70px;
        border-radius: 8px;
        flex-shrink: 0;
    }

    .popular-post h5 {
        font-size: 1rem;
        font-weight: 700;
        line-height: 1.4;
        margin-bottom: 6px;
    }

    .popular-post span {
        font-size: 12px;
        color: #6b7280;
    }

    .toc-list {
        list-style: none;
        display: flex;
        flex-direction: column;
        gap: 12px;
        padding-left: 0px;
    }


    .toc-list a {
        font-size: 1rem;
        color: #6b7280;
        display: flex;
        gap: 10px;
    }

    .toc-list a:hover {
        color: #ab8139;
    }

    .toc-list .num {
        color: #ab8139;
        font-weight: 800;
    }

    .cta-block {
        background: var(--light-blue);
        color: #fff;
        border-radius: 12px;
        padding: 30px 26px;
        text-align: center;
    }

    .cta-block h4 {
        font-size: 17px;
        font-weight: 800;
        margin-bottom: 10px;
    }

    .cta-block p {
        font-size: 1rem;
        color: #b7b9ca;
        margin-bottom: 20px;
    }

    .cta-block button {
        background: #ab8139;
        color: #fff;
        border: none;
        padding: 12px 26px;
        border-radius: 8px;
        font-weight: 700;
        font-size: 1rem;
        width: 100%;
        cursor: pointer;
    }

    .cta-block button:hover {
        background: #8a672c;
    }

    /* RELATED POSTS */
    .related {
        padding: 60px 0 80px;
        background: #f6f6f8;
    }

    .related .section-label {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 32px;
    }

    .related .section-label span {
        font-size: 1rem;
        font-weight: 800;
        color: #ab8139;
        letter-spacing: 0.5px;
        text-transform: uppercase;
    }

    .related .section-label::after {
        content: "";
        flex: 1;
        height: 1px;
        background: #e8e8ee;
    }

    .related-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 26px;
    }

    .rcard {
        background: #fff;
        border-radius: 12px;
        overflow: hidden;
        border: 1px solid #e8e8ee;
    }

    .rcard:hover {
        box-shadow: 0 14px 28px rgba(10, 12, 30, 0.08);
    }

    .rcard img {
        height: 170px;
        width: 100%;
    }

    .rcard-body {
        padding: 18px 20px 22px;
    }

    .rcard-cat {
        font-size: 0.8rem;
        font-weight: 800;
        color: #ab8139;
        text-transform: uppercase;
        margin-bottom: 8px;
    }

    .rcard h5 {
        font-size: 1rem;
        font-weight: 800;
        line-height: 1.4;
        margin-bottom: 10px;
    }

    .rcard .meta-item {
        font-size: 1rem;
    }

    @media (max-width:900px) {
        .layout {
            grid-template-columns: 1fr;
        }

        .related-grid {
            grid-template-columns: 1fr 1fr;
        }

        .nav-links {
            display: none;
        }

        .form-row {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width:600px) {
        .title-band h1 {
            font-size: 26px;
        }

        .related-grid {
            grid-template-columns: 1fr;
        }

        .post-nav {
            grid-template-columns: 1fr;
        }

        .featured-image img {
            height: 240px;
        }
    }
</style>

<!-- TITLE BAND -->
<section class="title-band">
    <div class="container">
        <div class="breadcrumb"><a href="index.php">Home</a><span class="sep">/</span><a href="blog.php">Blog</a><span class="sep">/</span><span class="current"><?= blog_h($post['category']) ?></span></div>
        <span class="post-cat"><?= blog_h($post['category']) ?></span>
        <h1><?= blog_h($post['title']) ?></h1>
        <div class="post-meta-row">
            <div class="author"><div class="avatar"><?= blog_h($post['initials']) ?></div><div><div class="author-name"><?= blog_h($post['author']) ?></div><div class="author-role"><?= blog_h($post['role']) ?></div></div></div>
            <span class="meta-sep">·</span><span class="meta-item"><?= blog_h(date('F j, Y', strtotime($post['date']))) ?></span>
            <span class="meta-sep">·</span><span class="meta-item"><?= blog_h($post['read_time']) ?></span>
        </div>
    </div>
</section>
<div class="container">
    <div class="featured-image"><img src="<?= blog_h($post['image']) ?>" alt="<?= blog_h($post['alt']) ?>"></div>
    <p class="image-caption"><?= blog_h($post['excerpt']) ?></p>
    <div class="layout">
        <article class="article-body">
            <?= $post['body'] ?>
            <div class="tags-share">
                <div class="post-tags"><?php foreach ($post['tags'] as $tag): ?><span class="tag"><?= blog_h($tag) ?></span><?php endforeach; ?></div>
                <div class="share-row"><span>Share:</span><a class="share-icon" target="_blank" rel="noopener" href="https://www.linkedin.com/sharing/share-offsite/?url=<?= rawurlencode('http://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']) ?>" aria-label="Share on LinkedIn">in</a><a class="share-icon" target="_blank" rel="noopener" href="https://www.facebook.com/sharer/sharer.php?u=<?= rawurlencode('http://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']) ?>" aria-label="Share on Facebook">f</a></div>
            </div>
            <div class="author-box"><div class="avatar"><?= blog_h($post['initials']) ?></div><div><h4><?= blog_h($post['author']) ?></h4><div class="role"><?= blog_h($post['role']) ?>, Devotion Technologies</div><p>Our team shares practical guidance from the work of designing, building, and supporting digital products and technology systems.</p></div></div>
            <div class="post-nav">
                <a href="<?= blog_h(blog_url($previousPost)) ?>" class="prev"><div class="direction">← Previous Article</div><div class="title"><?= blog_h($previousPost['title']) ?></div></a>
                <a href="<?= blog_h(blog_url($nextPost)) ?>" class="next"><div class="direction">Next Article →</div><div class="title"><?= blog_h($nextPost['title']) ?></div></a>
            </div>
        </article>
        <aside>
            <div class="sidebar-block"><h4>On This Page</h4><ul class="toc-list"><?php foreach ($post['toc'] as $index => $item): ?><li><a href="#<?= blog_h($item['id']) ?>"><span class="num"><?= sprintf('%02d', $index + 1) ?></span><?= blog_h($item['title']) ?></a></li><?php endforeach; ?></ul></div>
            <div class="sidebar-block"><h4>More Articles</h4><?php foreach (array_slice($relatedPosts, 0, 3) as $item): ?><a class="popular-post" href="<?= blog_h(blog_url($item)) ?>"><img src="<?= blog_h($item['image']) ?>" alt="" loading="lazy"><div><h5><?= blog_h($item['title']) ?></h5><span><?= blog_h(date('M j, Y', strtotime($item['date']))) ?></span></div></a><?php endforeach; ?></div>
            <div class="cta-block"><h4>Need IT support?</h4><p>Talk to our team about a free infrastructure assessment.</p><a href="contact.php" class="load-more">Book A Free Call</a></div>
        </aside>
    </div>
</div>
<section class="related"><div class="container"><div class="section-label"><span>Related Articles</span></div><div class="related-grid">
    <?php foreach (array_slice($relatedPosts, 0, 3) as $item): ?>
        <a class="rcard" href="<?= blog_h(blog_url($item)) ?>"><img src="<?= blog_h($item['image']) ?>" alt="<?= blog_h($item['alt']) ?>" loading="lazy"><div class="rcard-body"><div class="rcard-cat"><?= blog_h($item['category']) ?></div><h5><?= blog_h($item['title']) ?></h5><span class="meta-item"><?= blog_h(date('M j, Y', strtotime($item['date']))) ?> · <?= blog_h($item['read_time']) ?></span></div></a>
    <?php endforeach; ?>
</div></div></section>
<?php
include_once('elements/faqs.php');
include_once('elements/footer.php');
?>