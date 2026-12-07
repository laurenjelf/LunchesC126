<?php

include_once("connection.php");
print_r($_POST);

$stmt = $conn->prepare("DROP TABLE IF EXISTS tblusers;
INSERT INTO tblusers
(UserID,Forename,Surname,Password,Year,House,Balance,Role,Username)
VALUES
(NULL,:forename,:surname,:password,:year,:house,:balance,,:role,:username);
");
$stmt->bindParam(":forename",$_POST["forename"]);
$stmt->bindParam(":surname",$_POST["surname"]);
$stmt->bindParam(":password",$_POST["password"]);
$stmt->execute();
?>