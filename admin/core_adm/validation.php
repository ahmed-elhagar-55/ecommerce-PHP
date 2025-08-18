<?php
// session_start();
function validateRequired($fieldValue, $fieldName)
{
    return empty($fieldValue) ? " your $fieldName must be required" : null;
}

function validateEmail($email)
{
    return filter_var($email, FILTER_VALIDATE_EMAIL) ? null : "invalid Email";
}


// ...........................................

function validateImage($image)
{

    $image_name = $image['name'];
    $image_tmp =  $image['tmp_name'];
    $image_size =  $image['size'];


    $image_exp = explode(".", $image_name);

    $image_ext = end($image_exp);

    $allow_ext = ['jpg', 'jepg', 'png', 'webp'];

    if (!in_array($image_ext, $allow_ext)) {
        return "error type image";
        exit;
    }

    if ($image_size > 30000000) {
        return " this is big image ,you must be sive lest than 3 MB ";
        exit;
    }

    $image_new_name = time() . rand(1, 100000) . $image_name;

    move_uploaded_file($image_tmp, "../../images/$image_new_name");

    $_SESSION['image_new_name'] = $image_new_name;
}

function validatePrice($price)
{
    return (is_numeric($price) && $price >= 0) ? null : "price must be number";
}

function validateCount($count)
{
    return (is_numeric($count) && $count >= 0) ? null : "count must be number";
}
function productValidation($name, $price, $category, $brand, $description, $count, $image)
{
    $fields = [
        "name" => $name,
        "price" => $price,
        "category" => $category,
        "brand" => $brand,
        "description" => $description,
        "count" => $count,
        "image" => $image,
    ];
    foreach ($fields as $fieldName => $fieldValue) {
        if ($error = validateRequired($fieldValue, $fieldName)) {
            return $error;
        };
    }

    if ($error = validateImage($image)) {
        return $error;
    }

    if ($error = validatePrice($price)) {
        return $error;
    }

    if ($error = validateCount($count)) {
        return $error;
    }

    // return true;
}

// ......................................................................
// validation user

function validatePassword($password)
{
    if (strlen($password) < 8) {
        return "your password must be more than8 letters";
    }

    if (!preg_match("/[A-Z]/", $password)) {
        return "your password must be upper case letters";
    }

    if (!preg_match("/[a-z]/", $password)) {
        return "your password must be lower case letters";
    }

    if (!preg_match("/[0-9]/", $password)) {
        return "your password must be write number";
    }

    return null;
}

function validatePasswordMatch($password, $confirmPassword)
{
    return $password === $confirmPassword ? null : "password and confirm password dont match ";
}

function validatePremission($premission)
{
    return $premission == "admin" || $premission == "user" || $premission == "owner"  ? null : "please change premission";
}
// ............................................

function validateAuthorization($username, $email, $password, $confirm_password,$premission)
{
    $fields = [
        "username" => $username,
        "email" => $email,
        "password" => $password,
        "confirm_password" => $confirm_password,
        "premission"=>$premission,

    ];
    foreach ($fields as $fieldName => $fieldValue) {

        if ($error = validateRequired($fieldValue, $fieldName)) {
            return $error;
        };
    }

    if ($error = validateEmail($email)) {
        return $error;
    }

    if ($error = validatePassword($password)) {
        return $error;
    }

    if ($error = validatePasswordMatch($password, $confirm_password)) {
        return $error;
    }
    
    if ($error = validatePremission($premission)) {
        return $error;
    }
}

// ....................
function loginValidation($email, $password)
{
    $fields = [
        "email" => $email,
        "password" => $password,
    ];
    foreach ($fields as $fieldName => $fieldValue) {
        if ($error = validateRequired($fieldValue, $fieldName)) {
            return $error;
        };
    }
    if ($error = validateEmail($email)) {
        return $error;
    }

    if ($error = validatePassword($password)) {
        return $error;
    }
}

// ...................................

function orderValidation($address, $phone)
{
    $fields = [
        "address" => $address,
        "phone" => $phone,
    ];
    foreach ($fields as $fieldName => $fieldValue) {
        if ($error = validateRequired($fieldValue, $fieldName)) {
            return $error;
        };
    }

    function validatePhone($phone)
    {
        return (is_numeric($phone) && strlen($phone) == 11) ? null : "phone must be number and 11";
    }
}

function validateContact($username, $email, $message)
{
    $fields = [
        "username" => $username,
        "email" => $email,
        "message" => $message,
    ];
    foreach ($fields as $fieldName => $fieldValue) {
        if ($error = validateRequired($fieldValue, $fieldName)) {
            return $error;
        };
    }

    if ($error = validateEmail($email)) {
        return $error;
    }
}