<?php
/**
 * Template Name: About
 * Used automatically for page with slug: about
 */
get_header();
$img = get_template_directory_uri() . '/assets/images/';
?>

<!-- JSON-LD: About page -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "AboutPage",
  "name": "Our Story — Matcha & Co",
  "description": "The story behind Matcha & Co — a Japanese tea brand rooted in the 800-year tradition of Uji, Kyoto",
  "url": "<?php echo esc_url(home_url('/about/')); ?>",
  "breadcrumb": {
    "@type": "BreadcrumbList",
    "itemListElement": [
      { "@type": "ListItem", "position": 1, "name": "Home",        "item": "<?php echo esc_url(home_url('/')); ?>" },
      { "@type": "ListItem", "position": 2, "name": "Our Story",   "item": "<?php echo esc_url(home_url('/about/')); ?>" }
    ]
  }
}
</script>


<!-- ══════════════════════════════════════════════════════
     HERO — H1
══════════════════════════════════════════════════════ -->
<section class="relative flex items-end overflow-hidden" style="min-height:80vh;" aria-label="About Matcha and Co">

  <div class="absolute inset-0" aria-hidden="true">
    <img src="<?php echo esc_url($img); ?>tea-bowl.jpg"
         alt=""
         class="w-full h-full object-cover"
         style="object-position:center 30%;"
         fetchpriority="high" loading="eager"
         width="960" height="1280">
    <div class="absolute inset-0" style="background:linear-gradient(to top, rgba(14,28,19,0.96) 0%, rgba(14,28,19,0.5) 50%, rgba(14,28,19,0.25) 100%);"></div>
  </div>

  <!-- Breadcrumb -->
  <div class="absolute top-28 left-5 sm:left-10 md:left-14 z-10">
    <nav aria-label="Breadcrumb">
      <ol class="flex items-center gap-2 text-[10px] tracking-widest uppercase" style="color:rgba(255,255,255,0.35);" role="list">
        <li><a href="<?php echo esc_url(home_url('/')); ?>" class="transition-colors" style="color:rgba(255,255,255,0.35);" onmouseover="this.style.color='rgba(255,255,255,0.7)'" onmouseout="this.style.color='rgba(255,255,255,0.35)'">Home</a></li>
        <li aria-hidden="true"><span class="mx-2" style="color:#7faa83;">·</span></li>
        <li aria-current="page" style="color:rgba(255,255,255,0.6);">Our Story</li>
      </ol>
    </nav>
  </div>

  <div class="relative z-10 w-full px-5 sm:px-10 md:px-14 pb-20 sm:pb-24">
    <p class="text-[10px] tracking-[0.65em] uppercase mb-4" style="color:#7faa83;">物語 · Our Story</p>
    <h1 class="font-light leading-tight"
        style="font-family:'Cormorant Garamond',serif;font-size:clamp(3.5rem,10vw,8.5rem);color:white;">
      About Us
    </h1>
    <p class="text-sm sm:text-base font-light mt-5 max-w-md" style="color:rgba(255,255,255,0.48);">
      A Japanese tea brand rooted in 800 years of Uji tradition, built for the modern ritual.
    </p>
  </div>
</section>


<!-- ══════════════════════════════════════════════════════
     THE STORY — H2, editorial split
