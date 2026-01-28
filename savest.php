<?php
include "dbase.php";

$industry = $_POST["industry"];
$radio1 = $_POST["radio1"];
$name = $_POST["name"];
$address = $_POST["address"];
$nic = $_POST["nic"];
$tell = $_POST["tell"];
$whatsapp = $_POST["whatsapp"];
$district = $_POST["district"];
$dsd = $_POST["dsd"];
$vod = $_POST["vod"];
$item = $_POST["item"];
$doi = $_POST["doi"];
$regno = $_POST["regno"];
$prale = $_POST["prale"];
$lipa = $_POST["lipa"];
$income = $_POST["income"];
$comments = $_POST["comments"];
$employees = $_POST["employees"];
$unit = $_POST["unit"];
$Service = $_POST["Service"];
$donation = $_POST["donation"];
$details = $_POST["details"];
$combinedString = $_POST["combinedString"];


// Convert the industry array to a comma-separated string
if (!empty($industry)) {
    $industry = implode(", ", $industry);
} else {
    $industry = "";
}

if (!empty($Service)) {
    $Service = implode(", ", $Service);
} else {
    $Service = "";
}

if (!empty($details)) {
    $details = implode(", ", $details);
} else {
    $details = "";
}

// Fetch the next ID value
$str1 = "SELECT * FROM formdata ORDER BY ID DESC";
$rs1 = $bdd->query($str1) or die("Error on $str1");
$row1 = $rs1->fetch();
$ID = $row1[0] + 1;

// Insert data into the database
$str1 = "INSERT INTO formdata VALUES ($ID, '$industry', '$radio1', '$name', '$address', '$nic', '$tell', '$whatsapp', '$district', '$dsd', '$vod', '$item', '$doi', '$regno', '$prale', '$lipa', '$income', '$comments', '$employees', '$unit', '$Service','$donation' , '$details', '$combinedString')";

$ts1 = $bdd->query($str1) or die('Error on $str1');

echo "successfully!";
?>
