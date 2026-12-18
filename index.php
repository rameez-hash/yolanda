<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/config.php';

$pageTitle = 'Yolanda Nebdi — Chosen On Purpose';
$pageDescription = 'My past didn\'t define me. It revealed my strength. Yolanda Nebdi shares powerful stories of love, loss, faith, and rising with purpose.';
$activeNav = 'home';
$baseDepth = 0;

$latestPosts = array_slice(yolanda_posts_newest(), 0, 3);
$featuredSlug = $latestPosts[0]['slug'] ?? '';

$formStatus = '';
$formStatusType = '';
if (isset($_GET['contact'])) {
    if ($_GET['contact'] === 'sent') {
        $formStatus = 'Thank you for reaching out! Your message has been sent.';
        $formStatusType = 'success';
    } elseif ($_GET['contact'] === 'error') {
        $formStatus = 'Please fill in your name, email, and message.';
        $formStatusType = 'error';
    }
}

require __DIR__ . '/includes/header.php';
?>
  <main class="dark-showcase">
    <section class="hero-section" id="home">
      <div class="container hero-grid">
        <div class="hero-content">
          <h3>My Past Didn't Define Me. It Revealed My Strength.</h3>
          <h1>
            CHOSEN<br />
            ON PURPOSE
          </h1>

          <div class="hero-copy">
            <p>
              Every heartbreak has a lesson. Every setback has a purpose. Every woman deserves a new
              beginning.
            </p>
            <p>
              I'm Yolanda Nebdi, an author, storyteller, and woman who has learned that life's most
              painful chapters can lead to the most powerful transformations. I've loved, lost,
              trusted, been betrayed, and found the courage to start over. Through it all, I
              discovered that true strength isn't about never falling; it's about rising with greater
              wisdom, stronger faith, and a deeper understanding of your worth.
            </p>
            <p>
              Now, I'm turning my experiences into stories that inspire women to reclaim their
              confidence, embrace their truth, and never settle for less than they deserve.
            </p>
          </div>

          <div class="hero-cta">
            <a href="#about-author" class="btn-primary">Discover My Journey</a>
            <a href="#about-book" class="btn-link">Explore My Books</a>
          </div>
        </div>

        <div class="hero-media">
          <div class="book-glow" aria-hidden="true"></div>
          <img
            src="Yolanda-Book Cover 4.png"
            alt="Chosen On Purpose by Yolanda Nebdi hardcover book"
            class="hero-book-img"
          />
        </div>
      </div>
    </section>

    <section class="author-section" id="about-author">
      <div class="container author-grid">
        <div class="author-media">
          <div class="author-glow" aria-hidden="true"></div>
          <img
            src="Yolanda-Book Cover 5.png"
            alt="Yolanda Nebdi — Author of Chosen On Purpose"
            class="author-portrait-img"
          />
        </div>

        <div class="author-content">
          <h3>ABOUT THE AUTHOR</h3>
          <h2>Yolanda Nebdi</h2>

          <div class="author-copy">
            <p>
              Yolanda Nebdi is a mother, woman of faith, and inspirational author who transforms
              life's hardest lessons into stories of hope and resilience. Through her journey of
              love, loss, and self-discovery, she empowers women to embrace their worth, find
              strength in adversity, and rise beyond their past.
            </p>
            <p>
              Her message is simple: Your past doesn't define you. Your strength to rise does.
            </p>
          </div>

          <div class="author-footer">
            <a href="#contact" class="btn-primary">Read More</a>
            <span class="author-signature" aria-hidden="true">Yolanda Nebdi</span>
          </div>
        </div>
      </div>
    </section>

    <section class="book-section" id="about-book">
      <div class="container book-grid">
        <div class="book-content">
          <h3>ABOUT THE BOOK</h3>
          <h2>
            CHOSEN<br />
            ON PURPOSE
          </h2>

          <div class="book-copy">
            <p>
              Chosen On Purpose is Yolanda Nebdi's powerful journey through love, betrayal,
              motherhood, faith, and self-discovery. From raising four children to rebuilding her
              life after painful relationships, she shares the lessons that taught her to recognize
              her worth, protect her peace, and embrace new beginnings.
            </p>
            <p>
              A moving reminder that your past doesn't define your future; every setback can lead to
              a greater purpose.
            </p>
          </div>

          <div class="book-cta">
            <a href="#contact" class="btn-primary">Buy Book</a>
            <a href="#about-book" class="btn-link">Explore The Book</a>
          </div>
        </div>

        <div class="book-media">
          <img
            src="Yolanda-Book Cover 6.png"
            alt="Chosen On Purpose front and back book cover spread by Yolanda Nebdi"
            class="book-spread-img"
          />
        </div>
      </div>
    </section>

    <section class="blogs-section" id="blogs">
      <div class="blogs-glow-left" aria-hidden="true"></div>
      <div class="blogs-glow-right" aria-hidden="true"></div>

      <div class="container">
        <div class="blogs-header">
          <h3>FROM THE BLOG</h3>
          <h2>STORIES THAT INSPIRE</h2>
        </div>

        <div class="blogs-grid">
          <?php foreach ($latestPosts as $index => $post): ?>
            <?php
              $isFeatured = ($post['slug'] ?? '') === $featuredSlug;
              $postUrl = 'blogs/post.php?slug=' . rawurlencode((string) $post['slug']);
              $imgSrc = 'blogs/' . ltrim((string) $post['heroImg'], '/');
            ?>
            <article class="blog-card<?= $isFeatured ? ' blog-card--featured' : '' ?>">
              <a href="<?= yolanda_e($postUrl) ?>" class="blog-card-media">
                <img
                  src="<?= yolanda_e($imgSrc) ?>"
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

        <div class="blogs-cta">
          <a href="blogs/index.php" class="btn-primary">View All Blogs</a>
        </div>
      </div>
    </section>

    <section class="contact-section" id="contact">
      <div class="contact-glow-left" aria-hidden="true"></div>
      <div class="contact-glow-right" aria-hidden="true"></div>

      <div class="container contact-grid">
        <div class="contact-content">
          <h3>GET IN TOUCH</h3>
          <h2>
            LET'S CONNECT<br />
            &amp; INSPIRE
          </h2>
          <p class="contact-desc">
            Every meaningful connection begins with a conversation. Whether it's a speaking
            engagement, book collaboration, media interview, or a personal message, Yolanda would
            love to hear from you.
          </p>
          <a href="#contactName" class="btn-primary">Let's Connect</a>
        </div>

        <form class="contact-form" id="contactForm" action="contact.php" method="post" novalidate>
          <div class="form-group">
            <label for="contactName">Name</label>
            <input
              type="text"
              id="contactName"
              name="name"
              placeholder="Your full name"
              required
            />
          </div>

          <div class="form-group">
            <label for="contactEmail">Email</label>
            <input
              type="email"
              id="contactEmail"
              name="email"
              placeholder="your@email.com"
              required
            />
          </div>

          <div class="form-group">
            <label for="contactMessage">Message</label>
            <textarea
              id="contactMessage"
              name="message"
              rows="4"
              placeholder="Write your message..."
              required
            ></textarea>
          </div>

          <button type="submit" class="btn-primary btn-submit">Send Message</button>
          <p
            class="form-status<?= $formStatusType ? ' form-status--' . yolanda_e($formStatusType) : '' ?>"
            id="formStatus"
            role="status"
            aria-live="polite"
          ><?= yolanda_e($formStatus) ?></p>
        </form>
      </div>
    </section>
  </main>
<?php
require __DIR__ . '/includes/footer.php';
