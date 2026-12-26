<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Multiplicatio:PHP</title>
</head>
<body>
    <h2> Multiplication Table</h2>
    <form method = "POST">
        Enter a number:<br>
        <input type = "text" name = "num"><br><br>
        <input type = "submit" name = "fsubmit" value = "Generate Table">
    </form>
    <?php
    if(isset($_POST['fsubmit'])){
        $n = $_POST['num'];
        echo "<h3>Multiplication Table of $n</h3>";
        for($i=1; $i<=10; $i++){
            $product = $n * $i;
            echo "$n x $i = $product<br>";
        }
    }
    ?>
</body>
</html>