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

    $numero = isset($_POST['cadeira']) ? trim($_POST['cadeira']) : "";

    if ($numero == "") {

        echo "Digite o número de um assento: ";

    } else if (!is_numeric($numero) || $numero < 1  || $numero > 12 ) {

        echo "Número inválido. Digite um número entre 1 e 12.";

    } else {

        $numero = (int) $numero;

        $indice = $numero - 1;
        $linha = intdiv($indice, 3);
        $coluna = $indice % 3;

        $status = $cadeira[$linha][$coluna];

        echo "A cadeira n$numero está: <strong>$status</strong>";

    }
    
?>

<form method="POST">
    <label for="cadeira">Digite um número da linha e da coluna das cadeiras mostradas: </label>
    <input type="text" name="cadeira" id="cadeira">
    <button type="submit">Consultar</button>
</form>