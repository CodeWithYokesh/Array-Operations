<?php
$fruits = ["Apple", "Banana", "Mango"];
$student = ["name"=>"Yokesh","course"=>"CSE"];

$fruits[] = "Orange";     // insert
unset($fruits[1]);        // delete Banana

sort($fruits);            // sort

echo "Indexed Array:<br>";
foreach($fruits as $f){
    echo $f."<br>";
}

echo "<br>Associative Array:<br>";
foreach($student as $k=>$v){
    echo "$k : $v<br>";
}
?>