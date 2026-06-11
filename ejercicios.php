<?php
$numeros = array ();
for ($i=0; $i<= 50 ; $i++){
    $numeros[]= rand(1,10);

}
foreach ($numeros as $numero){
    // echo ($numero);
    if($numero == 5){
        echo "El numero 5 esta presente.<br>";
    }
}
    
?>