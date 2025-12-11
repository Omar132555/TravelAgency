<?php

require 'vendor/autoload.php';
require 'Connection.php';

try{
    $google_client = new Google\Client();
    $google_client ->setClientId("");
    $google_client->setClientSecret("");
    $google_client->setRedirectUri("http://localhost/AirResrvation/SignUp.php");
    $google_client -> addScope("email");
    $google_client -> addScope("profile");
    if(isset($_POST['Sign_Up']))
    {
        $error = false;
        $Email = $_POST['Email'];
        $Username = $_POST['Username'];
        $Phone_number = $_POST['Phone_number'];
        $Password = $_POST['Password'];
        $Password_conf = $_POST['Password_conf'];
        $Hash_passwrod = password_hash($Password,PASSWORD_DEFAULT);
        if(empty($Email))
        {
            echo json_encode(['Status' => 'Email Field Required']);
            $error = true;
        }
        if(empty($Username))
        {
            echo json_encode(['Status' => 'Username Field Required']);
            $error = true;
        }
        if(empty($Password))
        {
            echo json_encode(['Status' => 'Password Field Required']);
            $error = true;
        }
        if(empty($Phone_number))
        {
            echo json_encode(['Status' => 'Phone Number Field Required']);
            $error = true;
        }
        if(!filter_var($Email,FILTER_VALIDATE_EMAIL))
        {
            echo json_encode(['Status' => 'Email Form Not Valid']);
            $error = true;
        }
        if(!$error)
        {
            $count = $conn -> executeQuery("SELECT * FROM Users WHERE Email = ?",[$Email]) -> rowcount();
            if($count > 0)
            {
                echo json_encode(['Registration' => 'This Email Already Registerd']);
                exit();
            }
            $rows = $conn -> executeStatement("INSERT INTO Users (Email, Username, Password, Phone_number) Values(:email, :username, :password, :phone_number)",
            [
                'email' => $Email,
                'username' => $Username,
                'password' => $Hash_passwrod,
                'phone_number' => $Phone_number,
            ]);
            if($rows > 0)
            {
                echo json_encode(['Registration' => 'Success']);
                echo "success";
                exit();
            }
            else{
                echo "Fail";
                echo json_encode(['Registration' => 'Failed']);
                exit();
            }
        }
    }
    if(isset($_GET['code']) )
    {
        $token = $google_client ->fetchAccessTokenWithAuthCode($_GET['code']);
        $google_client -> setAccessToken($token["access_token"]);
        $oauth =new Google\Service\Oauth2($google_client);
        $user_info = $oauth -> userinfo ->get();
        $count = $conn -> executeQuery("SELECT * FROM Users WHERE Email = ?",[$user_info->email]) -> rowcount();
        if($count > 0)
        {
            echo json_encode(['Registration' => 'This Email Already Registerd']);
            exit();
        }
        $conn -> executeStatement("INSERT INTO Users (Email) VALUES(:email)",['email' => $user_info->email]); // phone number required in another set
        header("Location: Login.php");
        exit();
    }
}
catch(Exception $e)
{
   //error_log($e->getMessage());
   echo $e -> getMessage(); 
   exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="<?php $_SERVER['PHP_SELF']?>" method="POST">
        <div>
            Email<input type="text" name="Email" id=""><br><br>
            Username<input type="text" name="Username" id=""><br><br>
            Password<input type="text" name="Password" id=""><br><br>
            Password Confirm<input type="text" name="Password_conf" id=""><br><br>
            Phone Number<input type="text" name="Phone_number" id=""><br><br>
        </div>
        <button type="submit" name="Sign_Up">SignUp</button>
        <button name="sign_up_with_google"><a href="<?= isset($google_client)? $google_client->createAuthUrl():'' ?>">Sign_Up_with_google</a></button><br><br>
    </form>
</body>
</html>