══════════════════════════════════════════════════════ -->
<section style="background:#f9f6f0;padding:7rem 1.25rem;" aria-labelledby="story-heading">
  <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-2 gap-14 lg:gap-24 items-start">

    <!-- Text side -->
    <div class="fade-up">
      <p class="text-[10px] tracking-[0.65em] uppercase mb-5" style="color:#7faa83;">創業 · Founding</p>
      <h2 id="story-heading" class="font-light leading-tight mb-8"
          style="font-family:'Cormorant Garamond',serif;font-size:clamp(2.2rem,5vw,3.6rem);color:#1a2612;">
        Born from a<br><em>single bowl of matcha</em>
      </h2>
      <div class="w-12 h-px mb-8" style="background:#7faa83;"></div>

      <!-- Pull quote -->
      <blockquote class="mb-8 pl-5" style="border-left:2px solid #7faa83;">
        <p class="font-light italic text-lg sm:text-xl leading-snug" style="font-family:'Cormorant Garamond',serif;color:#3d6b4f;">
          "I didn't set out to start a tea company. I set out to find the cup that changed my life — and share it."
        </p>
        <footer class="mt-3 text-[10px] tracking-widest uppercase" style="color:rgba(26,38,18,0.4);">— Founder, Matcha &amp; Co</footer>
      </blockquote>

      <p class="text-sm sm:text-base leading-relaxed mb-5 max-w-md" style="color:rgba(26,38,18,0.58);">
        In 2018, during a stay in Uji, Kyoto, our founder experienced a traditional tea ceremony that stopped time.
        Not through magic — but through the deliberate, unhurried act of preparing one perfect bowl.
      </p>
      <p class="text-sm sm:text-base leading-relaxed mb-5 max-w-md" style="color:rgba(26,38,18,0.58);">
        Two years later, Matcha &amp; Co was founded with a single mission: to bring that stillness into everyday life.
        We work directly with 12 family farms in Uji, cutting out every middleman between the leaf and your cup.
      </p>
      <p class="text-sm sm:text-base leading-relaxed max-w-md" style="color:rgba(26,38,18,0.58);">
        Every batch is small. Every harvest is seasonal. Every gram is traceable to a specific field, a specific family,
        a specific day in May when the first-flush leaves are gathered by hand.
      </p>
    </div>

    <!-- Image side -->
    <div class="fade-up relative" style="transition-delay:0.15s;">
      <div class="absolute -top-4 -right-2 leading-none select-none pointer-events-none font-light"
           style="font-family:'Cormorant Garamond',serif;font-size:clamp(8rem,18vw,16rem);color:rgba(26,38,18,0.04);"
           aria-hidden="true">匠</div>
      <figure class="relative z-10 m-0">
        <div class="overflow-hidden" style="aspect-ratio:3/4;">
          <img src="<?php echo esc_url($img); ?>tea-set.jpg"
               alt="Traditional Japanese tea ceremony — clay teapot with two cups of golden sencha on wooden tray, representing the art of Matcha & Co"
               class="w-full h-full object-cover"
               loading="lazy" decoding="async"
               width="800" height="1067">
        </div>
        <figcaption class="absolute bottom-7 z-20 px-5 py-3.5 -left-2 sm:-left-8" style="background:#14231a;">
          <p class="text-[9px] tracking-[0.5em] uppercase mb-0.5" style="color:#7faa83;">Founded</p>
          <p class="text-sm tracking-wide font-light" style="font-family:'Cormorant Garamond',serif;color:white;">Uji, Kyoto — 2020</p>
        </figcaption>
      </figure>
    </div>

  </div>
</section>


<!-- ══════════════════════════════════════════════════════
     OUR VALUES — H2 + H3s
