<?php
$birthYear = 2007;   
$day = "Friday";     
 
$age = date("Y") - $birthYear;
echo "Age: $age years old<br>";
 
if ($age >= 19) {
    echo "You can buy alcohol and sign contracts yourself<br>";
} else {
    echo "You cannot buy alcohol yet<br>";
}
 
switch ($day) {
    case "Sunday":
        echo "Recommended nail color: Red, Pink";
        break;
    case "Monday":
        echo "Recommended nail color: Yellow, Cream, White";
        break;
    case "Tuesday":
        echo "Recommended nail color: Pink, Purple";
        break;
    case "Wednesday":
        echo "Recommended nail color: Green, Mint";
        break;
    case "Thursday":
        echo "Recommended nail color: Orange, Brown";
        break;
    case "Friday":
        echo "Recommended nail color: Blue, White";
        break;
    case "Saturday":
        echo "Recommended nail color: Purple, Black";
        break;
    default:
        echo "Please enter a valid day";
}
?>
