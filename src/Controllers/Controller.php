<?php

namespace Marcio\Alucar\Controllers;

abstract class Controller
{
    protected function view(string $view, array $dados = [], string $layout = 'header'): void
    {
        $arquivo = BASE_PATH . '/views/' . $view . '.php';
        $arquivoLayout = BASE_PATH . '/views/layouts/' . $layout . '.php';

        if (!is_file($arquivo) || !is_file($arquivoLayout)) {
            http_response_code(500);
            echo 'View ou layout não encontrado: ' . $view . ' / ' . $layout;
            return;
        }

        extract($dados);

        ob_start();
        require $arquivo;
        $content = ob_get_clean();

        require $arquivoLayout;
    }
}