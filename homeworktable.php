<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Revisiting array</title>
</head>
<body>
    <?php
    // <!-- normal array -->
    $arr=[1,2,3,4,5];
    print_r($arr);
    print_r("<br>");
    print_r("<br>");

    //ASSOCIATIVE ARRAY
    $assoc=["name"=>"swikrity","age"=>32, "address"=>"bharatpur"];
    print_r($assoc);
    print_r("<br>");
    print_r("<br>");

    //multidimension array
    $multi=[["name"=>"swikrity","age"=>32, "address"=>"bharatpur"],["name"=>"swikrity","age"=>32, "address"=>"bharatpur"],
    ["name"=>"swikrity","age"=>32, "address"=>"bharatpur"]];
    print_r($multi);
    print_r("<br>");
    print_r("<br>");
    
    //changing the value of array
    // for line to line 
    $arr[0]=7;
    $arr[4]=9;
    print_r($arr);
     print_r("<br>");
      print_r("<br>");

    //for changing from single line
    $arr = array_replace($arr, [0 => 21, 1 => 44, 2 => 2]);
    print_r( $arr);
    print("<br>");
    print("<br>");

    // looping
    foreach($assoc as $value){
        echo $value;
    }

    // flling table from multiple array 
?>

<table border="1">
    <?php 
    $multi=[["name"=>"swikrity","age"=>32, "address"=>"bharatpur"],["name"=>"swikrity","age"=>32, "address"=>"bharatpur"],
    ["name"=>"swikrity","age"=>32, "address"=>"bharatpur"]];
    print_r($multi);
     ?>
     <thead>
    <tr>
      <th scope="col">#</th>
      <th scope="col">Name</th>
      <th scope="col">Age</th>
      <th scope="col">Address</th>

      <th scope="col">Buttons</th>
     
    </tr>
  </thead>
  <?php foreach($multi as $key =>$value){ ?>
        <tr>
      <th scope="row"><?php echo $key + 1 ?> </th>
      <td> <?php echo $value["name"] ?> </td>
      <td><?php echo $value["age"] ?></td>
      <td><?php echo $value["address"] ?></td>
      <td><button>edit</button> <button>delete</button></td>

       </tr>
    <?php }?>



</table>
    
</body>
</html>