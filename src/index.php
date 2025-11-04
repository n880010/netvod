<?php
declare(strict_types=1);

// Démarre la session 
session_start();

// Autoload des classes 
require_once __DIR__ . '../../vendor/autoload.php';

// Import du Dispatcher
use NetVOD\action\Dispatcher;


$dispatcher = new Dispatcher(); // constructeur récupère $_GET['action']
$dispatcher->run();             // lance l'action correspondante et affiche le HTML
