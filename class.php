<?php

abstract class Category{
    abstract public function getMyCategory();
}

class Attualità extends Category{
    public function getMyCategory(){
        echo "Ciao, io mi occupo di attualità \n";
    }
}

class Sport extends Category{
    public function getMyCategory(){
        echo "Ciao, io mi occupo di sport \n";
    }
}

class Gossip extends Category{
    public function getMyCategory(){
        echo "Ciao, io mi occupo di gossip \n";
    }
}

class Storia extends Category{
    public function getMyCategory(){
        echo "Ciao, io mi occupo di storia \n";
    }
}

// $cat1 = new Attualità();
// $cat2 = new Sport();
// $cat3 = new Gossip();
// $cat4 = new Storia();
// $cat1->getMyCategory();
// $cat2->getMyCategory();
// $cat3->getMyCategory();
// $cat4->getMyCategory();