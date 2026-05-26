<?php get_header(); ?>

<?php $img = get_template_directory_uri() . '/assets/images/'; ?>

<!-- ══════════════════════════════════════════════════════
     JSON-LD STRUCTURED DATA
══════════════════════════════════════════════════════ -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@graph": [
    {
      "@type": "WebSite",
      "name": "Matcha & Co",
      "url": "<?php echo esc_url(home_url('/')); ?>",
      "description": "Premium ceremonial grade matcha and Japanese teas sourced from Uji, Kyoto Prefecture",
      "potentialAction": {
        "@type": "SearchAction",
        "target": "<?php echo esc_url(home_url('/?s=')); ?>{search_term_string}",
        "query-input": "required name=search_term_string"
      }
    },
    {
      "@type": "Organization",
      "name": "Matcha & Co",
      "url": "<?php echo esc_url(home_url('/')); ?>",
      "logo": "<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/tea-set.jpg",
      "description": "Premium organic Japanese matcha and tea brand, sourcing directly from family farms in Uji, Kyoto since 2020",
      "address": { "@type": "PostalAddress", "addressCountry": "JP", "addressRegion": "Kyoto" }
    },
    {
      "@type": "ItemList",
      "name": "Japanese Tea Collection",
      "itemListElement": [
        { "@type": "ListItem", "position": 1, "name": "Premium Ceremonial Matcha", "description": "Stone-ground ceremonial grade matcha from Uji, Kyoto Prefecture" },
        { "@type": "ListItem", "position": 2, "name": "Uji Hojicha Blend",         "description": "Roasted Japanese green tea with earthy, warming notes" },
        { "@type": "ListItem", "position": 3, "name": "Blooming Jasmine Tea",      "description": "Hand-rolled blooming flower tea with jasmine and chrysanthemum" },
        { "@type": "ListItem", "position": 4, "name": "Iced Sencha",               "description": "Refreshing cold-brewed Japanese green tea with citrus" }
      ]
    }
  ]
}
</script>




<!-- ══════════════════════════════════════════════════════
     HERO — H1
══════════════════════════════════════════════════════ -->
<section id="hero" class="relative flex items-center overflow-hidden" style="min-height:100svh;">

  <!-- Background photo -->
  <div class="absolute inset-0" aria-hidden="true">
    <img src="<?php echo esc_url($img); ?>hero-bg.jpg"
         alt=""
         class="w-full h-full object-cover"
         style="object-position:center;"
         fetchpriority="high"
         loading="eager"
         width="3648" height="5472">
    <!-- Directional overlay: darker left (text), lighter right (photo) -->
    <div class="absolute inset-0" style="background:linear-gradient(115deg,rgba(14,28,19,0.96) 0%,rgba(14,28,19,0.88) 38%,rgba(14,28,19,0.58) 68%,rgba(14,28,19,0.38) 100%);"></div>
  </div>

  <!-- Giant decorative kanji -->
  <div class="absolute inset-0 flex items-end justify-end pointer-events-none select-none" aria-hidden="true">
    <span class="hero-kanji font-light leading-none pr-2 pb-0" style="font-family:'Cormorant Garamond',serif;font-size:clamp(14rem,38vw,42rem);color:rgba(255,255,255,0.022);">茶</span>
  </div>

  <!-- Content -->
  <div class="relative z-10 w-full px-5 sm:px-10 md:px-16 lg:px-24 pt-28 pb-20">
    <div class="max-w-4xl mx-auto lg:mx-0 text-center lg:text-left">

      <p class="text-[10px] tracking-[0.65em] uppercase mb-8 sm:mb-10 fade-up-hero opacity-0"
         style="color:#7faa83;animation:fadeUpHero 1s cubic-bezier(0.16,1,0.3,1) 0.2s forwards;">
        抹茶 · Ceremonial Grade · Uji, Japan
      </p>

      <!-- H1 — one per page, keyword-rich -->
      <h1 class="font-light leading-[0.88] mb-6 sm:mb-8 fade-up-hero opacity-0"
          style="font-family:'Cormorant Garamond',serif;animation:fadeUpHero 1s cubic-bezier(0.16,1,0.3,1) 0.38s forwards;">
        <span class="block text-white" style="font-size:clamp(4.5rem,13vw,11.5rem);">Matcha</span>
        <span class="block" style="font-size:clamp(4.5rem,13vw,11.5rem);color:#7faa83;">&amp; Co</span>
      </h1>

      <div class="flex items-center gap-4 mb-8 fade-up-hero opacity-0 justify-center lg:justify-start"
           style="animation:fadeUpHero 1s cubic-bezier(0.16,1,0.3,1) 0.55s forwards;" aria-hidden="true">
        <div class="w-14 h-px" style="background:rgba(127,170,131,0.4);"></div>
        <p class="text-[10px] tracking-[0.5em] uppercase font-light" style="color:rgba(255,255,255,0.32);">Est. 2020</p>
      </div>

      <p class="text-base sm:text-lg font-light leading-relaxed max-w-xs mx-auto lg:mx-0 mb-12 sm:mb-14 fade-up-hero opacity-0"
         style="color:rgba(255,255,255,0.45);animation:fadeUpHero 1s cubic-bezier(0.16,1,0.3,1) 0.68s forwards;">
        Pure ceremonial matcha, stone-ground<br class="hidden sm:block">from the sacred hills of Uji, Japan.
      </p>

      <div class="flex flex-col sm:flex-row items-center gap-4 sm:gap-8 justify-center lg:justify-start fade-up-hero opacity-0"
           style="animation:fadeUpHero 1s cubic-bezier(0.16,1,0.3,1) 0.82s forwards;">
        <a href="#shop"
           class="w-full sm:w-auto text-center border text-[11px] tracking-[0.35em] uppercase px-10 py-4 transition-all duration-300"
           style="border-color:rgba(127,170,131,0.6);color:#7faa83;"
           onmouseover="this.style.background='#7faa83';this.style.color='#14231a';"
           onmouseout="this.style.background='transparent';this.style.color='#7faa83';">
          Shop Now
        </a>
        <a href="#about"
           class="flex items-center gap-4 text-[11px] tracking-[0.35em] uppercase transition-colors"
           style="color:rgba(255,255,255,0.3);"
           onmouseover="this.style.color='rgba(255,255,255,0.65)'"
           onmouseout="this.style.color='rgba(255,255,255,0.3)'">
          <span class="w-8 h-px inline-block" style="background:currentColor;" aria-hidden="true"></span>
          Our Story
        </a>
      </div>

    </div>
  </div>

  <!-- Scroll indicator -->
  <div class="absolute bottom-8 left-1/2 -translate-x-1/2 flex flex-col items-center gap-2.5 fade-up-hero opacity-0"
       style="animation:fadeUpHero 1.2s ease 1.1s forwards;" aria-hidden="true">
    <span class="text-[9px] tracking-[0.6em] uppercase" style="color:rgba(255,255,255,0.2);">Scroll</span>
    <div class="w-px h-12 overflow-hidden" style="background:rgba(255,255,255,0.07);">
      <div class="scroll-line w-full h-1/2" style="background:rgba(127,170,131,0.5);"></div>
    </div>
  </div>
