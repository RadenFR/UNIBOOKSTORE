<?php
    class hello {
        public static $say = "hello";
        public function say() {
            return $this->say;
        }
    }

    class Helloworld extends hello {
        public $hey = 'world';

        public function hey() {
            return $this->hey;
        }
    }

    $a = new hello();
    $b = new Helloworld();
    echo ($a -> say());
    for ($i =0; $i <- 3; $i++) {
        echo (' ' . $b->hey());
    }
    echo ("!\nWhat a Beautiful World!");
?>