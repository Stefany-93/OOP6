<?php

require('class.php');

trait Article{
    public function fullArticle(){
        echo "Qui puoi leggere l'articolo completo \n";
    }
}

class Post{

    use Article;

    public $titolo;
    public $categoria;
    public $tag;

    public function __construct($_titolo, Category $_categoria, $_tag)
    {
        $this->titolo = $_titolo;
        $this->categoria = $_categoria;
        $this->tag = $_tag;
    }

    public function getMyTitle(){
        echo "$this->titolo \n";
    }

    public function getMyCategory(){
        $this->categoria->getMyCategory();
    }

    public function getMyTag(){
        echo "$this->tag \n";
    }

}

$post1 = new Post("Avvistata Serena van der Woodsen", new Gossip(), "#xoxo");
$post2 = new Post("Palestre vuote il primo settembre: gli italiani non rispettano i propri buoni propositi", new Sport(), "#whereAreYouGymBro");
$post3 = new Post("Quante volte al giorno pensi all'Impero Romano?", new Storia(), "#barberoTiAmiamo");

$post1->getMyTitle();
$post2->getMyCategory();
$post3->getMyTag();
$post1->fullArticle();
