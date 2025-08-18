<?php

function validateRequired($fieldValue, $fieldName)
{
    return empty($fieldValue) ? " your $fieldName must be required" : null;
}

function validateEmail($email)
{
    return filter_var($email, FILTER_VALIDATE_EMAIL) ? null : "invalid Email";
}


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
    return $premission == "admin" || $premission == "user" ? null : "please change premission";
}

function validateRegister($username, $email, $password, $confirm_password)
{
    $fields = [
        "username" => $username,
        "email" => $email,
        "password" => $password,
        "confirm_password" => $confirm_password,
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

    // if ($error = validatePremission($premission)) {
    //     return $error;
    // }
}
// ......................................
// validation log