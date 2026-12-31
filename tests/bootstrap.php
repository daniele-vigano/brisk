<?php

$rulesDirectory = dirname(__DIR__) . '/web/briskin5/Obj';

require_once dirname(__DIR__) . '/vendor/autoload.php';

set_include_path($rulesDirectory . PATH_SEPARATOR . get_include_path());

defined('PROXY_PATH') || define('PROXY_PATH', sys_get_temp_dir());
defined('BAN_TIME') || define('BAN_TIME', 0);

function log_wr($message): void
{
}

function xcapelt($value)
{
    return $value;
}

function log_legal(...$arguments): void
{
}

require_once __DIR__ . '/Table.php';
require_once __DIR__ . '/User.php';

require_once $rulesDirectory . '/rules.phh';
