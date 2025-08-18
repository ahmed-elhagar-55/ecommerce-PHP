<?php
session_start();
function setMessage($type, $message)
{
    $_SESSION['message'] = [
        "type" => $type,
        "message" => $message
    ];
}

function showMessage()
{
    if (isset($_SESSION['message'])) {
        $type = $_SESSION['message']['type'];
        $message = $_SESSION['message']['message'];
        echo "<div class='alert alert-$type mx-auto' style='width:100%;'> $message </div>";
        unset($_SESSION['message']);
    }
}


// ..................................

$fileProductJson = __DIR__ . "/../database/product.json";
if (!file_exists($fileProductJson)) {
    file_put_contents($fileProductJson, json_encode([]));
}


function createProduct($name, $price, $category, $brand, $description, $count, $image)
{
    $productJson = $GLOBALS['fileProductJson'];
    $getProductJson = file_get_contents($productJson);
    $products = json_decode($getProductJson, true);
    $newId = empty($products) ? 1 : max(array_column($products, "id")) + 1;
    $newProduct = [
        "id" => $newId,
        "name" => $name,
        "price" => $price,
        "category" => $category,
        "brand" => $brand,
        "description" => $description,
        "count" => $count,
        "image" => $_SESSION['image_new_name']
    ];
    $products[] = $newProduct;
    file_put_contents($productJson, json_encode($products, JSON_PRETTY_PRINT));
    return true;
}
// ...........................................................

// get data from product.json
function getProduct()
{
    $productJson = $GLOBALS['fileProductJson'];
    return (file_exists($productJson)) ? json_decode(file_get_contents($productJson), true) : [];
}

// ...........................
function getProductById($id_pro)
{
    $products = getProduct();
    foreach ($products as $product) {
        if ($product['id'] == $id_pro) {
            return $product;
        }
    }
    return null;
}


function updateProduct($id_pro, $name, $price, $category, $brand, $description, $count, $image)
{
    $productJson = $GLOBALS['fileProductJson'];
    $products = getProduct();
    $found = false;
    foreach ($products as &$product) {
        if ($product['id'] == $id_pro) {
            $product['name'] = $name;
            $product['price'] = $price;
            $product['category'] = $category;
            $product['brand'] = $brand;
            $product['description'] = $description;
            $product['count'] = $count;
            $product['image'] = $image;
            $found = true;
            break;
        }
    }
    if (!$found) {
        return $found;
    }
    file_put_contents($productJson, json_encode($products, JSON_PRETTY_PRINT));
    return true;
}


function updateProductNoImage($id_pro, $name, $price, $category, $brand, $description, $count)
{
    $productJson = $GLOBALS['fileProductJson'];
    $products = getProduct();
    $found = false;
    foreach ($products as &$product) {
        if ($product['id'] == $id_pro) {
            $product['name'] = $name;
            $product['price'] = $price;
            $product['category'] = $category;
            $product['brand'] = $brand;
            $product['description'] = $description;
            $product['count'] = $count;
            $found = true;
            break;
        }
    }
    if (!$found) {
        return $found;
    }
    file_put_contents($productJson, json_encode($products, JSON_PRETTY_PRINT));
    return true;
}

// ..............................
function deleteProduct($id)
{
    $productJson = $GLOBALS['fileProductJson'];
    $products = getProduct();
    $found = false;
    foreach ($products as $index => $product) {
        if ($product['id'] == $id) {
            unset($products[$index]);
            $found = true;
            break;
        }
    }
    if (!$found) {
        return $found;
    }
    $products = array_values($products);
    file_put_contents($productJson, json_encode($products, JSON_PRETTY_PRINT));
    return true;
}

// ___________________________________________________________________________________________________________
// crad user

function loginUser($email, $password)
{
    $users = getUser();

    foreach ($users as $user) {

        if ($user['email'] == $email && password_verify($password, $user['password']) ){
            if($user['premission']=='owner' || $user['premission']=='admin'){
            $_SESSION["user"] = [
                "name" => $user['username'],
                "email" => $user['email'],
                "premission"=>$user['premission']
            ];
            return true;
        }
        }
    }
    return false;
}
// **************************

$userFileJson = __DIR__ . "/../database/user.json";
if (!file_exists($userFileJson)) {
    file_put_contents($userFileJson, json_encode([]));
}

