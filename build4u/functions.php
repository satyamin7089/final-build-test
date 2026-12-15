<?php
/**
 * Build4U theme setup.
 *
 * @package Build4U
 */

defined( 'ABSPATH' ) || exit;

define( 'BUILD4U_VERSION', '1.2.0' );

require_once get_template_directory() . '/inc/pages.php';
require_once get_template_directory() . '/inc/setup.php';
require_once get_template_directory() . '/inc/seo.php';
require_once get_template_directory() . '/inc/admin-bar.php';
require_once get_template_directory() . '/inc/menus.php';
require_once get_template_directory() . '/inc/icons.php';
require_once get_template_directory() . '/inc/industries.php';

/**
 * Register theme features.
 */
function build4u_theme_setup() {
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'script', 'style' ) );
	add_theme_support( 'post-thumbnails' );
}
add_action( 'after_setup_theme', 'build4u_theme_setup' );




/**
 * Build4U · Neon AI scrollbar + AI bot
 * Paste at the bottom of functions.php (remove the opening <?php line if the file already has one).
 */

// Scrollbar styles (head)
add_action('wp_head', function () {
    echo "\n<style id=\"build4u-scrollbar\">\n";
    echo <<<'BUILD4U_CSS_END'
/* ==========================================================================
   Build4U · Neon AI scrollbar (v2)
   Palette: track #0B0F19 · cyan #00F0FF · violet #7000FF
   Change the variables in :root to re-colour everything at once.
   ========================================================================== */

:root {
  --sb-bg: #0b0f19;
  --sb-cyan: #00f0ff;
  --sb-violet: #7000ff;
  --sb-width: 8px;
  --sb-glow-idle: 0 0 6px rgba(0, 240, 255, 0.35);
  --sb-glow-hover: 0 0 14px rgba(0, 240, 255, 0.75), 0 0 28px rgba(112, 0, 255, 0.45);
  --sb-glow-active: 0 0 18px rgba(112, 0, 255, 0.9), 0 0 6px rgba(0, 240, 255, 0.9);
}

html {
  scroll-behavior: smooth;
}

/* ---------- Firefox (no ::-webkit-scrollbar support) ----------
   Firefox cannot draw gradients or glows on scrollbars, so it gets a solid neon thumb. */
@supports not selector(::-webkit-scrollbar) {
  * {
    scrollbar-width: thin;
    scrollbar-color: var(--sb-cyan) var(--sb-bg);
  }
}

/* ---------- Chrome, Edge, Safari (desktop) ---------- */
::-webkit-scrollbar {
  width: var(--sb-width);
  height: var(--sb-width);
}

/* Track: near-black, with a faint cyan-to-violet wash and a hairline edge. */
::-webkit-scrollbar-track {
  background:
    linear-gradient(180deg, rgba(0, 240, 255, 0.05), rgba(112, 0, 255, 0.08)),
    var(--sb-bg);
  border-radius: 999px;
  box-shadow: inset 1px 0 0 rgba(0, 240, 255, 0.08);
}

/* Thumb: pill with a slowly flowing cyan→violet gradient. */
::-webkit-scrollbar-thumb {
  border-radius: 999px;
  border: 2px solid transparent;
  background-clip: padding-box;
  background-image: linear-gradient(180deg, var(--sb-cyan), var(--sb-violet), var(--sb-cyan));
  background-size: 100% 300%;
  background-position: 0% 0%;
  box-shadow: var(--sb-glow-idle);
  animation: sb-flow 6s ease-in-out infinite alternate;
  transition: box-shadow 0.3s ease, border-width 0.3s ease;
}

/* Hover: thinner border = visually wider pill, and a neon bloom. */
::-webkit-scrollbar-thumb:hover {
  border-width: 1px;
  box-shadow: var(--sb-glow-hover);
}

/* Active (being dragged): flips to violet-led gradient with a tight, bright glow. */
::-webkit-scrollbar-thumb:active {
  border-width: 1px;
  background-image: linear-gradient(180deg, var(--sb-violet), var(--sb-cyan), var(--sb-violet));
  box-shadow: var(--sb-glow-active);
}

::-webkit-scrollbar-corner {
  background: transparent;
}

@keyframes sb-flow {
  from { background-position: 0% 0%; }
  to   { background-position: 0% 100%; }
}

@media (prefers-reduced-motion: reduce) {
  html {
    scroll-behavior: auto;
  }
  ::-webkit-scrollbar-thumb {
    animation: none;
    transition: none;
  }
}

BUILD4U_CSS_END;
    echo "\n</style>\n";
}, 100);
