<?php

require __DIR__ . '/../vendor/autoload.php';

use PhpMqtt\Client\ConnectionSettings;
use PhpMqtt\Client\MqttClient;

function subscriberTest(string $topic, string $message, bool $retained, array $matchedWildcards): void
{
    echo sprintf("Received message on topic [%s]: %s\n", $topic, $message);
}

$server = 'rabbitmq';
$port = 1883;
$clientId = 'php-subscriber-' . bin2hex(random_bytes(4));

$mqtt = new MqttClient($server, $port, $clientId);
$mqtt->connect((new ConnectionSettings())
            ->setUsername("thepdi")
            ->setPassword("30Ianpdi!2009@")
            ->setUseTls(false)
            ->setKeepAliveInterval(60), true);

$mqtt->subscribe(
    'thepdi-open/close',
    function (string $topic, string $message, bool $retained, array $matchedWildcards): void {
        subscriberTest($topic, $message, $retained, $matchedWildcards);
    },
    0
);

$mqtt->loop(true);
$mqtt->disconnect();