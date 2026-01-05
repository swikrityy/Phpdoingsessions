<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>array</title>
</head>
<body>
    
    <?php
    //  <!-- normal array -->
    $array=[1,2,3,4,5];
    print_r(value: $array);
    print("<br>");
    // Assosiative array
    $assoc=["name"=>"swikrity", "age"=>23];
    print_r(value: $assoc);
    print("<br>");
    echo($assoc["name"]);
    print("<br>");
    echo($assoc["age"]);
    // Changing the value
    $array[0]=2;
    $array[1]=4;
    $array[2]=22;
    print("<br>");
    print_r(value: $array);
    print("<br>");
    // in one line 
    $array = array_replace($array, [0 => 21, 1 => 44, 2 => 2]);
     print_r(value: $array);
     print("<br>");

    $assoc["name"]="ank";
    print_r(value: $assoc);
    print("<br>");

    // looping
    foreach($assoc as $value){
        echo $value;
    }

    //tableeee
    ?>
    <?php 
    $name=["swikrity","ankita","jinisha","ansh"];
    $age=[16,12,45,32];
    $subject=["science","it"];
    $acess="ADMIN";
    ?>

    <table border="1">
        <thead>
            <tr>
                <th><?php echo" NAME";?></th>
                <th><?php echo" AGE";?></th>
                <th><?php echo" SUBJECT";?></th>
            </tr>
        </thead>
      
            <?php 
            // yo print garda duita row xa kinaki assoc ma duita value xa 
            foreach($assoc as $value){
            ?>
            <tr>
                <td > mark</td>
            <td>otto</td>
            <td>hi</td>


            </tr>
            
            <?php }?>
             </table>

    <!-- multiple array  -->
     <?php 
     echo("<h1>hello</h1>");

     $multi=[["name"=>"swikrity", "age"=>23],
     ["name"=>"swikrity", "age"=>23],
     ["name"=>"swikrity", "age"=>23]];
     print_r($multi);
      print("<br>");
      ?>    
      <table border="1">
        <?php 
         $multi=[["name"=>"swikrity", "age"=>23,"address"=>"bharatpur", "button"=>"<button>Edit</button> <button>Delete</button>"],
     ["name"=>"ankita", "age"=>28, "address"=>"padampur", "button"=>"<button>Edit</button> <button>Delete</button>"],
     ["name"=>"jini", "age"=>2,"address"=>"sauraha","button"=>"<button>Edit</button> <button>Delete</button>"]];
     print_r($multi);
      print("<br>");
      print("<br>");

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
  <tbody>
    <?php foreach($multi as $key =>$value){ ?>
        <tr>
      <th scope="row"><?php echo $key + 1 ?> </th>
      <td> <?php echo $value["name"] ?> </td>
      <td><?php echo $value["age"] ?></td>
      <td><?php echo $value["address"] ?></td>
      <td><?php echo $value["button"] ?></td>
      <!-- or this one is most used one -->
       <!-- <td><button>edit</button> <button>delete</button></td> -->

      
    </tr>
    <?php }?>


        </tbody>
   

</table>


<?php 
print("<br>");
print("<br>");
for($i=0;$i<5;$i++){
echo $i;
}
 ?>


    
</body>
</html>