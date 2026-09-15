<?php
    session_start(); 

    //stops anyone who is not a league manager from opening this page
    if(!isset($_SESSION["role"]) || $_SESSION["role"]!=2){
        echo("you do not have permission to edit fixtures");
        exit();
    }

    include_once("connection.php");

    //writes one of the stat buttons, so the same form does not have to be written out eight times
    function statbutton($fixtureid,$playerid,$stat,$change,$side,$label){
        echo('<form method="post" style="display:inline">');
        echo('<input type="hidden" name="action" value="changestat">');
        echo('<input type="hidden" name="FixtureID" value="'.$fixtureid.'">');
        echo('<input type="hidden" name="PlayerID" value="'.$playerid.'">');
        echo('<input type="hidden" name="Stat" value="'.$stat.'">');
        echo('<input type="hidden" name="Change" value="'.$change.'">');
        echo('<input type="hidden" name="Side" value="'.$side.'">');
        echo('<input type="submit" value="'.$label.'">');
        echo('</form>');
    }

    //works out which fixture is being edited
    $fixtureid=null;
    if(isset($_POST['FixtureID'])){
        $fixtureid=$_POST['FixtureID'];
    }
    elseif(isset($_GET['FixtureID'])){
        $fixtureid=$_GET['FixtureID'];
    }

    //save button was pressed
    $saved=false;
    if(isset($_POST['action']) && $_POST['action']==='update'){

        $team1id=$_POST['Team1ID'];
        $team2id=$_POST['Team2ID'];
        $gameweek=$_POST['Gameweek'];
        $date=str_replace("T", " ", $_POST['Date']).":00";

        $stmt1=$conn->prepare("UPDATE tblfixtures SET Team1ID=:Team1ID, Team2ID=:Team2ID, Gameweek=:Gameweek, Date=:Date WHERE FixtureID=:FixtureID");
        $stmt1->bindParam(":Team1ID", $team1id);
        $stmt1->bindParam(":Team2ID", $team2id);
        $stmt1->bindParam(":Gameweek", $gameweek);
        $stmt1->bindParam(":Date", $date);
        $stmt1->bindParam(":FixtureID", $fixtureid);
        $stmt1->execute();
        $saved=true;
    }

    //one of the stat buttons was pressed
    if(isset($_POST['action']) && $_POST['action']==='changestat'){

        $side=$_POST['Side'];

        //works out which player was chosen in the dropdown
        $playerid=0;
        if(isset($_POST['PlayerID'])){
            $playerid=$_POST['PlayerID'];
        }

        //works out which of the buttons was pressed
        $stat="";
        $change=0;
        if(isset($_POST['addgoal'])){
            $stat="Goals";
            $change=1;
        }
        elseif(isset($_POST['removegoal'])){
            $stat="Goals";
            $change=-1;
        }

        if($stat!=""){

            //changes the player's total
            if($stat=="Goals"){
                $stmt1=$conn->prepare("UPDATE tblplayers SET Goals=Goals+:Change WHERE PlayerID=:PlayerID");
            }
            else{
                $stmt1=$conn->prepare("UPDATE tblplayers SET Assists=Assists+:Change WHERE PlayerID=:PlayerID");
            }
            $stmt1->bindParam(":Change", $change);
            $stmt1->bindParam(":PlayerID", $playerid);
            $stmt1->execute();

            //a goal also changes the score of the fixture, an assist does not
            if($stat=="Goals"){
                if($side=="Home"){
                    $stmt1=$conn->prepare("UPDATE tblfixtures SET Team1Goals=Team1Goals+:Change WHERE FixtureID=:FixtureID");
                }
                else{
                    $stmt1=$conn->prepare("UPDATE tblfixtures SET Team2Goals=Team2Goals+:Change WHERE FixtureID=:FixtureID");
                }
                $stmt1->bindParam(":Change", $change);
                $stmt1->bindParam(":FixtureID", $fixtureid);
                $stmt1->execute();
            }
        }
    }

    //remembers which player was chosen so the dropdown does not jump back to the top
    $chosenplayer="";
    if(isset($_POST['PlayerID'])){
        $chosenplayer=$_POST['PlayerID'];
    }

    //gets the fixture that is being edited
    $fixture=null;
    if($fixtureid!==null){
        $stmt1=$conn->prepare("SELECT * FROM tblfixtures WHERE FixtureID=:FixtureID");
        $stmt1->bindParam(":FixtureID", $fixtureid);
        $stmt1->execute();
        $result=$stmt1->fetch(PDO::FETCH_ASSOC);

        if($result !== false){
            $fixture=$result;
        }
    }

    //gets the players in each of the two teams so they can be listed under the fixture
    $homeplayers=array();
    $awayplayers=array();
    if($fixture!==null){

        $hometeamid=$fixture['Team1ID'];
        $awayteamid=$fixture['Team2ID'];

        $stmt1=$conn->prepare("SELECT tblplayers.PlayerID,Firstname,Lastname,Goals,Assists FROM tblplayers
        INNER JOIN tblplayerinteam
        on (tblplayers.PlayerID = tblplayerinteam.PlayerID)
        WHERE tblplayerinteam.TeamID=:TeamID");
        $stmt1->bindParam(":TeamID", $hometeamid);
        $stmt1->execute();
        $homeplayers=$stmt1->fetchAll(PDO::FETCH_ASSOC);

        $stmt1=$conn->prepare("SELECT tblplayers.PlayerID,Firstname,Lastname,Goals,Assists FROM tblplayers
        INNER JOIN tblplayerinteam
        on (tblplayers.PlayerID = tblplayerinteam.PlayerID)
        WHERE tblplayerinteam.TeamID=:TeamID");
        $stmt1->bindParam(":TeamID", $awayteamid);
        $stmt1->execute();
        $awayplayers=$stmt1->fetchAll(PDO::FETCH_ASSOC);
    }

    //gets every team so they can be put in the dropdowns
    $stmt1=$conn->prepare("SELECT TeamID,Teamname FROM tblteams");
    $stmt1->execute();
    $teams=$stmt1->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>

<body>

    <?php if($saved==true){ ?>
        <p>Fixture saved.</p>
    <?php } ?>

    <?php if($fixture===null){ ?>
        <p>No fixture found.</p>

    <?php } else{ ?>
        <h3>Edit fixture <?php echo($fixture['FixtureID']); ?></h3>
        <form method="post">

            <input type="hidden" name="action" value="update">
            <input type="hidden" name="FixtureID" value="<?php echo($fixture['FixtureID']); ?>">
            Home team: <select name="Team1ID">
                <?php foreach($teams as $team){ ?>
                    <option value="<?php echo($team['TeamID']); ?>" <?php if($team['TeamID']==$fixture['Team1ID']){ echo("selected"); } ?>><?php echo($team['Teamname']); ?></option>
                <?php } ?>
                </select><br>
            Away team: <select name="Team2ID">
                <?php foreach($teams as $team){ ?>
                    <option value="<?php echo($team['TeamID']); ?>" <?php if($team['TeamID']==$fixture['Team2ID']){ echo("selected"); } ?>><?php echo($team['Teamname']); ?></option>
                <?php } ?>
                </select><br>
            Score: <?php echo($fixture['Team1Goals'].' - '. $fixture['Team2Goals']); ?><br>
            Gameweek: <input type="number" name="Gameweek" min ="1" value="<?php echo($fixture['Gameweek']); ?>"><br>
            Date and time: <input type="datetime-local" name="Date" value="<?php echo((new DateTime($fixture['Date']))->format('Y-m-d\TH:i')); ?>"><br>

            <input type="submit" value="Save">

        </form>

        <h3>Home team players</h3>
        <table border="1">
            <tr>
                <th>Player</th>
                <th>Goals</th>
                <th>Assists</th>
            </tr>
            <?php foreach($homeplayers as $homeplayer){ ?>
                <tr>
                    <td><?php echo($homeplayer['Firstname'].' '.$homeplayer['Lastname']); ?></td>
                    <td><?php echo($homeplayer['Goals']); ?></td>
                    <td><?php echo($homeplayer['Assists']); ?></td>
                </tr>
            <?php } ?>
        </table>

        <h3>Away team players</h3>
        <table border="1">
            <tr>
                <th>Player</th>
                <th>Goals</th>
                <th>Assists</th>
            </tr>
            <?php foreach($awayplayers as $awayplayer){ ?>
                <tr>
                    <td><?php echo($awayplayer['Firstname'].' '.$awayplayer['Lastname']); ?></td>
                    <td><?php echo($awayplayer['Goals']); ?></td>
                    <td><?php echo($awayplayer['Assists']); ?></td>
                </tr>
            <?php } ?>
        </table>

    <?php } ?>

    <br><a href="fixtures.php">Back to fixtures</a>

</body>
</html>