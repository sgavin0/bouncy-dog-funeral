<!DOCTYPE html>
<html lang="en">
<head>
    <title>title</title>
    <meta charset="utf-8">
    <link rel="stylesheet" href="BDFcss.css">
    <script src="myScript.js"></script>
    <style>p {
        font-size: 20px;
    }
    th, td {
        font-size: 10px;
    }
    </style>
</head>
<body> 
<?php
session_start();
require_once "DBcredentials.php";
require_once "BDFfunctions.php";
//check if the user is logged in
if($_SESSION["isLoggedIn"]) {
    //check if the user is an admin
    $isAdmin = databaseRequest("SELECT isadmin FROM users WHERE username = :username",
    [[":username", $_SESSION["username"]]], 
    "fetch");
    if($isAdmin[0] == 0) {
    rejectOrAcceptUser("reject", "isNotAdmin");
    } 
} else {
    rejectOrAcceptUser("reject", "noLoginAttempt");
}


//page content
$inventory = databaseRequest("SELECT * FROM items", NULL, "fetchAll");
include_once "BDFheader.php";
echo "<main class='flexContainer'>";
echo "<section>";
echo "<h3>Inventory</h3>";
echo "<table><tr><th>id</th><th>itemname</th><th>price</th><th>imageurl</th></tr>";
foreach($inventory as $i) {
    echo "<tr>";
        echo "<td>{$i['id']}</td>";
        echo "<td>{$i['itemname']}</td>";
        echo "<td>{$i['price']}</td>";
        echo "<td>{$i['imageurl']}</td>";
    echo "</tr>";
}
echo "</table>";
echo "<p>Note: the id's don't need to be in any sort of order. They just exist as a unique identifier</p>";
echo "</section>";
?>
    <section>
        <p>This part exists to allow admins to add new items to the store. Note: make sure to include the quantity in the name (ex: crude oil 1 barrel) and keep in mind what ever image you put will be resized to 100x100 pixels</p>
            <form action='BDFadminhandler.php' method='post'>
                <label for='itemName'>Item name</label>
                <input type='text' id='itemName' name='itemName' required minlength='1' maxlength='255'><br>
                <label for='imageUrl'>Image link</label>
                <input type='text' id='imageUrl' name='imageUrl' required minlength='1' maxlength='255'><br>
                <label for='price'>Price</label>
                <input type='number' id='price' name='price' required min='1' max='8388608'><br>
                <input type='submit' value='submit'><br>
            </form>
    </section>
    <section>
        <p>This part exists to allow admins to remove items from the store (by item id). </p>
        <form action='BDFadminhandler.php' method='post'>
                <label for='itemIdToRemove'>Item id</label>
                <input type='number' id='itemIdToRemove' name='itemIdToRemove' required><br>
                <input type='submit' value='submit'>
        </form>
    </section>
    <section>
        <p>This part exists to allow admins to modify current items from the story. Leave any fields that you don't want to modify blank </p>
        <form action='BDFadminhandler.php' method='post'>
            <label for='itemIdToModify'>Item ID to modify</label>
            <input type='text' id='itemIdToModify' name='itemIdToModify' required><br>
            <label for='itemNameToModify'>New Item name</label>
            <input type='text' id='itemNameToModify' name='itemNameToModify' minlength='1' maxlength='255'><br>
            <label for='imageUrlToModify'>New Link</label>
            <input type='text' id='imageUrlToModify' name='imageUrlToModify' minlength='1' maxlength='255'><br>
            <label for='itemPriceToModify'>New Price</label>
            <input type='number' id='itemPriceToModify' name='itemPriceToModify' min='1' max='8388607'><br>
            <input type='submit' value='submit'>
        </form>
    </section>
</main>
</body>
</html>