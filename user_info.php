<?php 
    require_once " db_con.php"; 
    
    // Collecting data
    $fn = $_POST["txtfn"] ?? ''; 
    $sn = $_POST["txtsn"] ?? ''; 
    $ln = $_POST["txtln"] ?? ''; 
    $surname = $_POST["txtsurn"] ?? ''; 
    $dob = $_POST["dob"] ?? ''; 
    $uid = $_POST["txtuid"] ?? ''; 
    $pwd = $_POST["txtpwd"] ?? ''; 
    $repwd = $_POST["txtrepwd"] ?? ''; 
    $gender = $_POST["gender"] ?? '';
    
    $name = trim("$fn $sn $ln $surname"); 

    echo "<html><head>";
    echo "<style>
            body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f4f7f6; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
            .card { background: white; padding: 40px; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); text-align: center; max-width: 400px; width: 100%; }
            .btn { display: inline-block; padding: 12px 24px; background-color: #2ecc71; color: white; text-decoration: none; border-radius: 5px; font-weight: bold; margin-top: 20px; transition: background 0.3s; }
            .btn:hover { background-color: #27ae60; }
            .btn-error { background-color: #e74c3c; }
            .btn-error:hover { background-color: #c0392b; }
            .success-icon { color: #2ecc71; font-size: 50px; margin-bottom: 10px; }
            .error-icon { color: #e74c3c; font-size: 50px; margin-bottom: 10px; }
            p { color: #333; line-height: 1.6; }
          </style></head><body>";

    echo "<div class='card'>";

    // Validation
    if($pwd === $repwd && !empty($fn) && !empty($surname) && !empty($dob) && !empty($uid)) 
    { 
        $sql = "INSERT INTO userr_info (fname, sname, lname, surname, dob, gender, userID, password) 
                VALUES ('$fn','$sn','$ln','$surname','$dob','$gender','$uid','$pwd')"; 
        
        if($con->query($sql) === TRUE) 
        { 
            echo "<div class='success-icon'>✓</div>";
            echo "<h2>Welcome, $name!</h2>"; 
            echo "<p>Your account has been created successfully. You can now access all features.</p>"; 
            echo "<a href='SignIN.htm' class='btn'>Sign In Now</a>"; 
        } 
        else {
            echo "<p>Database Error: " . $con->error . "</p>";
        }
    } 
    else 
    { 
        echo "<div class='error-icon'>!</div>";
        echo "<h2>Registration Failed</h2>";
        
        if ($pwd !== $repwd) {
            echo "<p>Passwords do not match. Please ensure both entries are identical.</p>";
        } else {
            echo "<p>Required fields are missing. Please fill in all necessary details.</p>";
        }

        echo "<a href='Registration.htm' class='btn btn-error'>Try Again</a>"; 
        echo "<br><a href='SignIN.htm' style='display:block; margin-top:15px; color:#777; text-decoration:none; font-size:14px;'>Already have an account? Sign In</a>";
    } 

    echo "</div></body></html>";
?>