<?php
    $seo = [
        'title' => 'Devotion Technologies Blog | Latest Technology Insights & Industry Updates',
        'description' => 'Stay updated with Devotion Technologies blogs covering the latest trends in software development, web technologies, digital transformation, IT solutions, and industry insights.',
        'keywords' => 'Devotion Technologies blog, technology insights, software development blog, web development trends, IT solutions blog, digital transformation',
        'author' => 'Devotion Technologies'
    ];
    require_once(__DIR__ . '/includes/blog-data.php');
    $selectedCategory = isset($_GET['category']) ? trim($_GET['category']) : '';
    $visibleBlogPosts = $selectedCategory === '' ? $blogPosts : array_values(array_filter($blogPosts, function ($post) use ($selectedCategory) { return strcasecmp($post['category'], $selectedCategory) === 0; }));
    $postsPerPage = 6;
    $totalPages = max(1, (int) ceil(count($visibleBlogPosts) / $postsPerPage));
    $currentPage = isset($_GET['page']) ? max(1, (int) $_GET['page']) : 1;
    $currentPage = min($currentPage, $totalPages);
    $pagePosts = array_slice($visibleBlogPosts, ($currentPage - 1) * $postsPerPage, $postsPerPage);
    include_once('elements/header.php');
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

    /* LAYOUT */
    .layout {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 52px;
        padding: 60px 0 80px;
        align-items: start;
    }

    .section-label {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 32px;
    }

    .section-label span {
        font-size: 1rem;
        font-weight: 800;
        color: #ab8139;
        letter-spacing: 0.5px;
        text-transform: uppercase;
    }

    .section-label::after {
        content: "";
        flex: 1;
        height: 1px;
        background: #e8e8ee;
    }

    /* ARTICLE ROWS */
    .article-row {
        display: grid;
        grid-template-columns: 220px 1fr;
        gap: 24px;
        padding: 28px 0;
        border-bottom: 1px solid #e8e8ee;
    }

    .article-row:first-child {
        padding-top: 0;
    }

    .article-row img {
        border-radius: 10px;
        aspect-ratio: 4/3;
        width: 100%;
    }

    .article-cat {
        font-size: 0.9rem;
        font-weight: 600;
        color: #ab8139;
        letter-spacing: 0.4px;
        margin-bottom: 8px;
        text-transform: uppercase;
    }

    .article-row h3 {
        font-size: 19px;
        font-weight: 800;
        line-height: 1.35;
        margin-bottom: 10px;
    }

    .article-row h3:hover {
        color: #ab8139;
    }

    .article-row p {
        font-size: 1rem;
        color: #6b7280;
        margin-bottom: 14px;
    }

    .article-meta {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 1rem;
        color: #6b7280;
    }

    .article-meta .dot {
        width: 6px;
        height: 6px;
        background: #6b7280;
        border-radius: 50%;
    }

    .avatar-sm {
        width: 30px;
        height: 30px;
        border-radius: 50%;
        background: #ab8139;
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 10.5px;
        font-weight: 800;
    }

    .load-more {
        display: block;
        text-align: center;
        margin-top: 20px;
        padding: 14px;
        border: 1.5px solid #ab8139;
        color: #ab8139;
        border-radius: 8px;
        font-weight: 700;
        font-size: 14px;
    }

    .load-more:hover {
        background: #ab8139;
        color: #fff;
    }

    .blog-pagination {
        display: flex;
        justify-content: center;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
        margin-top: 28px;
    }

    .blog-pagination a,
    .blog-pagination span {
        min-width: 42px;
        padding: 10px 14px;
        border: 1px solid #e8e8ee;
        border-radius: 8px;
        color: #1a1d29;
        text-align: center;
        font-weight: 700;
    }

    .blog-pagination a:hover,
    .blog-pagination .current-page {
        background: #ab8139;
        border-color: #ab8139;
        color: #fff;
    }

    /* SIDEBAR */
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
    }

    .cat-list li a {
        display: flex;
        justify-content: space-between;
        padding: 10px 0;
        font-size: 1rem;
        border-bottom: 1px solid #e8e8ee;
        color: #1a1d29;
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
        font-size: 1rem;
        color: #6b7280;
    }

    .tag-cloud {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }

    .tag {
        font-size: 0.8rem;
        font-weight: 600;
        padding: 7px 14px;
        border-radius: 20px;
        background: #fff;
        border: 1px solid #e8e8ee;
        color: #1a1d29;
    }

    .tag:hover {
        background: #ab8139;
        border-color: #ab8139;
        color: #fff;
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
        font-size: 13.5px;
        width: 100%;
        cursor: pointer;
    }

    .cta-block button:hover {
        background: #8a672c;
    }


    @media (max-width:900px) {
        .layout {
            grid-template-columns: 1fr;
        }

        .hero {
            height: 360px;
        }
    }

    @media (max-width:600px) {
        .article-row {
            grid-template-columns: 1fr;
        }

        .hero-content h1 {
            font-size: 28px;
        }
    }
