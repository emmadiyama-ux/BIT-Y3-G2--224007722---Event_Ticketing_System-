<?php
declare(strict_types=1);

define('DB_HOST', getenv('ETS_DB_HOST') ?: '127.0.0.1');
define('DB_PORT', getenv('ETS_DB_PORT') ?: '3306');
define('DB_NAME', getenv('ETS_DB_NAME') ?: 'event_ticketing');
define('DB_USER', getenv('ETS_DB_USER') ?: 'root');
define('DB_PASS', getenv('ETS_DB_PASS') !== false ? getenv('ETS_DB_PASS') : '');
define('APP_NAME', 'Event Ticketing System');
