<!DOCTYPE html>
<html>
<body>

<?php
$cars = array("Volvo", "BMW", "Toyota"); 
echo "Eu gosto de " . $cars[0] . ", " . $cars[1] . " and " . $cars[2] . ".";
?>

<hr>

<?php
echo 'Total de carros é: ' . count($cars);
?>

<hr>
<h1>Navegando com Laço de Repetição "FOR"</h1>

<?php
$cars = array("Volvo", "BMW", "Toyota");
$arrlength = count($cars);

for($x = 0; $x < $arrlength; $x++) {
  echo $cars[$x];
  echo "<br>";
}
?>

<hr>
<h1>Navegando com Laço de Repetição "FOREACH"</h1>

<?php
foreach ($cars as $value) {
  echo "$value <br>";
}
?>

</body>
</html>