<?php
// session_start();

// function setMessage($type, $message)
// {
//     $_SESSION['message'] = [
//         "type" => $type,
//         "text" => $message
//     ];
// }

// function showMessage()
// {
//     if (isset($_SESSION['message'])) {
//         $type = $_SESSION['message']['type'];
//         $message = $_SESSION['message']['text'];
//         echo "<div class='alert alert-$type my-3' style='width:80%;margin:auto'> $message </div>";
//         unset($_SESSION['message']);
//     }
// }
// ........................................

// $userFileJson=__DIR__."/../admin/database/user.json";

// function registerUser($username,$email,$password,$premission)
// {
//     $userJson=$GLOBALS['userFileJson'];
//     $userJsonData=file_get_contents($userJson);
//     $users=json_decode($userJsonData,true);
    
//     $hash_password=password_hash($password,PASSWORD_DEFAULT);
//     $newUser=[
//         "username"=>$username,
//         "email"=>$email,
//         "password"=>$hash_password,
//         "premission"=>$premission,
        
//     ];
//     $users[]=$newUser;
//     file_put_contents($userJson,json_encode($users,JSON_PRETTY_PRINT));
//     return true;  
// }

// ................................


// function loginUser($email, $password)
// {
//     $users = getUser();

//     foreach ($users as $user) {

//         if ($user['email'] == $email && password_verify($password, $user['password'])) {

//             $_SESSION["user"] = [
//                 "name" => $user['username'],
//                 "email" => $user['email']
//             ];
//             return true;
//         }
//     }
//     return false;
// }











?>