--TEST--
simplexml_load_string(), simplexml_load_file() and simplexml_import_dom() resolve constants of the given class (PHP 7.x adaptation)
--FILE--
<?php
const VALUE = 42;

class StringElement extends SimpleXMLElement {
    public $var = VALUE;
}
class StringUndefElement extends SimpleXMLElement {
    public $var = UNDEF_CONST;
}
class FileUndefElement extends SimpleXMLElement {
    public $var = UNDEF_CONST;
}
class ImportUndefElement extends SimpleXMLElement {
    public $var = UNDEF_CONST;
}

$warnings = [];
set_error_handler(function ($errno, $errstr) use (&$warnings) {
    $warnings[] = $errstr;
    return true;
});

$file = sys_get_temp_dir() . "/simplexml_load_class_constants.xml";
file_put_contents($file, "<root/>");
$dom = new DOMDocument();
$dom->loadXML("<root/>");

// Defined constant resolves without any warning.
$x = simplexml_load_string("<root/>", StringElement::class);
var_dump(get_class($x));
var_dump(count($warnings));

// PHP 7.x: an undefined constant is a warning (assumed string), and with
// the fix it is raised while loading, not deferred to first access.
$x = simplexml_load_string("<root/>", StringUndefElement::class);
var_dump(get_class($x));
var_dump(count($warnings));
var_dump($warnings[0]);
$warnings = [];
$tmp = $x->var;
$tmp = $x->var;
var_dump(count($warnings));

$warnings = [];
$x = simplexml_load_file($file, FileUndefElement::class);
var_dump(get_class($x));
var_dump(count($warnings));

$warnings = [];
$x = simplexml_import_dom($dom, ImportUndefElement::class);
var_dump(get_class($x));
var_dump(count($warnings));

unlink($file);
?>
--EXPECTF--
string(13) "StringElement"
int(0)
string(18) "StringUndefElement"
int(1)
string(%d) "Use of undefined constant UNDEF_CONST - assumed 'UNDEF_CONST' (this will throw an Error in a future version of PHP)"
int(0)
string(16) "FileUndefElement"
int(1)
string(18) "ImportUndefElement"
int(1)
