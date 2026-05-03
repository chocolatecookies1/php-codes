<?php
// Q33: WAP to demonstrate variable scope.
$a=10;

function f(){
    global $a;
    echo $a;

}
f();

echo "<br>";

echo "Program written and executed by Soumil Rawat of BCA 6 Morning, ERP: 0231BCA032";
?>






