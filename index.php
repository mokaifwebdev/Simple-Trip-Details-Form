<?php
$server = "localhost";
$username = "root";
$password = "";
$database = "trip"; // actual database name

// Connect and select database
$con = mysqli_connect($server, $username, $password, $database);

// Check connection
if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}

// Collect form data
$name = $_POST["name"];
$email = $_POST["email"];
$phone = $_POST["phone"];

// SQL query
$sql = "INSERT INTO `tripd` (`name`, `email`, `number`, `date`) 
        VALUES ('$name', '$email', '$phone', current_timestamp());";

// Run query
if ($con->query($sql) === true) {
    echo "✅ Successfully inserted!";
} else {
    echo "❌ Error: " . $con->error;
}
?>


// echo" sucsessfuly conect to the db";


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

    <style>
        *{
            margin: 0;
               padding: 0;
        }


        body{
            background: #b1a8a8;
        }
     .fr{
        display: flex;
        flex-direction: column;
        height: 300px;
        width: 300px;
        background-color: aqua;
        backdrop-filter: blur(10px);
        border-radius: 5px;
        align-items: center;
        justify-content: center;
      margin-top: 40px;
     }

.mai{
     display: flex;
        flex-direction: column;
        backdrop-filter: blur(10px);
        border-radius: 5px;
        align-items: center;
        justify-content: center;
        backdrop-filter: blur(10px);
        user-select: none;
        }



.fr input{
    display: block;
    margin: 6px;
    width: 250px;
    height: 30px;
    border-radius: 5px;
    outline: none;
    border: none;
    border: 1px solid black;
    text-align: center;
    
    font-size: 12px;

}
.fr p{
    text-transform:uppercase ;
    color: brown;
    padding: 5px;
    font-size: larger;

}
.fr button{
    width: 100px;
    height: 30px;
    text-transform: uppercase;
    background: #0fcfaf;
    border: none;
    border-radius: 7px;

}


.fr button:hover{
    background: #ff0000;
}




    </style>

    <div class="mai">

        <div class="fr">
          <h1>welcome</h1>
          <p>plise submit you ditel </p>
    
          <form action="index.php" method="post">
    
            <input type="text" name="name" placeholder="plese provide your name ">
            <input type="email" name="email" placeholder="plese provide your email ">
            <input type="phone" name="phone" placeholder="plese provide your phone ">
            <button type="submit">Submit </button>
          </form>
    </div>






</div>


 <!-- INSERT INTO `tripd` (`sn`, `name`, `email`, `number`, `date`) VALUES ('55', 'test', 'test@test.com', '1111111111', current_timestamp());  -->

</body>
</html>