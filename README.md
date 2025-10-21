# 🧬 Árbol Genealógico Dinámico — PHP 8.2 + MySQL + JWT

Este proyecto implementa un **sistema backend en PHP** para gestionar un **árbol genealógico dinámico**, aplicando buenas prácticas, arquitectura limpia, seguridad mediante **JWT** y soporte para miles de nodos.

---

## 🚀 Características Principales

- CRUD completo de personas en un árbol genealógico.
- Relaciones dinámicas entre padre e hijo.
- Eliminación de subárboles.
- Movimiento completo de subárboles a otro padre.
- Recorridos del árbol en **profundidad (DFS)** y **anchura (BFS)**.
- Autenticación con **JWT** (registro y login).
- Estructura modular: **MVC + Router + Middleware + Logger**.
- Compatible con **PHP 8.2+** y **MySQL 8+**.

---

## 🧱 Requisitos

| Requisito | Versión recomendada | Detalle |
|------------|---------------------|-----------------|
| PHP | 8.2 o superior |  |
| MySQL | 8.0 o superior |  |
| Composer | Última versión | (Opcional) |
| Postman | Para pruebas de endpoints |  |

---

## 📂 Estructura del Proyecto
```shell
familytree/
├── controllers/
│ ├── PeopleController.php
│ └── AuthController.php
├── core/
│ ├── Middleware
│     ├── AuthMiddleware.php
│     └── Logger.php
│ ├── Auth.php
│ ├── Config.php
│ ├── Connection.php
│ └── Router.php
├── logs/
│ └── app.log
├── models/
│ ├── PersonModel.php
│ └── UserModel.php
├── public/
│ └── index.php
├── routes/
│ └── api.php
├── services/
│ └── TreeService.php
├── sql/
│ └── schema.sql
├── test/
│ └── test_connection.php
└── README.md
```
---

## 🧩 Base de Datos

Se deja el schema.sql en la carpeta "sql" en el directorio raiz del proyecto

---

## ⚙️ Instalación y Configuración
1️⃣ <b>Clonar el repositorio</b>

```shell
git clone https://github.com/gerssonoliva/familytree-php.git
cd familytree-php
```

2️⃣ <b>Configurar la conexión a la base de datos</b>

Edita el archivo <i>/core/Config.php</i>:
```php
define("SERVIDOR_BD", "localhost");
define("USUARIO_BD", "root");
define("CLAVE_BD", "");
define("PUERTO_BD", "3306");
define("NOMBRE_BD", "familytree_db");
define("CHARSET", "utf8mb4");
```

3️⃣ <b>Probar conexión</b>

Ubicar el archivo: <i>/test/test_connection.php</i>:

Ejecuta en consola:

```shell
php test_db_connection.php
```

Si todo está correcto verás:

```shell
Conexión exitosa a la base de datos.
Base de datos: familytree_db
Versión MySQL: 8.0.x
```

---

## 🧠 Levantar el servidor local

Desde la raíz del proyecto, ejecuta:

```shell
php -S localhost:8000 -t public
```

Verás:

```shell
PHP 8.2 Development Server (http://localhost:8000) started
```

Tu API estará disponible en:

```shell
http://localhost:8000/api/
```

---

## 🔐 Autenticación

📍 Registro de usuario

Endpoint: POST /api/auth/register

Body (JSON):

```json
{
  "name": "Gerson Oliva",
  "email": "gerssonoliva@gmail.com",
  "password": "123456"
}
```

📍 Login de usuario

Endpoint: POST /api/auth/login

Body (JSON):

```json
{
  "email": "gerssonoliva@gmail.com",
  "password": "123456"
}
```

---

## ✅ Pruebas iniciales en Postman

📍 <b>Agregar persona</b>

Endpoint: POST /api/people

Body (JSON):

```json
{
  "name": "PADRE SIN PARENT",
  "parent_id": null
}

{
  "name": "Juan Perez",
  "parent_id": 1
}
```

📍 <b>Recorrido DFS y BFS</b>

```shell
GET /api/people/1/dfs
GET /api/people/1/bfs
```

📍 <b>Eliminar persona y subárbol</b>

Endpoint: DELETE /api/people/3

Body (JSON):

```json
{
  "name": "PADRE SIN PARENT",
  "parent_id": null
}

{
  "name": "Juan Perez",
  "parent_id": 1
}
```

📍 <b>Mover subárbol</b>

Endpoint: PUT /api/people/move

Body (JSON):

```json
{
  "person_id": 5, // ID de la persona a mover
  "new_parent_id": 4 // Nuevo ID del padre
}
```

---

## 🧠 Tecnologías utilizadas

PHP 8.2

MySQL 8

JWT (Firebase PHP JWT)

Arquitectura MVC modular

Logger personalizado

Postman (para testing)