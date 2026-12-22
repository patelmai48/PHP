
<?php
$employees = array(
    array("Raj", "IT", 30000),
    array("Rohan", "HR", 60000),
    array("Krish", "CS", 65000)
);

echo "<pre>"; // Used to display array in a formatted way
print_r($employees);

// With foreach loop

$count = 1;

foreach ($employees as $emp) {
    echo "<b>Loop " . $count . "</b><br>";

    foreach ($emp as $key => $value) {
        echo "Key => " . $key . " : Value => " . $value;
        echo "<br>";
    }

    $count++;
}
?>
