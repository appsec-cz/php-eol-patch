--TEST--
GH-25903 (bzip2.decompress write filter writes past its input buffer after a data error)
--ENV--
USE_ZEND_ALLOC=0
--FILE--
<?php
$fp = fopen('php://memory', 'w+');
stream_filter_append($fp, 'bzip2.decompress', STREAM_FILTER_WRITE);
$failed = 0;
for ($i = 0; $i < 2100; $i++) {
    $r = @fwrite($fp, 'B');
    if ($r === false || $r === 0) {
        $failed++;
    }
}
var_dump($failed);
fclose($fp);
?>
--EXPECT--
int(2099)
