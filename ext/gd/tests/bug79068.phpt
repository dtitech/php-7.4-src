--TEST--
Bug #79068 (gdTransformAffineCopy() changes interpolation method)
--SKIPIF--
<?php
if (!extension_loaded('gd')) die('skip gd extension not available');
?>
--FILE--
<?php
require_once __DIR__ . '/func.inc';

$src = imagecreatetruecolor(100, 100);
imagefilledrectangle($src, 0, 0, 99, 99, 0xffffff);
imageline($src, 10, 10, 90, 90, 0x000000);
imagesetinterpolation($src, IMG_BSPLINE);
imageaffine($src, [1, 1, 1, 1, 1, 1]);
$dst = imagerotate($src, 80, 0xffffff);

if (GD_BUNDLED) {
	test_image_equals_file(__DIR__ . '/bug79068.png', $dst);
} else {
	// bug79068.png was rendered by the bundled libgd; the system libgd rotates
	// to other dimensions, so compare with the rotation of an untouched image
	$ref = imagecreatetruecolor(100, 100);
	imagefilledrectangle($ref, 0, 0, 99, 99, 0xffffff);
	imageline($ref, 10, 10, 90, 90, 0x000000);
	imagesetinterpolation($ref, IMG_BSPLINE);
	$filename = __DIR__ . '/bug79068.ref.png';
	imagepng(imagerotate($ref, 80, 0xffffff), $filename);
	test_image_equals_file($filename, $dst);
}
?>
--CLEAN--
<?php
@unlink(__DIR__ . '/bug79068.ref.png');
?>
--EXPECT--
The images are equal.
