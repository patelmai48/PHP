
//array with variables value and key

<?php
$student=array("raj","rohan","krish","veer");
print_r($student);

//with foreach loop

foreach ($student as $key => $value) {
     echo "key=>".$key."value=>".$value;
     echo "<br>";
}

//with only values key word
foreach ($student as  $value) {
     echo "student names is :".$value;
     echo "<br>";
}

?>