</section>


<!-- ══════════════════════════════════════════════════════
     MARQUEE STRIP
══════════════════════════════════════════════════════ -->
<div class="overflow-hidden border-y" style="background:#f5f0eb;border-color:#e8e2d9;padding:17px 0;" aria-label="Our credentials" role="marquee">
  <div class="marquee-track" aria-hidden="true">
    <?php for ($i = 0; $i < 6; $i++): ?>
    <span class="flex items-center shrink-0 text-[10px] tracking-[0.52em] uppercase px-6" style="color:rgba(26,38,18,0.35);">
      CEREMONIAL GRADE <span class="mx-5" style="color:#7faa83;" aria-hidden="true">·</span>
      ORGANIC <span class="mx-5" style="color:#7faa83;" aria-hidden="true">·</span>
      UJI, JAPAN <span class="mx-5" style="color:#7faa83;" aria-hidden="true">·</span>
      HAND-PICKED <span class="mx-5" style="color:#7faa83;" aria-hidden="true">·</span>
      STONE GROUND <span class="mx-5" style="color:#7faa83;" aria-hidden="true">·</span>
      EST. 2020 <span class="mx-5" style="color:#7faa83;" aria-hidden="true">·</span>
    </span>
    <?php endfor; ?>
  </div>
</div>


<!-- ══════════════════════════════════════════════════════
     PHILOSOPHY / ABOUT — H2
