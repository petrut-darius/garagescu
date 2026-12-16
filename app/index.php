<?php
declare(strict_types=1);

session_start();

use Monolog\Handler\StreamHandler;
use Monolog\Level;
use Monolog\Logger;

mb_internal_encoding('UTF-8');

require __DIR__ . "/vendor/autoload.php";

$error = null;

if(empty($_SESSION["auth"])) {
    if($_SERVER["REQUEST_METHOD"] === "POST") {
        $name = isset($_POST["name"]) ? trim($_POST["name"]) : null;
        $password = isset($_POST["password"]) ? trim($_POST["password"]) : null;

        if($name == "" || $password == "") {
            $error = "You did not send some credentials";
        } else if(!in_array($name, ["demo"]) || !in_array($password, ["demo"])) {
            $error = "Invalid credentials.";
        }

        if(!isset($error)) {
            session_regenerate_id(true);
            $_SESSION["auth"] = true;
            $_SESSION["created_at"] = time();
            header("Location: index.php");
            exit;
        }
    }
}

$isAuthenticated = !empty($_SESSION["auth"]);
$sessionDuration = isset($_SESSION["created_at"]) ? $_SESSION["created_at"] : null;


if($isAuthenticated) {
    if($sessionDuration === null || time() - 3600 > $sessionDuration) {
        session_unset();
        session_destroy();
        header("Location: index.php");
        exit;
    }

    if($_SERVER["REQUEST_METHOD"] === "POST") {
        $logger = new Logger("garagescu-logger");
        $logger->pushHandler(new StreamHandler( __DIR__ . "/src/logs/garagescu.log", Level::Info));

        $action = $_POST["button_pushed"] ?? null;

        if(is_null($action)) {
            $error = "The action is not registered. Ce dracu ai facut? (asta e o eroare)";
            return;
        }

        if($action != "open/close") {
            $error = "The action is not valid.";
        }

        if(shell_exec("php " . escapeshellarg( __DIR__ . "/src/test-publisher.php") . " 2>&1") != "worked") {
            $logger->critical("publisher did not work.");
        }else{
            $logger->notice("publisher called");
        }

        $_SESSION["message"] = "Ai apasat butonul, usa garajului ar trebuii sa isi schimbe pozitia...";

        header("Location: index.php");
        exit;
    }
}

?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <link rel="icon" href="assets/img/garage-svgrepo-com.svg">
    <title>Garagescu</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<?php

if($isAuthenticated) {
    require_once "templates/home.php";
}else{
    require_once "templates/form.php";
}

?>
</body>
</html>