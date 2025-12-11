<?php
require 'vendor/autoload.php';
require 'Connection.php';

use Firebase\JWT\JWT;

try {
    $google_client = new Google\Client();
    $google_client->setClientId("your id");
    $google_client->setClientSecret("secret");
    $google_client->setRedirectUri("http://localhost/AirResrvation/Login.php");
    $google_client->addScope("email");
    $google_client->addScope("profile");
    if (isset($_POST['Sign_In'])) {
        $error = false;
        $Email = $_POST['Email'];
        $Password = $_POST['Password'];
        if (empty($Email)) {
            echo json_encode(['Status' => 'Email Field Required']);
            $error = true;
        }
        if (empty($Password)) {
            echo json_encode(['Status' => 'Password Field Required']);
            $error = true;
        }
        if (!filter_var($Email, FILTER_VALIDATE_EMAIL)) {
            echo json_encode(['Status' => 'Email Form Not Valid']);
            $error = true;
        }
        if (!$error) {
            $user = $conn->executeQuery("SELECT * from Users WHERE Email = ?", [$Email])->fetchAssociative();
            if (!$user) {
                echo "user dosent exist";
                exit();
            }
            if ($user && $Password && $user['Password']) {
                $key = "u8J3k5mX2q9pL7tY4wV6z8N1oR3aQ5cX";
                $payload = [
                    "iss" => "http://localhost",
                    "aud" => "http://localhost",
                    "data" => array(
                        "id" => $user['ID'],
                        "username" => $user['Username']
                    )
                ];
                $jwt = JWT::encode($payload, $key, 'HS256');
                if (session_status() === PHP_SESSION_NONE) {
                    session_start();
                }
                setcookie('jwt', $jwt, time() + (86400 * 30), "/");
                header("Location: Home.php");
                exit();
            } else {
                http_response_code(401);
                echo json_encode(['Status' => 'Password is not correct']);
                exit();
            }
        }
    }
    if (isset($_GET['code'])) {
        $token = $google_client->fetchAccessTokenWithAuthCode($_GET['code']);
        $google_client->setAccessToken($token["access_token"]);
        $oauth = new Google\Service\Oauth2($google_client);
        $user_info = $oauth->userinfo->get();
        $email = $user_info->email;
        $user = $conn->executeQuery("SELECT ID, Username from Users WHERE Email = :email", ['email' => $email])->fetchAssociative(); // phone number required in another se
        if (!$user) {
            echo "user dosent exist";
        }
        $Authorized = json_encode([
            'ID' => $user['ID'],
            'Username' => $user['Username']
        ]);
        setcookie('O-Auth-Token', $Authorized, time() + (86400 * 30), "/");
        header("Location: Home.php");
        exit();
    }
} catch (Exception $e) {
    error_log($e->getMessage());
    echo $e->getMessage();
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
    <form action="<?php $_SERVER['PHP_SELF'] ?>" method="POST">
        <div>
            Email<input type="text" name="Email" id=""><br><br>
            Password<input type="text" name="Password" id=""><br><br>
        </div>
        <button type="submit" name="Sign_In">SignIn</button>
        <button name="sign_In_with_google"><a href="<?= isset($google_client) ? $google_client->createAuthUrl() : '' ?>">Sign_In_with_google</a></button><br><br>
    </form>
</body>

</html>