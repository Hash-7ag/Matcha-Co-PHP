<?php
/**
 * Template Name: Our Teas
 * Used automatically for page with slug: our-teas
 */
get_header();
$img = get_template_directory_uri() . '/assets/images/';
?>

<!-- JSON-LD -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "CollectionPage",
  "name": "Our Tea Collection",
  "description": "Premium ceremonial matcha, sencha, hojicha and blooming teas from Uji, Japan",
  "url": "<?php echo esc_url(home_url('/our-teas/')); ?>"
}
</script>

<!-- HERO -->
<section class="relative flex items-end overflow-hidden" style="min-height:72vh;" aria-label="Our tea collection">
  <div class="absolute inset-0" aria-hidden="true">
    <img src="<?php echo esc_url($img); ?>tea-set.jpg" alt=""
         class="w-full h-full object-cover" style="object-position:center 40%;"
         fetchpriority="high" loading="eager" width="800" height="1067">
    <div class="absolute inset-0" style="background:linear-gradient(to top, rgba(14,28,19,0.95) 0%, rgba(14,28,19,0.6) 45%, rgba(14,28,19,0.3) 100%);"></div>
  </div>

  <div class="absolute top-28 left-5 sm:left-10 md:left-14 z-10">
    <nav aria-label="breadcrumb">
      <ol class="flex items-center gap-2 text-[10px] tracking-widest uppercase" style="color:rgba(255,255,255,0.35);" role="list">
        <li><a href="<?php echo esc_url(home_url('/')); ?>" style="color:rgba(255,255,255,0.35);">Home</a></li>
        <li aria-hidden="true"><span class="mx-2" style="color:#7faa83;">·</span></li>
        <li aria-current="page" style="color:rgba(255,255,255,0.6);">Our Teas</li>
      </ol>
    </nav>
  </div>

  <div class="relative z-10 w-full px-5 sm:px-10 md:px-14 pb-16 sm:pb-20">
    <p class="text-[10px] tracking-[0.65em] uppercase mb-4" style="color:#7faa83;">お茶 · The Collection</p>
    <h1 class="font-light leading-tight"
        style="font-family:'Cormorant Garamond',serif;font-size:clamp(3.2rem,9vw,7.5rem);color:white;">
      Our Teas
    </h1>
    <p class="text-sm sm:text-base font-light mt-4 max-w-sm" style="color:rgba(255,255,255,0.5);">
      Six teas. One origin. Eight centuries of craft.
    </p>
  </div>
</section>

<!-- FILTER -->
<section style="background:#f9f6f0;padding:4rem 1.25rem 2rem;">
  <div class="max-w-7xl mx-auto">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-8 mb-10 pb-8" style="border-bottom:1px solid #e8e2d9;">
      <p class="text-sm sm:text-base leading-relaxed max-w-lg" style="color:rgba(26,38,18,0.6);">
        Every tea in our collection is sourced directly from small family farms in Uji, Kyoto Prefecture —
        the oldest and most revered tea-growing region in Japan.
      </p>
      <div class="flex flex-wrap gap-2 shrink-0" role="group" aria-label="Filter teas by category">
        <button class="filter-btn filter-active" data-filter="all" aria-pressed="true">All</button>
        <button class="filter-btn" data-filter="matcha"    aria-pressed="false">Matcha</button>
        <button class="filter-btn" data-filter="sencha"    aria-pressed="false">Sencha</button>
        <button class="filter-btn" data-filter="blend"     aria-pressed="false">Blends</button>
        <button class="filter-btn" data-filter="cold-brew" aria-pressed="false">Cold Brew</button>
      </div>
    </div>
  </div>
</section>

