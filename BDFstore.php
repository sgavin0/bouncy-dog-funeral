<!DOCTYPE html>
<html lang="en">
<head>
    <title>title</title>
    <meta charset="utf-8">
    <link rel="stylesheet" href="BDFcss.css">
    <script></script>
    <style></style>
</head>
<body> 
<?php 
session_start();
require_once "DBcredentials.php";
require_once "BDFfunctions.php";
cleanPost();
//This is the page users go to after logging in/signing up
//This part below is validation
if (
    $_SESSION["isLoggedIn"]) {
    rejectOrAcceptUser("accept", NULL);
}
else if(isset($_POST["signupusername"]) && isset($_POST["signuppassword"]) && isset($_POST["signupemail"])
&& $_POST["signupusername"] != "" && $_POST["signuppassword"] != "" && $_POST["signupemail"] != "") {
    //signin validation
    //usernames must be unique
    $duplicateUsers = databaseRequest("SELECT pass FROM users WHERE username = :signupusername",
    [[":signupusername", $_POST["signupusername"]]], 
    "fetch");
    if($duplicateUsers) {
        rejectOrAcceptUser("reject", "isDuplicateUsername");
        }
    if(
        filter_var($_POST["signupemail"], FILTER_VALIDATE_EMAIL) == false &&
        isset($_POST["signupemail"])
    )  {
        rejectOrAcceptUser("reject", "isInvalidEmail");
    } if(
        //passwords and usernames need to be max 16 characters
        strlen($_POST["signupusername"]) > 17 ||
        strlen($_POST["signuppassword"]) > 17  
    ) { 
        rejectOrAcceptUser("reject", "tooLongUsernameOrPassword");
    } 
    rejectOrAcceptUser("accept", NULL);
        $_SESSION["username"] = $_POST["signupusername"];
        databaseRequest("INSERT INTO users (username, pass, email, isadmin) VALUES (:signupusername, :signuppass, :signupemail, 0)", 
        [[":signupusername", $_POST["signupusername"]], 
        [":signuppass", password_hash($_POST["signuppassword"], PASSWORD_DEFAULT)], 
        [":signupemail", $_POST["signupemail"]]], 
        NULL);
}
//login validation
else if(isset($_POST["loginusername"]) && isset($_POST["loginpassword"]) 
&& $_POST["loginusername"] != "" && $_POST['loginpassword'] != "") {
    $passwordhash = databaseRequest("SELECT pass FROM users WHERE username = :loginusername", 
    [[":loginusername", $_POST["loginusername"]]],
    "fetch");  
    if (
        password_verify($_POST["loginpassword"], $passwordhash[0])
        ) {
        rejectOrAcceptUser("accept", NULL);
        $_SESSION["username"] = $_POST["loginusername"];
    } else {
        rejectOrAcceptUser("reject", "isIncorrectPassword");
    }
} else {
    rejectOrAcceptUser("reject", "noLoginAttempt");
}

//this prevents the user from being mistakenly rejected if they sign up and then refresh
emptyPost();
//Page contents
include_once "BDFheader.php";
echo "<main class='flexContainer'><section>Welcome, " . $_SESSION["username"] . "!";
if(isset($_GET["itemname"]) && isset($_GET["cost"])) {
    echo "<p> Your purchase has been processed. You spent $" . $_GET["cost"] . " on " . $_GET["itemname"] . "</p>";
    unset($_SESSION["userId"]);
    unset($_SESSION["itemId"]);
    unset($_SESSION["cost"]);
    unset($_SESSION["itemQuantity"]); 
}
echo "</section>";
$items = databaseRequest("SELECT * FROM items", NULL, "fetchAll");
foreach($items as $item) {
    echo "<section>";
    echo "<p>" . $item["itemname"] . "</p>";
    echo "<img src='" . $item["imageurl"] . "' alt='" . $item["imagename"]. "' width='100' height='100'>";
    echo "<p>Cost: " . $item["price"] . "$</p>";
    echo "<form action='BDFcheckout.php' method='post'>";
    echo "<label for='" . $item["id"] . "'>Quantity:</label><br>";
    echo "<input type='number' name='" . $item["id"] . "' id='" . $item["id"] . "' min='1' max='1000' required><br>";
    echo "<input type='submit' value='buy'><br>";
    echo "</form>";
    echo "</section>";
}
echo "</section>";
echo "</main>";

?>
</body>
</html>