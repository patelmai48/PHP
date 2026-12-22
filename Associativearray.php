
//associative arrays
<?php
$employe=array(
    "id"=>101,
    "name"=>"mahi",
    "department"=>"Information teacnology",
    "salary"=>30000
);

// two way to print with echo and foreach loop

//with echo

echo "emplaoye id=".$employe["id"];
echo"<br>";
echo "employes name=".$employe["name"];
echo"<br>";
echo "employes department=".$employe["department"];
echo"<br>";
echo "employes salary=".$employe["salary"];
echo"<br>";


//with foreach loop

foreach ($employe as $key => $value) {
     echo "key=>".$key.":-value=>".$value;
     echo "<br>";
}

?>