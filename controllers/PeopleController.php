<?php

namespace Controllers;

use Models\PersonModel;
use Exception;

class PeopleController {

  private PersonModel $persons;

  public function __construct() {
    $this->persons = new PersonModel();
  }

  public function index(): array {
    return ['people' => $this->persons->bfs(1)]; // Root = 1 por defecto
  }

  public function store(): array {
    $input = json_decode(file_get_contents('php://input'), true);
    $name = $input['name'] ?? null;
    $parentId = $input['parent_id'] ?? null;

    if (!$name) throw new Exception("Nombre es obligatorio");

    $id = $this->persons->add($name, $parentId);
    return ['message' => 'Persona añadida', 'id' => $id];
  }

  public function delete(int $id): array {
    $this->persons->deleteWithSubtree($id);
    return ['message' => 'Persona y subárbol eliminado'];
  }

  public function move(): array {
    $input = json_decode(file_get_contents('php://input'), true);
    $personId = $input['person_id'] ?? null;
    $newParentId = $input['new_parent_id'] ?? null;

    if (!$personId || !$newParentId) throw new Exception("IDs es obligatorio");

    $this->persons->moveSubtree($personId, $newParentId);
    return ['message' => 'Subarbol movido correctamente'];
  }

  public function search(): array {
      $q = trim($_GET['q'] ?? '');
      $page = max(1, (int)($_GET['page'] ?? 1));
      $limit = (int)($_GET['limit'] ?? 10);
      $limit = $limit > 0 ? min(100, $limit) : 10; // máximo 100 por página

      if ($q === '') {
          throw new \Exception("Parametro requerido");
      }

      $offset = ($page - 1) * $limit;

      // Llamar al modelo
      $items = $this->persons->search($q, $limit, $offset);
      $total = $this->persons->countSearch($q);

      return [
          'message' => 'Search results',
          'query' => $q,
          'page' => $page,
          'per_page' => $limit,
          'total' => (int)$total,
          'data' => $items
      ];
  }

  public function dfs(int $id): array {
    return ['dfs' => $this->persons->dfs($id)];
  }

  public function bfs(int $id): array {
    return ['bfs' => $this->persons->bfs($id)];
  }

  public function maxDepth(): array {
    return ['max_depth' => $this->persons->getMaxDepth()];
  }

  public function getDescendants(int $id): array {
    return ['max_depth' => $this->persons->getDescendants($id)];
  }

}
