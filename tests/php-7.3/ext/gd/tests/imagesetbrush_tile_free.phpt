--TEST--
imagesetbrush(), imagesettile(): kept brush/tile freed with destination; self/cross references at shutdown
--EXTENSIONS--
gd
--FILE--
<?php
$im = imagecreatetruecolor(20, 20);
$brush = imagecreatetruecolor(4, 4);
$tile = imagecreatetruecolor(2, 2);
imagefill($brush, 0, 0, 0xff0000);
imagefill($tile, 0, 0, 0x0000ff);
imagesetbrush($im, $brush);
imagesettile($im, $tile);

// Drop the PHP variables; the destination keeps them alive.
unset($brush, $tile);
imageline($im, 2, 10, 17, 10, IMG_COLOR_BRUSHED);
printf("%06x\n", imagecolorat($im, 5, 10));
imagefilledrectangle($im, 0, 0, 19, 19, IMG_COLOR_TILED);
printf("%06x\n", imagecolorat($im, 5, 5));

// Freeing the destination releases the brush/tile references during the
// request (this used to call the hash destructor with the wrong signature).
unset($im);
echo "freed\n";

// Self-referential and mutually-referential images must be cleaned up
// at request shutdown without crashing.
$a = imagecreatetruecolor(8, 8);
imagesetbrush($a, $a);
imagesettile($a, $a);
$b = imagecreatetruecolor(8, 8);
imagesetbrush($a, $b);
imagesetbrush($b, $a);
unset($a, $b);
echo "cycles\n";
?>
--EXPECT--
ff0000
0000ff
freed
cycles
