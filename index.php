<?php

define('BASE_PATH', realpath(__DIR__ . '/app'));

require_once __DIR__ . '/app/vendor/autoload.php';

use App\Core\Router;
use App\Core\Session;

// Inicia a sessão
$session = new Session();

// Verifica se o usuário está autenticado
$isAuthenticated = $session->get('usuario_id');

$router = new Router();

// Rotas públicas
$router->add('GET', '/login', 'AuthController@showLoginForm');
$router->add('POST', '/login', 'AuthController@handleLogin');
$router->add('GET', '/logout', 'AuthController@logout');

// Rotas protegidas
if ($isAuthenticated) {
    $router->add('GET', '/', 'DemandasController@index');
    $router->add('GET', '/demandas', 'DemandasController@index');
    $router->add('GET', '/demandas/nova', 'DemandasController@create');
    $router->add('POST', '/demandas/store', 'DemandasController@store');
    $router->add('GET', '/demandas/editar/{id:\d+}', 'DemandasController@edit');  // Valida que o ID é numérico
    $router->add('POST', '/demandas/atualizar/{id:\d+}', 'DemandasController@update');
    $router->add('GET', '/demandas/excluir/{id:\d+}', 'DemandasController@confirmDelete');
    $router->add('POST', '/demandas/excluir/{id:\d+}', 'DemandasController@delete');
    $router->add('POST', '/demandas/atualizar-solicitante/{id}', 'DemandasController@atualizarSolicitante');

    // Rotas de autenticação
    $router->add('GET', '/login', 'AuthController@showLoginForm');
    $router->add('POST', '/login', 'AuthController@handleLogin');
    $router->add('GET', '/logout', 'AuthController@logout');

   // routes.php ou similar
   $router->add('GET', '/dashboard', 'DashboardController@index');

   // Rotas de Usuários

} else {
    $router->add('GET', '/', function () {
        header('Location: /login');
        exit;
    });
}



// src/Core/helpers.php (crie este arquivo se não existir)
function asset($path)
{
    return '/' . ltrim($path, '/');
}

// Middleware global (exemplo)
$router->before(function () use ($session, $router) {
    // Verifica tentativas de acessar rotas protegidas sem autenticação
    $protectedRoutes = ['/demandas', '/demandas/nova', '/demandas/editar'];
    $currentPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

    if (in_array($currentPath, $protectedRoutes) && !$session->get('usuario_id')) {
        $router->redirect('/login');
    }
});

// Página não encontrada
$router->notFound(function () {
    http_response_code(404);
    include __DIR__ . '/../templates/errors/404.php'; // Melhor usar um template
    exit;
});

$router->dispatch();