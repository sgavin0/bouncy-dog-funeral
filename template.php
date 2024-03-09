<!DOCTYPE html>
<html lang="en">
<head>
    <title>title</title>
    <meta charset="utf-8">
    <link rel="stylesheet" href="">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="myScript.js"></script>
    <script></script>
    <style></style>
</head>
<body> 
<?php
session_start();
require_once "DBcredentials.php";

//functions
?>
</body>
</html>


<?php
//other useful bits of code

//SQL database
try {
    $dbh = new PDO(DB_DSN, DB_USER, DB_PASSWORD);
    $sth = $dbh->prepare("");
    $sth->bindValue(":bind", $somevariable);
    $sth->execute();
    $variable = $sth->fetchAll();
} 
catch (PDOException $error) {
    echo "<p>error connecting to database!</p>";
    echo "<p>" . $error->getMessage() . "</p>";
} 

//filter $_POST
forEach($_POST as $key => $value) {
    $_POST[$key] = htmlspecialchars($value);
}
?>