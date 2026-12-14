<?php
declare(strict_types=1);

require __DIR__ . "/vendor/autoload.php";

use PhpMqtt\Client\ConnectionSettings;
use PhpMqtt\Client\MqttClient;

mb_internal_encoding('UTF-8');
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Garagescu</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <h1>Garagescu</h1>
    <span> - deschide/inchidere prin RabbitMQ cu protocol MQTT - </span>

    <?php
        function subscriberTest($topic, $message, $retained, $matchedWildcard) {
            echo sprintf("Received message on topic [%s]: %s\n", $topic, $message);
        }

        $server = "qfcf7c1f.aka.eu-central-1.emqxsl.com";
        $port = 8883;
        $clientId = "client-test-" . bin2hex(random_bytes(4));

        $mqtt = new MqttClient($server, $port, $clientId);
        $mqtt->connect((new ConnectionSettings())
            ->setUsername("thepdi")
            ->setPassword("30Ianpdi!2009@")
            ->setUseTls(true)
            ->setKeepAliveInterval(60), true);

        $mqtt->subscribe("php-mqtt/client/test", "subscriberTest", 0);
        $mqtt->loop(true);
        $mqtt->disconnect();
    ?>

    <main>
        <div class="container">
            <h1>Garaju de jos</h1>

            <div>
                <button id="deschideJos">Deschide</button>
                <button id="inchideJos">Inchide</button>
            </div>
        </div>
    </main>

    <footer>
        pentru orice problema <a href="tel:0752096360">thepdi</a>
    </footer>
<script>
    const deshchideJos = document.getElementById("deschideJos");
    const inchideJos =document.getElementById("inchideJos");

    deshchideJos.addEventListener("click", () => {
        alert("merge?");
        /* trimite prin mqtt client ca sa apasat butonu */
    });

    inchideJos.addEventListener("click", () => {
        alert("merge?");
        /* trimite prin mqtt client ca sa apasat butonu */
    });
</script>
</body>
</html>