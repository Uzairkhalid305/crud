<?php
include 'db_conn.php';
$id = $_GET['id'];
if(isset($_POST['submit'])) {
    $first_name = $_POST['first_name'];
    $last_name = $_POST['Last_name'];
    $email = $_POST['email'];
    $gender = $_POST['gender'];


    $sql = "UPDATE `crud` SET `first_name`='$first_name',`last_name`='$last_name',`email`='$email',`gender`='$gender' WHERE id=$id";

    $result = mysqli_query($conn, $sql);
    if ($result) {
        header("Location: index.php?msg=Data updated  successfully");
    } else {
        echo "Failed: " . mysqli_error($conn);
    }
}

?>





<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP CRUD Application</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css
">
</head>
<body>
    
<nav class="navbar navbar-light justify-content-center fs-3 mb-5" style="background-color: #34dd97ff;">
    PHP Complete CRUD Application
</nav>


<div class="container">
    <div class="text-center mb-4">
        <h3>Edit User Information</h3>
        <p class="text-muted">Click update after changing any information</p>
    </div>
</div>
<?php

$sql = "SELECT * FROM `crud` WHERE id = $id LIMIT 1";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

?>

<div class="container d-flex justify-content-center">
    <form action="" method="post" style="width:50vw; min-width:300px;">
        <div class="row mb-3">
            <div class="col">
                <label class="form-label">First Name:</label>
                <input type="text" name="first_name" class="form-control" value="<?php echo $row['first_name'] ?>" >
            </div>

            <div class="col">
                <label class="form-label">Last Name:</label>
                <input type="text" name="Last_name" class="form-control"  value="<?php echo $row['last_name'] ?>">
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Email:</label>
            <input type="email" name="email" class="form-control"  value="<?php echo $row['email'] ?>">
        </div>

        <div class="form-group mb-3">
            <label>Gender:</label>
            &nbsp;
            <input type="radio"  class="form-check-input" name="gender" value="male" <?php echo ($row['gender']=='male')?"checked":""; ?> id="male">
            <label for="male" class="form-input-label">Male</label>
&nbsp;
            <input type="radio"  class="form-check-input" name="gender" value="female" <?php echo ($row['gender']=='female')?"checked":""; ?> id="female">
            <label for="female" class="form-input-label">Female</label>
        </div>

        <div>
            <button type="submit" class="btn btn-success" name="submit">Update</button>

            <a href="index.php" class="btn btn-danger">Cancel</a>
        </div>
    </form>
</div>


<!-- boostrap -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>