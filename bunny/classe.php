<?php 
class Animal {
    public $tamanho;
    public $cor;
    public $patas;
    public $pelagem;

    public function andar(){
        echo"andando";
    }
    public function falar(){
        echo "falando";
    }
    public function comer(){
        echo"comendo";
    }
}

$gatopreto = new Animal();
$gatopreto->cor = "preto";
$gatopreto->patas = "4";
$gatopreto->pelagem = "baixa";
$gatopreto->tamanho = "60";

echo "o gato tem a cor" . $gatopreto->cor . "<br>";
echo "o gato tem " . $gatopreto->patas . "<br>";
echo "o gato tem pelagem" . $gatopreto->pelagem  . "<br>";
echo "o gato tem tamanho" . $gatopreto->tamanho . "<br>";

$gatopreto->falar();

?>