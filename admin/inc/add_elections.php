

<?php
if (isset($_GET['added'])) {

    ?>

    <div class="alert alert-success my-3" role="alert">
        Election has been added successfully! ✅
    </div>
    <?php
} else if (isset($_GET['delete_id'])) {

    mysqli_query($db, "DELETE FROM elections WHERE id='" . $_GET['delete_id'] . "'") or die(mysqli_error($db));
    ?>
        <div class="alert alert-danger my-3" role="alert">
            Election has been deleted successfully!
        </div>
    <?php
}

?>



<?php
if (isset($_GET['edit_id'])) {
    $edit_id = $_GET['edit_id'];
    $fetchData = mysqli_query($db, "SELECT * FROM elections WHERE id='$edit_id' LIMIT 1") or die(mysqli_error($db));
    $data = mysqli_fetch_assoc($fetchData);
?>
<div class="container mt-4">
    <div class="card shadow p-4">
        <h3 class="text-center mb-4 text-primary">✏️ Edit Election</h3>
        <form method="POST" class="row g-3">
            <input type="hidden" name="edit_id" value="<?php echo $data['id']; ?>">

            <div class="col-md-6">
                <label class="form-label">Election Topic</label>
                <input type="text" name="election_topic" class="form-control"
                    value="<?php echo $data['election_topic']; ?>" required />
            </div>

            <div class="col-md-6">
                <label class="form-label">No. of Candidates</label>
                <input type="number" name="number_of_candidates" class="form-control"
                    value="<?php echo $data['no_of_candidates']; ?>" required />
            </div>

            <div class="col-md-6">
                <label class="form-label">Starting Date</label>
                <input type="date" name="starting_date" class="form-control"
                    value="<?php echo $data['starting_date']; ?>" required />
            </div>

            <div class="col-md-6">
                <label class="form-label">Ending Date</label>
                <input type="date" name="ending_date" class="form-control"
                    value="<?php echo $data['ending_date']; ?>" required />
            </div>

            <div class="col-12 text-center mt-3">
                <input type="submit" value="Update Election" name="updateElectionBtn" class="btn btn-primary px-5" />
                <a href="index.php?addElectionPage=1" class="btn btn-secondary px-4">Cancel</a>
            </div>
        </form>
    </div>
</div>
<?php
}
?>

