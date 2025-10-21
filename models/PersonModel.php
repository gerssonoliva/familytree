<?php

namespace Models;

use Core\Connection;
use PDO;
use Exception;

class PersonModel {

    private PDO $db;

    public function __construct()
    {
      $this->db = Connection::getConnection();
    }

    /**
      * Agregar una persona al árbol
    */
    public function add(string $name, ?int $parentId = null): int {
      $path = '';
      $depth = 0;

      if ($parentId) {
          $stmt = $this->db->prepare("SELECT path, depth FROM persons WHERE id = :id");
          $stmt->execute([':id' => $parentId]);
          $parent = $stmt->fetch();
          if (!$parent) throw new Exception("Persona no encontrada");

          $path = $parent['path'] . '/' . $parentId;
          $depth = $parent['depth'] + 1;
      }

      $stmt = $this->db->prepare("INSERT INTO persons (name, parent_id, path, depth) VALUES (:name, :parent_id, :path, :depth)");
      $stmt->execute([
        ':name' => $name,
        ':parent_id' => $parentId,
        ':path' => $path,
        ':depth' => $depth
      ]);

      return (int)$this->db->lastInsertId();
    }

    /**
      * Obtener todos los descendientes de una persona
    */
    public function getDescendants(int $id): array {
      $stmt = $this->db->prepare("SELECT * FROM persons WHERE path LIKE CONCAT('%/', :id, '/%') OR path LIKE CONCAT(:id, '/%')");
      $stmt->execute([':id' => $id]);
      return $stmt->fetchAll();
    }

    /**
      * Eliminar una persona y su subárbol
    */
    public function deleteWithSubtree(int $id): void {
      $this->db->beginTransaction();
      
      // Verificar existencia activa
      $stmt = $this->db->prepare("SELECT id, path FROM persons WHERE id = :id AND deleted_at IS NULL");
      $stmt->execute([':id' => $id]);
      $person = $stmt->fetch();

      if (!$person) {
          $this->db->rollBack();
          throw new \Exception("Persona no encontrada o ya eliminada");
      }

      // 2) Construir patrones según cómo guardes path
      $pExact = '/' . $id . '/';          // ej: "/1/"
      $pEnd   = '%/' . $id;               // termina en "/1"
      $pLike  = '%/' . $id . '/%';        // contiene "/1/" en medio

      // Si la DB el path no lleva slash inicial o lleva sin trailing, se puede añadir otro patrón:
      $pAlt1 = $id . '/%';                // ej: "1/..." por si guardas "1/2/3"
      $pAlt2 = '%' . $id . '%';           // fallback amplio (usar con cuidado)

      $sql = "
          UPDATE persons
          SET deleted_at = NOW()
          WHERE id = :id
            OR path = :pExact
            OR path LIKE :pLike
            OR path LIKE :pEnd
            OR path LIKE :pAlt1
      ";

      $stmt = $this->db->prepare($sql);
      $stmt->execute([
          ':id' => $id,
          ':pExact' => $pExact,
          ':pLike' => $pLike,
          ':pEnd' => $pEnd,
          ':pAlt1' => $pAlt1
      ]);

      $affected = $stmt->rowCount();
      $this->db->commit();

      if ($affected === 0) {
          throw new \Exception("No se encontraron nodos para eliminar (revisa patrón de path)");
      }
    }

    /**
      * Mover un subárbol a otro padre
    */
    public function moveSubtree(int $personId, int $newParentId): void {
      $stmt = $this->db->prepare("SELECT path, depth FROM persons WHERE id = :id");
      $stmt->execute([':id' => $newParentId]);
      $newParent = $stmt->fetch();

      if (!$newParent) throw new Exception("Nueva persona no encontrada");

      $newPath = $newParent['path'] . '/' . $newParentId;
      $newDepth = $newParent['depth'] + 1;

      $stmt = $this->db->prepare("UPDATE persons SET parent_id = :new_parent, path = :path, depth = :depth WHERE id = :id");
      $stmt->execute([
        ':new_parent' => $newParentId,
        ':path' => $newPath,
        ':depth' => $newDepth,
        ':id' => $personId
      ]);
    }

    /**
      * Calcular profundidad máxima
    */
    public function getMaxDepth(): int {
      $stmt = $this->db->query("SELECT MAX(depth) AS max_depth FROM persons WHERE deleted_at IS NULL");
      $row = $stmt->fetch();
      return (int)($row['max_depth'] ?? 0);
    }

    /**
      * DFS (recorrido en profundidad)
      * DFS (Depth-First Search) → Recorre en profundidad: va lo más abajo posible antes de retroceder.
    */
    public function dfs(int $rootId): array {
      $result = [];
      $stack = [$rootId];

      while (!empty($stack)) {
        $id = array_pop($stack);
        $stmt = $this->db->prepare("SELECT * FROM persons WHERE id = :id AND deleted_at IS NULL");
        $stmt->execute([':id' => $id]);
        $person = $stmt->fetch();
        if ($person) {
          $result[] = $person;
          $stmt = $this->db->prepare("SELECT id FROM persons WHERE parent_id = :id AND deleted_at IS NULL");
          $stmt->execute([':id' => $id]);
          $children = $stmt->fetchAll(PDO::FETCH_COLUMN);
          $stack = array_merge($stack, $children);
        }
      }

      return $result;
    }

    /**
      * BFS (recorrido en anchura)
      * BFS (Breadth-First Search) → Recorre por niveles: primero todos los hijos, luego los nietos, etc.
    */
    public function bfs(int $rootId): array {
      $result = [];
      $queue = [$rootId];

      while (!empty($queue)) {
        $id = array_shift($queue);
        $stmt = $this->db->prepare("SELECT * FROM persons WHERE id = :id AND deleted_at IS NULL");
        $stmt->execute([':id' => $id]);
        $person = $stmt->fetch();
        if ($person) {
          $result[] = $person;
          $stmt = $this->db->prepare("SELECT id FROM persons WHERE parent_id = :id AND deleted_at IS NULL");
          $stmt->execute([':id' => $id]);
          $children = $stmt->fetchAll(PDO::FETCH_COLUMN);
          $queue = array_merge($queue, $children);
        }
      }

      return $result;
    }

    public function search(string $q, int $limit = 10, int $offset = 0): array
    {
        // Usamos LIKE seguro con parámetros
        $like = '%' . mb_strtolower($q) . '%';

        // Buscamos por name (case-insensitive) — usaremos LOWER() en DB para compatibilidad
        $sql = "
            SELECT id, name, parent_id, path, depth
            FROM persons
            WHERE deleted_at IS NULL
              AND LOWER(name) LIKE :like
            ORDER BY depth ASC, name ASC
            LIMIT :limit OFFSET :offset
        ";

        $stmt = $this->db->prepare($sql);
        // PDO no permite bindParam con nombres para LIMIT/OFFSET en algunos drivers; usamos bindValue con tipos
        $stmt->bindValue(':like', $like, PDO::PARAM_STR);
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
      * Número total de la búsqueda
    */
    public function countSearch(string $q): int
    {
        $like = '%' . mb_strtolower($q) . '%';
        $sql = "SELECT COUNT(*) as c FROM persons WHERE deleted_at IS NULL AND LOWER(name) LIKE :like";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':like' => $like]);
        $row = $stmt->fetch();
        return (int)($row['c'] ?? 0);
    }

}
