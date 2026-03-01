<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Revision</title>
</head>
<body>
    <?php 
    $name="swikrity";
    $age=200;
    $boolean=true;
    $floating=12.43;
    $array=["arr",1,1.43];
    echo("$name");
    echo "<br>";

    echo("$age");

    echo "<br>";

    echo("$boolean");
    echo "<br>";

    echo("$floating");
   echo "<br>";

    print_r($array);
    echo "<br>";

    echo("$name ". "$age");
    echo "<br>";



    if($age<100){
        echo"OH you are human";

    } elseif($age==100){
        echo"OH BUD STILL ALIVE?";
    } else{
         echo"Alien detected!";
    }
    echo "<br>";
    ?>

    <?php
    $name="ayush";
   

     if($name =="ashim"){
        echo"he is a teacher";
     } elseif($name =="ayush"){
        echo"he is a hdhd teacher";

     }else{
        echo"he is a student";
     }
     echo "<br>";


      ?>

      <?php 
      $array=["arr",1,1.43];
      print_r($array);
    echo "<br>";

      foreach($array as $value){
        echo $value;
      }
       ?>
       <?php 
        $name=["swikrity","ankita","jinisha"];
         $age=[16,12,45];
         $subject=["science","it","social"];
        ?>
       <table border ="1">
        <tr>
            <th>name</th>
            <th>age</th>
            <th>subject</th>
        </tr>
        <tr>
            <td><?php echo"$name[0]" ?></td>
            <td><?php echo"$age[0]" ?></td>
            <td><?php echo"$subject[0]" ?></td>
        </tr>
        <tr>
            <td><?php echo"$name[1]" ?></td>
            <td><?php echo"$age[1]" ?></td>
           <td><?php echo"$subject[1]" ?></td>
        </tr>
         <tr>
            <td><?php echo"$name[2]" ?></td>
            <td><?php echo"$age[2]" ?></td>
            <td><?php echo"$subject[2]" ?></td>
        </tr>
       </table>
       

</body>
</html>