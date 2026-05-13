<!DOCTYPE html>
<table border="1">
    <tr>
        <th>Phones</th>
        <th>In Stock</th>
        <th>Sold</th>
    </tr>

<style>
    table{
        width: 30%;
        border-collapse: collapse;
    }
    th,td{
        padding: 10px;
        text-align: left;
        border: 1px solid;
    }
    th{
        background-color: aquamarine;
        font-weight: bold;
    }
</style>
<?php 
    $countries = array(

    array("Iphone 14",20,10),
    array("Iphone 13",20,20),
    array("Iphone 12",20,25),
    array("Iphone 11",25,40)
    );

    for($row=0;$row<4;$row++){
        echo "<tr>";
        for($col=0;$col<3;$col++){
            echo "<td>" .$countries[$row][$col]; "</td>";
        }
        echo "</tr>";
    }

echo "</table>"

?>
