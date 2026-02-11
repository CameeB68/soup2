<!DOCTYPE html>
<html>
<head>
    <title>Soups of the Week</title>
</head>
<body>

<?php

// Create the soups array using day names as memory locations
$soups = array();

// Days added earlier in the module
$soups['Monday'] = 'Clam Chowder';
$soups['Tuesday'] = 'Beef Stew';
$soups['Wednesday'] = 'Chicken Noodle';
$soups['Thursday'] = 'Tomato';
$soups['Friday'] = 'Vegetable';
$soups['Saturday'] = 'Minestrone';

// Add Sunday (not originally in the book)
$soups['Sunday'] = 'French Onion';

// Display the array
foreach ($soups as $day => $soup) {
    print "Soup for $day is $soup.<br>";
}

?>

</body>
</html>
