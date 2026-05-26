<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <?php
  // ── Dynamic SEO per page ───────────────────────────────
  $base    = 'Matcha & Co';
  $img_uri = get_template_directory_uri() . '/assets/images';

  if ( is_page('our-teas') ) {
      $seo_title = "Our Tea Collection — Premium Japanese Teas | {$base}";
      $seo_desc  = "Browse our full collection of ceremonial matcha, sencha, hojicha and blooming teas — hand-picked from family farms in Uji, Kyoto. Stone-ground, 100% organic.";
      $seo_image = "{$img_uri}/tea-set.jpg";
      $seo_url   = home_url('/our-teas/');
  } elseif ( is_page('about') ) {
      $seo_title = "Our Story — About {$base} | Uji, Japan";
      $seo_desc  = "Discover the story behind Matcha & Co — a Japanese tea brand rooted in the 800-year tradition of Uji, Kyoto. Meet our farms, our values, and our craft.";
      $seo_image = "{$img_uri}/tea-bowl.jpg";
      $seo_url   = home_url('/about/');
  } else {
      $seo_title = "{$base} — Ceremonial Grade Japanese Matcha Tea | Uji, Japan";
      $seo_desc  = "Discover Matcha & Co — premium ceremonial grade matcha and Japanese teas, hand-picked and stone-ground from family farms in Uji, Kyoto. Organic, authentic, and shipped worldwide.";
      $seo_image = "{$img_uri}/tea-set.jpg";
      $seo_url   = home_url('/');
  }
  ?>

  <!-- ── Primary SEO ──────────────────────────────── -->
  <title><?php echo esc_html($seo_title); ?></title>
  <meta name="description" content="<?php echo esc_attr($seo_desc); ?>">
  <meta name="robots" content="index, follow">
  <link rel="canonical" href="<?php echo esc_url($seo_url); ?>">

  <!-- ── Open Graph ────────────────────────────────── -->
  <meta property="og:type"         content="website">
  <meta property="og:site_name"    content="<?php echo esc_attr($base); ?>">
  <meta property="og:locale"       content="en_US">
  <meta property="og:title"        content="<?php echo esc_attr($seo_title); ?>">
  <meta property="og:description"  content="<?php echo esc_attr($seo_desc); ?>">
  <meta property="og:url"          content="<?php echo esc_url($seo_url); ?>">
  <meta property="og:image"        content="<?php echo esc_url($seo_image); ?>">
  <meta property="og:image:alt"    content="<?php echo esc_attr($base); ?> — Japanese Tea">

  <!-- ── Twitter Card ──────────────────────────────── -->
  <meta name="twitter:card"        content="summary_large_image">
  <meta name="twitter:title"       content="<?php echo esc_attr($seo_title); ?>">
  <meta name="twitter:description" content="<?php echo esc_attr($seo_desc); ?>">
  <meta name="twitter:image"       content="<?php echo esc_url($seo_image); ?>">

  <!-- ── Performance hints ────────────────────────── -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <?php if ( is_front_page() ): ?>
  <link rel="preload" as="image" href="<?php echo esc_url("{$img_uri}/hero-bg.jpg"); ?>">
  <?php elseif ( is_page('our-teas') ): ?>
  <link rel="preload" as="image" href="<?php echo esc_url("{$img_uri}/tea-set.jpg"); ?>">
  <?php elseif ( is_page('about') ): ?>
  <link rel="preload" as="image" href="<?php echo esc_url("{$img_uri}/tea-bowl.jpg"); ?>">
  <?php endif; ?>

  <!-- ── Fonts ─────────────────────────────────────── -->
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;1,300;1,400&family=DM+Sans:wght@300;400&display=swap" rel="stylesheet">

  <!-- ── Favicon ───────────────────────────────── -->
  <link rel="icon" type="image/png" sizes="512x512" href="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/favicon.png">
  <link rel="apple-touch-icon" href="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/favicon.png">
  <meta name="theme-color" content="#14231a">

  <?php wp_head(); ?>
</head>
<body <?php body_class('overflow-x-hidden'); ?>>

