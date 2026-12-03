<?php

declare(strict_types=1);

namespace App\Controllers;

class TecnicoController
{
    public function index(): void
    {
        $tecnicos = [
            "1 - Julia Batagin",
            "2 - Isabella Zamai",
            "3 - Mayara Zigart"
        ];

        echo "<h1>Técnicos de Suporte</h1>";

        foreach ($tecnicos as $tecnico) {
            echo "<p>$tecnico</p>";
        }
    }

    public function perfil(string $id): void
    {
        echo "<h1>Perfil do Técnico</h1>";
        echo "<p>Código do técnico consultado: $id</p>";
    }
}