</style>

<!-- IMAGE HERO -->
<section class="top-banner-background" style="background-image: url('assets/images/banner-img.png');">
    <div>
        <h1 class="mb-0 text-center">Our Blogs</h1>
        <p class="text-black text-center mt-2">
            Discover valuable insights, expert advice, and the latest trends in technology, development, and digital solutions through our informative blogs.
        </p>
    </div>
</section>

<div class="container">
    <div class="layout">

        <!-- MAIN ARTICLE LIST -->
        <div>
            <div class="section-label" id="latest-articles"><span><?= $selectedCategory !== "" ? blog_h($selectedCategory) : "Latest Articles" ?></span></div>
            <?php foreach ($pagePosts as $post): ?>
                <article class="article-row">
                    <a href="<?= blog_h(blog_url($post)) ?>" aria-label="Read <?= blog_h($post['title']) ?>">
                        <img src="<?= blog_h($post['image']) ?>" alt="<?= blog_h($post['alt']) ?>" loading="lazy">
                    </a>
                    <div>
                        <div class="article-cat"><?= blog_h($post['category']) ?></div>
                        <h3><a href="<?= blog_h(blog_url($post)) ?>"><?= blog_h($post['title']) ?></a></h3>
                        <p><?= blog_h($post['excerpt']) ?></p>
                        <div class="article-meta">
                            <div class="avatar-sm"><?= blog_h($post['initials']) ?></div>
                            <span><?= blog_h($post['author']) ?></span><span class="dot"></span>
                            <span><?= blog_h(date('M j, Y', strtotime($post['date']))) ?></span><span class="dot"></span>
                            <span><?= blog_h($post['read_time']) ?></span>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
            <?php if (!$visibleBlogPosts): ?><p>No articles are currently available in this category.</p><?php endif; ?>
            <?php if ($totalPages > 1): ?>
                <nav class="blog-pagination" aria-label="Blog pages">
                    <?php if ($currentPage > 1): ?>
                        <a href="?<?= http_build_query(array_filter(['category' => $selectedCategory, 'page' => $currentPage - 1], function ($value) { return $value !== ''; })) ?>" aria-label="Previous page">&laquo;</a>
                    <?php endif; ?>
                    <?php for ($pageNumber = 1; $pageNumber <= $totalPages; $pageNumber++): ?>
                        <?php if ($pageNumber === $currentPage): ?>
                            <span class="current-page" aria-current="page"><?= $pageNumber ?></span>
                        <?php else: ?>
                            <a href="?<?= http_build_query(array_filter(['category' => $selectedCategory, 'page' => $pageNumber], function ($value) { return $value !== ''; })) ?>" aria-label="Page <?= $pageNumber ?>"><?= $pageNumber ?></a>
                        <?php endif; ?>
                    <?php endfor; ?>
                    <?php if ($currentPage < $totalPages): ?>
                        <a href="?<?= http_build_query(array_filter(['category' => $selectedCategory, 'page' => $currentPage + 1], function ($value) { return $value !== ''; })) ?>" aria-label="Next page">&raquo;</a>
                    <?php endif; ?>
                </nav>
            <?php endif; ?>
        </div>
        <!-- SIDEBAR -->
        <div>
            <div class="sidebar-block">
                <h4>Categories</h4>
                <ul class="cat-list">
                    <?php
                    $categoryCounts = [];
                    foreach ($blogPosts as $post) {
                        $categoryCounts[$post['category']] = isset($categoryCounts[$post['category']]) ? $categoryCounts[$post['category']] + 1 : 1;
                    }
                    foreach ($categoryCounts as $category => $count): ?>
                        <li><a href="?category=<?= rawurlencode($category) ?>#latest-articles"><?= blog_h($category) ?><span><?= (int) $count ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <div class="sidebar-block">
                <h4>Popular This Month</h4>
                <?php foreach (array_slice($blogPosts, 0, 3) as $post): ?>
                    <a class="popular-post" href="<?= blog_h(blog_url($post)) ?>">
                        <img src="<?= blog_h($post['image']) ?>" alt="" loading="lazy">
                        <div><h5><?= blog_h($post['title']) ?></h5><span><?= blog_h(date('M j, Y', strtotime($post['date']))) ?></span></div>
                    </a>
                <?php endforeach; ?>
            </div>
            <div class="sidebar-block">
                <h4>Popular Tags</h4>
                <div class="tag-cloud">
                    <?php $allTags = []; foreach ($blogPosts as $post) { $allTags = array_merge($allTags, $post['tags']); } foreach (array_slice(array_unique($allTags), 0, 8) as $tag): ?>
                        <span class="tag"><?= blog_h($tag) ?></span>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="cta-block">
                <h4>Need IT support?</h4>
                <p>Talk to our team about a free infrastructure assessment.</p>
                <a href="contact.php" class="load-more">Book A Free Call</a>
            </div>
        </div>    </div>
</div>

<?php
include_once('elements/faqs.php');
include_once('elements/footer.php');
?>