<!-- PRODUCT GRID -->
<section id="collection" style="background:#f9f6f0;padding:0 1.25rem 6rem;" aria-labelledby="collection-heading">
  <div class="max-w-7xl mx-auto">
    <h2 id="collection-heading" class="sr-only">Full Tea Collection</h2>

    <div class="relative">

      <!-- Slider track -->
      <div id="slider-track" class="slider-track overflow-hidden">
        <ul id="product-grid" class="flex gap-6 sm:gap-8" role="list">

          <?php
          $args = array(
              'post_type'      => 'tea',
              'posts_per_page' => -1,
          );
          $teas = new WP_Query($args);
          $i    = 0;

          if ($teas->have_posts()) :
              while ($teas->have_posts()) : $teas->the_post();
                  $name        = get_field('tea_name');
                  $price       = get_field('tea_price');
                  $description = get_field('tea_description');
                  $image       = get_field('tea_image');
                  $category    = get_field('tea_category') ?: 'matcha';
                  $num         = str_pad($i + 1, 2, '0', STR_PAD_LEFT);
          ?>
          <li class="product-card tea-card flex-none"
              data-category="<?php echo esc_attr($category); ?>"
              role="listitem">
            <article>
              <div class="relative overflow-hidden mb-5" style="aspect-ratio:2/3;background:#eae4dc;">
                <?php if ($image) : ?>
                  <img src="<?php echo esc_url($image['url']); ?>"
                       alt="<?php echo esc_attr($image['alt']); ?>"
                       class="tea-card-img w-full h-full object-cover"
                       loading="lazy" width="600" height="900">
                <?php endif; ?>
                <span class="absolute bottom-3 right-4 font-light leading-none select-none pointer-events-none"
                      style="font-family:'Cormorant Garamond',serif;font-size:5rem;color:rgba(255,255,255,0.18);"
                      aria-hidden="true"><?php echo $num; ?></span>
                <span class="absolute top-4 left-4 text-[9px] tracking-[0.4em] uppercase px-3 py-1"
                      style="background:rgba(20,35,26,0.5);color:rgba(255,255,255,0.85);backdrop-filter:blur(6px);"
                      aria-hidden="true"><?php echo esc_html($category); ?></span>
              </div>
              <h3 class="font-light text-xl sm:text-2xl mb-2"
                  style="font-family:'Cormorant Garamond',serif;color:#1a2612;">
                <?php echo esc_html($name); ?>
              </h3>
              <p class="text-sm leading-relaxed mb-3" style="color:rgba(26,38,18,0.5);">
                <?php echo esc_html($description); ?>
              </p>
              <div class="flex items-center justify-between pt-4" style="border-top:1px solid #ece7e0;">
                <span class="text-base font-light"
                      style="font-family:'Cormorant Garamond',serif;color:#1a2612;">
                  <?php echo esc_html($price); ?>
                </span>
                <button class="text-[10px] tracking-widest uppercase pb-px"
                        style="color:#1a2612;border-bottom:1px solid rgba(26,38,18,0.25);"
                        aria-label="Add <?php echo esc_attr($name); ?> to cart">
                  Add to cart →
                </button>
              </div>
            </article>
          </li>
          <?php
                  $i++;
              endwhile;
              wp_reset_postdata();
          endif;
          ?>

        </ul>
      </div>

      <!-- Slider nav bar -->
      <div class="flex items-center justify-between mt-10 pt-6" style="border-top:1px solid #e8e2d9;">
        <button id="slide-prev" class="slider-arrow-btn" aria-label="Previous tea" disabled>
          <svg width="18" height="10" viewBox="0 0 18 10" fill="none" aria-hidden="true">
            <path d="M17 5H1M1 5L5 1M1 5L5 9" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>
          <span class="slider-arrow-line"></span>
        </button>

        <div class="flex items-center gap-4 sm:gap-8">
          <div id="slider-dots" class="flex items-center gap-1 sm:gap-2" role="group" aria-label="Slider position"></div>
          <span id="slider-counter" class="slider-counter">01 / 01</span>
        </div>

        <button id="slide-next" class="slider-arrow-btn" aria-label="Next tea">
          <span class="slider-arrow-line"></span>
          <svg width="18" height="10" viewBox="0 0 18 10" fill="none" aria-hidden="true">
            <path d="M1 5H17M17 5L13 1M17 5L13 9" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>
        </button>
      </div>

    </div>

    <p id="no-results" class="hidden text-center py-16 text-sm tracking-widest" style="color:rgba(26,38,18,0.35);">
      No teas in this category yet — check back soon.
    </p>
  </div>
</section>

<!-- GUIDE -->
<section style="background:#ffffff;padding:6rem 1.25rem;" aria-labelledby="guide-heading">
  <div class="max-w-7xl mx-auto">
    <div class="fade-up text-center mb-14">
      <p class="text-[10px] tracking-[0.65em] uppercase mb-4" style="color:#7faa83;">案内 · Guide</p>
      <h2 id="guide-heading" class="font-light"
          style="font-family:'Cormorant Garamond',serif;font-size:clamp(2.2rem,6vw,4rem);color:#1a2612;">
        Find Your Perfect Tea
      </h2>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
      <article class="fade-up p-8 sm:p-10" style="background:#f9f6f0;">
        <h3 class="font-light text-xl mb-3" style="font-family:'Cormorant Garamond',serif;color:#1a2612;">For the Ceremony</h3>
        <p class="text-sm leading-relaxed mb-6" style="color:rgba(26,38,18,0.55);">
          Seeking presence and focus? Ceremonial matcha demands your full attention — and rewards it.
        </p>
        <p class="text-[10px] tracking-widest uppercase" style="color:#7faa83;">→ Try Premium Ceremonial Matcha</p>
      </article>
      <article class="fade-up p-8 sm:p-10" style="background:#f9f6f0;transition-delay:0.12s;">
        <h3 class="font-light text-xl mb-3" style="font-family:'Cormorant Garamond',serif;color:#1a2612;">For Daily Ritual</h3>
        <p class="text-sm leading-relaxed mb-6" style="color:rgba(26,38,18,0.55);">
          A gentle daily habit to ground you. Low caffeine, high comfort — any time of day.
        </p>
        <p class="text-[10px] tracking-widest uppercase" style="color:#7faa83;">→ Try Uji Hojicha or Blooming Jasmine</p>
      </article>
      <article class="fade-up p-8 sm:p-10" style="background:#f9f6f0;transition-delay:0.24s;">
        <h3 class="font-light text-xl mb-3" style="font-family:'Cormorant Garamond',serif;color:#1a2612;">For the Curious</h3>
        <p class="text-sm leading-relaxed mb-6" style="color:rgba(26,38,18,0.55);">
          New to Japanese tea? Start with our First-Flush Sencha — the most beloved everyday tea in Japan.
        </p>
        <p class="text-[10px] tracking-widest uppercase" style="color:#7faa83;">→ Try Premium Uji Sencha</p>
      </article>
    </div>
  </div>
