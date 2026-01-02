<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<style>
    .card {
            max-width: 300px;
            border: 1px solid #ddd;
            border-radius: 8px;
            overflow: hidden;
        }

        .image-wrapper {
            padding: 15px;
        }

        .image-wrapper img {
            width: 100%;
            border-radius: 6px;
            margin-bottom: 10px;
        }

        .image-wrapper p {
            font-size: 14px;
            margin-bottom: 10px;
        }

        button {
            padding: 8px 14px;
            border: none;
            background: #b5cde7ff;
            color: #fff;
            border-radius: 4px;
            cursor: pointer;
        }

        button:hover {
            background: #0056b3;
        }
</style>
<body>
    <h1>hi</h1>
    <table border="1">
        <thead>
            <tr>
                <th>student</th>
                <th>Roll No</th>
                <th>subject</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>swikrity</td>
                <td>28</td>
                <td rowspan="3">science</td>
            </tr>
            <tr>
                <td>swikrity</td>
                <td>28</td>
                
            <tr>
                <td>swikrity</td>
                <td>28</td>
                
            </tr>
            <tr>
                <td>swikrity</td>
                <td>28</td>
                <td>english</td>
            </tr>
            
        </tbody>
    </table>

    <div class="card">
        <div class="image-wrapper">
            <img src="./photo5.jpg" alt="">
            <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Molestias doloremque quidem facere molestiae voluptas nihil sint quo in pariatur voluptatibus minus dignissimos libero suscipit optio, velit eius, quos nulla illum quisquam sed.</p>
            <button>contact me</button>
        </div>
    </div>
    <?php
        // doing echos
        echo"hello swikrity! <br>"; 
        echo"hello";
        echo"<h1> Hello Swikrity </h1>";

        // initalizing a variable 
        $name="swik";
        echo $name;
        echo"<br>";

        $age=10;
        echo $age;
        echo"<br>";

        $floating=1.30;
        echo $floating;
        echo"<br>";

        $salary=100000;
        echo $salary;
        echo "<br>";

        $boolean=true;
        echo $boolean;
        echo "<br>";

        $array=[0,1,2,3,4];
        echo $array[2];
        echo "<br>";

         $array=["hi",22.10,true,3];
         print_r($array);
         echo "<br>";
         echo $age.$salary;
         echo "<br>";
         echo"this is my name $name &nbsp &nbsp &nbsp "."this is my age  $age";
         echo "<br>";

         $a=9;
         $b=2;
         $sum=$a +$b;
         echo $sum;
         echo "<br>";

         $c=3;
         $d=2;
         $sub=$c-$d;
         echo $sub;
        echo "<br>";

         $e=2;
         $f=4;
         $mul=$e*$f;
         echo"$mul";
          echo "<br>";

         if($a==1){
            echo"this is 1 <br>";
         }
         else{
            echo"the number is $a";
            echo "<br>";
         }
        // if -elseif-else 
         if($age>=10){
            echo"you are still a child";
            echo "<br>";
         }
         elseif($age>=30){
            echo"oh you are still young";
            echo "<br>";
         }
         else{
            echo"you are old man!";
            echo "<br>";
         }

        //  if name is captain give access 
        if($name=="swikrity"){
            echo"you have a access";
            echo "<br>";
         }
         else{
            echo"OH YOU ARE SPY. You dont have any access";
            echo "<br>";
         }

    ?>
</body>
</html>