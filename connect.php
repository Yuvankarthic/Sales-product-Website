<?php

$email-filter_input(INPUT_POST,'email');
$password-filter_input(INPUT_POST,'password');
if(!empty($email)){
    if(!empty($password)){   
    $host = "localhost";
    $dbusername = "root";
    $dbpassword = "";
    $dbname = "mn auto";
    }
    // create connection
    $conn=new mysqli($host, $dbusername, $dbpassword, $dbname);

    if (mysqli_connect_error()){
    die('Connect Error ('.mysqli_connect_errno() .')'
    .mysqli_connect_error());
    }
    else{
        $sql = "INSERT INTO registration (email,password)
        values ('$email','$password')";
        if ($conn->query($sql)){
            echo "new record is inserted sucessfully";
        }
        else{
            echo "error:".$sql."<br>".$conn->error;
        }
        $conn->close();
    }
    }
    else{
        echo"password should not be empty";
        die();
    }
    ?>