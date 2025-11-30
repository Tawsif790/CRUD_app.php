<?php
include("header.php");
include("dbcon.php");

$id = $_GET['id'] ?? null;
$student = null;

if($id) {
    $query = "SELECT * FROM students WHERE id = ?";
    $stmt = mysqli_prepare($con, $query);
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $student = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);
}

if(isset($_POST['update_student'])){
    $id = $_POST['id'];
    $fname = trim($_POST['f_name']);
    $lname = trim($_POST['l_name']);
    $age = trim($_POST['age']);
    
    if(empty($fname) || empty($lname) || empty($age)){
        header('location:index.php?message=All fields are required!');
        exit();
    }
    
    $query = "UPDATE students SET first_name = ?, last_name = ?, age = ? WHERE id = ?";
    $stmt = mysqli_prepare($con, $query);
    
    if($stmt){
        mysqli_stmt_bind_param($stmt, "ssii", $fname, $lname, $age, $id);
        
        if(mysqli_stmt_execute($stmt)){
            header('location:index.php?message=Student updated successfully!');
        } else {
            header('location:index.php?message=Error updating student!');
        }
        mysqli_stmt_close($stmt);
    } else {
        header('location:index.php?message=Database error!');
    }
    exit();
}
?>

<div class="container mt-5">
   <div class="box1">
        <h2>UPDATE STUDENT</h2>
        <a href="index.php" class="btn btn-secondary" style="float: right;">Back to Students</a><br>
    </div>

    <?php if($student): ?>
    <form action="update.php" method="post" class="mt-4">
        <input type="hidden" name="id" value="<?php echo htmlspecialchars($student['id']); ?>">
        
        <div class="mb-3">
            <label for="f_name" class="form-label">First Name</label>
            <input type="text" name="f_name" id="f_name" class="form-control" 
                   value="<?php echo htmlspecialchars($student['first_name']); ?>" required>
        </div>

        <div class="mb-3">
            <label for="l_name" class="form-label">Last Name</label>
            <input type="text" name="l_name" id="l_name" class="form-control" 
                   value="<?php echo htmlspecialchars($student['last_name']); ?>" required>
        </div>

        <div class="mb-3">
            <label for="age" class="form-label">Age</label>
            <input type="number" name="age" id="age" class="form-control" 
                   value="<?php echo htmlspecialchars($student['age']); ?>" required min="1" max="120">
        </div>

        <div class="mb-3">
            <input type="submit" class="btn btn-success" name="update_student" value="Update Student">
            <a href="index.php" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
    <?php else: ?>
        <div class="alert alert-danger mt-3">
            Student not found!
        </div>
    <?php endif; ?>
</div>

<?php
include("footer.php");
?>