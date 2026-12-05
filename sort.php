<html>
<body>
<h2>PHP Sort Functions</h2>

<?php
$arr = array(30, 10, 50, 20, 40);

echo "Original Array: ";
print_r($arr);

echo "<br><br>";

sort($arr);
echo "Ascending Order: ";
print_r($arr);

echo "<br><br>";

rsort($arr);
echo "Descending Order: ";
print_r($arr);

echo "<br><br>";

$assoc = array("A"=>30, "B"=>10, "C"=>20);

asort($assoc);
echo "Asort: ";
print_r($assoc);

echo "<br><br>";

ksort($assoc);
echo "Ksort: ";
print_r($assoc);

echo "<br><br>";

arsort($assoc);
echo "Arsort: ";
print_r($assoc);

echo "<br><br>";

krsort($assoc);
echo "Krsort: ";
print_r($assoc);
?>

</body>
</html>
