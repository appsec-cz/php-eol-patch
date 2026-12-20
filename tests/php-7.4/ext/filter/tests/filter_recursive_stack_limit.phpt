--TEST--
filter_var() with deeply nested arrays must not overflow the C stack
--EXTENSIONS--
filter
--FILE--
<?php
$deep = 'x';
for ($i = 0; $i < 30000; $i++) {
    $deep = [$deep];
}
filter_var([$deep, $deep], FILTER_DEFAULT, FILTER_REQUIRE_ARRAY);
?>
--EXPECTF--
Fatal error: filter_var: maximum array nesting depth exceeded in %s on line %d
