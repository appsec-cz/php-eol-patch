--TEST--
socket_bind(), socket_connect() and socket_sendto() reject NUL bytes in AF_INET6 addresses
--EXTENSIONS--
sockets
--SKIPIF--
<?php
if (!@socket_create(AF_INET6, SOCK_DGRAM, SOL_UDP)) die('skip IPv6 not available');
?>
--FILE--
<?php
$socket = socket_create(AF_INET6, SOCK_DGRAM, SOL_UDP);
$address = "::1\0.example.com";

var_dump(socket_bind($socket, $address));
var_dump(socket_connect($socket, $address, 9));
var_dump(socket_sendto($socket, "x", 1, 0, $address, 9));
?>
--EXPECTF--
Warning: socket_bind(): Address must not contain any null bytes in %s on line %d
bool(false)

Warning: socket_connect(): Address must not contain any null bytes in %s on line %d
bool(false)

Warning: socket_sendto(): Address must not contain any null bytes in %s on line %d
bool(false)
