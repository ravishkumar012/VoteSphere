

<div class="row">
    <div class="col-12">
        <h3> Elections</h3>
        <table class="table">
            <thead>
                <tr>
                    <th scope="col">S.No</th>
                    <th scope="col">Election Name</th>
                    <th scope="col"># Candidates</th>
                    <th scope="col">Starting Date</th>
                    <th scope="col">Ending date</th>
                    <th scope="col">Status</th>
                    <th scope="col">Action</th>

                </tr>
            </thead>
            <tbody>
<?php
    $fetchingElections = mysqli_query($db, "SELECT * FROM elections ORDER BY id DESC") or die(mysqli_error($db));
    $sno = 1;
    while($data = mysqli_fetch_assoc($fetchingElections)) {

        $election_id = $data["id"];

?>
        <tr>
            <td><?php echo $sno++; ?></td>
            <td><?php echo $data['election_topic']; ?></td>
            <td><?php echo $data['no_of_candidates']; ?></td>
            <td><?php echo $data['starting_date']; ?></td>
            <td><?php echo $data['ending_date']; ?></td>
            <td><?php echo $data['status']; ?></td>

            <td><a href="index.php?viewResult=<?php echo $election_id;?>" class="btn btn-sm btn-success">View Results</a>

            <!-- <td><button class="btn btn-sm btn-danger">Delete</button></td> -->
        </tr>
<?php
    }
?>
</tbody>

        </table>
    </div>
</div>




