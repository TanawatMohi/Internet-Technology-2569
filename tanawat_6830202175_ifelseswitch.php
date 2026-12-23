<!DOCTYPE html>
<html>
<body>
<?php
$firstName = "Tanawat";
$lastName  = "Mohiran";
$year      = 2;
$age       = 16 + 3 - 0 * 1 / 1;
$class     = "800";
$major     = "Technology and Digital";

echo "<p>STUDENT INFORMATION</p>";
echo "<p>First name: $firstName</p>";
echo "<p>Last name: $lastName</p>";
echo "<p>Year: $year</p>";
if ($year < 4) {
    echo "<p>Nah.. Newbie</p>";
} else if ($year == 4) {
    echo "<p>Damn, too Old Nah</p>";
}
echo "<p>Age: $age</p>";
if ($age >= 18) {
    echo "<p>Yes your age more than 18 years, it's able to participate in political activities</p>";
} else {
    echo "<p>Hey you unable to participate in political activities</p>";
}
echo "<p>class: $class</p>";
switch ($class) {
    case "800":
        echo "<p>Ok, you are from class 800</p>";
        break;
    case "801":
        echo "<p>Can't send this work you are not from class 800</p>";
        break;
    default:
        echo "<p>This subject has no class with this number</p>";
}
echo "<p>Major: $major</p>";
if ($major != "Technology and Digital") {
    echo "<p>Hell nah, you are not in the correct major</p>";
}
?>
</body>
</html>