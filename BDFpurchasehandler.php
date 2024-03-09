<?php
SESSION_START();
require_once "DBcredentials.php";
require_once "BDFfunctions.php";
if($_SESSION["isLoggedIn"] == false) {
    RejectOrAcceptUser("reject", "noLoginAttempt");
}
databaseRequest("INSERT INTO purchases (userid, itemid, itemquantity, cost) VALUES (:userid, :itemid, :itemquantity, :cost)", 
[[":userid", $_SESSION["userId"][0]], 
[":itemid", $_SESSION["itemId"]], 
[":itemquantity", $_SESSION["itemQuantity"]], 
[":cost", $_SESSION["cost"]]], 
NULL);

$itemName = databaseRequest("SELECT itemname FROM items WHERE id = :id", 
    [[":id", $_SESSION["itemId"]]],
    "fetch");
    
header("Location: BDFstore.php?itemname=" . $itemName[0] . "&cost=" . $_SESSION["cost"]);
die();
?>