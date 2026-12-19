<html>
    <head>
        <title>PHP: Factorial</title>
    </head>
    <body>
        <h2> Factorial calculator </h2>
        <form method = "POST">
            Enter a number: <br>
            <input type = "number" name = "num"><br><br>
            <input type = "submit" name = "fsubmit" value= "Calculate Factorial">
        </form>
        <?php
        if(isset($_POST['fsubmit'])){
            $n = $_POST['num'];
            $fact = 1;
            for($i = 1; $i <= $n; $i++){
                $fact *= $i;
            }
            echo "<h3>Factorial of " .$n. " is: " .$fact. "</h3>";
        }
        ?>
    </body>
</html>