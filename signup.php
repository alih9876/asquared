<?php include('configdb.php') ?>
<!DOCTYPE html>
<html lang="en">
<head>
   <title>Sign Up Page</title>
   <link rel="stylesheet" type="text/css" href="styling.css">
</head>
<body>
    <div class="header">
        <h2>Sign Up</h2>
    </div>
    <form method="post" action="signup.php">
       <?php include('errors.php'); ?>
       <div class="input-group">
           <label>Username</label>
           <input type="text" name="username" placeholder="Enter Username" value="<?php echo $username;?>">
       </div>
        <div class="input-group">
            <label>Email</label>
            <input type="email" name="email" placeholder="Enter Email" value="<?php echo $email;?>">
        </div>
        <div class="input-group">
            <label>Passowrd</label>
            <input type="password" name="password_1" placeholder="Enter Passowrd">
        </div>
        <div class="input-group">
            <label>Confirm Passowrd</label>
            <input type="password" name="password_2" placeholder="Confirm Password">
        </div>
        <div class="input-group">
            <button type="submit" class="btn" name="signup">Sign Up</button>
        </div>
        <p>
            Already have an account?<a href="signin.php">Sign In</a>
        </p>
    </form>

</body>
</html>