══════════════════════════════════════════════════════ -->
<section id="about" aria-labelledby="about-heading" style="background:#f9f6f0;padding:6rem 1.25rem;">
  <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-24 items-center">

    <!-- Text side -->
    <div class="fade-up order-2 lg:order-1">
      <p class="text-[10px] tracking-[0.65em] uppercase mb-5" style="color:#7faa83;">哲学 · Philosophy</p>

      <h2 id="about-heading" class="font-light leading-tight mb-8"
          style="font-family:'Cormorant Garamond',serif;font-size:clamp(2.2rem,5vw,3.6rem);color:#1a2612;">
        The ancient art<br>of stillness,<br><em>one cup at a time.</em>
      </h2>

      <div class="w-12 h-px mb-8" style="background:#7faa83;"></div>

      <p class="text-sm sm:text-base leading-relaxed mb-5 max-w-md" style="color:rgba(26,38,18,0.58);">
        We believe in the Japanese philosophy of <em>ichigo ichie</em> — "one time, one meeting."
        Each bowl of matcha is a moment that will never come again.
      </p>
      <p class="text-sm sm:text-base leading-relaxed mb-12 max-w-md" style="color:rgba(26,38,18,0.58);">
        Our matcha is sourced directly from small family farms in Uji, Kyoto Prefecture —
        the birthplace of Japanese tea culture, where the craft has been perfected over eight centuries.
      </p>

      <a href="#teas"
         class="text-[11px] tracking-widest uppercase pb-1 transition-colors"
         style="color:#1a2612;border-bottom:1px solid rgba(26,38,18,0.3);"
         onmouseover="this.style.borderBottomColor='rgba(26,38,18,0.8)'"
         onmouseout="this.style.borderBottomColor='rgba(26,38,18,0.3)'">
        Explore Our Teas →
      </a>
    </div>

    <!-- Image side -->
    <div class="fade-up relative order-1 lg:order-2" style="transition-delay:0.15s;">
      <!-- Decorative Ma (間) kanji -->
      <div class="absolute -top-4 -right-2 leading-none select-none pointer-events-none font-light"
           style="font-family:'Cormorant Garamond',serif;font-size:clamp(8rem,18vw,16rem);color:rgba(26,38,18,0.04);"
           aria-hidden="true">間</div>

      <figure class="relative z-10 m-0">
        <div class="overflow-hidden" style="aspect-ratio:3/4;">
          <img src="<?php echo esc_url($img); ?>tea-set.jpg"
               alt="Traditional Japanese tea ceremony — clay teapot with two cups of golden sencha on a wooden serving tray"
               class="w-full h-full object-cover"
               loading="lazy" decoding="async"
               width="800" height="1067">
        </div>
        <!-- Floating origin label -->
        <figcaption class="absolute bottom-7 z-20 px-5 py-3.5 -left-2 sm:-left-8"
                    style="background:#14231a;">
          <p class="text-[9px] tracking-[0.5em] uppercase mb-0.5" style="color:#7faa83;">Origin</p>
          <p class="text-sm tracking-wide font-light" style="font-family:'Cormorant Garamond',serif;color:white;">Uji, Kyoto Prefecture</p>
        </figcaption>
      </figure>
    </div>

  </div>
</section>


<!-- ══════════════════════════════════════════════════════
     CINEMATIC / EXPERIENCE (full-bleed)
══════════════════════════════════════════════════════ -->
<section id="experience" class="relative overflow-hidden" style="height:clamp(50vh,65vh,80vh);" aria-label="Japanese tea experience">

  <img src="<?php echo esc_url($img); ?>blooming-tea.jpg"
       alt="Glass teapot with a blooming jasmine and chrysanthemum flower tea — steam rising, dark background"
       class="absolute inset-0 w-full h-full object-cover"
       style="object-position:center 35%;"
       loading="lazy" decoding="async"
       width="960" height="1200">

  <!-- Dark overlay -->
  <div class="absolute inset-0" style="background:rgba(14,28,19,0.62);" aria-hidden="true"></div>

  <!-- Centered quote -->
  <div class="relative z-10 h-full flex flex-col items-center justify-center text-center px-5 sm:px-10">
    <div class="w-8 h-px mx-auto mb-8" style="background:rgba(127,170,131,0.5);" aria-hidden="true"></div>
    <blockquote class="fade-up max-w-2xl">
      <p class="font-light italic leading-snug text-white"
         style="font-family:'Cormorant Garamond',serif;font-size:clamp(1.8rem,4.5vw,3.2rem);">
        "The tea ceremony is not about tea.<br>It is about the path to stillness."
      </p>
      <footer class="mt-8">
        <cite class="text-[10px] tracking-[0.55em] uppercase not-italic" style="color:rgba(255,255,255,0.38);">— Sen no Rikyū, 1522</cite>
      </footer>
    </blockquote>
    <div class="w-8 h-px mx-auto mt-8" style="background:rgba(127,170,131,0.5);" aria-hidden="true"></div>
  </div>
</section>


<!-- ══════════════════════════════════════════════════════
     TEA COLLECTION — H2 + H3s
