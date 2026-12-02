<?php
print_r($_POST);
include_once("connection.php");
$username =$_post["surrname"].".".$_post["forename"][0];
if ($_POST["role"]== "student"){
    $role=0;
}else{
    $role=1;
}
$stmt=$conn->prepare("INSERT INTO Tblusers
(UserID, Forename, House, Year, Balance, Password, Role, Username )
VALUES
(NULL, :Forename, :House, :Year, :Balance, :Password, :Role, :Username )");
 $stmt->bindParam(":Surname", $_POST["surname"]);
    $stmt->bindParam(":Forename", $_POST["forename"]);
    $stmt->bindParam(":Password", $hashedpassword);
    $stmt->bindParam(":Year", $_POST["year"]);
    $stmt->bindParam(":Balance", $_POST["balance"]);
    $stmt->bindParam(":Role", $role);
   
?>