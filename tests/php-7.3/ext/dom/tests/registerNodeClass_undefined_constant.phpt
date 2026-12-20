--TEST--
registerNodeClass() with a class whose constant expressions cannot be evaluated (PHP 7.3 adaptation)
--EXTENSIONS--
dom
--FILE--
<?php

/* In PHP 7.3 an undefined bareword constant only warns and is assumed to
 * be a string, so it does not fail zend_update_class_constants(). A
 * constant expression referencing an undefined class does fail it. */
class MyBadElement extends DOMElement {
    public $x = NoSuchClass::SOME_CONSTANT;
}

class MyBadText extends DOMText {
    const C = NoSuchClass::SOME_CONSTANT;
}

class MyBadDocument extends DOMDocument {
    public static $x = NoSuchClass::SOME_CONSTANT;
}

abstract class AbstractElement extends DOMElement {}

class MyElement extends DOMElement {
    public $x = 'ok';
}

function register($doc, string $base, string $class) {
    try {
        $doc->registerNodeClass($base, $class);
        echo "$class: registered\n";
    } catch (Error $e) {
        echo "$class: ", get_class($e), "\n";
    }
}

$doc = new DOMDocument;
$doc->loadXML('<root>text<a/></root>');
register($doc, 'DOMElement', 'MyBadElement');
register($doc, 'DOMText', 'MyBadText');
register($doc, 'DOMDocument', 'MyBadDocument');
register($doc, 'DOMElement', 'AbstractElement');
$root = $doc->documentElement;
var_dump(get_class($root));
var_dump(get_class($root->firstChild));
var_dump(get_class($root->ownerDocument));

register($doc, 'DOMElement', 'MyElement');
var_dump(get_class($doc->documentElement->lastChild));

?>
--EXPECT--
MyBadElement: Error
MyBadText: Error
MyBadDocument: Error
AbstractElement: Error
string(10) "DOMElement"
string(7) "DOMText"
string(11) "DOMDocument"
MyElement: registered
string(9) "MyElement"
