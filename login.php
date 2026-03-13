<?php

    include 'dbl.php';
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Hotel</title>
    <link rel="stylesheet" href="login.css">
</head>
<body>

    <div class="titre">
        <h3>CONTACT HOTEL</h3>
    </div>

    <img src="https://i.pinimg.com/736x/d8/65/98/d86598ddc9f4cb18ddd5a8b75f83c5b3.jpg" alt="Hotel">

    <form action="login.php" method="POST">
        <h4>LOGIN</h4>

        <?php if(isset($_GET["error"])) { ?>
            <p class="error"><?php echo $_GET["error"]; ?></p>
        <?php }else{
              echo "Bienvenu Info Correct ";
        } ?>

        <input type="text" placeholder="User Name" name="name">
        <input type="email" placeholder="User Email" name="email">
        <input type="password" placeholder="User Password" name="passeword"><br>
        <button type="submit" name="logins">Login</button>
    </form>

       

    
   <?php


if(isset($_POST["logins"])){

    $name = trim($_POST["name"]);
    $email = filter_var($_POST["email"], FILTER_VALIDATE_EMAIL);
    $password = trim($_POST["passeword"]);

    $sql="INSERT INTO parsonlogin (name ,email,password)   VALUES ('$name', '$email','$password')";
    mysqli_query($conn,$sql);

    $resultat = mysqli_query($conn, "SELECT * FROM parsonlogin");

    if(empty($name)){
        header("Location: rooms.php?error=Entrez le nom s'il vous plaît");
        exit();
        $name ="";
    }
    elseif(empty($email)){
        header("Location: rooms.php?error=Entrez un email valide");
        exit();
         $email ="";
    }
    elseif(empty($password)){
        header("Location: rooms.php?error=Entrez le mot de passeword");
        exit();
         $password ="";
    }
    
}
?>

    
</body>
</html>