══════════════════════════════════════════════════════ -->
<section id="teas" aria-labelledby="teas-heading" style="background:#ffffff;padding:6rem 1.25rem;">
  <div class="max-w-7xl mx-auto">

    <!-- Section header -->
    <div class="fade-up flex flex-col sm:flex-row sm:items-end justify-between mb-12 pb-7 gap-4"
         style="border-bottom:1px solid #e8e2d9;">
      <div>
        <p class="text-[10px] tracking-[0.65em] uppercase mb-3" style="color:#7faa83;">お茶 · Our Teas</p>
        <h2 id="teas-heading" class="font-light"
            style="font-family:'Cormorant Garamond',serif;font-size:clamp(2.4rem,6vw,4.2rem);color:#1a2612;">
          The Collection
        </h2>
      </div>
      <a href="#shop"
         class="text-[11px] tracking-widest uppercase self-start sm:self-auto transition-colors"
         style="color:rgba(26,38,18,0.4);"
         onmouseover="this.style.color='#1a2612'"
         onmouseout="this.style.color='rgba(26,38,18,0.4)'">
        View All →
      </a>
    </div>

    <!-- Slider wrapper -->
    <div class="relative fade-up">

      <div id="home-slider-track" class="slider-track overflow-hidden">
        <ul id="home-product-grid" class="flex gap-6 sm:gap-8" role="list">

          <!-- Card 1: Ceremonial Matcha -->
          <li class="tea-card flex-none">
            <article>
              <div class="relative overflow-hidden mb-5" style="aspect-ratio:3/4;background:#f5f0eb;">
                <img src="<?php echo esc_url($img); ?>leaf-double.jpg"
                     alt="Two fresh organic tea leaves from Uji, Japan — used for ceremonial grade Premium Matcha"
                     class="tea-card-img w-full h-full object-cover"
                     style="object-position:center 30%;"
                     loading="lazy" decoding="async"
                     width="600" height="800">
                <div class="card-overlay absolute inset-0" aria-hidden="true"></div>
                <span class="absolute top-4 left-4 px-3 py-1 text-[9px] tracking-widest uppercase"
                      style="background:#7faa83;color:#14231a;">Bestseller</span>
                <span class="absolute bottom-3 right-4 font-light leading-none select-none pointer-events-none"
                      style="font-family:'Cormorant Garamond',serif;font-size:5rem;color:rgba(255,255,255,0.15);"
                      aria-hidden="true">01</span>
              </div>
              <p class="text-[10px] tracking-[0.4em] uppercase mb-1.5" style="color:#7faa83;">Ceremonial Grade</p>
              <h3 class="font-light text-xl sm:text-2xl mb-2"
                  style="font-family:'Cormorant Garamond',serif;color:#1a2612;">Premium Matcha</h3>
              <p class="text-sm leading-relaxed mb-4" style="color:rgba(26,38,18,0.5);">Silky, umami-rich, with a sweet lingering finish.</p>
              <div class="flex items-center justify-between">
                <span class="text-base font-light" style="font-family:'Cormorant Garamond',serif;color:#1a2612;">¥2,800 / 30g</span>
                <button class="text-[10px] tracking-widest uppercase pb-px transition-colors"
                        style="color:#1a2612;border-bottom:1px solid rgba(26,38,18,0.25);"
                        aria-label="Add Premium Matcha to cart"
                        onmouseover="this.style.borderBottomColor='rgba(26,38,18,0.8)'"
                        onmouseout="this.style.borderBottomColor='rgba(26,38,18,0.25)'">Add →</button>
              </div>
            </article>
          </li>

          <!-- Card 2: Hojicha Blend -->
          <li class="tea-card flex-none">
            <article>
              <div class="relative overflow-hidden mb-5" style="aspect-ratio:3/4;background:#f5f0eb;">
                <img src="<?php echo esc_url($img); ?>herbal-blend.jpg"
                     alt="Aromatic hojicha and herbal tea blend with spices — top-down flat lay on linen cloth"
                     class="tea-card-img w-full h-full object-cover"
                     loading="lazy" decoding="async"
                     width="600" height="400">
                <div class="card-overlay absolute inset-0" aria-hidden="true"></div>
                <span class="absolute bottom-3 right-4 font-light leading-none select-none pointer-events-none"
                      style="font-family:'Cormorant Garamond',serif;font-size:5rem;color:rgba(255,255,255,0.15);"
                      aria-hidden="true">02</span>
              </div>
              <p class="text-[10px] tracking-[0.4em] uppercase mb-1.5" style="color:#7faa83;">Roasted Blend</p>
              <h3 class="font-light text-xl sm:text-2xl mb-2"
                  style="font-family:'Cormorant Garamond',serif;color:#1a2612;">Uji Hojicha</h3>
              <p class="text-sm leading-relaxed mb-4" style="color:rgba(26,38,18,0.5);">Earthy, roasted warmth with notes of caramel and wood.</p>
              <div class="flex items-center justify-between">
                <span class="text-base font-light" style="font-family:'Cormorant Garamond',serif;color:#1a2612;">¥1,900 / 50g</span>
                <button class="text-[10px] tracking-widest uppercase pb-px transition-colors"
                        style="color:#1a2612;border-bottom:1px solid rgba(26,38,18,0.25);"
                        aria-label="Add Uji Hojicha to cart"
                        onmouseover="this.style.borderBottomColor='rgba(26,38,18,0.8)'"
                        onmouseout="this.style.borderBottomColor='rgba(26,38,18,0.25)'">Add →</button>
              </div>
            </article>
          </li>

          <!-- Card 3: Blooming Tea -->
          <li class="tea-card flex-none">
            <article>
              <div class="relative overflow-hidden mb-5" style="aspect-ratio:3/4;background:#0e1c13;">
                <img src="<?php echo esc_url($img); ?>glass-tea.jpg"
                     alt="Glass cup of blooming flower herbal tea with dried petals — dark atmospheric background"
                     class="tea-card-img w-full h-full object-cover"
                     style="object-position:center 60%;"
                     loading="lazy" decoding="async"
                     width="600" height="900">
                <div class="card-overlay absolute inset-0" aria-hidden="true"></div>
                <span class="absolute top-4 left-4 px-3 py-1 text-[9px] tracking-widest uppercase"
                      style="background:#14231a;color:white;">New</span>
                <span class="absolute bottom-3 right-4 font-light leading-none select-none pointer-events-none"
                      style="font-family:'Cormorant Garamond',serif;font-size:5rem;color:rgba(255,255,255,0.15);"
                      aria-hidden="true">03</span>
              </div>
              <p class="text-[10px] tracking-[0.4em] uppercase mb-1.5" style="color:#7faa83;">Flowering Tea</p>
              <h3 class="font-light text-xl sm:text-2xl mb-2"
                  style="font-family:'Cormorant Garamond',serif;color:#1a2612;">Blooming Jasmine</h3>
              <p class="text-sm leading-relaxed mb-4" style="color:rgba(26,38,18,0.5);">Hand-rolled blossoms that unfurl into a living bouquet.</p>
              <div class="flex items-center justify-between">
                <span class="text-base font-light" style="font-family:'Cormorant Garamond',serif;color:#1a2612;">¥2,400 / 10 blooms</span>
                <button class="text-[10px] tracking-widest uppercase pb-px transition-colors"
                        style="color:#1a2612;border-bottom:1px solid rgba(26,38,18,0.25);"
                        aria-label="Add Blooming Jasmine to cart"
                        onmouseover="this.style.borderBottomColor='rgba(26,38,18,0.8)'"
                        onmouseout="this.style.borderBottomColor='rgba(26,38,18,0.25)'">Add →</button>
              </div>
            </article>
          </li>

          <!-- Card 4: Iced Sencha -->
          <li class="tea-card flex-none">
            <article>
              <div class="relative overflow-hidden mb-5" style="aspect-ratio:3/4;background:#0a1008;">
                <img src="<?php echo esc_url($img); ?>iced-tea.jpg"
                     alt="Refreshing iced tea drink with lime slices and mint on dark background — summer cold brew"
                     class="tea-card-img w-full h-full object-cover"
                     style="object-position:center 20%;"
                     loading="lazy" decoding="async"
                     width="600" height="800">
                <div class="card-overlay absolute inset-0" aria-hidden="true"></div>
                <span class="absolute bottom-3 right-4 font-light leading-none select-none pointer-events-none"
                      style="font-family:'Cormorant Garamond',serif;font-size:5rem;color:rgba(255,255,255,0.15);"
                      aria-hidden="true">04</span>
              </div>
              <p class="text-[10px] tracking-[0.4em] uppercase mb-1.5" style="color:#7faa83;">Cold Brew</p>
              <h3 class="font-light text-xl sm:text-2xl mb-2"
                  style="font-family:'Cormorant Garamond',serif;color:#1a2612;">Iced Sencha</h3>
              <p class="text-sm leading-relaxed mb-4" style="color:rgba(26,38,18,0.5);">Bright, grassy cold-brew with a clean citrus finish.</p>
              <div class="flex items-center justify-between">
                <span class="text-base font-light" style="font-family:'Cormorant Garamond',serif;color:#1a2612;">¥1,700 / 60g</span>
                <button class="text-[10px] tracking-widest uppercase pb-px transition-colors"
                        style="color:#1a2612;border-bottom:1px solid rgba(26,38,18,0.25);"
                        aria-label="Add Iced Sencha to cart"
                        onmouseover="this.style.borderBottomColor='rgba(26,38,18,0.8)'"
                        onmouseout="this.style.borderBottomColor='rgba(26,38,18,0.25)'">Add →</button>
              </div>
            </article>
          </li>

        </ul>
      </div>

      <!-- Slider nav bar -->
      <div class="flex items-center justify-between mt-10 pt-6" style="border-top:1px solid #e8e2d9;">
        <button id="home-slide-prev" class="slider-arrow-btn" aria-label="Previous tea" disabled>
          <svg width="18" height="10" viewBox="0 0 18 10" fill="none" aria-hidden="true">
            <path d="M17 5H1M1 5L5 1M1 5L5 9" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>
          <span class="slider-arrow-line"></span>
        </button>

        <div class="flex items-center gap-4 sm:gap-8">
          <div id="home-slider-dots" class="flex items-center gap-1 sm:gap-2" role="group" aria-label="Slider position"></div>
          <span id="home-slider-counter" class="slider-counter">01 / 01</span>
        </div>

        <button id="home-slide-next" class="slider-arrow-btn" aria-label="Next tea">
          <span class="slider-arrow-line"></span>
          <svg width="18" height="10" viewBox="0 0 18 10" fill="none" aria-hidden="true">
            <path d="M1 5H17M17 5L13 1M17 5L13 9" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>
        </button>
      </div>

    </div>
  </div>
