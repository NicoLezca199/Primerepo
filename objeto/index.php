<?php
require_once 'Humano.php';
require_once 'Zombi.php';

$humano = new humano;
$zombi = new zombi;

$daño = $humano-> golpear();
echo" $daño de golpe: <br>";
echo"vida del zombi sin golpe: ".
$zombi -> vida;
$zombi -> recibirGolpe($daño);
echo"<br>vida del zombi despues de recibir golpe ". 
$zombi-> vida."<br>";

// var_dump($humano);
// var_dump($zombi);

$daño = $zombi-> golpear();
echo "$daño daño de golpe<br>";
echo "vida del humano sin golpe: ".
$humano -> vida;
$humano -> recibirGolpe($daño);
echo"<br>vida del humano despues de recibir el golpe: <br>".
$humano -> vida;

$daño = $humano ->golpeaCuchillo();
echo "<br>$daño daño de cuchillada ";
echo "vida del zombi sin golpe: ". 
$zombi -> vida;
$zombi -> recibirGolpe($daño);
echo "<br> vida del zombi antes de recibir un corte: ". 
$zombi -> vida. "<br>";


?>