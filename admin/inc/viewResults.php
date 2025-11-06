
<?php
$election_id = $_GET["viewResult"];
?>

<div class="row">
    <div class="col-12">
        <h3>Election Results</h3>

        <?php
        $fetchingActiveElections = mysqli_query($db, "SELECT * FROM elections WHERE id ='" . $election_id . "'") or die(mysqli_error($db));
        $totalActiveElections = mysqli_num_rows($fetchingActiveElections);

        if ($totalActiveElections > 0) {
            while ($data = mysqli_fetch_assoc($fetchingActiveElections)) {
                $election_id = $data["id"];
                $election_topic = $data["election_topic"];
                ?>

                <table class="table">
                    <thead>
                        <tr>
                            <th colspan="4" class="bg-green text-white">
                                <h5>Election Name: <?php echo strtoupper($election_topic); ?></h5>
                            </th>
                        </tr>
                        <tr>
                            <th>Photo</th>
                            <th>Candidate Details</th>
                            <th># of Votes</th>
                            <th>Results</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Step 1: Fetch all candidates
                        $fetchingCandidates = mysqli_query($db, "SELECT * FROM candidate_details WHERE election_id='" . $election_id . "'") or die(mysqli_error($db));

                        $candidateVotes = [];
                        while ($row = mysqli_fetch_assoc($fetchingCandidates)) {
                            $candidate_id = $row["id"];

                            // Count votes
                            $fetchVotes = mysqli_query($db, "SELECT COUNT(*) AS total FROM votings WHERE candidate_id='" . $candidate_id . "'") or die(mysqli_error($db));
                            $votes = mysqli_fetch_assoc($fetchVotes)['total'];

                            $candidateVotes[$candidate_id] = [
                                'data' => $row,
                                'votes' => $votes
                            ];
                        }

                        // Step 2: Find max votes
                        $maxVotes = 0;
                        foreach ($candidateVotes as $info) {
                            if ($info['votes'] > $maxVotes) {
                                $maxVotes = $info['votes'];
                            }
                        }

                        // Step 3: Display results
                        foreach ($candidateVotes as $cid => $info) {
                            $candidate = $info['data'];
                            $votes = $info['votes'];
                            $candidate_photo = $candidate['candidate_photo'];
                            ?>
                            <tr>
                                <td><img src="<?php echo $candidate_photo; ?>" class="candidate_photo" width="80"></td>
                                <td><b><?php echo htmlspecialchars($candidate['candidate_name']); ?></b><br><?php echo htmlspecialchars($candidate['candidate_details']); ?></td>
             
                                <td><?php echo $votes; ?></td>
                                <td>
                                    <?php
                                    if ($maxVotes == 0) {
                                        echo "<span class='badge bg-secondary'>No Votes Yet</span>";
                                    } elseif ($votes == $maxVotes) {
                                        echo "<span class='badge bg-success'><h5>Winner 🏆</h5></span>";
                                    } else {
                                        echo "<span class='badge bg-danger'><h5>Loser ❌</h5></span>";
                                    }
                                    ?>
                                </td>
                            </tr>
                            <?php
                        }
                        ?>
                    </tbody>
                </table>

                <?php
            } // end while
        } else {
            echo "No active elections!";
        }
        ?>

        <hr>
        <h3>Voting Details</h3>

        <?php
        $fetchingVoteDetails = mysqli_query($db, "SELECT * FROM votings WHERE election_id = '" . $election_id . "'") or die(mysqli_error($db));
        $number_of_votes = mysqli_num_rows($fetchingVoteDetails);

        if ($number_of_votes > 0) {
            $sno = 1;
            ?>
            <table class="table">
                <tr>
                    <th>S.No</th>
                    <th>Voter Name</th>
                    <th>Contact No</th>
                    <th>Voted To</th>
                    <th>Date</th>
                    <th>Time</th>
                </tr>

                <?php
                while ($data = mysqli_fetch_assoc($fetchingVoteDetails)) {
                    $voters_id = $data["voters_id"];
                    $candidate_id = $data["candidate_id"];

                    // Fetch Voter info safely
                    $fetchingUsername = mysqli_query($db, "SELECT * FROM users WHERE id='" . $voters_id . "' LIMIT 1") or die(mysqli_error($db));
                    if (mysqli_num_rows($fetchingUsername) > 0) {
                        $userData = mysqli_fetch_assoc($fetchingUsername);
                        $username = $userData["username"];
                        $contact_no = $userData["contact_no"];
                    } else {
                        $username = "(Deleted Voter)";
                        $contact_no = "N/A";
                    }

                    // Fetch Candidate info safely
                    $fetchingCandidatename = mysqli_query($db, "SELECT * FROM candidate_details WHERE id='" . $candidate_id . "' LIMIT 1") or die(mysqli_error($db));
                    if (mysqli_num_rows($fetchingCandidatename) > 0) {
                        $candidateData = mysqli_fetch_assoc($fetchingCandidatename);
                        $candidate_name = $candidateData["candidate_name"];
                    } else {
                        $candidate_name = "(Deleted Candidate)";
                    }
                    ?>
                    <tr>
                        <td><?php echo $sno++; ?></td>
                        <td><?php echo htmlspecialchars($username); ?></td>
                        <td><?php echo htmlspecialchars($contact_no); ?></td>
                        <td><?php echo htmlspecialchars($candidate_name); ?></td>
                        <td><?php echo $data['vote_date']; ?></td>
                        <td><?php echo $data['vote_time']; ?></td>
                    </tr>
                    <?php
                } // end while
                ?>
            </table>
            <?php
        } else {
            echo "<p>No vote details available</p>";
        }
        ?>
    </div>
</div>
