<?php include_once("common/header.php"); ?>
<?php 
   $sql = "SELECT * FROM users WHERE id = {$_SESSION['user_id']}";
   $result = mysqli_query($conn,$sql);

   $row = mysqli_fetch_assoc($result);

   if($row['status'] == 1)
   {
    $status = "Active ";
   }else
   {
    $status = "Inactive";
   }

?>
<div class="row">
    <div class="col">
        <div class="user-thumb">
            <div class="user-img">
                <img src="../assets/images/<?php echo $row['picture']; ?>" alt="">
                <a href="edit-profile.php"><i class="fa-solid fa-pen-to-square"></i></a>
            </div>
        </div>
    </div>
</div>


<div class="row">
    <div class="col">
        <div class="card p-3 user-info">
            <h3>User Information</h3>
            <ul class="list-group list-group-flush">
                <li class="list-group-item"><span><i class="fa-solid fa-pen-to-square me-2"></i>User Name:</span><?php echo $row['user_name']; ?></li>
                <li class="list-group-item"><span><i class="fa-solid fa-pen-to-square me-2"></i>Gender:</span><?php echo $row['gender']; ?></li>
                <li class="list-group-item"><span><i class="fa-solid fa-pen-to-square me-2"></i>Email:</span><?php echo $row['email']; ?></li>
                <li class="list-group-item"><span><i class="fa-solid fa-pen-to-square me-2"></i>Facebook:</span><?php echo $row['fb']; ?></li>
                <li class="list-group-item"><span><i class="fa-solid fa-pen-to-square me-2"></i>INstagram:</span><?php echo $row['instagram']; ?></li>
                <li class="list-group-item"><span><i class="fa-solid fa-pen-to-square me-2"></i>Twitter:</span><?php echo $row['twitter']; ?></li>
                <li class="list-group-item"><span><i class="fa-solid fa-pen-to-square me-2"></i>Status:</span><span class="badge bg-success"><?php echo $status; ?></span></li>
                 <li class="list-group-item"><span><i class="fa-solid fa-lock me-2"></i>Password:</span><a href="change-password.php" class="btn btn-sm btn-warning">Change Password</a></li>
            </ul>
        </div>
    </div>
</div>




<?php include_once("common/footer.php"); ?>