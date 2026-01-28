<?php 
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

try {
    // Connect with port 3307 specified
    $bdd = new PDO('mysql:host=localhost;port=3307;dbname=agri;charset=UTF8', 'root', '');
    
    // Set PDO attributes for better error handling
    $bdd->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $bdd->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $bdd->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
    
    // Optional: Verify connection
    // echo "Database connection successful!";
    
} catch(PDOException $e) {
    // Proper error message with PDO exception details
    exit("Unable to connect to database. Error: " . $e->getMessage() . 
         " [Error Code: " . $e->getCode() . "]");
}
?>