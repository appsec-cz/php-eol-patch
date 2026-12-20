--TEST--
zend_string_safe_alloc alignment: string builders across alignment boundaries
--FILE--
<?php
$ok = true;
foreach (range(0, 200) as $len) {
	$s = str_repeat('a', $len);
	if (strlen($s) !== $len || $s !== str_repeat('a', $len)) { $ok = false; echo "str_repeat $len\n"; }
	$t = str_pad('x', $len + 1, 'yz');
	if (strlen($t) !== $len + 1) { $ok = false; echo "str_pad $len\n"; }
	$u = chunk_split(str_repeat('0123456789', 3), $len === 0 ? 1 : $len, '-');
	if (strlen(str_replace('-', '', $u)) !== 30) { $ok = false; echo "chunk_split $len\n"; }
}
var_dump($ok);
echo md5(str_repeat('0123456789abcdef', 37)), "\n";
?>
--EXPECT--
bool(true)
aecf00762a9e4478d764dc97b09fc348
