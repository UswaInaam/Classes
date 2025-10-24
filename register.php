<?php
$connection = new mysqli('localhost', 'root', '', 'revision', 3306);
if ($connection->connect_error) {
    echo "there is an error in connecting to database";
    die();
} else {
    echo "database is connecting";
}

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $name = $_POST['name'];
    $cnic = $_POST['cnic'];


    

    $sql = "insert into register(name,cnic)values('$name','$cnic')";
    $result = mysqli_query($connection, $sql);
    if ($result == true) {
        echo "<script>alert('data is inserted')</script>";
    } else {
        "<script>alert('data is not inserted')</script>";
    }
}



?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Record</title>
</head>

<body>
    <form action="<?php echo $_SERVER['PHP_SELF'] ?>" method="post">
        <label for="name">Name</label>
        <input type="text" name="name" id="name" placeholder="enter your name here">
        </br>
        </br>
        <label for="cnic">CNIC</label>
        <input type="text" name="cnic" id="cnic" placeholder="enter your CNIC here">
        </br>
        </br>

        <input type="submit" value="submit">
    </form>
</body>

</html>