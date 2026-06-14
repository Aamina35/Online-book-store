<?php
header('Content-Type: application/json');
// No DB needed, just expose site URL to JS
require_once __DIR__ . '/config.php';
echo json_encode(['site_url' => SITE_URL]);
