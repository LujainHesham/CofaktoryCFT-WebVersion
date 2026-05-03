<?php
// config/Config.php
define('DB_HOST', 'localhost');
define('DB_NAME', 'carbon_footprint_tracker');
define('DB_USER', 'coffee_user');
define('DB_PASS', '1234');

define('SITE_NAME', 'Carbon Footprint Tracker');
define('APP_URL', 'http://localhost:8000');
define('DEBUG_MODE', true);

// Session configuration
define('SESSION_NAME', 'carbon_tracker_session');
define('SESSION_LIFETIME', 86400); // 24 hours in seconds
define('DEFAULT_LANGUAGE', 'en');

// Path constants
define('ROOT_PATH', dirname(__DIR__));
define('VIEWS_PATH', ROOT_PATH . '/views');