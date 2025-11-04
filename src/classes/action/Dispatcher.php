<?php
declare(strict_types=1);

namespace NetVOD\action;
use NetVOD\action\Action;
use NetVOD\action\DefaultAction;

class Dispatcher
{
    private string $action;

    public function __construct()
    {
        $this->action = $_GET['action'] ?? 'default';
    }

    public function run(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        switch ($this->action) {
            default:
                $action = new DefaultAction();
                break;
        }

        $html = $action->execute();
        $this->renderPage($html);
    }

    private function renderPage(string $html): void
    {
        $nav = '<a href="?action=default">Accueil</a> | ';

        if (!empty($_SESSION['user'])) {
            $nav .= '<a href="?action=logout">Déconnexion</a>';
        } else {
            $nav .= '<a href="?action=login">Connexion</a> | ';
            $nav .= '<a href="?action=register">Inscription</a>';
        }

        echo <<<HTML
        <!DOCTYPE html>
        <html lang="fr">
        <head>
            <meta charset="UTF-8">
            <title>NetVOD - Accueil</title>
        </head>
        <body>
            <nav>$nav</nav>
            <hr>
            $html
        </body>
        </html>
        HTML;
    }
}
