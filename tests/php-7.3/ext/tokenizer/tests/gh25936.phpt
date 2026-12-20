--TEST--
GH-25936 (token_get_all() reports the wrong line for the data after __halt_compiler()?> and a newline)
--SKIPIF--
<?php if (!extension_loaded('tokenizer')) die('skip tokenizer extension not loaded'); ?>
--CREDITS--
lacatoire
--FILE--
<?php
$code = "<?php __halt_compiler()?>\nabc";
$tokens = token_get_all($code);
var_dump(end($tokens)[2]);
$tokens = token_get_all($code, TOKEN_PARSE);
var_dump(end($tokens)[2]);
?>
--EXPECT--
int(2)
int(2)
