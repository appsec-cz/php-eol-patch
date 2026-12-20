--TEST--
ZEND_CLONE propagates an exception thrown from __clone()
--FILE--
<?php
class A {
    public $x = 1;
    public function __clone() {
        throw new RuntimeException("clone failed");
    }
}
$a = new A();
try {
    $b = clone $a;
    echo "no exception\n";
} catch (RuntimeException $e) {
    echo "caught: ", $e->getMessage(), "\n";
}

class B {
    public $x = 2;
}
$b = new B();
$c = clone $b;
var_dump($c->x);
?>
--EXPECT--
caught: clone failed
int(2)
