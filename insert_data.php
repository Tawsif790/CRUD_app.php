<?php
include("dbcon.php");

if(isset($_POST['add_student'])){
    $fname = trim($_POST['f_name']);
    $lname = trim($_POST['l_name']);
    $age = trim($_POST['age']);
    
    if(empty($fname) || empty($lname) || empty($age)){
        header('location:index.php?message=All fields are required!');
        exit();
    }
    
    $query = "INSERT INTO `students` (`first_name`, `last_name`, `age`) VALUES (?, ?, ?)";
    $stmt = mysqli_prepare($con, $query);
    
    if($stmt){
        mysqli_stmt_bind_param($stmt, "ssi", $fname, $lname, $age);
        
        if(mysqli_stmt_execute($stmt)){
            header('location:index.php?insert_msg=Student added successfully!');
        } else {
            header('location:index.php?message=Error adding student!');
        }
        mysqli_stmt_close($stmt);
    } else {
        header('location:index.php?message=Database error!');
    }
    exit();
}
?>