function createUser($username, $email,$password, $premission)
{
    $userJson = $GLOBALS['userFileJson'];
    $userJsonData = file_get_contents($userJson);
    $users = json_decode($userJsonData, true);
    
    $newId = empty($users) ? 1 : max(array_column($users, "id")) + 1;
    $premission=$premission ?? "user";
    $hash_password = password_hash($password, PASSWORD_DEFAULT);

    $newUser = [
        "id" => $newId,
        "username" => $username,
        "email" => $email,
        "password" => $hash_password,
        "premission" => $premission,
    ];
    $users[] = $newUser;

    $_SESSION["user"] = [
        "id"=>$newId,
        "name" => $username,
        "email" =>$email,
        "premission"=>$premission
    ];


    file_put_contents($userJson, json_encode($users, JSON_PRETTY_PRINT));
    return true;
}

function getUser()
{
    $userJson = $GLOBALS['userFileJson'];
    return (file_exists($userJson)) ? json_decode(file_get_contents($userJson), true) : [];
}

// ..............................
function getUserById($id_user)
{
    $users = getUser();
    foreach ($users as $user) {
        if ($user['id'] == $id_user) {
            return $user;
        }
    }
    return null;
}
// /.......................
function updateUser($id_user, $username, $email, $password, $premission)
{
    $userJson = $GLOBALS['userFileJson'];
    $users = getUser();
    $found = false;
    $hash_password = password_hash($password, PASSWORD_DEFAULT);

    foreach ($users as &$user) {
        if ($user['id'] == $id_user) {
            $user['username'] = $username;
            $user['email'] = $email;
            $user['password'] = $hash_password;
            $user['premission'] = $premission;
            $found = true;
            break;
        }
    }
    if (!$found) {
        return $found;
    }
    file_put_contents($userJson, json_encode($users, JSON_PRETTY_PRINT));
    return true;
}


function updateUserNoPassword($id_user, $username, $email, $premission)
{
    $userJson = $GLOBALS['userFileJson'];
    $users = getUser();
    $found = false;

    foreach ($users as &$user) {
        if ($user['id'] == $id_user) {
            $user['username'] = $username;
            $user['email'] = $email;
            $user['premission'] = $premission;
            $found = true;
            break;
        }
    }
    if (!$found) {
        return $found;
    }
    file_put_contents($userJson, json_encode($users, JSON_PRETTY_PRINT));
    return true;
}



// .....................................
function deleteUser($id)
{
    $userJson = $GLOBALS['userFileJson'];
    $users = getUser();
    $found = false;
    foreach ($users as $index => $user) {
        if ($user['id'] == $id) {
            unset($users[$index]);
            $found = true;
            break;
        }
    }
    if (!$found) {
        return $found;
    }
    $users = array_values($users);
    file_put_contents($userJson, json_encode($users, JSON_PRETTY_PRINT));
    return true;
}
// ______________________________________
$orderFileJson = __DIR__ . "/../database/order.json";
if (!file_exists($orderFileJson)) {
    file_put_contents($orderFileJson, json_encode([]));
}

function createOrder($order_list ,$id_user, $name_user, $email_user, $address, $phone, $notes)
{
    $orderJson = $GLOBALS['orderFileJson'];
    $orderJsonData = file_get_contents($orderJson);
    $orders = json_decode($orderJsonData, true);

    $newOrder = [
        "id_user" => $id_user,
        "name_user" => $name_user,
        "email_user" => $email_user,
        "address" => $address,
        "phone" => $phone,
        "notes" => $notes,
        "items"=>$order_list,
    ];
    $orders['order'] = $newOrder;
    file_put_contents($orderJson, json_encode($orders, JSON_PRETTY_PRINT));
    session_unset();
    return true;
}


$contactFileJson = __DIR__ . "/../database/contact.json";
if (!file_exists($contactFileJson)) {
    file_put_contents($contactFileJson, json_encode([]));
}

function createContact($username,$email,$message){

$contactJson = $GLOBALS['contactFileJson'];
    $contactJsonData = file_get_contents($contactJson);
    $contacts = json_decode($contactJsonData, true);
    
    $newContact = [
        "username"=>$username,
        "email" => $email,
        "message" => $message,
    ];
    $contacts[] = $newContact;
    file_put_contents($contactJson, json_encode($contacts, JSON_PRETTY_PRINT));
    return true;

}