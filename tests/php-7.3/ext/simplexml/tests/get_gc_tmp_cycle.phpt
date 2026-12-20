--TEST--
SimpleXMLElement: a cycle through the by-reference property of a missing element is collected (PHP 7.3 adaptation: no WeakReference)
--FILE--
<?php
$x = simplexml_load_string('<r/>');
$r = &$x->n;
$r = $x;
unset($r, $x);
var_dump(gc_collect_cycles() > 0);

function g(&$o, $v) { $o = $v; }
$x = simplexml_load_string('<r/>');
g($x->n, $x);
unset($x);
var_dump(gc_collect_cycles() > 0);
?>
--EXPECT--
bool(true)
bool(true)
