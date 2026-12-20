--TEST--
DOMNamedNodeMap iterator key() on an empty DTD named node map
--EXTENSIONS--
dom
--FILE--
<?php

$xml = '<!DOCTYPE root><root/>';

$doc = new DOMDocument();
$doc->loadXML($xml);
// PHP 7.x DOM classes have no getIterator() method; IteratorIterator
// drives the engine get_iterator handler instead.
$it = new IteratorIterator($doc->doctype->entities);
echo "DOMNamedNodeMap entities valid: ";
var_dump($it->valid());
echo "DOMNamedNodeMap entities key: ";
var_dump($it->key());
$it = new IteratorIterator($doc->doctype->notations);
echo "DOMNamedNodeMap notations key: ";
var_dump($it->key());

?>
--EXPECT--
DOMNamedNodeMap entities valid: bool(false)
DOMNamedNodeMap entities key: NULL
DOMNamedNodeMap notations key: NULL
