<?php 
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

// if (session_status() == PHP_SESSION_NONE) {
//     session_start();
// }

// $dsn="mysql:host=localhost;dbname=FP_E-Commerce";
// define('USER','root');
// $password="";
// try{
//     $pdo=new PDO($dsn,USER,$password);
// }catch(PDOException $e){
//     echo $e->getMessage();
// }

// ////////////
// anther way with ai 
// ////////////

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

 $dsn = "mysql:host=localhost;dbname=FP_E-Commerce"; 


if (!defined('USER')) {
    define('USER', 'root');
}

 $password = "";

try {
    $pdo = new PDO($dsn, USER, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

} catch(PDOException $e) {
    echo "Database Connection Error: " . $e->getMessage();
}

?>


