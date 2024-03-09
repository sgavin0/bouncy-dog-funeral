<?php
//this file is the action of BDFadmin.php
session_start();
require_once "DBcredentials.php";
require_once "BDFfunctions.php";
cleanPost();
if($_SESSION["isLoggedIn"]) {
    $isAdmin = databaseRequest("SELECT isadmin FROM users WHERE username = :username",
    [[":username", $_SESSION["username"]]], 
    "fetch");
    if($isAdmin[0] == 0) {
    rejectOrAcceptUser("reject", "isNotAdmin");
    } 
} else {
    rejectOrAcceptUser("reject", "noLoginAttempt");
}
//adding new item
if($_POST["itemName"] && $_POST["imageUrl"] && $_POST["price"]
&& strlen($_POST["itemname"]) < 256 && strlen($_POST["imageurl"]) < 256 && $_POST["price"] < 8388608) {
    databaseRequest("INSERT INTO items (itemname, imageurl, price) VALUES (:itemname, :imageurl, :price)" ,
    [[":itemname", $_POST["itemName"]], 
    [":imageurl", $_POST["imageUrl"]], 
    [":price", $_POST["price"]]], 
    NULL);
}
//removing item
if($_POST["itemIdToRemove"]) {
    databaseRequest("DELETE FROM items WHERE id = :id", 
    [[":id", $_POST["itemIdToRemove"]]], 
    NULL);
}
//modifying item
if($_POST['itemIdToModify']) {
    if($_POST['itemNameToModify'] && strlen($_POST["itemNameToModify"]) < 256) {
        databaseRequest("UPDATE items SET itemname = :itemname WHERE id = :id", 
        [[":itemname", $_POST["itemNameToModify"]], 
        [":id", $_POST["itemIdToModify"]]], NULL);
    }
    if($_POST['imageUrlToModify'] && strlen($_POST["imageUrlToModify"]) < 256) {
        databaseRequest("UPDATE items SET imageurl = :imageurl WHERE id = :id", 
        [[":imageurl", $_POST["imageUrlToModify"]], 
        [":id", $_POST["itemIdToModify"]]], NULL);
    }
    if($_POST['itemPriceToModify'] && $_POST["itemPriceToModify"] < 8388608) {
        databaseRequest("UPDATE items SET price = :price WHERE id = :id", 
        [[":price", $_POST["itemPriceToModify"]], 
        [":id", $_POST["itemIdToModify"]]], NULL);
    }
}

//we need to clear post
$_POST = array();
header("Location: BDFadmin.php");
die();
?>