══════════════════════════════════════════════════════ -->
<section style="background:#ffffff;padding:6rem 1.25rem;" aria-labelledby="values-heading">
  <div class="max-w-7xl mx-auto">

    <div class="fade-up text-center mb-14">
      <p class="text-[10px] tracking-[0.65em] uppercase mb-4" style="color:#7faa83;">理念 · Values</p>
      <h2 id="values-heading" class="font-light"
          style="font-family:'Cormorant Garamond',serif;font-size:clamp(2.2rem,5.5vw,3.8rem);color:#1a2612;">
        What we stand for
      </h2>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-px" style="background:#f0ece6;">

      <article class="fade-up p-10 sm:p-14" style="background:#fff;">
        <!-- Purity icon -->
        <svg width="44" height="44" viewBox="0 0 44 44" fill="none" class="mb-8" style="color:#7faa83;" aria-hidden="true">
          <path d="M22 4C22 4 8 14 8 26C8 34.84 14.27 40 22 40C29.73 40 36 34.84 36 26C36 14 22 4 22 4Z" stroke="currentColor" stroke-width="1.2" fill="none"/>
          <path d="M22 40V30M22 30C18 30 15 27 15 23" stroke="currentColor" stroke-width="1" stroke-linecap="round"/>
        </svg>
        <h3 class="font-light text-2xl mb-4" style="font-family:'Cormorant Garamond',serif;color:#1a2612;">Purity</h3>
        <div class="w-8 h-px mb-5" style="background:#7faa83;"></div>
        <p class="text-sm leading-relaxed" style="color:rgba(26,38,18,0.55);">
          We source single-origin teas with full traceability — no blending to mask poor quality, no artificial flavours, no shortcuts.
          What's in the bag is what grew in the field.
        </p>
      </article>

      <article class="fade-up p-10 sm:p-14" style="background:#fff;transition-delay:0.12s;">
        <!-- Tradition icon -->
        <svg width="44" height="44" viewBox="0 0 44 44" fill="none" class="mb-8" style="color:#7faa83;" aria-hidden="true">
          <circle cx="22" cy="22" r="16" stroke="currentColor" stroke-width="1.2" fill="none"/>
          <path d="M22 10v12l7 4" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
          <circle cx="22" cy="22" r="1.5" fill="currentColor"/>
        </svg>
        <h3 class="font-light text-2xl mb-4" style="font-family:'Cormorant Garamond',serif;color:#1a2612;">Tradition</h3>
        <div class="w-8 h-px mb-5" style="background:#7faa83;"></div>
        <p class="text-sm leading-relaxed" style="color:rgba(26,38,18,0.55);">
          Eight centuries of Japanese tea wisdom guide every decision we make.
          We don't reinvent the wheel — we honour it, then carefully share it with the world.
        </p>
      </article>

      <article class="fade-up p-10 sm:p-14" style="background:#fff;transition-delay:0.24s;">
        <!-- Sustainability icon -->
        <svg width="44" height="44" viewBox="0 0 44 44" fill="none" class="mb-8" style="color:#7faa83;" aria-hidden="true">
          <path d="M8 36C8 36 14 20 28 16C28 16 24 28 12 32" stroke="currentColor" stroke-width="1.2" fill="none" stroke-linecap="round"/>
          <path d="M28 16C28 16 36 18 38 28C32 28 26 24 22 18" stroke="currentColor" stroke-width="1.2" fill="none" stroke-linecap="round"/>
          <path d="M12 36C16 32 20 26 22 18" stroke="currentColor" stroke-width="1" stroke-dasharray="2 3"/>
        </svg>
        <h3 class="font-light text-2xl mb-4" style="font-family:'Cormorant Garamond',serif;color:#1a2612;">Sustainability</h3>
        <div class="w-8 h-px mb-5" style="background:#7faa83;"></div>
        <p class="text-sm leading-relaxed" style="color:rgba(26,38,18,0.55);">
          All our partner farms are certified organic. We use compostable packaging, offset our shipping,
          and return a portion of each sale to support tea-farming communities in Kyoto.
        </p>
      </article>

    </div>
  </div>
</section>


<!-- ══════════════════════════════════════════════════════
     THE ORIGIN — dark, H2
══════════════════════════════════════════════════════ -->
<section style="background:#14231a;padding:6rem 1.25rem;" aria-labelledby="origin-heading">
  <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-20 items-center">

    <!-- Image -->
    <div class="fade-up overflow-hidden" style="aspect-ratio:4/3;">
      <img src="<?php echo esc_url($img); ?>hero-bg.jpg"
           alt="Lush green tea bushes growing in morning mist in Uji, Kyoto Prefecture — the birthplace of Japanese tea"
           class="w-full h-full object-cover"
           loading="lazy" decoding="async"
           width="800" height="600">
    </div>

    <!-- Text -->
    <div class="fade-up" style="transition-delay:0.12s;">
      <p class="text-[10px] tracking-[0.65em] uppercase mb-5" style="color:#7faa83;">起源 · Origin</p>
      <h2 id="origin-heading" class="font-light leading-tight mb-8"
          style="font-family:'Cormorant Garamond',serif;font-size:clamp(2rem,5vw,3.4rem);color:white;">
        Uji, Kyoto<br><em>Since the 12th century</em>
      </h2>
      <div class="w-12 h-px mb-8" style="background:rgba(127,170,131,0.5);"></div>

      <p class="text-sm sm:text-base leading-relaxed mb-6 max-w-md" style="color:rgba(255,255,255,0.5);">
        Nestled between the Uji River and the mountains of Kyoto, the Uji region has produced Japan's finest teas
        since Buddhist monks first cultivated the hillsides in the 12th century.
      </p>
      <p class="text-sm sm:text-base leading-relaxed mb-10 max-w-md" style="color:rgba(255,255,255,0.5);">
        The combination of morning mists rising from the river, mineral-rich volcanic soil, and cool mountain air
        creates the precise conditions for producing teas of extraordinary complexity and sweetness.
      </p>

      <div class="grid grid-cols-3 gap-6">
        <div>
          <p class="font-light leading-none mb-1.5" style="font-family:'Cormorant Garamond',serif;font-size:2.4rem;color:white;">12</p>
          <p class="text-[10px] tracking-widest uppercase" style="color:rgba(255,255,255,0.3);">Partner<br>Farms</p>
        </div>
        <div>
          <p class="font-light leading-none mb-1.5" style="font-family:'Cormorant Garamond',serif;font-size:2.4rem;color:white;">100%</p>
          <p class="text-[10px] tracking-widest uppercase" style="color:rgba(255,255,255,0.3);">Organic<br>Certified</p>
        </div>
        <div>
          <p class="font-light leading-none mb-1.5" style="font-family:'Cormorant Garamond',serif;font-size:2.4rem;color:white;">850+</p>
          <p class="text-[10px] tracking-widest uppercase" style="color:rgba(255,255,255,0.3);">Years of<br>History</p>
        </div>
      </div>
    </div>

  </div>
