<?php
// Fallback for any address the theme has no template for (archives, search): show the 404 page.
status_header(404);
require __DIR__ . '/404.php';
