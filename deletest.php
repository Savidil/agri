<?php
include "dbase.php";
$ID = $_POST["pvals"];
$str1 = "DELETE FROM formdata WHERE ID = $ID";
$rs1 = $bdd->query($str1) or die("Error on $str1");
    
    echo "user deleted successfully";
    
?>