</section>


<!-- ══════════════════════════════════════════════════════
     FROM LEAF TO CUP — process, H2 + H3s
══════════════════════════════════════════════════════ -->
<section style="background:#f9f6f0;padding:6rem 1.25rem;" aria-labelledby="process-heading">
  <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-2 gap-14 lg:gap-20 items-center">

    <!-- Process steps -->
    <div class="fade-up">
      <p class="text-[10px] tracking-[0.65em] uppercase mb-5" style="color:#7faa83;">工程 · Process</p>
      <h2 id="process-heading" class="font-light leading-tight mb-12"
          style="font-family:'Cormorant Garamond',serif;font-size:clamp(2rem,5vw,3.4rem);color:#1a2612;">
        From leaf<br><em>to your cup</em>
      </h2>

      <ol class="space-y-0" role="list">
        <?php
        $steps = [
          ['n'=>'01','title'=>'Shading',     'text'=>'Bushes are covered for 20–30 days before harvest to boost chlorophyll and L-theanine.'],
          ['n'=>'02','title'=>'Hand-picking', 'text'=>'Only the finest young leaves and buds are hand-selected — never machine-harvested.'],
          ['n'=>'03','title'=>'Steaming',     'text'=>'Leaves are steamed within hours of picking to halt oxidation and lock in vivid colour.'],
          ['n'=>'04','title'=>'Stone-grinding','text'=>'Dried tencha leaves are slowly ground by granite millstones at 30rpm to preserve flavour.'],
          ['n'=>'05','title'=>'To you',       'text'=>'Sealed in nitrogen-flushed tins and shipped directly — from the farm to your door.'],
        ];
        foreach ($steps as $i => $s):
          $last = $i === count($steps) - 1;
        ?>
        <li class="flex gap-6 relative <?php echo $last ? '' : 'pb-8'; ?>">
          <?php if (!$last): ?>
          <div class="absolute left-5 top-10 bottom-0 w-px" style="background:#e8e2d9;" aria-hidden="true"></div>
          <?php endif; ?>
          <div class="shrink-0 w-10 h-10 flex items-center justify-center rounded-full z-10"
               style="background:#f0ece6;border:1px solid #e8e2d9;">
            <span class="text-[11px] tracking-wider font-light" style="color:#7faa83;"><?php echo esc_html($s['n']); ?></span>
          </div>
          <div class="pt-1.5 min-w-0">
            <h3 class="font-light text-lg mb-1.5" style="font-family:'Cormorant Garamond',serif;color:#1a2612;"><?php echo esc_html($s['title']); ?></h3>
            <p class="text-sm leading-relaxed" style="color:rgba(26,38,18,0.55);"><?php echo esc_html($s['text']); ?></p>
          </div>
        </li>
        <?php endforeach; ?>
      </ol>
    </div>

    <!-- Atmospheric image -->
    <div class="fade-up overflow-hidden" style="transition-delay:0.15s;aspect-ratio:3/4;">
      <img src="<?php echo esc_url($img); ?>blooming-tea.jpg"
           alt="Glass teapot with blooming jasmine flower tea and rising steam — hand-crafted Japanese flowering tea ceremony"
           class="w-full h-full object-cover"
           loading="lazy" decoding="async"
           width="960" height="1280">
    </div>

  </div>
</section>


<!-- ══════════════════════════════════════════════════════
     STATS BAR
