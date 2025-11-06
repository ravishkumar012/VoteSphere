<?php

require_once("inc/header.php");
require_once("inc/navigation.php");


if(isset($_GET['homePage']))
{
    require_once('inc/homepage.php');
}
// else if()
// {
    
// }


else if (isset($_GET['addElectionPage'])) {
    require_once('inc/add_elections.php');
}else if(isset($_GET['addCandidate']))
{
    require_once('inc/add_candidates.php');
}else if (isset($_GET['viewResult']))
{
    require_once('inc/viewResults.php');
}


?>
<div class="container mt-5">
    <!-- <h1 class="text-center">Welcome Admin kumar 👋</h1> -->
</div>

<?php

require_once("inc/footer.php");
?>