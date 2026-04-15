<?php
$con = new mysqli("localhost","root","","dbc");
if ($con->connect_error) {
    die("Not Connected! " . $con->connect_error);
} else {
    echo "Connected Successfully!";
}
?>
