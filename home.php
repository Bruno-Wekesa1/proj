<?php
session_start();
if(!isset( $_SESSION["phone_number"])){
    header("location:loginpage1.php");
    exit();
}

$phone_number=$_SESSION["phone_number"];
$full_name=$_SESSION["staff_full_name"];
?>
<!DOCTYPE html>
<html>
    <head>
        <title>home dashboard</title>
    </head>
    <div>
        <h2> WELCOME BACK, <?php echo htmlspecialchars($full_name)?> </h2>
        <h4>welcome to asset tracker</h4>
    </div>
</html>


