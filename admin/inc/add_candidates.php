<?php
// ✅ SUCCESS / ERROR MESSAGES
if (isset($_GET['added'])) {
    echo '<div class="alert alert-success my-3">Candidate has been added successfully! ✅</div>';
} elseif (isset($_GET['updated'])) {
    echo '<div class="alert alert-success my-3">Candidate updated successfully! ✅</div>';
} elseif (isset($_GET['deleted'])) {
    echo '<div class="alert alert-danger my-3">Candidate deleted successfully! ❌</div>';
} elseif (isset($_GET['largeFile'])) {
    echo '<div class="alert alert-danger my-3">Candidate image is too large, please upload small file (3MB)!</div>';
} elseif (isset($_GET['invalidFile'])) {
    echo '<div class="alert alert-danger my-3">Invalid image type (Only .jpg, .png, .jpeg allowed!)</div>';
} elseif (isset($_GET['failed'])) {
    echo '<div class="alert alert-danger my-3">Image uploading failed, please try again!</div>';
} elseif (isset($_GET['limitReached'])) {
    echo '<div class="alert alert-warning my-3">Candidate limit reached for this election!</div>';
}
?>

<?php
// ✅ DELETE CANDIDATE
if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];
    mysqli_query($db, "DELETE FROM candidate_details WHERE id='$delete_id'") or die(mysqli_error($db));
    echo "<script>location.assign('index.php?addCandidate=1&deleted=1');</script>";
    exit;
}
?>

<?php
// ✅ EDIT MODE (FETCH DATA)
$editMode = false;
if (isset($_GET['edit_id'])) {
    $editMode = true;
    $edit_id = $_GET['edit_id'];
    $fetch = mysqli_query($db, "SELECT * FROM candidate_details WHERE id='$edit_id' LIMIT 1") or die(mysqli_error($db));
    $editData = mysqli_fetch_assoc($fetch);
}
?>

