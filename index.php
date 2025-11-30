<?php
include("header.php");
include("dbcon.php");
?>
    
<div class="box1">
    <h2>ALL STUDENTS</h2>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal">
        Add Student
    </button>
</div>

<table class="table table-bordered table-striped table-hover mt-3">
    <thead>
        <tr>
            <th>ID</th>
            <th>First Name</th>
            <th>Last Name</th>
            <th>Age</th>
            <th>Update</th>
            <th>Delete</th>
        </tr>
    </thead>
    <tbody>
        <?php 
        $query = "SELECT * FROM students";
        $result = mysqli_query($con, $query);

        if(!$result){
            die("Query Failed: " . mysqli_error($con));
        } else {
            while($row = mysqli_fetch_assoc($result)){
        ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['id']); ?></td>
                    <td><?php echo htmlspecialchars($row['first_name']); ?></td>
                    <td><?php echo htmlspecialchars($row['last_name']); ?></td>
                    <td><?php echo htmlspecialchars($row['age']); ?></td>
                    <td>
                        <a href="update.php?id=<?php echo htmlspecialchars($row['id']); ?>" class="btn btn-info">Update</a>
                    </td>
                    <td>
                        <a href="delete.php?id=<?php echo htmlspecialchars($row['id']); ?>" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this student?')">Delete</a>
                    </td>
                </tr>
        <?php
            }
        }
        ?>
    </tbody>
</table>

<?php
if(isset($_GET['message'])){
    echo "<h6>".htmlspecialchars($_GET['message'])."</h6>";
}
if(isset($_GET['insert_msg'])){
    echo "<h6 class='success'>".htmlspecialchars($_GET['insert_msg'])."</h6>";
}
?>

<!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form action="insert_data.php" method="post">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel">Add Student</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>

        <div class="modal-body">
            <div class="mb-3">
                <label for="f_name" class="form-label">First Name</label>
                <input type="text" name="f_name" id="f_name" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="l_name" class="form-label">Last Name</label>
                <input type="text" name="l_name" id="l_name" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="age" class="form-label">Age</label>
                <input type="number" name="age" id="age" class="form-control" required min="1" max="120">
            </div>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <input type="submit" class="btn btn-success" name="add_student" value="ADD">
        </div>
      </form>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

<?php
include("footer.php");
?>