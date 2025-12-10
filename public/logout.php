<?php
// Simple redirect to the controller action
require_once __DIR__ . '/../config/app_config.php';
header("Location: " . APP_URL . "/public/index.php?action=logout");
exit;
