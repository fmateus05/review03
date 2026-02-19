<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
        // phpinfo()

        // tipos
        echo "Numero inteiro <br>";
        echo 1;
        echo '<br>';
        echo "<br> Numero decimal <br>";
        echo 2.3;
        echo '<br>';
        echo "<br> String <br>";
        echo "Essa é uma string";
        echo '<br> <br>';
        var_dump(value: 1);
        echo '<br>';
        echo '<br>';
        var_dump(value: 2.1);
        echo '<br> <br>';
        var_dump(value: "texto");
        echo '<br> <br>';
        echo "OPERAÇÕES ARITMÉTICAS";
        echo '<br>';
        echo "<br> Primeiro calculo <br>";
        echo 1 + 3;
        echo '<br>';
        echo "<br> Segundo calculo <br>";
        echo 2 * 3.5;
        echo '<br>';
        echo "<br> Terceiro calculo <br>";
        echo 25 / 3;
        echo '<br> <br>';
        echo "Usando round: " . 
        round(num: 1234567.89123, precision: 2);
        // resultado: 1234567.89
        echo '<br> <br>';
        echo "number_format sem separadores: " . 
        number_format(num: 1234567.89123)
    ?>
</body>
</html>