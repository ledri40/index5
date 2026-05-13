<?php
    $countries = array(
        array("Kosova","Prishtina",20),
        array("Gjermania","Berlin",15),
        array("Maqedoni","Shkupi",10)
    );
    echo $countries[0][0] . ": Capital: " . $countries[0][1] . " , Population: " . $countries[0][2] . ".<br>";
    
    echo $countries[1][0] . ": Capital: " . $countries[1][1] . " , Population: " . $countries[1][2] . ".<br>";

    echo $countries[2][0] . ": Capital: " . $countries[2][1] . " , Population: " . $countries[2][2] . ".<br>";
   
    for($row=0;$row<3;$row++){
        echo "<p><b>Row Number $row </b></p>";
        echo "<ul>";
        for($col=0;$col<3;$col++){
            echo "<li>" .$countries[$row][$col]; "</li>";
        }
        echo "</ul>";
    }
?>
   
