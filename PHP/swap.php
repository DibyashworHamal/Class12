<html>
    <head>
        <title>PHP: Swap</title>
    </head>
    <body>
        <h2> Swapping two values</h2>
        <form method = "POST">
            Enter First Number: <br>
            <input type = "number" name = "num1"><br><br>
            Enter Second Number: <br>
            <input type = "number" name = "num2"><br><br>
            <input type = "submit" name = "fsubmit" value= "Swap Values">
        </form>
        <?php
        if(isset($_POST['fsubmit'])){
            $a = $_POST['num1'];
            $b = $_POST['num2'];
            echo "<h3>Before Swapping:</h3>";
            echo "a = " .$a. "<br>";
            echo "b = " .$b. "<br>";
            $temp = $a;
            $a = $b;
            $b = $temp;
            echo "<h3>After Swapping:</h3>";
            echo "a = " .$a. "<br>";
            echo "b = " .$b. "<br>";
        }
        ?>
    </body>
</html>