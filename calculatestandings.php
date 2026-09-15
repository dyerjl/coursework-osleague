<?php
    include_once("connection.php");

    //decides which of two teams should go higher up the table
    function comparerows($a,$b){
        if($a["Points"]!=$b["Points"]){
            return $b["Points"]-$a["Points"];
        }
        if($a["GoalDifference"]!=$b["GoalDifference"]){
            return $b["GoalDifference"]-$a["GoalDifference"];
        }
        return $b["GoalsFor"]-$a["GoalsFor"];
    }

    //works out the whole league table
    function calculatestandings($conn){

        //gets every team so they all appear in the table, even if they have not played yet
        $stmt1=$conn->prepare("SELECT TeamID,Teamname FROM tblteams");
        $stmt1->execute();
        $teams=$stmt1->fetchAll(PDO::FETCH_ASSOC);

        //gets every fixture that has already been played
        $stmt1=$conn->prepare("SELECT Team1ID,Team1Goals,Team2ID,Team2Goals FROM tblfixtures WHERE Date<=NOW()");
        $stmt1->execute();
        $fixtures=$stmt1->fetchAll(PDO::FETCH_ASSOC);

        //makes a starting row for every team with all the totals set to 0
        $table=array();
        foreach($teams as $team){
            $table[$team["TeamID"]]=array(
                "Teamname"=>$team["Teamname"],
                "Played"=>0,
                "Won"=>0,
                "Drawn"=>0,
                "Lost"=>0,
                "GoalsFor"=>0,
                "GoalsAgainst"=>0,
                "GoalDifference"=>0,
                "Points"=>0
            );
        }

        //goes through every fixture and counts it twice, once from each team's point of view
        foreach($fixtures as $fixture){

            $results=array(
                array($fixture["Team1ID"],$fixture["Team1Goals"],$fixture["Team2Goals"]),
                array($fixture["Team2ID"],$fixture["Team2Goals"],$fixture["Team1Goals"])
            );

            foreach($results as $result){

                $teamid=$result[0];
                $scored=$result[1];
                $conceded=$result[2];

                //skips the result if that team is not in tblteams
                if(!isset($table[$teamid])){
                    continue;
                }

                $table[$teamid]["Played"]+=1;
                $table[$teamid]["GoalsFor"]+=$scored;
                $table[$teamid]["GoalsAgainst"]+=$conceded;
                $table[$teamid]["GoalDifference"]+=$scored-$conceded;

                if($scored>$conceded){
                    $table[$teamid]["Won"]+=1;
                    $table[$teamid]["Points"]+=3;
                }
                elseif($scored==$conceded){
                    $table[$teamid]["Drawn"]+=1;
                    $table[$teamid]["Points"]+=1;
                }
                else{
                    $table[$teamid]["Lost"]+=1;
                }
            }
        }

        //sorts the table so the best team is first
        $sortedtable=array_values($table);
        usort($sortedtable,"comparerows");

        //sends the finished table back to standings.php
        return $sortedtable;


    }
?>