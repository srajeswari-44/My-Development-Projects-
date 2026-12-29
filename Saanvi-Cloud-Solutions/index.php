<?php
/**
 * Fallback entry point for hosts where the document root is the project folder
 * (e.g. XAMPP htdocs/saanvi-cloud-solutions). The root .htaccess normally
 * rewrites everything into /public; this file is only used if it does not.
 */
require __DIR__ . '/public/index.php';
