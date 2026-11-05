<head>
    <title>Statistics</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Your site styles (optional but recommended for consistency) -->
    <link href="css/site.css" rel="stylesheet">
</head>

<?php
    include_once("connection.php");
    include 'navbar.php';

    //works out which stat the buttons have chosen to sort by
    $chosenstat="Goals";
    if(isset($_GET["Sort"])){
        $chosenstat=$_GET["Sort"];
    }

    //decides which column the table is sorted by
    $orderby="Goals DESC";
    if($chosenstat=="Assists"){
        $orderby="Assists DESC";
    }

    //gets every player with their position, team and stats
    $stmt1=$conn->prepare("SELECT Firstname,Lastname,PositionID,IFNULL(tblteams.Teamname,'Free agent') as TN,Goals,Assists
    FROM tblplayers
    LEFT JOIN tblplayerinteam
    on (tblplayers.PlayerID = tblplayerinteam.PlayerID)
    LEFT JOIN tblteams
    on (tblplayerinteam.TeamID = tblteams.TeamID)
    ORDER BY ".$orderby);
    $stmt1->execute();
    $players=$stmt1->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE HTML>
<html>
<body>

<h3>Player statistics</h3>

<!-- Sort buttons -->
<form action="statistics.php" method="get" style="display:inline">
    <input type="hidden" name="Sort" value="Goals">
    <input type="submit" value="Goals">
</form>
<form action="statistics.php" method="get" style="display:inline">
    <input type="hidden" name="Sort" value="Assists">
    <input type="submit" value="Assists">
</form>
<p>Sorted by <?php echo($chosenstat); ?></p>

<table border="1">
    <tr>
        <th>Player</th>
        <th>Team</th>
        <th>Position</th>
        <th>Goals</th>
        <th>Assists</th>
    </tr>

    <?php foreach($players as $player){ ?>
        <tr>
            <td><?php echo($player['Firstname'].' '.$player['Lastname']); ?></td>
            <td><?php echo($player['TN']); ?></td>
            <td><?php echo($player['PositionID']); ?></td>
            <td><?php echo($player['Goals']); ?></td>
            <td><?php echo($player['Assists']); ?></td>
        </tr>
    <?php } ?>

</table>

</body>
</html>