<?php
// Active nav states
$nav_teas  = is_page('our-teas') ? ' nav-link--active' : '';
$nav_about = is_page('about')    ? ' nav-link--active' : '';
?>

<!-- ══ MOBILE MENU OVERLAY ═════════════════════════════════ -->
<div id="mobile-menu" role="dialog" aria-modal="true" aria-label="Site navigation" aria-hidden="true">
  <button id="mobile-close" aria-label="Close navigation menu" class="absolute top-7 right-6 p-2">
    <svg width="22" height="22" viewBox="0 0 22 22" fill="none" aria-hidden="true">
      <path d="M2 2L20 20M20 2L2 20" stroke="currentColor" stroke-width="1.2"/>
    </svg>
  </button>

  <nav aria-label="Mobile navigation">
    <ul class="flex flex-col items-center gap-7 text-center" role="list">
      <li><a href="<?php echo esc_url(home_url('/')); ?>"          class="mobile-nav-link">Home</a></li>
      <li><a href="<?php echo esc_url(home_url('/our-teas/')); ?>" class="mobile-nav-link">Our Teas</a></li>
      <li><a href="<?php echo esc_url(home_url('/about/')); ?>"    class="mobile-nav-link">About</a></li>
      <li><a href="#shop"                                           class="mobile-nav-link">Shop</a></li>
    </ul>
  </nav>

  <p class="absolute bottom-10 text-[10px] tracking-[0.5em] uppercase" style="color:rgba(255,255,255,0.2);" aria-hidden="true">抹茶 · Matcha &amp; Co</p>
</div>


<!-- ══ PRIMARY NAV ═════════════════════════════════════════ -->
<nav id="main-nav" aria-label="Primary navigation"
     class="fixed top-0 left-0 right-0 z-50 flex items-center justify-between px-5 sm:px-8 md:px-12 py-6">

  <a href="<?php echo esc_url(home_url('/')); ?>"
     class="nav-logo flex items-center gap-2.5 no-underline"
     aria-label="Matcha & Co — home page">
    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true" class="nav-icon shrink-0">
      <path d="M12 2C7.03 2 3 6.03 3 11c0 4.97 4.03 9 9 9s9-4.03 9-9" stroke="currentColor" stroke-width="1" fill="none"/>
      <path d="M12 7c-2.21 0-4 1.79-4 4s1.79 4 4 4" stroke="currentColor" stroke-width="1" fill="none"/>
      <circle cx="12" cy="11" r="1.8" fill="currentColor" opacity="0.45"/>
    </svg>
    <span class="nav-brand text-base tracking-[0.22em] uppercase font-light"
          style="font-family:'Cormorant Garamond',serif;">Matcha &amp; Co</span>
  </a>

  <ul class="hidden md:flex items-center gap-9" role="list">
    <li>
      <a href="<?php echo esc_url(home_url('/our-teas/')); ?>"
         class="nav-link<?php echo $nav_teas; ?> text-[11px] tracking-[0.4em] uppercase font-light"
         <?php echo $nav_teas ? 'aria-current="page"' : ''; ?>>Our Teas</a>
    </li>
    <li>
      <a href="<?php echo esc_url(home_url('/about/')); ?>"
         class="nav-link<?php echo $nav_about; ?> text-[11px] tracking-[0.4em] uppercase font-light"
         <?php echo $nav_about ? 'aria-current="page"' : ''; ?>>About</a>
    </li>
  </ul>

  <div class="flex items-center gap-4">
    <a href="#shop"
       class="nav-cta hidden sm:block border text-[11px] tracking-[0.35em] uppercase px-6 py-2.5 font-light transition-all duration-300">
      Shop
    </a>
    <button id="hamburger"
            aria-label="Open navigation menu"
            aria-controls="mobile-menu"
            aria-expanded="false"
            class="md:hidden p-2 nav-hamburger">
      <svg width="22" height="16" viewBox="0 0 22 16" fill="none" aria-hidden="true">
        <path d="M0 1h22M0 8h22M0 15h22" stroke="currentColor" stroke-width="1.2"/>
      </svg>
    </button>
  </div>
</nav>
