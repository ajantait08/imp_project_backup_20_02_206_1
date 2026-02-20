<?php
/**
 * Created by PhpStorm.
 * User: Martin
 * Date: 9.7.2015
 * Time: 13:54
 */

if(!array_key_exists("name", $_GET) || !array_key_exists("email", $_GET))
{
    echo json_encode(array("status"=>"not ok"));
    die();
}

$name = $_GET["name"];
$email = $_GET["email"];

$parsedName = explode(" ", $name,2);

$firstName = isset($parsedName[0])?$parsedName[0]:"";
$lastName = isset($parsedName[1])?$parsedName[1]:"";


$curlData = array(
    "contact"=>array(
        "first_name"=>$firstName,
        "last_name"=>$lastName,
        "email"=>$email),
    "subscribe"=>true
);

$jsonData = (json_encode($curlData));

$ch = curl_init("https://api.maropost.com/accounts/386/lists/20169/contacts.json?auth_token=8fd1f7cab629c0478e3bebc23a6c85d1b96a1dcf");

curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
curl_setopt($ch, CURLOPT_POSTFIELDS, $jsonData);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, array(
    "Content-Type:application/json",
    "Accept:application/json"
));

$response = curl_exec($ch);
$headers = curl_getinfo($ch);

$res = curl_getinfo($ch);

if($res["http_code"] == 201)
{
    echo json_encode(array("status"=>"ok"));
}
else
{
    echo json_encode(array("status"=>"not ok"));
}

curl_close($ch);