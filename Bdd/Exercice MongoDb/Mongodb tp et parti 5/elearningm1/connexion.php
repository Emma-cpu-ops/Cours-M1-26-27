<?php

require 'vendor/autoload.php';

$client = new MongoDB\Client("mongodb://localhost:27017");

$db = $client->elearningm1;
$etudiants = $db->etudiants;
$formations = $db->formations;
$inscriptions = $db->inscriptions;