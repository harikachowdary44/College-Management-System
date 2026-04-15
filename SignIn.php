<?php 
require_once " db_con.php"; 
session_start(); 

$uid = $_POST["txtuid"]; 
$pwd = $_POST["txtpwd"]; 

// Query to find the user
$sql = "select fname, sname, lname, surname from user_info where userid='$uid' and password='$pwd'"; 
$rs = $con->query($sql);

if($rs->num_rows > 0) { 
    $rec = $rs->fetch_assoc(); 
    date_default_timezone_set("Asia/Kolkata"); 
    $d = date("d/m/y h:i:s A"); 
    
    // Create session and log the entry
    $_SESSION["un"] = trim($rec["fname"]." ".$rec["sname"]." ".$rec["lname"]." ".$rec["surname"]); 
    
    $lb = fopen("LogBook.txt","a"); 
    fwrite($lb, $_SESSION["un"]." -> In Time -> ".$d."\n"); 
    fclose($lb); 

    // REDIRECT to the achievements page
    header("Location:achivements.php");
    exit(); 
} 
else { 
    echo "<div style='text-align:center; font-family: sans-serif; margin-top: 50px;'>
            <h3 style='color:red;'>User credentials not matched!</h3>
            <a href='SignIN.htm' style='text-decoration:none; font-size:20px; color:blue;'>Click here to try again</a>
          </div>"; 
} 
?>