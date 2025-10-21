<?php

use Controllers\PeopleController;
use Controllers\AuthController;

// Auth endpoints
$router->post('/api/auth/register', [AuthController::class, 'register']);
$router->post('/api/auth/login', [AuthController::class, 'login']);

// Ejemplo de rutas públicas
$router->get('/api/people', [PeopleController::class, 'index']);
$router->get('/api/people/{id}', [PeopleController::class, 'show']);

// Rutas protegidas con JWT
$router->get('/api/people/search', [PeopleController::class, 'search'], true);
$router->get('/api/people/{id}/descendants', [PeopleController::class, 'getDescendants'], true);
$router->get('/api/people/max-depth', [PeopleController::class, 'maxDepth'], true);
$router->post('/api/people', [PeopleController::class, 'store'], true);
$router->put('/api/people/{id}', [PeopleController::class, 'update'], true);
$router->delete('/api/people/{id}', [PeopleController::class, 'delete'], true);
$router->put('/api/people/move', [PeopleController::class, 'move'], true);

// Extra: BFS / DFS
$router->get('/api/people/{id}/bfs', [PeopleController::class, 'bfs']);
$router->get('/api/people/{id}/dfs', [PeopleController::class, 'dfs']);
