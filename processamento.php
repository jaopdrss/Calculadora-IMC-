<?php
$peso = $_POST["peso"];
$altura = $_POST["altura"];

$imc = $peso /($altura*$altura);

if($imc <= 18.5){
    echo"Abaixo do peso";
}elseif($imc < 24.9){
    echo"Peso Normal";
}elseif($imc < 29.9){
    echo"SObrepeso";
}else{
    echo"Gordo";
}





















?>