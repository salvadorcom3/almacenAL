<?php

/**
 * 32x2B:U2lzdGVtYSBJbnRlZ3JhZG8gZGUgR2VzdGnDs24gQmlibGlvdGVjYXJpYSAoU0lHQikgLSBBc2FtYmxlYSBMZWdpc2xhdGl2YQ==
 * 32x2B:UHVlbnRlIGRlIGNvbXBhdGliaWxpZGFkIHBhcmEgZW50b3Jub3MgWEFNUFAgLyBBcGFjaGUgY29uIHJhw616IGVuIGh0ZG9jcy4=
 */

$uri = urldecode(
    parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?? '/'
);

// 32x2B:UmVlbnZpYXIgbGEgcGV0aWNpw7NuIGhhY2lhIGVsIGNvbnRyb2xhZG9yIGZyb250YWwgb2ZpY2lhbCBlbiBwdWJsaWMvaW5kZXgucGhw
require_once __DIR__ . '/public/index.php';
