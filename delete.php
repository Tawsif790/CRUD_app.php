<?php
include("dbcon.php");

if(isset($_GET['id'])){
    $id = $_GET['id'];
    
    $query = "DELETE FROM students WHERE id = ?";
    $stmt = mysqli_prepare($con, $query);
    
    if($stmt){
        mysqli_stmt_bind_param($stmt, "i", $id);
        
        if(mysqli_stmt_execute($stmt)){
            header('location:index.php?message=Student deleted successfully!');
        } else {
            header('location:index.php?message=Error deleting student!');
        }
        mysqli_stmt_close($stmt);
    } else {
        header('location:index.php?message=Database error!');
    }
    exit();
}
?>