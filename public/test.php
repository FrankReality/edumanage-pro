<?php
// ============================================================
// public/test.php — DELETE AFTER CONFIRMING ROUTING WORKS
// Visit: http://localhost/public/school/test
// If you see this page, routing is working correctly.
// If you get 404, mod_rewrite is not enabled — see instructions below.
// ============================================================
echo '<pre style="font-family:monospace;padding:20px;background:#f8fafc;">';
echo "✅ Routing works! This file was reached via root .htaccess\n\n";
echo "REQUEST_URI  : " . $_SERVER['REQUEST_URI']  . "\n";
echo "SCRIPT_NAME  : " . $_SERVER['SCRIPT_NAME']  . "\n";
echo "PHP version  : " . PHP_VERSION               . "\n";
echo "Server       : " . ($_SERVER['SERVER_SOFTWARE'] ?? 'unknown') . "\n";
echo "\nDelete this file after testing.\n";
echo '</pre>';
