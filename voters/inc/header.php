<?php
session_start();
require_once("../admin/inc/config.php");

// ✅ Fix: Correct logout path & session key check
if (!isset($_SESSION['key']) || $_SESSION['key'] != "Voterskey") {
    echo "<script>location.assign('../admin/inc/logout.php');</script>";
    die;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Voters Panel - Online Voting System</title>

    <!-- ✅ Correct asset paths -->
    <link rel="stylesheet" href="/voting/assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="/voting/assets/css/style.css">
</head>

<body class="bg-light">
    <!-- ✅ Black header -->
    <div class="container-fluid bg-black text-white py-2">
        <div class="row align-items-center">
            <div class="col-md-2 col-3 text-center">
                <img src="/voting/assets/images/logo.gif" width="70" alt="logo">
                <!-- <img src="/voting/assets/images/logo.png" width="70" alt="logo"> -->

            </div>

            <div class="col-md-8 col-9 text-center">
                <h4 class="m-0">ONLINE VOTING SYSTEM -
                    <small class="text-warning">Voters Panel</small>
                </h4>
            </div>

            <div class="col-md-2 d-none d-md-block text-end pe-4">
                <small>Welcome, <span class="text-warning">
                    <?php echo $_SESSION['username']; ?>
                </span>!</small>
            </div>
        </div>
    </div>
