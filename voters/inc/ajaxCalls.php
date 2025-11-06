<?php
require_once("../../admin/inc/config.php");
date_default_timezone_set('Asia/Kolkata'); // optional but recommended

if (isset($_POST['e_id']) && isset($_POST['c_id']) && isset($_POST['v_id'])) {

    $vote_date = date("Y-m-d");
    $vote_time = date("H:i:s"); // 24-hour format

    // ✅ correct column order
    $query = "INSERT INTO votings (election_id, candidate_id, voters_id, vote_date, vote_time)
              VALUES ('{$_POST['e_id']}', '{$_POST['c_id']}', '{$_POST['v_id']}', '$vote_date', '$vote_time')";

    if (mysqli_query($db, $query)) {
        echo "success";
    } else {
        echo mysqli_error($db);
    }
}
?>
