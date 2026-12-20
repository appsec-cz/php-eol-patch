--TEST--
GH-24203 follow-up: stricter bcrypt hash identification
--FILE--
<?php
$suffix = 'MTIzNDU2Nzg5MDEyMzQ1Nej0NmcAWSLR.oP7XOR9HD/vjUuOj100y';
foreach ([4, 31] as $cost) {
	$info = password_get_info('$2y$' . sprintf('%02d', $cost) . '$' . $suffix);
	printf("valid %d: %s, cost %d\n", $cost, $info['algoName'], $info['options']['cost']);
}
$invalidHashes = [
	'non-digit' => '$2y$a0$' . $suffix,
	'malformed separator' => '$2y$10x' . $suffix,
	'below range' => '$2y$03$' . $suffix,
	'above range' => '$2y$32$' . $suffix,
	'missing separator' => '$2y$' . str_repeat('9', 56),
	'malformed salt segment' => '$2y$04$MTIzNDU2Nzg5MDEyMzQ1NEj0NmcAWSLR.oP7XOR9HD/vjUuOj100y',
	'malformed hash segment' => '$2y$04$MTIzNDU2Nzg5MDEyMzQ1Nej0NmcAWSLR.oP7XOR9HD/vjUuOj1001',
	'malicious misalignment' => '$2y$4$MTIzNDU2Nzg5MDEyMzQ1Neej0NmcAWSLR.oP7XOR9HD/vjUuOj100y',
	'minus sign' => '$2y$-4$' . $suffix,
	'plus sign' => '$2y$+4$' . $suffix,
	'newline' => '$2y$'."\n".'4$' . $suffix,
	'space' => '$2y$ 4$' . $suffix,
];
foreach ($invalidHashes as $description => $hash) {
	$info = password_get_info($hash);
	printf("%s: %s, options %d\n", $description, $info['algoName'], count($info['options']));
}
var_dump(password_needs_rehash('$2y$04$MTIzNDU2Nzg5MDEyMzQ1NEj0NmcAWSLR.oP7XOR9HD/vjUuOj100y', PASSWORD_BCRYPT));
var_dump(password_needs_rehash('$2y$04$MTIzNDU2Nzg5MDEyMzQ1Nej0NmcAWSLR+oP7XOR9HD/vjUuOj100y', PASSWORD_BCRYPT));
var_dump(password_needs_rehash('$2y$10$' . $suffix, PASSWORD_BCRYPT));
?>
--EXPECT--
valid 4: bcrypt, cost 4
valid 31: bcrypt, cost 31
non-digit: unknown, options 0
malformed separator: unknown, options 0
below range: unknown, options 0
above range: unknown, options 0
missing separator: unknown, options 0
malformed salt segment: unknown, options 0
malformed hash segment: unknown, options 0
malicious misalignment: unknown, options 0
minus sign: unknown, options 0
plus sign: unknown, options 0
newline: unknown, options 0
space: unknown, options 0
bool(true)
bool(true)
bool(false)