</section>


<!-- ══════════════════════════════════════════════════════
     RITUAL — H2 + H3s
══════════════════════════════════════════════════════ -->
<section id="ritual" class="relative overflow-hidden" style="background:#14231a;padding:6rem 1.25rem;" aria-labelledby="ritual-heading">

  <!-- Decorative background kanji -->
  <div class="absolute inset-0 flex items-center justify-center pointer-events-none select-none" aria-hidden="true">
    <span class="font-light leading-none" style="font-family:'Cormorant Garamond',serif;font-size:clamp(16rem,42vw,48rem);color:rgba(255,255,255,0.022);">礼</span>
  </div>

  <div class="relative z-10 max-w-7xl mx-auto">

    <!-- Section header -->
    <div class="fade-up text-center mb-16 sm:mb-20">
      <p class="text-[10px] tracking-[0.65em] uppercase mb-4" style="color:#7faa83;">作法 · Ritual</p>
      <h2 id="ritual-heading" class="font-light"
          style="font-family:'Cormorant Garamond',serif;font-size:clamp(3rem,8vw,6rem);color:white;">
        The Ritual
      </h2>
    </div>

    <!-- Steps grid -->
    <div class="grid grid-cols-1 md:grid-cols-3" style="border-top:1px solid rgba(255,255,255,0.08);" role="list">

      <!-- Step 1 -->
      <article class="fade-up flex flex-col items-center text-center px-6 sm:px-10 py-12 border-b border-white/[0.08] md:border-b-0 md:border-r border-white/[0.08]"
               role="listitem">
        <p class="font-light leading-none mb-6" style="font-family:'Cormorant Garamond',serif;font-size:4.5rem;color:rgba(127,170,131,0.32);" aria-hidden="true">01</p>
        <svg width="40" height="28" viewBox="0 0 40 28" fill="none" class="mb-6" style="color:rgba(127,170,131,0.38);" aria-hidden="true">
          <path d="M4 8C4 8 10 22 20 22C30 22 36 8 36 8" stroke="currentColor" stroke-width="1.2" fill="none"/>
          <path d="M2 8L38 8" stroke="currentColor" stroke-width="1.2"/>
          <path d="M14 26L26 26M17 22L15 26M23 22L25 26" stroke="currentColor" stroke-width="1" opacity="0.6"/>
        </svg>
        <div class="w-8 h-px mx-auto mb-5" style="background:rgba(127,170,131,0.22);"></div>
        <h3 class="text-[11px] tracking-[0.35em] uppercase mb-4" style="color:white;">Warm the Bowl</h3>
        <p class="text-sm leading-relaxed max-w-xs" style="color:rgba(255,255,255,0.37);">Rinse your chawan with hot water to prepare it for the ceremony ahead.</p>
      </article>

      <!-- Step 2 -->
      <article class="fade-up flex flex-col items-center text-center px-6 sm:px-10 py-12 border-b border-white/[0.08] md:border-b-0 md:border-r border-white/[0.08]"
               style="transition-delay:0.15s;" role="listitem">
        <p class="font-light leading-none mb-6" style="font-family:'Cormorant Garamond',serif;font-size:4.5rem;color:rgba(127,170,131,0.32);" aria-hidden="true">02</p>
        <svg width="36" height="36" viewBox="0 0 36 36" fill="none" class="mb-6" style="color:rgba(127,170,131,0.38);" aria-hidden="true">
          <rect x="4" y="4" width="28" height="20" rx="2" stroke="currentColor" stroke-width="1.2" fill="none"/>
          <circle cx="12" cy="14" r="1.2" fill="currentColor"/>
          <circle cx="18" cy="14" r="1.2" fill="currentColor"/>
          <circle cx="24" cy="14" r="1.2" fill="currentColor"/>
          <circle cx="15" cy="10" r="1.2" fill="currentColor"/>
          <circle cx="21" cy="10" r="1.2" fill="currentColor"/>
          <path d="M18 24L18 32M13 32L23 32" stroke="currentColor" stroke-width="1.2"/>
        </svg>
        <div class="w-8 h-px mx-auto mb-5" style="background:rgba(127,170,131,0.22);"></div>
        <h3 class="text-[11px] tracking-[0.35em] uppercase mb-4" style="color:white;">Sift &amp; Measure</h3>
        <p class="text-sm leading-relaxed max-w-xs" style="color:rgba(255,255,255,0.37);">Sift 2 chashaku scoops through a fine sieve for a perfectly smooth bowl.</p>
      </article>

      <!-- Step 3 -->
      <article class="fade-up flex flex-col items-center text-center px-6 sm:px-10 py-12"
               style="transition-delay:0.3s;" role="listitem">
        <p class="font-light leading-none mb-6" style="font-family:'Cormorant Garamond',serif;font-size:4.5rem;color:rgba(127,170,131,0.32);" aria-hidden="true">03</p>
        <svg width="32" height="40" viewBox="0 0 32 40" fill="none" class="mb-6" style="color:rgba(127,170,131,0.38);" aria-hidden="true">
          <path d="M16 4L16 28" stroke="currentColor" stroke-width="1.4"/>
          <path d="M16 12C16 12 8 16 8 22C8 26 11 28 16 28" stroke="currentColor" stroke-width="1" fill="none"/>
          <path d="M16 12C16 12 24 16 24 22C24 26 21 28 16 28" stroke="currentColor" stroke-width="1" fill="none"/>
          <path d="M13 2L19 2M14 6L18 6" stroke="currentColor" stroke-width="1.2"/>
        </svg>
        <div class="w-8 h-px mx-auto mb-5" style="background:rgba(127,170,131,0.22);"></div>
        <h3 class="text-[11px] tracking-[0.35em] uppercase mb-4" style="color:white;">Whisk to Foam</h3>
        <p class="text-sm leading-relaxed max-w-xs" style="color:rgba(255,255,255,0.37);">Add 70ml water at 80°C. Whisk in a W motion until silky foam forms.</p>
      </article>

    </div>
  </div>
