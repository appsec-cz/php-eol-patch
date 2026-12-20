--TEST--
compress.bzip2:// opener must not unlink a NULL opened_path when the open fails (PHP 7.x adaptation: plain fopen instead of dba)
--FILE--
<?php
var_dump(fopen("compress.bzip2://" . __DIR__ . "/nonexistent-dir/x", "w"));
?>
--EXPECTF--
Warning: fopen(%S): failed to open stream: %S in %s on line %d
bool(false)
