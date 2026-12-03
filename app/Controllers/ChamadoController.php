<?php

declare(strict_types=1);

namespace App\Controllers;

class ChamadoController
{
    public function index(): void
    {
        echo "<h1>Lista de Chamados</h1>";
        echo "<p>Chamado 1 - Computador não liga</p>";
        echo "<p>Chamado 2 - Problema com sistema</p>";
        echo "<p>Chamado 3 - Erro no acesso</p>";
    }

    public function criar(): void
    {
        echo "<h1>Criar Chamado</h1>";
        echo "<p>Página para criação de um novo chamado.</p>";
    }
}