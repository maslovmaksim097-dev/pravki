<?php
declare(strict_types=1);

define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'cms');
define('DB_USER', 'root');
define('DB_PASS', '');

require_once __DIR__ . '/classes/Database.php';
require_once __DIR__ . '/classes/Article.php';
require_once __DIR__ . '/classes/Category.php';
require_once __DIR__ . '/functions.php';