<div class="row">
    <div class="<?php echo $editMode ? 'col-12' : 'col-4'; ?>">
        <h3><?php echo $editMode ? '✏️ Edit Candidate' : 'Add New Candidate'; ?></h3>
        <form method="POST" enctype="multipart/form-data">
            <?php if ($editMode) { ?>
                <input type="hidden" name="edit_id" value="<?php echo $editData['id']; ?>">
            <?php } ?>

            <div class="form-group mb-2">
                <select name="election_id" class="form-control" required <?php echo $editMode ? 'disabled' : ''; ?>>
                    <option value="">Select Election</option>
                    <?php
                    $fetchingElections = mysqli_query($db, "SELECT * FROM elections") or die(mysqli_error($db));
                    while ($row = mysqli_fetch_assoc($fetchingElections)) {
                        $selected = ($editMode && $editData['election_id'] == $row['id']) ? 'selected' : '';
                        echo "<option value='{$row['id']}' $selected>{$row['election_topic']}</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="form-group mb-2">
                <input type="text" name="candidate_name" class="form-control"
                    placeholder="Candidate Name" required
                    value="<?php echo $editMode ? $editData['candidate_name'] : ''; ?>" />
            </div>

            <div class="form-group mb-2">
                <input type="file" name="candidate_photo" class="form-control" <?php echo $editMode ? '' : 'required'; ?> />
                <?php if ($editMode && !empty($editData['candidate_photo'])) { ?>
                    <img src="<?php echo $editData['candidate_photo']; ?>" width="80" class="mt-2 rounded">
                <?php } ?>
            </div>

            <div class="form-group mb-3">
                <input type="text" name="candidate_details" class="form-control"
                    placeholder="Candidate Details" required
                    value="<?php echo $editMode ? $editData['candidate_details'] : ''; ?>" />
            </div>

            <input type="submit"
                value="<?php echo $editMode ? 'Update Candidate' : 'Add Candidate'; ?>"
                name="<?php echo $editMode ? 'updateCandidateBtn' : 'addCandidateBtn'; ?>"
                class="btn <?php echo $editMode ? 'btn-primary' : 'btn-success'; ?>" />

            <?php if ($editMode) { ?>
                <a href="index.php?addCandidate=1" class="btn btn-secondary">Cancel</a>
            <?php } ?>
        </form>
    </div>

    <?php if (!$editMode) { ?>
        <div class="col-8">
            <h3>Candidate Details</h3>
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>S.No</th>
                        <th>Photo</th>
                        <th>Name</th>
                        <th>Details</th>
                        <th>Election</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $fetchingData = mysqli_query($db, "SELECT * FROM candidate_details ORDER BY id DESC") or die(mysqli_error($db));
                    $sno = 1;
                    if (mysqli_num_rows($fetchingData) > 0) {
                        while ($data = mysqli_fetch_assoc($fetchingData)) {
                            $election_id = $data['election_id'];
                            $fetchElection = mysqli_query($db, "SELECT election_topic FROM elections WHERE id='$election_id'") or die(mysqli_error($db));
                            $electionName = mysqli_fetch_assoc($fetchElection)['election_topic'];
                    ?>
                            <tr>
                                <td><?php echo $sno++; ?></td>
                                <td><img src="<?php echo $data['candidate_photo']; ?>" width="60" class="rounded"></td>
                                <td><?php echo $data['candidate_name']; ?></td>
                                <td><?php echo $data['candidate_details']; ?></td>
                                <td><?php echo $electionName; ?></td>
                                <td>
                                    <a href="index.php?addCandidate=1&edit_id=<?php echo $data['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                                    <button onclick="DeleteCandidate(<?php echo $data['id']; ?>)" class="btn btn-sm btn-danger">Delete</button>
                                </td>
                            </tr>
                    <?php
                        }
                    } else {
                        echo '<tr><td colspan="6" class="text-center">No candidates added yet.</td></tr>';
                    }
                    ?>
                </tbody>
            </table>
        </div>
    <?php } ?>
</div>

<script>
    function DeleteCandidate(id) {
        if (confirm("Are you sure you want to delete this candidate?")) {
            location.assign("index.php?addCandidate=1&delete_id=" + id);
        }
    }
</script>

<?php
// ✅ ADD CANDIDATE
if (isset($_POST["addCandidateBtn"])) {
    $election_id = mysqli_real_escape_string($db, $_POST['election_id']);
    $candidate_name = mysqli_real_escape_string($db, $_POST['candidate_name']);
    $candidate_details = mysqli_real_escape_string($db, $_POST['candidate_details']);
    $inserted_by = $_SESSION['username'];
    $inserted_on = date("Y-m-d");

    // Check limit
    $fetchElection = mysqli_query($db, "SELECT no_of_candidates FROM elections WHERE id='$election_id'") or die(mysqli_error($db));
    $allowed = mysqli_fetch_assoc($fetchElection)['no_of_candidates'];
    $added = mysqli_num_rows(mysqli_query($db, "SELECT * FROM candidate_details WHERE election_id='$election_id'"));

    if ($added >= $allowed) {
        echo "<script>location.assign('index.php?addCandidate=1&limitReached=1');</script>";
        exit;
    }

    $target = "../assets/images/candidate_photos/";
    if (!is_dir($target)) mkdir($target, 0777, true);

    $file = $_FILES['candidate_photo'];
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $allowed = ['jpg', 'jpeg', 'png'];
    $unique = uniqid() . '.' . $ext;
    $path = $target . $unique;

    if ($file['size'] < 3000000) {
        if (in_array($ext, $allowed)) {
            if (move_uploaded_file($file['tmp_name'], $path)) {
                mysqli_query($db, "INSERT INTO candidate_details(election_id, candidate_name, candidate_details, candidate_photo, inserted_by, inserted_on)
                VALUES('$election_id','$candidate_name','$candidate_details','$path','$inserted_by','$inserted_on')") or die(mysqli_error($db));
                echo "<script>location.assign('index.php?addCandidate=1&added=1');</script>";
            } else echo "<script>location.assign('index.php?addCandidate=1&failed=1');</script>";
        } else echo "<script>location.assign('index.php?addCandidate=1&invalidFile=1');</script>";
    } else echo "<script>location.assign('index.php?addCandidate=1&largeFile=1');</script>";
}

// ✅ UPDATE CANDIDATE
if (isset($_POST["updateCandidateBtn"])) {
    $id = $_POST['edit_id'];
    $name = mysqli_real_escape_string($db, $_POST['candidate_name']);
    $details = mysqli_real_escape_string($db, $_POST['candidate_details']);
    $photoQuery = "";

    if (!empty($_FILES['candidate_photo']['name'])) {
        $target = "../assets/images/candidate_photos/";
        $file = $_FILES['candidate_photo'];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png'];
        $unique = uniqid() . '.' . $ext;
        $path = $target . $unique;

        if ($file['size'] < 3000000 && in_array($ext, $allowed) && move_uploaded_file($file['tmp_name'], $path)) {
            $photoQuery = ", candidate_photo='$path'";
        }
    }

    mysqli_query($db, "UPDATE candidate_details 
        SET candidate_name='$name', candidate_details='$details' $photoQuery 
        WHERE id='$id'") or die(mysqli_error($db));

    echo "<script>location.assign('index.php?addCandidate=1&updated=1');</script>";
}
?>
