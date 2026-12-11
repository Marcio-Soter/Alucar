<?php

namespace Marcio\Alucar\Controllers;

class HomeController extends Controller
{
    public function index(): void
    {
        $this->view('home/index', ['titulo' => 'Alucar - Aluguel de Carros',
                                    'bodyClass' => 'home']);
    }
}