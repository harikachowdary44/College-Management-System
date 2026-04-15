<?php 
    session_start(); 
 
P a g e | 
echo " 
    <div style='text-align:right'> 
    <a href='Home_Page.htm'>Home</a> 
    </div>";     echo "Thank You ! <br>";     $lb = fopen("LogBook.txt","a");     date_default_timezone_set("Asia/Kolkata"); 
    $d = date("d-m-y h:m:s A");     fwrite($lb,$_SESSION["un"]." -> Out Time -> ".$d."\n");     fclose($lb); 
?> 
