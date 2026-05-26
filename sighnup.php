<?php
session_start();
$host     = "localhost";
$username = "root";
$password = "";
$dbname   = "asset_tracer";
$conn = mysqli_connect($host, $username, $password, $dbname);
if (!$conn) {
    die("connection failed:" . mysqli_connect_error());
}
?>
<!DOCTYPE html>
<html>
    
<head>
    <title>asset tracer telkom.ke</title>
</head>
<body>
    <form action="sighnup.php" method="post">
    <input type="text" name="phone_number" placeholder="PhoneNumber"><br><br>
    <input type="text" name="staff_full_name" placeholder="full names">
    <input type="email" name="email" placeholder="email:example@gmail.com">
    <input type="password" name="password" placeholder="password"><br><br>
    <input type="submit" value="sign up" name="sign_up">
<P>already have an account? <a href="loginpage1.php"> log in</a></P>
</form>

</html>
</body>


<?php  
$query="INSERT INTO staff(phone_number,staff_full_name,email,password) VALUE (?,?,?,?);";

$phone_number=$_POST["phone_number"];
$staff_full_name=$_POST["staff_full_name"];
$email=$_POST["email"];
$password=$_POST["password"];
$password=password_hash($password,PASSWORD_DEFAULT);

$prep=mysqli_prepare($conn,$query);
$result=mysqli_stmt_bind_param($prep,'isss',$phone_number,$staff_full_name,$email,$password);
if(mysqli_stmt_execute($prep)){
echo"account created succsesfull";
header("location:loginpage1.php");
exit();
}

?>
