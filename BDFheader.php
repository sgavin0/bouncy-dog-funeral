<?php
echo "<header>";
echo "<h1>Bouncy Dog Funeral Holdings International</h1>";
echo "<nav>";
if($_SESSION["isLoggedIn"]) {
    echo "<a href='http://localhost/demo/BDFstore.php'>Store Page</a>";
    echo " \ <a href='http://localhost/demo/BDFforum.php'>Forum Page</a>";
    $isAdmin = databaseRequest("SELECT isadmin FROM users WHERE username = :username",
    [[":username", $_SESSION["username"]]], 
    "fetch");
    if($isAdmin[0] == 1) {
        echo " \ <a href='http://localhost/demo/BDFadmin.php'>Admin Page</a>";
    } 
    echo " \ <a href='http://localhost/demo/BDFsignout.php'>Sign out</a>";
    echo "</nav>";
}
echo "</header>";
?>