</section>

<!-- WHY UJI -->
<section style="background:#14231a;padding:6rem 1.25rem;" aria-labelledby="uji-heading">
  <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-20 items-center">
    <div class="fade-up relative overflow-hidden order-1 lg:order-2" style="aspect-ratio:4/3;">
      <img src="<?php echo esc_url($img); ?>hero-bg.jpg"
           alt="Fresh tea leaves in Uji, Kyoto"
           class="w-full h-full object-cover"
           loading="lazy" width="800" height="600">
    </div>
    <div class="fade-up order-2 lg:order-1" style="transition-delay:0.12s;">
      <p class="text-[10px] tracking-[0.65em] uppercase mb-5" style="color:#7faa83;">宇治 · Uji, Kyoto</p>
      <h2 id="uji-heading" class="font-light leading-tight mb-8"
          style="font-family:'Cormorant Garamond',serif;font-size:clamp(2rem,5vw,3.4rem);color:white;">
        Why Uji is the<br><em>birthplace of Japanese tea</em>
      </h2>
      <p class="text-sm leading-relaxed mb-12 max-w-md" style="color:rgba(255,255,255,0.5);">
        In the 12th century, Buddhist monk Myoan Eisai brought tea seeds from China and planted them in Uji.
        The region's granite-rich soil, mountain mist and distinct temperature shifts produce a tea leaf unlike anywhere else on earth.
      </p>
      <div class="grid grid-cols-2 gap-6 max-w-xs">
        <div>
          <p class="font-light leading-none mb-1" style="font-family:'Cormorant Garamond',serif;font-size:2.2rem;color:white;">850+</p>
          <p class="text-[10px] tracking-widest uppercase" style="color:rgba(255,255,255,0.3);">Years of history</p>
        </div>
        <div>
          <p class="font-light leading-none mb-1" style="font-family:'Cormorant Garamond',serif;font-size:2.2rem;color:white;">30</p>
          <p class="text-[10px] tracking-widest uppercase" style="color:rgba(255,255,255,0.3);">Days shaded</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- CTA -->
<section style="background:#f9f6f0;padding:6rem 1.25rem;text-align:center;" aria-labelledby="teas-cta-heading">
  <div class="fade-up max-w-xl mx-auto">
    <p class="text-[10px] tracking-[0.65em] uppercase mb-5" style="color:#7faa83;">物語 · Our Story</p>
    <h2 id="teas-cta-heading" class="font-light mb-6"
        style="font-family:'Cormorant Garamond',serif;font-size:clamp(2rem,5vw,3.5rem);color:#1a2612;">
      The people behind<br><em>every cup</em>
    </h2>
    <p class="text-sm leading-relaxed mb-10 max-w-sm mx-auto" style="color:rgba(26,38,18,0.5);">
      Discover the farms, the philosophy, and the century-old traditions that go into every gram of our tea.
    </p>
    <a href="<?php echo esc_url(home_url('/about/')); ?>"
       class="inline-block text-[11px] tracking-[0.35em] uppercase px-12 py-4"
       style="background:#14231a;color:white;">
      Our Story →
    </a>
  </div>
</section>

<?php get_template_part('template-parts/footer-content'); ?>

