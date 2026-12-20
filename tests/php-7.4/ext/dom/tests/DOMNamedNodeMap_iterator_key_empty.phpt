--TEST--
DOMNamedNodeMap iterator key() on an empty attribute map
--EXTENSIONS--
dom
--FILE--
<?php

$doc = new DOMDocument();
$doc->loadXML('<root/>');
// PHP 7.x DOM classes have no getIterator() method; IteratorIterator
// drives the engine get_iterator handler instead.
$it = new IteratorIterator($doc->documentElement->attributes);
echo "DOMNamedNodeMap valid: ";
var_dump($it->valid());
echo "DOMNamedNodeMap key: ";
var_dump($it->key());
echo "DOMNamedNodeMap current: ";
var_dump($it->current());

?>
--EXPECT--
DOMNamedNodeMap valid: bool(false)
DOMNamedNodeMap key: NULL
DOMNamedNodeMap current: NULL
