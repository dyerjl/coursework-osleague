<?php
    session_start(); 
    include_once("calculatestandings.php");
    include 'navbar.php';

    //gets league table from caluclate page
    $sortedtable=calculatestandings($conn);

    
?>

<!DOCTYPE HTML>
<html>
<body>

    <h3>League table</h3>

    <table border="1">
        <tr>
            <th>Pos</th>
            <th>Team</th>
            <th>P</th>
            <th>W</th>
            <th>D</th>
            <th>L</th>
            <th>GF</th>
            <th>GA</th>
            <th>GD</th>
            <th>Pts</th>
        </tr>
        <?php
            $position=1;
            foreach($sortedtable as $row){
                echo("<tr>");
                echo("<td>".$position."</td>");
                foreach($row as $value){
                    echo("<td>".$value."</td>");
                }
                echo("</tr>");
                $position+=1;
            }
        ?>
    </table>

    <br><a href="fixtures.php">Back to fixtures</a>

</body>
</html>