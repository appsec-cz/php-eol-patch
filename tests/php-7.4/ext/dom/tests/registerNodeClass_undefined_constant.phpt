--TEST--
registerNodeClass() with a class whose constant expressions cannot be evaluated (PHP 7.x adaptation)
--EXTENSIONS--
dom
--FILE--
<?php

/* In PHP 7.x an undefined bareword constant only warns and is assumed to be
 * a string, so it does not fail zend_update_class_constants(). A typed
 * property whose default has the wrong type does fail it (TypeError). */
const STRING_CONSTANT = 'abc';

class MyTypedElement extends DOMElement {
    public int $x = STRING_CONSTANT;
}

class MyTypedText extends DOMText {
    public int $x = STRING_CONSTANT;
}

class MyTypedDocument extends DOMDocument {
    public static int $x = STRING_CONSTANT;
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
register($doc, 'DOMElement', 'MyTypedElement');
register($doc, 'DOMText', 'MyTypedText');
register($doc, 'DOMDocument', 'MyTypedDocument');
register($doc, 'DOMElement', 'AbstractElement');
$root = $doc->documentElement;
var_dump(get_class($root));
var_dump(get_class($root->firstChild));
var_dump(get_class($root->ownerDocument));

register($doc, 'DOMElement', 'MyElement');
var_dump(get_class($doc->documentElement->lastChild));

?>
--EXPECT--
MyTypedElement: TypeError
MyTypedText: TypeError
MyTypedDocument: TypeError
AbstractElement: Error
string(10) "DOMElement"
string(7) "DOMText"
string(11) "DOMDocument"
MyElement: registered
string(9) "MyElement"
