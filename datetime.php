
<?php
// Date and Time
date_default_timezone_set("Asia/Kolkata");

$current_date = date("d-m-y");
echo "Current date is " . $current_date;
echo "<br>";

$current_time = date("h-i-s");
echo "Current time is " . $current_time;
echo "<br>";

$hour = date("H");
print "Current hour is " . $hour;
echo "<br>";

if ($hour > 5 && $hour < 12) {
    echo "Good Morning";
} elseif ($hour >= 12 && $hour < 17) {
    echo "Good Afternoon";
} elseif ($hour >= 17 && $hour < 20) {
    echo "Good Evening";
} else {
    echo "Good Night";
}
?>