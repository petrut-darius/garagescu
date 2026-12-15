<?php
declare(strict_types=1);
use Monolog\Handler\StreamHandler;
use Monolog\Level;
use Monolog\Logger;

mb_internal_encoding('UTF-8');

require __DIR__ . "/vendor/autoload.php";

$error = false;

$logger = new Logger("garagescu-logger");
$logger->pushHandler(new StreamHandler( __DIR__ . "/src/logs/garagescu.log", Level::Info));

if($_SERVER["REQUEST_METHOD"] === "POST") {
    $action = $_POST["button_pushed"] ?? null;

    if(!$action) {
        $error = "The action is not registered. Ce dracu ai facut? (asta e o eroare)";
    }

    if($action != "open/close") {
        $error = "The action is not valid.";
    }

    if(shell_exec("php " . escapeshellarg( __DIR__ . "/src/test-publisher.php") . " 2>&1") != "worked") {
        $logger->critical("publisher did not work.");
    }else{
        $logger->notice("publisher called");
    }


    header("Location: index.php");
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
    <h1>Garagescu</h1>
    <span> - deschide/inchidere prin RabbitMQ cu protocol MQTT - </span>

    <main>
        <section class="container">
            <h1>Garaju de jos</h1>

            <?php
                if($error) {
                    echo <<<EOL
                        <div class="error">$error</div>
                    EOL;
                }
            ?>

            <form method="POST" aria-disabled="true">
                <button type="submit" name="button_pushed" value="open/close" id="open/close">Deschide/Inchide</button>
            </form>
        </section>
        <section>
            <h1>Garaju de sus</h1>

            <i>to be continued</i>
        </section>
    </main>

    <footer>
        pentru orice problema <a href="tel:0752096360">thepdi</a>
    </footer>
<script>
    document.getElementById("open/close").addEventListener("click", () => alert("Ai apasat butonul"));
</script>
</body>
</html>