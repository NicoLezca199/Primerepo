<?php
for ($i = 1; $i <= 50 ; $i++){
    // echo "$i <br>";
// Si el numero es multiplo de 3 escribir "fizz"
// si el numero es multiplo de 5 escribir "buzz"
// Si es multiplo de 3 y de 5 escribir "fizz buzz"
if ($i%3*5==0) {
    echo "Fizz Buzz <br>";

}elseif($i %5==0){
    echo"Buzz- <br>";

}
elseif($i %3==0){ 
    echo"Fizz- <br>";
} 
else{
    echo "$i <br>" ;
}
}


?>