<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/config.php';

$slug = isset($_GET['slug']) ? trim((string) $_GET['slug']) : '';
$post = $slug !== '' ? yolanda_find_post($slug) : null;

if ($post === null) {
    http_response_code(404);
    $pageTitle = 'Post Not Found — Yolanda Nebdi';
    $pageDescription = 'The blog post you requested could not be found.';
    $activeNav = 'blogs';
    $baseDepth = 1;
    require dirname(__DIR__) . '/includes/header.php';
    ?>
    <main class="blog-post-page">
      <div class="container" style="padding: 80px 40px; text-align: center;">
        <h1 class="blog-article-title">Post not found</h1>
        <p>The story you are looking for is unavailable.</p>
        <p style="margin-top: 24px;">
          <a href="index.php" class="btn-primary">Back to Blogs</a>
        </p>
      </div>
    </main>
    <?php
    require dirname(__DIR__) . '/includes/footer.php';
    exit;
}

$pageTitle = ((string) $post['metaTitle']) . ' — Yolanda Nebdi';
$pageDescription = (string) $post['metaDesc'];
$activeNav = 'blogs';
$baseDepth = 1;

$related = array_values(array_filter(
    yolanda_posts_newest(),
    static fn(array $item): bool => ($item['slug'] ?? '') !== $slug
));
$related = array_slice($related, 0, 3);

require dirname(__DIR__) . '/includes/header.php';
?>
  <main class="blog-post-page">
    <article class="blog-article">
      <div class="container blog-article-inner">
        <a href="index.php" class="blog-back-link">← All Blogs</a>
        <header class="blog-article-header">
          <p class="blog-eyebrow">From the Blog</p>
          <h1 class="blog-article-title"><?= yolanda_e((string) $post['title']) ?></h1>
          <time class="blog-article-date" datetime="<?= yolanda_e((string) $post['date']) ?>">
            <?= yolanda_e((string) $post['dateLabel']) ?>
          </time>
        </header>

        <figure class="blog-hero-figure">
          <img
            src="<?= yolanda_e((string) $post['heroImg']) ?>"
            alt="<?= yolanda_e((string) $post['heroAlt']) ?>"
            class="blog-hero-img"
          />
          <figcaption><?= yolanda_e((string) $post['heroCaption']) ?></figcaption>
        </figure>

        <div class="blog-article-body">
          <?= $post['bodyHtml'] ?>
        </div>

        <aside class="blog-book-cta">
          <div class="blog-book-cta-media">
            <img
              src="<?= yolanda_e((string) $post['bookImg']) ?>"
              alt="<?= yolanda_e((string) $post['bookAlt']) ?>"
              class="blog-book-cta-img"
            />
            <p class="blog-book-cta-caption"><?= yolanda_e((string) $post['bookCaption']) ?></p>
          </div>
          <div class="blog-book-cta-copy">
            <?= $post['ctaHtml'] ?>
            <a href="../index.php#about-book" class="btn-primary">Explore the Book</a>
          </div>
        </aside>
      </div>
    </article>

    <section class="blogs-section blog-related">
      <div class="container">
        <div class="blogs-header">
          <h3>Keep Reading</h3>
          <h2>More Stories</h2>
        </div>
        <div class="blogs-grid">
          <?php foreach ($related as $item): ?>
            <?php $itemUrl = 'post.php?slug=' . rawurlencode((string) $item['slug']); ?>
            <article class="blog-card">
              <a href="<?= yolanda_e($itemUrl) ?>" class="blog-card-media">
                <img
                  src="<?= yolanda_e((string) $item['heroImg']) ?>"
                  alt="<?= yolanda_e((string) $item['title']) ?>"
                  class="blog-card-img"
                />
              </a>
              <div class="blog-card-body">
                <time class="blog-card-date" datetime="<?= yolanda_e((string) $item['date']) ?>">
                  <?= yolanda_e((string) $item['dateLabel']) ?>
                </time>
                <h4 class="blog-card-title">
                  <a href="<?= yolanda_e($itemUrl) ?>"><?= yolanda_e((string) $item['title']) ?></a>
                </h4>
                <a href="<?= yolanda_e($itemUrl) ?>" class="blog-card-link">Read More</a>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
  </main>
<?php
require dirname(__DIR__) . '/includes/footer.php';
