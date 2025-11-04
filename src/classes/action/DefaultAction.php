<?php
declare(strict_types=1);

namespace NetVOD\action;
use NetVOD\action\Action;
    


class DefaultAction extends Action
{
    public function execute(): string
    {
        return "<h1>Bienvenue sur NetVOD </h1>
                <p>Votre plateforme de streaming de séries.</p>
                <p>Connectez-vous ou parcourez le catalogue !</p>";
    }
}
