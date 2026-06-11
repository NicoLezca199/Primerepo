<?php
class zombi{
    public $vida = 150;
   

    public function recibirGolpe($daño){
        $this-> vida = $this -> vida - $daño;

    }
     public function golpear(){
        return rand(5,30);
    }
   

 }
?>