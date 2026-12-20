--TEST--
DOMNode::lookupPrefix() on a text node inside a DTD entity declaration
--EXTENSIONS--
dom
--FILE--
<?php

$doc = new DOMDocument;
$doc->loadXML(<<<'XML'
<?xml version="1.0"?>
<!DOCTYPE r [<!ENTITY ent "E">]>
<r>&ent;</r>
XML);

$text = $doc->doctype->childNodes->item(0)->childNodes->item(0);
var_dump(get_class($text));
var_dump($text->lookupPrefix("urn:p"));

?>
--EXPECT--
string(7) "DOMText"
NULL
