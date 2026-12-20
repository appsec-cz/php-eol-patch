--TEST--
XSLTProcessor::transformToDoc() with a return class that cannot be instantiated (PHP 7.x adaptation)
--EXTENSIONS--
xsl
dom
--FILE--
<?php

abstract class AbstractDocument extends DOMDocument {}
abstract class AbstractElement extends SimpleXMLElement {}
class ConcreteDocument extends DOMDocument {}

$stylesheet = new DOMDocument;
$stylesheet->loadXML('<xsl:stylesheet version="1.0" xmlns:xsl="http://www.w3.org/1999/XSL/Transform"><xsl:template match="/"><out/></xsl:template></xsl:stylesheet>');
$processor = new XSLTProcessor;
$processor->importStylesheet($stylesheet);

$dom = new DOMDocument;
$dom->loadXML('<root/>');
$sxe = simplexml_load_string('<root/>');

foreach ([[$dom, AbstractDocument::class], [$sxe, AbstractElement::class]] as $case) {
    try {
        $processor->transformToDoc($case[0], $case[1]);
    } catch (Error $e) {
        echo get_class($e), ": ", $e->getMessage(), PHP_EOL;
    }
}

$result = $processor->transformToDoc($dom, ConcreteDocument::class);
echo get_class($result), PHP_EOL;
echo $result->saveXML();
?>
--EXPECT--
Error: Cannot instantiate abstract class AbstractDocument
Error: Cannot instantiate abstract class AbstractElement
ConcreteDocument
<?xml version="1.0"?>
<out/>