</section>


<!-- ══════════════════════════════════════════════════════
     STATS
══════════════════════════════════════════════════════ -->
<section aria-label="By the numbers" style="background:#f9f6f0;padding:5rem 1.25rem;border-bottom:1px solid #e8e2d9;">
  <dl class="max-w-5xl mx-auto grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
    <div class="fade-up">
      <dt class="text-[10px] tracking-widest uppercase mt-2 order-2" style="color:rgba(26,38,18,0.4);">Years of Tradition</dt>
      <dd class="font-light leading-none mb-2 order-1" style="font-family:'Cormorant Garamond',serif;font-size:clamp(2.5rem,5vw,3.5rem);color:#1a2612;">800+</dd>
    </div>
    <div class="fade-up" style="transition-delay:0.1s;">
      <dt class="text-[10px] tracking-widest uppercase mt-2" style="color:rgba(26,38,18,0.4);">Family Farms</dt>
      <dd class="font-light leading-none mb-2" style="font-family:'Cormorant Garamond',serif;font-size:clamp(2.5rem,5vw,3.5rem);color:#1a2612;">12</dd>
    </div>
    <div class="fade-up" style="transition-delay:0.2s;">
      <dt class="text-[10px] tracking-widest uppercase mt-2" style="color:rgba(26,38,18,0.4);">Organic Certified</dt>
      <dd class="font-light leading-none mb-2" style="font-family:'Cormorant Garamond',serif;font-size:clamp(2.5rem,5vw,3.5rem);color:#1a2612;">100%</dd>
    </div>
    <div class="fade-up" style="transition-delay:0.3s;">
      <dt class="text-[10px] tracking-widest uppercase mt-2" style="color:rgba(26,38,18,0.4);">Origin, Japan</dt>
      <dd class="font-light leading-none mb-2" style="font-family:'Cormorant Garamond',serif;font-size:clamp(2.5rem,5vw,3.5rem);color:#1a2612;">Uji</dd>
    </div>
  </dl>
