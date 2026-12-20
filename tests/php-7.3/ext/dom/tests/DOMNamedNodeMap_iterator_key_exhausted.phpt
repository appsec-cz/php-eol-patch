--TEST--
DOMNamedNodeMap iterator key() after the last item
--EXTENSIONS--
dom
--FILE--
<?php

$doc = new DOMDocument();
$doc->loadXML('<!DOCTYPE root [<!ENTITY e "x"><!NOTATION n SYSTEM "n">]><root a="1"/>');
// PHP 7.x DOM classes have no getIterator() method; IteratorIterator
// drives the engine get_iterator handler instead. IteratorIterator does
// not rewind on construction, so rewind explicitly.
$it = new IteratorIterator($doc->documentElement->attributes);
$it->rewind();
echo "DOMNamedNodeMap attributes first key: ";
var_dump($it->key());
$it->next();
echo "DOMNamedNodeMap attributes key after end: ";
var_dump($it->key());

// PHP 7.x quirk (pre-existing, not covered by the upstream fix):
// IteratorIterator::next() does not advance the engine iterator's index,
// so php_dom_iterator_move_forward() re-fetches index 0 for DTD hash-table
// maps and the last item stays current. The guard in current_key() still
// prevents the crash on empty maps (see
// DOMNamedNodeMap_iterator_key_empty_dtd.phpt).
$it = new IteratorIterator($doc->doctype->entities);
$it->rewind();
echo "DOMNamedNodeMap entities first key: ";
var_dump($it->key());
$it->next();
echo "DOMNamedNodeMap entities key after end: ";
var_dump($it->key());

$it = new IteratorIterator($doc->doctype->notations);
$it->rewind();
echo "DOMNamedNodeMap notations first key: ";
var_dump($it->key());
$it->next();
echo "DOMNamedNodeMap notations key after end: ";
var_dump($it->key());

?>
--EXPECT--
DOMNamedNodeMap attributes first key: string(1) "a"
DOMNamedNodeMap attributes key after end: NULL
DOMNamedNodeMap entities first key: string(1) "e"
DOMNamedNodeMap entities key after end: string(1) "e"
DOMNamedNodeMap notations first key: string(1) "n"
DOMNamedNodeMap notations key after end: string(1) "n"
