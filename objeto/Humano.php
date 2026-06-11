<?php

// atributos
// metodos
class humano {
    public  $vida = 100;
   

    public function golpear(){
        return rand(5,30);
    }
    public function recibirGolpe($daño){
        $this-> vida = $this -> vida - $daño;

    } 
    public function golpeaCuchillo(){
        return rand(17,60);
    }
    public function curar(){
        return rand(10, 25);
    }
}



?>