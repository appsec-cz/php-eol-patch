--TEST--
FPM: Log message with errno is truncated to the buffer when log_limit is above it (PHP 7.x adaptation)
--SKIPIF--
<?php include "skipif.inc"; ?>
--FILE--
<?php

require_once "tester.inc";

/* The error line nearly fills the 2048-byte log buffer before errno text is appended. */
$slowlog = '/' . str_repeat('a', 1970);

$cfg = <<<EOT
[global]
error_log = {{FILE:LOG}}
log_limit = 4096
[unconfined]
listen = {{ADDR}}
pm = static
pm.max_children = 1
request_slowlog_timeout = 1
slowlog = $slowlog
EOT;

$tester = new FPM\Tester($cfg);
$tester->start();

/* PHP 7.x tester.inc has no expectLogPattern(); poll the FPM output pipe instead. */
$pattern = '/ERROR: Unable to create or open slowlog\(\/a{1970}\): .{7}\.\.\.$/';
$found = false;
for ($i = 0; $i < 30 && !$found; $i++) {
    foreach ($tester->getLogLines(1, true) as $line) {
        if (preg_match($pattern, rtrim($line))) {
            $found = true;
            break;
        }
    }
}
echo $found ? "truncated\n" : "missing\n";
$tester->close(true);

?>
Done
--EXPECT--
truncated
Done
--CLEAN--
<?php
require_once "tester.inc";
FPM\Tester::clean();
?>
