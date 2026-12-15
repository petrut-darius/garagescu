<?php

require __DIR__ . '/../vendor/autoload.php';

use PhpMqtt\Client\ConnectionSettings;
use PhpMqtt\Client\MqttClient;

$server = 'rabbitmq';
$port = 1883;
$clientId = 'php-subscriber-' . bin2hex(random_bytes(4));

$mqtt = new MqttClient($server, $port, $clientId);
$mqtt->connect((new ConnectionSettings())
            ->setUsername("thepdi")
            ->setPassword("30Ianpdi!2009@")
            ->setUseTls(false), true);
$mqtt->publish("thepdi-open/close", "pushed(" . date("Y-m-d") . ") at " . date("H:i:s") , 0);
$mqtt->disconnect();

print "worked";