</section>


<!-- ══════════════════════════════════════════════════════
     CTA / SHOP — H2
══════════════════════════════════════════════════════ -->
<section id="shop" class="relative overflow-hidden" style="background:#f9f6f0;padding:8rem 1.25rem;" aria-labelledby="cta-heading">

  <!-- Decorative branch — bottom right -->
  <div class="absolute bottom-0 right-0 pointer-events-none select-none hidden sm:block"
       style="width:36%;opacity:0.42;transform:translateY(8%);" aria-hidden="true">
    <img src="<?php echo esc_url($img); ?>branch.jpg" alt="" loading="lazy" decoding="async" width="800" height="600">
  </div>

  <!-- Decorative tea bowl — top left -->
  <div class="absolute top-0 left-0 pointer-events-none select-none hidden md:block"
       style="width:20%;opacity:0.18;transform:translate(-25%,-25%) rotate(175deg);" aria-hidden="true">
    <img src="<?php echo esc_url($img); ?>leaf-single.jpg" alt="" loading="lazy" decoding="async" width="400" height="600">
  </div>

  <div class="relative z-10 max-w-2xl mx-auto text-center fade-up">
    <p class="text-[10px] tracking-[0.65em] uppercase mb-5" style="color:#7faa83;">一期一会 · Ichigo Ichie</p>

    <h2 id="cta-heading" class="font-light leading-tight mb-7"
        style="font-family:'Cormorant Garamond',serif;font-size:clamp(3.2rem,9vw,6.5rem);color:#1a2612;">
      Begin Your<br><em>Journey</em>
    </h2>

    <p class="text-sm sm:text-base leading-relaxed mb-12 max-w-sm mx-auto" style="color:rgba(26,38,18,0.5);">
      Every cup is a new beginning. Discover the ritual that has centered minds for over eight centuries.
    </p>

    <div class="flex flex-col sm:flex-row items-center justify-center gap-4 sm:gap-8">
      <a href="#"
         class="w-full sm:w-auto text-center text-[11px] tracking-[0.35em] uppercase px-14 py-4 transition-colors duration-300"
         style="background:#14231a;color:white;"
         onmouseover="this.style.background='#3d6b4f'"
         onmouseout="this.style.background='#14231a'">
        Shop Now
      </a>
      <a href="#about"
         class="text-[11px] tracking-widest uppercase pb-1 transition-colors"
         style="color:rgba(26,38,18,0.45);border-bottom:1px solid rgba(26,38,18,0.2);"
         onmouseover="this.style.color='#1a2612';this.style.borderBottomColor='rgba(26,38,18,0.55)'"
         onmouseout="this.style.color='rgba(26,38,18,0.45)';this.style.borderBottomColor='rgba(26,38,18,0.2)'">
        Our Story
      </a>
    </div>
  </div>
