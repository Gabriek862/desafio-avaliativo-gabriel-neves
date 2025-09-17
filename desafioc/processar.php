<?php


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $n11 = htmlspecialchars($_POST['numero1']);
    $n22 = htmlspecialchars($_POST['numero2']);
    $calc = htmlspecialchars($_POST['calc']);
    
    
    if ($calc == "+") {
        
        $calc2 = $n11+$n22;
        echo 'Seu resultado foi: '.$calc2;
    } 
    elseif ($calc == "-"){
        $calc22 = $n11-$n22;
        echo 'Seu resultado foi: '.$calc22;
        
    }
    elseif ($calc == "*"){
        $calc222 = $n11*$n22;
        echo 'Seu resultado foi: '.$calc222;
        
    }
    elseif($calc == "/"){
        $calc2222 = $n11/$n22;
        echo 'Seu resultado foi: '.$calc2222;
        
    }
} 

?>
