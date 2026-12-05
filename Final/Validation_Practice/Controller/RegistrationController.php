<?php

function validateUserName($UserName){
    if($UserName == ""){
        return "Username required";
    }

    else if(!preg_match("/^[a-zA-Z0-9_-]{3,20}$/",$UserName)){
       return "invalid name";
    }

    return "";
}

function validatePhoneNo($PhoneNo){
    if($PhoneNo == ""){
        return "Phone no required";
    }

    else if(!preg_match("/^(?:\+?88)?01[3-9]\d{8}$/",$PhoneNo)){
       return "invalid number";
    }

    return "";
}

function validateEmail($Email){
    if($Email == ""){
        return "Email required";
    }

    else if(!filter_var($Email, FILTER_VALIDATE_EMAIL)){
       return "invalid email";
    }

    return "";
}

$UserName = $PhoneNo = $Email = "";
$UserNameError = $PhoneNoError = $EmailError = "";

if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
    {
        $UserName = trim($_POST["UserName"] ?? "");
        $PhoneNo = trim($_POST["PhoneNo"] ?? "");
        $Email = trim($_POST["Email"] ?? "");

        $UserNameError = validateUserName($UserName);
        $PhoneNoError = validatePhoneNo($PhoneNo);
        $EmailError = validateEmail($Email);
        if($UserNameError == "" && $PhoneNoError == "" && $EmailError == "" && $UserNameError == "")
            {
                header("Location: Login.php");
                exit();
            }
    }

?>