</section>


<!-- ══════════════════════════════════════════════════════
     FOOTER
══════════════════════════════════════════════════════ -->
<footer style="background:#14231a;padding:4.5rem 1.25rem 2.5rem;" role="contentinfo">
  <div class="max-w-7xl mx-auto">

    <!-- Top row -->
    <div class="flex flex-col md:flex-row items-start justify-between gap-12 mb-14">

      <!-- Brand -->
      <div class="shrink-0">
        <p class="font-light mb-1.5" style="font-family:'Cormorant Garamond',serif;font-size:1.65rem;color:white;">Matcha &amp; Co</p>
        <p class="text-[10px] tracking-[0.5em]" style="color:rgba(255,255,255,0.22);">抹茶 · Uji, Kyoto</p>
      </div>

      <!-- Navigation -->
      <nav aria-label="Footer navigation" class="grid grid-cols-2 gap-x-14 gap-y-3.5">
        <a href="#teas"   class="footer-link text-[10px] tracking-widest uppercase">Our Teas</a>
        <a href="#"       class="footer-link text-[10px] tracking-widest uppercase">Instagram</a>
        <a href="#about"  class="footer-link text-[10px] tracking-widest uppercase">Philosophy</a>
        <a href="#"       class="footer-link text-[10px] tracking-widest uppercase">Pinterest</a>
        <a href="#ritual" class="footer-link text-[10px] tracking-widest uppercase">The Ritual</a>
        <a href="#"       class="footer-link text-[10px] tracking-widest uppercase">Contact</a>
      </nav>

      <!-- Newsletter -->
      <div style="max-width:280px;width:100%;">
        <p class="text-[10px] tracking-widest uppercase mb-3.5" style="color:rgba(255,255,255,0.45);">Stay connected</p>
        <form class="flex" style="border:1px solid rgba(255,255,255,0.14);" action="#" method="post" aria-label="Newsletter signup">
          <label for="footer-email" class="sr-only">Your email address</label>
          <input id="footer-email" type="email" name="email" placeholder="your@email.com" required
                 class="bg-transparent text-xs px-4 py-3 flex-1 outline-none tracking-wide"
                 style="color:rgba(255,255,255,0.52);font-family:'DM Sans',sans-serif;min-width:0;"
                 onfocus="this.closest('form').style.borderColor='rgba(127,170,131,0.5)'"
                 onblur="this.closest('form').style.borderColor='rgba(255,255,255,0.14)'">
          <button type="submit"
                  class="text-[11px] tracking-widest uppercase px-4 py-3 transition-colors shrink-0"
                  style="border-left:1px solid rgba(255,255,255,0.14);color:rgba(255,255,255,0.32);"
                  aria-label="Subscribe to newsletter"
                  onmouseover="this.style.color='#7faa83'"
                  onmouseout="this.style.color='rgba(255,255,255,0.32)'">→</button>
        </form>
      </div>
    </div>

    <!-- Bottom bar -->
    <div class="flex flex-col sm:flex-row justify-between items-center gap-3 pt-7"
         style="border-top:1px solid rgba(255,255,255,0.07);">
      <small class="text-[10px] tracking-widest" style="color:rgba(255,255,255,0.18);">
        © <?php echo esc_html(date('Y')); ?> Matcha &amp; Co. All rights reserved.
      </small>
      <p class="text-[10px] tracking-widest" style="color:rgba(255,255,255,0.16);font-family:'Cormorant Garamond',serif;font-size:0.8rem;letter-spacing:0.18em;" lang="ja">
        一杯のお茶で世界が変わる
      </p>
    </div>

  </div>
</footer>

<script>
(function () {
  const track    = document.getElementById('home-slider-track');
  const grid     = document.getElementById('home-product-grid');
  const btnPrev  = document.getElementById('home-slide-prev');
  const btnNext  = document.getElementById('home-slide-next');
  const dotsWrap = document.getElementById('home-slider-dots');
  const counter  = document.getElementById('home-slider-counter');

  if (!track) return;

  let currentIndex = 0;
  let cardsPerView = 3;
  let dots         = [];
  const cards      = Array.from(grid.querySelectorAll('.tea-card'));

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
    cards.forEach(card => { card.style.width = w + 'px'; card.style.minWidth = w + 'px'; });
  }

  function maxIndex() { return Math.max(0, cards.length - cardsPerView); }
  function pad(n)     { return String(n).padStart(2, '0'); }

  function buildDots() {
    dotsWrap.innerHTML = '';
    dots = [];
    for (let i = 0; i <= maxIndex(); i++) {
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

  setCardWidths();
  buildDots();
})();
</script>

<?php get_footer(); ?>
