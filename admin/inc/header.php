
  <?php
session_start();
require_once("config.php");

if (!isset($_SESSION['key']) || $_SESSION['key'] != "Adminkey") {
    echo "<script>location.assign('../logout.php');</script>";
    die;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Online Voting System</title>

    <!-- Bootstrap & CSS -->
    <link rel="stylesheet" href="/voting/assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="/voting/assets/css/style.css">
</head>

<body class="bg-light"> <!-- ✅ full page light background -->

<!-- ✅ Black header only -->
<div class="container-fluid bg-black text-white py-2 mp">
    <div class="row align-items-center">
        <!-- Left: Logo -->
        <div class="col-md-2 col-3 text-center">
            <!-- <img src="../assets/images/logo.png" width="70" alt="logo"> -->
            <img src="../assets/images/logo.gif" width="70" alt="logo">

        </div>

        <!-- Center: Title -->
        
        <div class="col-md-8 col-9 text-center">
            <h4 class="m-0">ONLINE VOTING SYSTEM - 
                <small class="text-warning">Admin Panel</small>
            </h4>
        </div>

        <!-- Right: Username -->
        <div class="col-md-2 d-none d-md-block text-end pe-4">
            <small>Welcome, <span class="text-warning"><?php echo $_SESSION['username']; ?></span>!</small>
        </div>
    </div>
</div>



