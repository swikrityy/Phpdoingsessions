<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <!-- action le chai kata pathauni vanera herxa 
      <form action="get.php" method="GET" >
        <label for="">Enter a msg</label>
        <input type="text" name="message">
        <label for="">Enter a number</label>
        <input type="text" name="number">
        <label for="">Enter a text</label>
        <input type="text" name="text">
        <button>Submit</button>

    </form>
    
    <form action="post.php" method="POST" >
        <label for="">Enter a msg</label>
        <input type="text" name="message">
        <label for="">Enter a number</label>
        <input type="text" name="number">
        <label for="">Enter a text</label>
        <input type="text" name="text">
        <button>Submit</button>

    </form> -->


    <h1>Simple Game System/number guessing</h1>
    <form action="" method="GET" >
        <label for="">Enter a number</label>
        <input type="number" name="number">
        <button>Submit</button>

    </form>
    <?php 
    $num=isset($_GET['number'])?$_GET['number']:'';
if($num==1){
    echo"This is correct🎀";

}else{
     echo"This is incorrect🎀";
}
    ?>
    <!-- //make a login system for the user if user user enter their password  -->
    <!-- display you are authenticated /login  -->
      <h1>Login System</h1>
    <form action="post.php" method="POST" >
        <label for="">Enter a password</label>
        <input type="text" name="text">
        <button>Submit</button>

    </form>

</body>
</html>
