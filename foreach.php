<?php
$arr=[1,2,3,4,5];
print_r($arr);
foreach($arr as $key => $value){
    echo'This is index '.$key .'this is value <br>'.$value;
echo'<br>';
}
function display($name, $age){
    echo 'this display information <br>' . $name . '<br>this is age ' . $age ;

}
display('swik', 22);

class Test{
public $address=" ";
    // method class bhitra ko function
    function display($name, $age){
    echo 'this display information <br>' . $name . '<br>this is age ' . $age ;

}
}
$obj2 =new Test();

$obj2 ->display('swi', '12');
$obj2 -> address = 'bharatpur2';
echo $obj2->address;