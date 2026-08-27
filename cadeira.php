<?php


    #$cadeira = [];
#
    #$cadeira[True][False][True]  = 0;
    #$cadeira[False][True][False] = 1;
    #$cadeira[False][False][True] = 2;
#
#
    #foreach($cadeira as $i => $v){
    #    foreach($v as $i1 => $v1){
    #        foreach($v1 as $i2 => $value){
    #            echo "[$i][$i1][$i2] = $value\n";
    #        }
    #    }
    #}



    $cadeira = array(

    array("Ocupado","Livre","Livre"),
    array("Sem assento","Sem assento","Ocupado"),
    array("Livre","Ocupado","Ocupado"),
    array("Sem assento","Sem assento","Sem assento")

    );

    $cadeira = $_POST['cadeira'];

    echo "Assentos:"
    ."<br>"
    . ""
    ."(n1) (n2) (n3)"
    ."<br>"
    ." (n4) (n5) (n6)"
    ."<br>"
    ."(n7) (n8) (n9)"
    ."<br>"
    ."(n10) (n11) (n12)"
    ."<br>";

    if ($cadeira == "" ) {

        echo "Digite pelo menos uma linha.";

    } else if ($cadeira <> "") {

        $indice_linha = array_search('cadeira', $cadeira);
        echo $indice_linha;

    }
    
?>

<form method="POST">
    <label for="cadeira">Digite um número da linha e da coluna das cadeiras mostradas: </label>
    <input type="text" name="cadeira" id="cadeira">
</form>