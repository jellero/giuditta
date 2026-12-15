<?php
// robots.txt (servito tramite .htaccess). Sulla demo Google non deve entrare.
declare(strict_types=1);
require __DIR__ . '/inc/config.php';
header('Content-Type: text/plain; charset=utf-8');
if (DEMO) {
    echo "User-agent: *\nDisallow: /\n";
} else {
    echo "User-agent: *\nDisallow: /inc/\nDisallow: /checkout.php\nDisallow: /invia.php\n\nSitemap: " . site_url() . "/sitemap.php\n";
}
