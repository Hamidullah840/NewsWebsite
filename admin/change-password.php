<?php include_once("common/header.php"); ?>
<?php 
     if(isset($_POST['change-btn']))
     {
        $current = $_POST['current-password'];
        $new_password = $_POST['new-password'];

        $check_password = "SELECT * FROM admin WHERE password = '{$current}' AND id ={$_SESSION['admin_id']}";
        $result = mysqli_query($conn,$check_password);

        if(mysqli_num_rows($result) > 0 )
        {
            $update_password = "UPDATE admin SET password = '{$new_password}' WHERE id = {$_SESSION['admin_id']}";
            $update_result = mysqli_query($conn,$update_password);

            if($update_result)
            {
                 $msg = "<div class='alert alert-success mt-2'>Password changed successfully!</div>";
            }else
            {
                 $msg = "<div class='alert alert-danger mt-2'>Somethings went wrong!</div>";
            }
        }else
        {
            $msg = "<div class='alert alert-danger mt-2'>Current Password didn't match!</div>";
        }
     }
?>

    <div class="container">
        <div class="row justify-content-center align-items-center" style="height: 100vh">
            <div class="col-md-6">
                <div class="cus-card">

                    <h2 class="text-center">Update Password</h2>


                    <form action="<?php echo $_SERVER['PHP_SELF']; ?>" onsubmit="return validate()" method="POST">
                        <div class="form-group mb-4">
                            <label for="current-password">Current Password </label>
                            <input  type="password" id ="current-password" class="form-control" name="current-password">
                            <small class =""id="current-password-error"></small>
                        </div>

                        <div class="form-group mb-4">
                            <label for="new-password">New Password</label>
                            <input  type="password" id ="new-password" class="form-control" name="new-password">
                            <small  class ="" id="new-password-error"></small>
                        </div>


                         <div class="form-group mb-4">
                            <label for="confirm-password">Confirm Password</label>
                            <input  type="password" id ="confirm-password" class="form-control" name="confirm-password">
                            <small  class ="" id="confirm-password-error"></small>
                        </div>

                        <div class="form-group mb-4">
                            <button class="btn btn-outline-primary mt-2" name="change-btn">Change</button>
                            
                        </div>

                        <?php if(isset($msg)) echo $msg; ?>
               
                    </form>

                </div>
            </div>
        </div>
    </div>

    <script>
        const validate = ()=>{
            const currentPassword = document.querySelector("#current-password");
            const newPassword = document.querySelector("#new-password");
            const confirmPassword = document.querySelector("#confirm-password");
            const currentPasswordError = document.querySelector("#current-password-error");
            const newPasswordError = document.querySelector("#new-password-error");
            const confirmPasswordError= document.querySelector("#confirm-password-error");
        
            //check for value
            if(currentPassword.value==="")
        {
            currentPasswordError.innerHTML ="<i class='fa-solid fa-circle-info me-1'></i> Password field is required";
            return false;
        }else if(newPassword.value==="")
        {    
            currentPasswordError.innerHTML ="";
            newPasswordError.innerHTML ="<i class='fa-solid fa-circle-info me-1'></i> Current Password field is required";
            return false;
        }else if(confirmPassword.value ==="")
        {
            newPasswordError.innerHTML ="";
            confirmPasswordError.innerHTML ="<i class='fa-solid fa-circle-info me-1'></i>Confirm Password field is required";
            return false;
        }else if(newPassword.value !== confirmPassword.value)
        {
        confirmPasswordError.innerHTML = "<i class='fa-solid fa-circle-info me-1'></i>Password did'n match";
        return false;
        }
        }
    </script>

<?php include_once("common/footer.php"); ?>