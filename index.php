
<?php include("admin/inc/config.php");

    $fetchingElections=mysqli_query($db,"SELECT * FROM elections") or die(mysqli_error($db));  
    while($data=mysqli_fetch_assoc($fetchingElections))
        {
            $starting_date=$data['starting_date'];
            $ending_date=$data['ending_date'];
            $curr_date=date("Y-m-d");
            $election_id=$data["id"];
            $status=$data["status"];

            if($status=="Active")
            {
                $date1 = date_create($curr_date);
                $date2 = date_create($ending_date);
                $diff = date_diff($date1, $date2);

                // echo var_dump((int)$diff->format("%R%a"));

                if ((int)$diff->format("%R%a") < 0) {
                     mysqli_query($db,"UPDATE elections SET status='Expired' WHERE id='".$election_id."' ")   or die(mysqli_error($db));         
                } 

            }else if($status== "Inactive")
            {
                $date1 = date_create($curr_date);
                $date2 = date_create($starting_date);
                $diff = date_diff($date1, $date2);

                // echo var_dump((int)$diff->format("%R%a"));

                if ((int)$diff->format("%R%a") <= 0) {
                 mysqli_query($db,"UPDATE elections SET status='Active' WHERE id='".$election_id."' ")   or die(mysqli_error($db));         
                  
                } 
            }




        }  
?>


<!DOCTYPE html>
<html lang="en">


<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Online Voting System</title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/login.css" />
    <link rel="stylesheet" href="assets/css/style.css" />
</head>

<body>
    <div class="container mt-5" id="login-box" >
        <div class="logo">
            <img src="assets/images/logo.gif" alt="">
            <!-- <img src="assets/images/logo.png" alt=""> -->

        </div>

        <?php

        $isSignup = isset($_GET['sign-up']) && $_GET['sign-up'] == 1;
        ?>

        <form method="POST" action="">
            <?php if ($isSignup) { ?>
                <h2>Sign Up</h2>

                <div class="input-group">
                    <label>Username</label>
                    <input type="text" name="su_username" class="username" placeholder="Enter username" required />
                </div>

                <div class="input-group">
                    <label>Contact Number</label>
                    <input type="text" name="su_contact_no" class="contact" placeholder="Enter contact number" required />
                </div>

                <div class="input-group">
                    <label>Password</label>
                    <input type="password" name="su_password" class="password" placeholder="Enter password" required />
                </div>

                <div class="input-group">
                    <label>Re-enter Password</label>
                    <input type="password" name="su_repassword" class="repassword" placeholder="Re-enter password" required />
                </div>

                <button class="btn" name="sign_up_btn" type="submit">Sign Up</button>

                <p>Already have an account?
                    <a href="?sign-up=0" class="form-toggle">Login</a>
                </p>

            <?php } else { ?>
                <h2>Login</h2>
                <form method="POST" action="">
                <div class="input-group">
                    <label>Contact No</label>
                    <input type="text" name="contact_no" class="username" placeholder="Contact No " required />
                </div>

                <div class="input-group">
                    <label>Password</label>
                    <input type="password" name="password" class="password" placeholder="Enter password" required />
                </div>

                <button class="btn" name="loginBtn" type="submit">Login</button>

                <p>Don't have an account?
                    <a href="?sign-up=1" class="form-toggle">Sign Up</a>
                </p>
                </form>            
            <?php } ?>

                    

                    <?php
                    if(isset($_GET['registered']))
                    {

                    
                    ?>
                        <span class="text-success text-center my-3">Your account has benn created successfully✅</span>
                    <?php
                    }else if(isset($_GET['invalid'])){

                    
                    ?>
                        <span class="text-danger text-center my-3">Passwords mismatched, plese try again!❌</span>

                    <?php
                    }
                    else if(isset($_GET['not_registered'])){

                    
                    ?>
                        <span class="text-warning text-center my-3">Sorry,You are not registered! ❌</span>

                    <?php
                    }
                    else if(isset($_GET['invalid_access'])){

                    
                    ?>
                        <span class="text-danger text-center my-3">Invalid Contact Number and Password! ❌</span>

                    <?php
                    }
                    ?>

  


        </form>

    </div>

    <script src="assets/js/jquery.min.js"></script>
    <script src="assets/js/bootstrap.min.js"></script>

</body>
</html>






<?php
require_once("admin/inc/config.php");

// ✅ SIGN UP LOGIC
if (isset($_POST['sign_up_btn'])) {

    $su_username   = mysqli_real_escape_string($db, $_POST['su_username']);
    $su_contact_no = mysqli_real_escape_string($db, $_POST['su_contact_no']);
    $su_password   = mysqli_real_escape_string($db, $_POST['su_password']);
    $su_repassword = mysqli_real_escape_string($db, $_POST['su_repassword']);

    $user_role = "voter";

    if ($su_password == $su_repassword) {

        $query = "INSERT INTO users (username, contact_no, password, user_role) 
                  VALUES ('$su_username', '$su_contact_no', '$su_password', '$user_role')";

        if (mysqli_query($db, $query)) {
            echo "<script>location.assign('?sign-up=1&registered=1');</script>";
        } else {
            echo "<script>alert('❌ Database Error: " . mysqli_error($db) . "');</script>";
        }

    } else {
        echo "<script>location.assign('?sign-up=1&invalid=1');</script>";
    }
}


// ✅ LOGIN LOGIC
else if (isset($_POST['loginBtn'])) {
    session_start();

    $contact_no = mysqli_real_escape_string($db, $_POST['contact_no']);
    $password   = mysqli_real_escape_string($db, $_POST['password']);

    $fetchingData = mysqli_query($db, "SELECT * FROM users WHERE contact_no='$contact_no'") or die(mysqli_error($db));

    if (mysqli_num_rows($fetchingData) > 0) {
        $data = mysqli_fetch_assoc($fetchingData);

        if ($password == $data['password']) {

            $_SESSION['user_role'] = $data['user_role'];
            $_SESSION['username']  = $data['username'];
            $_SESSION['user_id']  = $data['id'];


            // ✅ Admin or Voter check
            if ($data['user_role'] == "Admin") {
                $_SESSION['key'] = "Adminkey";
                header("Location: admin/index.php?homePage=1"); // ✅ Proper redirect
                exit();
            } else {
                $_SESSION['key'] = "Voterskey";
                header("Location: voters/index.php"); // ✅ Proper redirect
                exit();
            }

        } else {
            header("Location: ?invalid_access=1");
            exit();
        }

    } else {
        header("Location: ?sign-up=1&not_registered=1");
        exit();
    }
}

