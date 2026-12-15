<?php get_header(); ?>
<main>
<section class="hero">
  <h1><small>The Magic of</small> Nature Island</h1>
  <a class="btn" href="#services">Explore Now</a>
  <svg class="scene" viewBox="0 0 1000 220" preserveAspectRatio="none" aria-hidden="true">
    <path d="M0 80Q150 90 300 220H0Z" fill="#3b3bff"/>
    <circle cx="500" cy="240" r="110" fill="#dfc926"/>
    <path d="M640 220Q780 0 1000 40V220Z" fill="#3d8bfd"/>
  </svg>
</section>

<section class="pad alt stats"><div class="wrap grid">
<?php foreach (['85%' => 'feel their ability to work remotely has improved', '90%' => 'would visit the island again', '72%' => 'discovered a new outdoor activity'] as $n => $t) : ?>
  <div><strong><?php echo esc_html($n); ?></strong><p><?php echo esc_html($t); ?></p></div>
<?php endforeach; ?>
</div></section>

<section class="pad" id="services"><div class="wrap">
  <h2>Our Services</h2>
  <div class="grid">
  <?php
  $services = [
      ['Camping', 'Pitch your tent among the pines.', 'service-1.jpg'],
      ['Lighthouse Tours', 'See the whole island from the top.', 'service-2.jpg'],
      ['Hiking', 'Follow marked trails through the valley.', 'service-3.jpg'],
  ];
  foreach ($services as [$title, $text, $img]) : ?>
    <article><div class="art" <?php ni_bg($img); ?>></div><h3><?php echo esc_html($title); ?></h3><p><?php echo esc_html($text); ?></p></article>
  <?php endforeach; ?>
  </div>
</div></section>

<section class="pad alt"><div class="wrap why">
  <div class="art" <?php ni_bg('why.jpg'); ?>></div>
  <div>
    <h2>Why Choose Us?</h2>
    <p>Local guides, small groups and untouched nature make every visit personal and relaxed.</p>
    <a class="btn" href="#contact">Explore Now</a>
  </div>
</div></section>

<section class="pad"><div class="wrap">
  <h2>Testimonials</h2>
  <div class="grid">
  <?php foreach (['Add the first real visitor comment here.', 'Add the second real visitor comment here.', 'Add the third real visitor comment here.'] as $q) : ?>
    <figure><blockquote><?php echo esc_html($q); ?></blockquote><cite>Visitor name</cite></figure>
  <?php endforeach; ?>
  </div>
</div></section>

<section class="pad contact" id="contact" <?php ni_bg('contact.jpg'); ?>><div class="wrap">
  <h2>Contact Us</h2>
  <p>Tell us when you want to visit and we will plan it with you.</p>
  <a class="btn" href="mailto:info@island.com">Request Now</a>
</div></section>
</main>
<?php get_footer(); ?>
