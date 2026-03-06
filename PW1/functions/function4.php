<?php
function addNumbers(int $a, int $b) {
  return $a + $b;
}
echo addNumbers(5, 5);
// como strict NÃO está habilitado, "5 dias" é alterado para int(5) e retornará 10
?>