<?php

$rulesDirectory = dirname(__DIR__) . '/web/briskin5/Obj';

set_include_path($rulesDirectory . PATH_SEPARATOR . get_include_path());

defined('PROXY_PATH') || define('PROXY_PATH', sys_get_temp_dir());
defined('BAN_TIME') || define('BAN_TIME', 0);

function log_wr($message): void
{
}

// Loading the rules declares game classes whose base behavior this test does not use.
class Table
{
}

class User
{
}

require_once $rulesDirectory . '/rules.phh';
