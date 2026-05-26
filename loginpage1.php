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

<form action="loginpage1.php" method="post">
    <input type="text" name="phone_number" placeholder="PhoneNumber"><br><br>
    <input type="password" name="password" placeholder="password"><br><br>
    <input type="submit" value="log in" name="log_in">
    <a href="sighnup.php">create account</a>
</form>

</html>

<?php
if(isset($_POST["log_in"])){
if(empty( $_POST["phone_number"])){
echo"phone number cant be empty";
}
elseif(empty($_POST["password"])){
    echo"input your password";
}
else{
    $phone_number= $_POST["phone_number"];
    $password= $_POST["password"];
    $full_name=["staff_full_name"];



    $query="SELECT * FROM staff WHERE phone_number ='$phone_number' AND password ='$password';";
    $result=mysqli_query($conn,$query);
    if(mysqli_num_rows($result)>0){
    $user_data=mysqli_fetch_assoc($result);

    $_SESSION["phone_number"] = $phone_number;
    $_SESSION["password"] = $password;
    $_SESSION["staff_full_name"] = $user_data["staff_full_name"];

        header("location:home.php");
        exit();
    } else{
            echo"invalid phone number or passworsd";
        }
    }
}
?>