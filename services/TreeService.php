<?php
namespace Services;

use Models\PersonModel;
use PDOException;
use Exception;

class TreeService {

  private PersonModel $model;

  public function __construct() {
    $this->model = new PersonModel();
  }

  /**
    * Add a person optionally under a parent
  */
  public function addPerson(string $name, ?int $parentId = null): array {
    // If parent provided, fetch it and compute path & depth
    if ($parentId !== null) {
      $parent = $this->model->findById($parentId);
      if (!$parent) throw new Exception("Padre no encontrado");
      $path = rtrim($parent['path'], '/') . '/' ; // ensure trailing slash
      // create to get new id, then update path to include id
      // We'll create with a temp path, then update immediately
      $depth = $parent['depth'] + 1;
    } else {
      $path = '/'; $depth = 0;
    }

    // create (temp path)
    $newId = $this->model->create($name, $parentId, $path, $depth);
    // finalize path to include newId (e.g. /1/4/23/)
    $newPath = ($path === '/' ? '/' . $newId . '/' : $path . $newId . '/');
    $this->model->updateParentAndPath($newId, $parentId, $newPath, $depth);

    return ['id' => $newId, 'path' => $newPath, 'depth' => $depth];
  }

  /**
    * Delete person and its subtree based on path prefix
  */
  public function deleteSubtree(int $id): int {
    $node = $this->model->findById($id);
    if (!$node) throw new Exception("Nodo no encontrado");
    $prefix = $node['path'];
    return $this->model->deleteByPathPrefix($prefix);
  }

  /**
    * Move subtree under new parent
  */
  public function moveSubtree(int $id, ?int $newParentId): int {
    $node = $this->model->findById($id);
    if (!$node) throw new Exception("Nodo no encontrado");
    $oldPath = $node['path']; // example /1/4/23/
    $oldDepth = (int)$node['depth'];

    if ($newParentId === null) {
      $newParentPath = '/';
      $newDepthBase = 0;
    } else {
      $newParent = $this->model->findById($newParentId);
      if (!$newParent) throw new Exception("Nuevo padre no encontrado");
      // prevent moving into own subtree
      if (str_starts_with($newParent['path'], $oldPath)) {
          throw new Exception("No se puede mover el nodo dentro de su propio subárbol");
      }
      $newParentPath = rtrim($newParent['path'], '/') . '/';
      $newDepthBase = (int)$newParent['depth'];
    }

    // new path for the root node: newParentPath + id + '/'
    $newRootPath = ($newParentPath === '/' ? '/' . $id . '/' : $newParentPath . $id . '/');
    $depthDelta = ($newDepthBase + 1) - $oldDepth;

    // Use DB transaction for safety
    $db = \Core\Connection::getConnection();
    try {
      $db->beginTransaction();

      // update root node parent_id, path, depth
      $this->model->updateParentAndPath($id, $newParentId, $newRootPath, $oldDepth + $depthDelta);

      // update paths of all descendants using REPLACE
      $affected = $this->model->updatePathForSubtree($oldPath, $newRootPath);

      // update depths for descendants: adjust by depthDelta
      // Simple approach: fetch descendants and update depth in a loop
      $stmt = $db->prepare("SELECT id, depth FROM persons WHERE path LIKE :like AND id != :id");
      $stmt->execute([':like' => $newRootPath . '%', ':id' => $id]);
      $rows = $stmt->fetchAll();
      $updateStmt = $db->prepare("UPDATE persons SET depth = :depth WHERE id = :id");
      foreach ($rows as $r) {
        $newDepth = $r['depth'] + $depthDelta;
        $updateStmt->execute([':depth' => $newDepth, ':id' => $r['id']]);
      }

      $db->commit();
      return $affected + 1; // number of nodes changed (approx)
    } catch (PDOException $e) {
      $db->rollBack();
      throw $e;
    }
  }

  /**
    * BFS traversal - returns array of nodes in breadth order
  */
  public function bfs(int $startId): array {
    $start = $this->model->findById($startId);
    if (!$start) throw new Exception("Nodo de inicio no encontrado");
    $result = [];
    $queue = [$start];
    while (!empty($queue)) {
      $node = array_shift($queue);
      $result[] = $node;
      $children = $this->model->listChildren((int)$node['id']);
      foreach ($children as $c) $queue[] = $c;
    }
    return $result;
  }

  /**
    * DFS traversal iterative
  */
  public function dfs(int $startId): array {
    $start = $this->model->findById($startId);
    if (!$start) throw new Exception("Nodo de inicio no encontrado");
    $result = [];
    $stack = [$start];
    while (!empty($stack)) {
      $node = array_pop($stack);
      $result[] = $node;
      // push children in reverse order to preserve left-to-right
      $children = $this->model->listChildren((int)$node['id']);
      for ($i = count($children) - 1; $i >= 0; $i--) {
        $stack[] = $children[$i];
      }
    }
    return $result;
  }

  /**
    * Search by id
  */
  public function find(int $id): ?array {
    return $this->model->findById($id);
  }

  /**
    * Max depth of whole tree
  */
  public function maxDepth(): int {
    $db = \Core\Connection::getConnection();
    $stmt = $db->query("SELECT MAX(depth) as m FROM persons");
    $row = $stmt->fetch();
    return (int)$row['m'];
  }

  /**
    * Count total descendants of a node (via path)
  */
  public function countDescendants(int $id): int {
    $node = $this->model->findById($id);
    if (!$node) throw new Exception("Nodo no encontrado");
    $prefix = $node['path'];
    $db = \Core\Connection::getConnection();
    $stmt = $db->prepare("SELECT COUNT(*) as c FROM persons WHERE path LIKE :like AND id != :id");
    $stmt->execute([':like' => $prefix . '%', ':id' => $id]);
    $row = $stmt->fetch();
    return (int)$row['c'];
  }
  
}
