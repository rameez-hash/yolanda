<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/config.php';

$pageTitle = 'Blogs — Stories That Inspire | Yolanda Nebdi';
$pageDescription = 'Stories that inspire — reflections on faith, self-worth, relationships, and rising with purpose from Yolanda Nebdi.';
$activeNav = 'blogs';
$baseDepth = 1;

$posts = yolanda_posts_newest();

require dirname(__DIR__) . '/includes/header.php';
?>
  <main class="blog-listing-page">
    <section class="blog-listing-hero">
      <div class="container">
        <h3>From the Blog</h3>
        <h1 class="blog-listing-heading">Stories That Inspire</h1>
        <p class="blog-listing-intro">
          Weekly reflections on faith, healing, boundaries, and the courage to begin again.
        </p>
      </div>
    </section>

    <section class="blogs-section blog-listing-grid-wrap">
      <div class="container">
        <div class="blogs-grid blog-listing-grid">
          <?php foreach ($posts as $index => $post): ?>
            <?php
              $postUrl = 'post.php?slug=' . rawurlencode((string) $post['slug']);
              $featuredClass = $index === 0 ? ' blog-card--featured' : '';
            ?>
            <article class="blog-card<?= $featuredClass ?>">
              <a href="<?= yolanda_e($postUrl) ?>" class="blog-card-media">
                <img
                  src="<?= yolanda_e((string) $post['heroImg']) ?>"
                  alt="<?= yolanda_e((string) $post['title']) ?>"
                  class="blog-card-img"
                />
              </a>
              <div class="blog-card-body">
                <time class="blog-card-date" datetime="<?= yolanda_e((string) $post['date']) ?>">
                  <?= yolanda_e((string) $post['dateLabel']) ?>
                </time>
                <h4 class="blog-card-title">
                  <a href="<?= yolanda_e($postUrl) ?>"><?= yolanda_e((string) $post['title']) ?></a>
                </h4>
                <a href="<?= yolanda_e($postUrl) ?>" class="blog-card-link">Read More</a>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
  </main>
<?php
require dirname(__DIR__) . '/includes/footer.php';