<?php
if (!isset($_GET['edit_id'])) { // 👈 सिर्फ तब जब edit mode में न हों
?>
<div class="row">
    <div class="col-4">
        <h3>Add New Election</h3>
        <form method="POST">
            <div class="form-group">
                <input type="text" name="election_topic" class="form-control" placeholder="Election Topic" required />
            </div>
            <div class="form-group">
                <input type="number" name="number_of_candidates" class="form-control" placeholder="No of Candidates"
                    required />
            </div>
            <div class="form-group">
                <input type="text" onfocus="this.type='Date'" name="starting_date" class="form-control"
                    placeholder="Starting Date" required />
            </div>
            <div class="form-group">
                <input type="text" onfocus="this.type='Date'" name="ending_date" class="form-control"
                    placeholder="Ending Date" required />
            </div>
            <input type="submit" value="Add Election" name="addElectionBtn" class="btn btn-success" />
        </form>
    </div>
    <div class="col-8">
        <h3>Upcoming Elections</h3>
        <table class="table">
            <thead>
                <tr>
                    <th>S.No</th>
                    <th>Election Name</th>
                    <th># Candidates</th>
                    <th>Starting Date</th>
                    <th>Ending date</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $fetchingElections = mysqli_query($db, "SELECT * FROM elections ORDER BY id ASC") or die(mysqli_error($db));
                $sno = 1;
                while ($data = mysqli_fetch_assoc($fetchingElections)) {
                    $election_id = $data["id"];
                ?>
                    <tr>
                        <td><?php echo $sno++; ?></td>
                        <td><?php echo $data['election_topic']; ?></td>
                        <td><?php echo $data['no_of_candidates']; ?></td>
                        <td><?php echo $data['starting_date']; ?></td>
                        <td><?php echo $data['ending_date']; ?></td>
                        <td><?php echo $data['status']; ?></td>
                        <td>
                            <a href="index.php?addElectionPage=1&edit_id=<?php echo $election_id; ?>" class="btn btn-sm btn-warning">Edit</a>
                            <button class="btn btn-sm btn-danger" onclick="DeleteData(<?php echo $election_id; ?>)">Delete</button>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>
<?php
} // 👈 ये बंद करेगा if (!isset($_GET['edit_id']))
?>


<script>
    const DeleteData = (e_id) => {
        let c = confirm("Are you really want to delete it?");
        if (c == true) {
            location.assign("index.php?addElectionPage=1&delete_id=" + e_id);
        }
    }
</script>




<?php
if (isset($_POST['updateElectionBtn'])) {
    $edit_id = $_POST['edit_id'];
    $election_topic = mysqli_real_escape_string($db, $_POST['election_topic']);
    $number_of_candidates = mysqli_real_escape_string($db, $_POST['number_of_candidates']);
    $starting_date = mysqli_real_escape_string($db, $_POST['starting_date']);
    $ending_date = mysqli_real_escape_string($db, $_POST['ending_date']);

    $today = date("Y-m-d");
    if (strtotime($starting_date) > strtotime($today)) {
        $status = "Inactive";
    } elseif (strtotime($ending_date) < strtotime($today)) {
        $status = "Completed";
    } else {
        $status = "Active";
    }

    $updateQuery = "UPDATE elections 
                    SET election_topic='$election_topic',
                        no_of_candidates='$number_of_candidates',
                        starting_date='$starting_date',
                        ending_date='$ending_date',
                        status='$status'
                    WHERE id='$edit_id'";

    $update = mysqli_query($db, $updateQuery);

    if ($update) {
        echo "<div class='alert alert-success text-center mt-3'>✅ Election updated successfully!</div>";
        echo "<script>setTimeout(()=>location.assign('index.php?addElectionPage=1&updated=1'),1000);</script>";
    } else {
        echo "<div class='alert alert-danger text-center mt-3'>❌ Update failed: " . mysqli_error($db) . "</div>";
    }
}
?>



<?php
// ========================== ADD NEW ELECTION ==========================
if (isset($_POST["addElectionBtn"])) {
    $election_topic = mysqli_real_escape_string($db, $_POST['election_topic']);
    $number_of_candidates = mysqli_real_escape_string($db, $_POST['number_of_candidates']);
    $starting_date = mysqli_real_escape_string($db, $_POST['starting_date']);
    $ending_date = mysqli_real_escape_string($db, $_POST['ending_date']);
    $inserted_by = $_SESSION['username'];
    $inserted_on = date("Y-m-d");

    // ✅ Status check logic
    if (strtotime($starting_date) > strtotime($inserted_on)) {
        $status = "Inactive";
    } elseif (strtotime($ending_date) < strtotime($inserted_on)) {
        $status = "Completed";
    } else {
        $status = "Active";
    }

    // ✅ Insert Query
    $query = "INSERT INTO elections (election_topic, no_of_candidates, starting_date, ending_date, status, inserted_by, inserted_on)
              VALUES ('$election_topic', '$number_of_candidates', '$starting_date', '$ending_date', '$status', '$inserted_by', '$inserted_on')";
    $result = mysqli_query($db, $query);

    if ($result) {
        echo "<div class='alert alert-success text-center mt-3'>✅ Election added successfully!</div>";
        echo "<script>setTimeout(()=>location.assign('index.php?addElectionPage=1&added=1'),1000);</script>";
    } else {
        echo "<div class='alert alert-danger text-center mt-3'>❌ Failed to add election: " . mysqli_error($db) . "</div>";
    }
}
?>

