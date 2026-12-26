<html>
    <head>
        <title>PHP:MYSQL Connection</title>
    </head>
    <body>
        <h2> Checking MySQL connection</h2>
        <form method = "POST">
            Server HOST:<br>
            <input type = "text" name = "host" value = "localhost"><br><br>
            MySQL Username:<br>
            <input type = "text" name = "user" value = "root"><br><br>
            MySQL Password:<br>
            <input type = "text" name = "pass" placeholder = "leave it empty for xampp"><br><br>
            <input type = "submit" name = "fsubmit" value = "Connect">
        </form>
        <?php
        if (isset($_POST['fsubmit'])){
            $host = $_POST['host'];
            $user = $_POST['user'];
            $pass = $_POST['pass'];

            try {
                $conn = mysqli_connect($host, $user, $pass);
                echo "Connected successfully to mysql server";
                mysqli_close($conn);
            }
            catch (mysqli_sql_exception $e){
                echo "Connection failed:" .$e->getMessage();
            }
        }
        ?>
    </body>
</html>