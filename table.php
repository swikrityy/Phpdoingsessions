<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php 
    $name=["swikrity","ankita","jinisha","ansh"];
    $age=[16,12,45,32];
    $subject=["science","it"];
    $acess="ADMIN";
    ?>
    <?php 
    if($acess=="ADMIN"){
    ?>
        <table border="1">
        <thead>
            <tr>
                <th><?php echo" NAME";?></th>
                <th><?php echo" AGE";?></th>
                <th><?php echo" SUBJECT";?></th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><?php echo $name[0];?></td>
                <td><?php echo $age[0];?></td>
                <td rowspan=3><?php echo $subject[0];?></td>
            </tr>
            <tr>
                <td><?php echo $name[1];?></td>
                <td><?php echo $age[1]?></td>
                
            <tr>
                <td><?php echo $name[2];?></td>
                <td><?php echo $age[2]?></td>
                
            </tr>
            <tr>

            
                <td><?php echo $name[3];?></td>
                <td><?php echo $age[3]?></td>
                <td><?php echo $subject[1];?></td>
            </tr>
            
        </tbody>
    </table>
<?php
    }
    else{
        echo"ACESS DECLINED";
    }
    ?>
   
   
    
</body>
</html>