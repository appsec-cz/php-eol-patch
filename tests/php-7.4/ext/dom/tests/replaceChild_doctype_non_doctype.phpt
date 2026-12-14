--TEST--
replaceChild() of the doctype with a non-doctype node
--EXTENSIONS--
dom
--FILE--
<?php

$doc = new DOMDocument();
$doc->loadXML('<!DOCTYPE root><root/>');
$doc->replaceChild($doc->createComment('x'), $doc->doctype);
var_dump($doc->doctype);
echo $doc->saveXML();

$doc = new DOMDocument();
$doc->loadXML('<!DOCTYPE root><root/>');
$doc->replaceChild($doc->createProcessingInstruction('p', 'v'), $doc->doctype);
var_dump($doc->doctype);
echo $doc->saveXML();

?>
--EXPECT--
NULL
<?xml version="1.0"?>
<!--x-->
<root/>
NULL
<?xml version="1.0"?>
<?p v?>
<root/>