<script>
(function () {
  const track      = document.getElementById('slider-track');
  const grid       = document.getElementById('product-grid');
  const btnPrev    = document.getElementById('slide-prev');
  const btnNext    = document.getElementById('slide-next');
  const dotsWrap   = document.getElementById('slider-dots');
  const counter    = document.getElementById('slider-counter');
  const filterBtns = document.querySelectorAll('.filter-btn');
  const none       = document.getElementById('no-results');

  let currentIndex = 0;
  let visibleCards = [];
  let cardsPerView = 3;
  let dots         = [];

  function getCardsPerView() {
    if (window.innerWidth < 640)  return 1;
    if (window.innerWidth < 1024) return 2;
    return 3;
  }

  function getCardWidth() {
    cardsPerView = getCardsPerView();
    const gap    = cardsPerView > 1 ? 32 : 24;
    return (track.offsetWidth - gap * (cardsPerView - 1)) / cardsPerView;
  }

  function setCardWidths() {
    const w = getCardWidth();
    visibleCards.forEach(card => {
      card.style.width    = w + 'px';
      card.style.minWidth = w + 'px';
    });
  }

  function maxIndex() {
    return Math.max(0, visibleCards.length - cardsPerView);
  }

  function pad(n) { return String(n).padStart(2, '0'); }

  function buildDots() {
    dotsWrap.innerHTML = '';
    dots = [];
    const total = maxIndex() + 1;
    for (let i = 0; i < total; i++) {
      const d = document.createElement('button');
      d.className = 'slider-dot';
      d.setAttribute('aria-label', 'Go to slide ' + (i + 1));
      d.addEventListener('click', () => slideTo(i));
      dotsWrap.appendChild(d);
      dots.push(d);
    }
    updateControls();
  }

  function updateControls() {
    btnPrev.disabled = currentIndex === 0;
    btnNext.disabled = currentIndex >= maxIndex();
    dots.forEach((d, i) => d.classList.toggle('active', i === currentIndex));
    counter.textContent = pad(currentIndex + 1) + ' / ' + pad(maxIndex() + 1);
  }

  function slideTo(index) {
    currentIndex          = Math.max(0, Math.min(index, maxIndex()));
    const w               = getCardWidth();
    const gap             = cardsPerView > 1 ? 32 : 24;
    grid.style.transition = 'transform 0.65s cubic-bezier(0.16, 1, 0.3, 1)';
    grid.style.transform  = `translateX(-${currentIndex * (w + gap)}px)`;
    updateControls();
  }

  // ── Pointer drag ───────────────────────────────
  let dragStart = 0, dragDelta = 0, isDragging = false;

  track.addEventListener('pointerdown', e => {
    dragStart             = e.clientX;
    dragDelta             = 0;
    isDragging            = true;
    grid.style.transition = 'none';
    track.classList.add('is-dragging');
    track.setPointerCapture(e.pointerId);
  });

  track.addEventListener('pointermove', e => {
    if (!isDragging) return;
    dragDelta            = e.clientX - dragStart;
    const w              = getCardWidth();
    const gap            = cardsPerView > 1 ? 32 : 24;
    grid.style.transform = `translateX(-${currentIndex * (w + gap) - dragDelta}px)`;
  });

  function endDrag() {
    if (!isDragging) return;
    isDragging = false;
    track.classList.remove('is-dragging');
    if      (dragDelta < -60) slideTo(currentIndex + 1);
    else if (dragDelta >  60) slideTo(currentIndex - 1);
    else                      slideTo(currentIndex);
  }

  track.addEventListener('pointerup',     endDrag);
  track.addEventListener('pointercancel', endDrag);

  // ── Filter ─────────────────────────────────────
  function applyFilter(filter) {
    const allCards = Array.from(grid.querySelectorAll('.product-card'));
    allCards.forEach(card => {
      card.style.display = (filter === 'all' || card.dataset.category === filter) ? '' : 'none';
    });

    visibleCards          = allCards.filter(c => c.style.display !== 'none');
    currentIndex          = 0;
    grid.style.transition = 'none';
    grid.style.transform  = 'translateX(0)';

    setCardWidths();
    buildDots();

    none.classList.toggle('hidden', visibleCards.length > 0);
  }

  filterBtns.forEach(btn => {
    btn.addEventListener('click', function () {
      filterBtns.forEach(b => { b.classList.remove('filter-active'); b.setAttribute('aria-pressed', 'false'); });
      this.classList.add('filter-active');
      this.setAttribute('aria-pressed', 'true');
      applyFilter(this.dataset.filter);
    });
  });

  btnPrev.addEventListener('click', () => slideTo(currentIndex - 1));
  btnNext.addEventListener('click', () => slideTo(currentIndex + 1));

  let resizeTimer;
  window.addEventListener('resize', () => {
    clearTimeout(resizeTimer);
    resizeTimer = setTimeout(() => {
      const saved = currentIndex;
      currentIndex = 0;
      setCardWidths();
      buildDots();
      slideTo(Math.min(saved, maxIndex()));
    }, 150);
  });

  applyFilter('all');
})();
</script>

<?php get_footer(); ?>