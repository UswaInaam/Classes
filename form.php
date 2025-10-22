<?php
 $connection=new mysqli('localhost','root','','lab',3306);
   if( $connection -> connect_error){
    echo "server connection failed plz check your mysql server";
    die();
   }
   else {
    echo " mysql server is working fine and connected";
   }
if ($_SERVER['REQUEST_METHOD']=="POST") {
    $name=$_POST['name'];
    $email=$_POST['email'];
    $phone=$_POST['phone'];
    $password=$_POST['password'];
    // echo "i have got ". $name . "<br>";
    //  echo "i have got ". $age . "<br>";
   $sql="insert into users(name,email,phone,password)values('$name','$email','$phone','$password')";
   $result=mysqli_query($connection,$sql);
//    var_dump($result);
   if($result==true){
    echo"<script>alert('data is inserted')</script>";

   }
   else{
    echo "<script>alert('data is not inserted')</script>";
   }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FORM</title>
</head>
<body>
  <form action="<?php echo $_SERVER['PHP_SELF']?>" method="post">
    <label for="name">Name</label>
    <input type="text" name="name" id="name" placeholder="enter your name">
    <label for="email">Email</label>
    <input type="text" name="email" id="email" placeholder="enter your email">
    <label for="phone">Phone</label>
    <input type="text" name="phone" id="phone" placeholder="enter your phone number">
    <label for="password">password</label>
    <input type="text" name="password" id="password" placeholder="enter your password">
    <input type="submit" value="submit">
  </form>
</body>
</html>