══════════════════════════════════════════════════════ -->
<section style="background:#14231a;padding:5rem 1.25rem;" aria-label="Key facts">
  <dl class="max-w-5xl mx-auto grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
    <div class="fade-up">
      <dd class="font-light leading-none mb-2" style="font-family:'Cormorant Garamond',serif;font-size:clamp(2.5rem,5vw,3.5rem);color:white;">2020</dd>
      <dt class="text-[10px] tracking-widest uppercase" style="color:rgba(255,255,255,0.3);">Year Founded</dt>
    </div>
    <div class="fade-up" style="transition-delay:0.1s;">
      <dd class="font-light leading-none mb-2" style="font-family:'Cormorant Garamond',serif;font-size:clamp(2.5rem,5vw,3.5rem);color:white;">12</dd>
      <dt class="text-[10px] tracking-widest uppercase" style="color:rgba(255,255,255,0.3);">Partner Farms</dt>
    </div>
    <div class="fade-up" style="transition-delay:0.2s;">
      <dd class="font-light leading-none mb-2" style="font-family:'Cormorant Garamond',serif;font-size:clamp(2.5rem,5vw,3.5rem);color:white;">6</dd>
      <dt class="text-[10px] tracking-widest uppercase" style="color:rgba(255,255,255,0.3);">Teas in Collection</dt>
    </div>
    <div class="fade-up" style="transition-delay:0.3s;">
      <dd class="font-light leading-none mb-2" style="font-family:'Cormorant Garamond',serif;font-size:clamp(2.5rem,5vw,3.5rem);color:white;">Uji</dd>
      <dt class="text-[10px] tracking-widest uppercase" style="color:rgba(255,255,255,0.3);">Origin, Japan</dt>
    </div>
  </dl>
</section>


<!-- ══════════════════════════════════════════════════════
     CTA → SHOP
══════════════════════════════════════════════════════ -->
<section style="background:#f9f6f0;padding:7rem 1.25rem;text-align:center;position:relative;overflow:hidden;"
         aria-labelledby="about-cta-heading">

  <!-- Decorative images -->
  <div class="absolute bottom-0 right-0 pointer-events-none hidden sm:block"
       style="width:28%;opacity:0.35;transform:translateY(10%);" aria-hidden="true">
    <img src="<?php echo esc_url($img); ?>plant.jpg" alt="" loading="lazy" decoding="async" width="400" height="500">
  </div>
  <div class="absolute top-0 left-0 pointer-events-none hidden md:block"
       style="width:18%;opacity:0.22;transform:translate(-20%,-15%) rotate(165deg);" aria-hidden="true">
    <img src="<?php echo esc_url($img); ?>leaf-single.jpg" alt="" loading="lazy" decoding="async" width="300" height="450">
  </div>

  <div class="fade-up relative z-10 max-w-xl mx-auto">
    <p class="text-[10px] tracking-[0.65em] uppercase mb-5" style="color:#7faa83;">一期一会 · One time, one meeting</p>
    <h2 id="about-cta-heading" class="font-light leading-tight mb-6"
        style="font-family:'Cormorant Garamond',serif;font-size:clamp(2.8rem,8vw,6rem);color:#1a2612;">
      Ready to begin<br><em>your ritual?</em>
    </h2>
    <p class="text-sm sm:text-base leading-relaxed mb-12 max-w-sm mx-auto" style="color:rgba(26,38,18,0.5);">
      Every tea in our collection carries the story of the farmers who grew it and the centuries of craft behind it.
    </p>
    <div class="flex flex-col sm:flex-row items-center justify-center gap-4 sm:gap-8">
      <a href="<?php echo esc_url(home_url('/our-teas/')); ?>"
         class="w-full sm:w-auto text-center text-[11px] tracking-[0.35em] uppercase px-14 py-4 transition-colors duration-300"
         style="background:#14231a;color:white;"
         onmouseover="this.style.background='#3d6b4f'"
         onmouseout="this.style.background='#14231a'">
        Shop the Collection
      </a>
      <a href="<?php echo esc_url(home_url('/')); ?>"
         class="text-[11px] tracking-widest uppercase pb-1 transition-colors"
         style="color:rgba(26,38,18,0.45);border-bottom:1px solid rgba(26,38,18,0.2);"
         onmouseover="this.style.color='#1a2612';this.style.borderBottomColor='rgba(26,38,18,0.55)'"
         onmouseout="this.style.color='rgba(26,38,18,0.45)';this.style.borderBottomColor='rgba(26,38,18,0.2)'">
        Back to Home
      </a>
    </div>
  </div>
</section>


<?php get_footer(); ?>
