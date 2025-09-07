<?php
session_start();
include_once"db_config.php";
if(isset($_POST["btn_login"])){
    $name = $_POST['name'];
   
    $password = $_POST['password'];
    $message=[];

    $stmt = $db->query("select users.name, users.password, roles.name as role from users, roles where users.name='$name' or users.email='$name' and users.password='$password' and users.role_id=roles.id");
    $data = $stmt->fetch_assoc();

    if($data !== null){
        $message = ["login"=>"Welcome {$data ['name']}"];
        $_SESSION["name"]=$data['name'];
        $_SESSION["role"]=$data['role'];
        header("location:manage.php");
    }else{
        $message=["login"=>"incorrect username or password"];
    }
    echo $message["login"];
}

?>

<!DOCTYPE html
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>




    <form action="" method="post">
        <label for="un">Username</label><br>
        <input type="text" name="name" id="name"><br><br>
        <label for="password">Password</label><br>
        <input type="password" name="password" id="password"><br><br>
        <button type="submit" name="btn_login">login</button>
    </form>
</body>
</html>