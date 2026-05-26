<?php get_header(); ?>

<main style="min-height:80vh;display:flex;align-items:center;justify-content:center;background:#f9f6f0;">
  <div style="text-align:center;padding:2rem;">

    <p style="font-family:'Cormorant Garamond',serif;font-size:8rem;font-weight:300;color:#e8e2d9;line-height:1;margin:0;">
      404
    </p>

    <h1 style="font-family:'Cormorant Garamond',serif;font-size:2.5rem;font-weight:300;color:#1a2612;margin:1rem 0 0.5rem;">
      Page not found
    </h1>

    <p style="font-size:0.9rem;color:rgba(26,38,18,0.5);margin-bottom:2.5rem;letter-spacing:0.05em;">
      The page you're looking for has moved or doesn't exist.
    </p>

    <a href="<?php echo esc_url(home_url('/')); ?>"
       style="display:inline-block;background:#1a2e1a;color:white;padding:14px 40px;font-size:11px;letter-spacing:0.35em;text-transform:uppercase;text-decoration:none;">
      Back to Home
    </a>

  </div>
</main>

<?php get_footer(); ?>