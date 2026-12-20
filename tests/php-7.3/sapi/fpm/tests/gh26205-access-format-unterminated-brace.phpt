--TEST--
FPM: GH-26205 - access.format with an unterminated %{ is rejected without reading past the string (PHP 7.x adaptation)
--SKIPIF--
<?php
include "skipif.inc";
?>
--FILE--
<?php

require_once "tester.inc";

/* PHP 7.x Tester::testConfig() does not print the output, so run php-fpm -t directly. */
$cfgFile = __DIR__ . '/gh26205-test.conf';
$dir = __DIR__;
file_put_contents($cfgFile, <<<EOT
[global]
error_log = $dir/gh26205.err.log
[unconfined]
listen = 127.0.0.1:18099
access.log = $dir/gh26205.acc.log
access.format = "%{abc"
user = root
group = root
pm = static
pm.max_children = 1
EOT);

exec(FPM\Tester::findExecutable() . ' -t -y ' . escapeshellarg($cfgFile) . ' 2>&1', $output, $code);
foreach ($output as $line) {
    echo ltrim(preg_replace('/\[.+?\]/', '', $line, 1)), "\n";
}
unlink($cfgFile);
@unlink(__DIR__ . '/gh26205.err.log');
@unlink(__DIR__ . '/gh26205.acc.log');

?>
Done
--EXPECT--
WARNING: missing closing embrace in the access.format
ERROR: [pool unconfined] wrong format for access.format '%{abc'
ERROR: failed to post process the configuration
ERROR: FPM initialization failed
Done
--CLEAN--
<?php
require_once "tester.inc";
FPM\Tester::clean();
?>
