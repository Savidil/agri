

<?php
include "dbase.php"; 

$val2 = $_POST["vals"]; 


$str1 = "SELECT * FROM users WHERE uname = ? AND password = ?";
$rs1 = $bdd->prepare($str1);
$rs1->execute([$val2[0], $val2[1]]); 

$i1 = $rs1->rowCount(); 
if ($i1 > 0) {
    $row1 = $rs1->fetch();


    $cook = $row1[0]; 
    setcookie('loging', $cook, [
        'expires' => time() + 43200,
        'httponly' => true,         
        'secure' => isset($_SERVER['HTTPS']),
        'samesite' => 'Strict'      
    ]);


    echo "<script type='text/javascript'>window.location.href='index.php';</script>";
} else {

    echo "Invalid username or password";
}
?>
