<!DOCTYPE html>
<html lang="en">
<head>
    <title>title</title>
    <meta charset="utf-8">
    <link rel="stylesheet" href="BDFcss.css">
    <script src="myScript.js"></script>
    <script></script>
    <style></style>
</head>
<body> 
<?php
session_start();
require_once "DBcredentials.php";
require_once "BDFfunctions.php";
cleanPost();
if($_SESSION["isLoggedIn"] == false) {
    RejectOrAcceptUser("reject", "noLoginAttempt");
}
//verify that good data is sent in the form
if(count($_POST) != 1) {
    header("Location: BDFstore.php");
    die();
}
forEach($_POST as $value) {
    if(filter_var($value, FILTER_VALIDATE_INT) != true || $value > 1000) {
        header("Location: BDFstore.php");
        die();
    }
}

include_once "BDFheader.php";
$keys = array_keys($_POST);
foreach($keys as $id) {
    $itemId = $id;
    $itemQuantity = $_POST[$id];
}
$item = databaseRequest("SELECT * FROM items WHERE id = :id", 
[[":id", $itemId]], 
"fetch");
if(!$item) {
    header("Location: BDFstore.php");
    die();
}
$userId = databaseRequest("SELECT id FROM users WHERE username = :username",
[[":username", $_SESSION["username"]]], 
"fetch");
$cost = $item["price"] * $itemQuantity;
//these session variables are all for adding the purchase to the database in BDFpurchasehandler
$_SESSION["userId"] = $userId;
$_SESSION["itemId"] = $itemId;
$_SESSION["itemQuantity"] = $itemQuantity;
$_SESSION["cost"] = $cost;
var_dump($_SESSION);
echo "<main>";
echo "<section>";
echo "<p>Do you really want to purchase?</p>";
echo "<p>You are buying " . $itemQuantity . " of " . $item["itemname"]. " costing you $" . $cost . "</p>";
echo "<form action=BDFpurchasehandler.php>";
echo "<input type='submit' value='Yes'>";
echo "</form>";
echo "<form action=BDFstore.php>";
echo "<input type='submit' value='No'>";
echo "</form";
echo "</section>";
echo "</main>";

?>
</body>
</html>