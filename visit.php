<?php
// visit.php - sirf public tracking beacon (204). Dashboard ab /admin/visits.php me hai (password se band).
require __DIR__ . '/includes/config.php';
require __DIR__ . '/includes/visit_core.php';
if (isset($_GET['t'])) { track(); exit; }
http_response_code(404); header('Content-Type: text/plain'); echo 'Not found';
