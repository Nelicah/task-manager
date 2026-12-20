<?php
require_once 'api/config.php';

echo "<h1>Setup Database</h1>";

try {
  $conn = conectarDB();
  echo "<p>✅ Conexión exitosa</p>";

  $sql = "CREATE TABLE IF NOT EXISTS tasks (
        id SERIAL PRIMARY KEY,
        usuario_id INTEGER NOT NULL DEFAULT 0,
        title VARCHAR(100) NOT NULL,
        description TEXT,
        priority VARCHAR(10) NOT NULL DEFAULT 'media'
            CHECK (priority IN ('baja', 'media', 'alta')),
        due_date DATE NULL,
        completed SMALLINT NOT NULL DEFAULT 0 CHECK (completed IN (0, 1)),
        created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
    )";

  $conn->exec($sql);
  echo "<p>✅ Tabla 'tasks' creada correctamente</p>";

  $conn->exec("ALTER TABLE tasks ADD COLUMN IF NOT EXISTS usuario_id INTEGER NOT NULL DEFAULT 0");
  $conn->exec("CREATE INDEX IF NOT EXISTS idx_priority ON tasks (priority)");
  $conn->exec("CREATE INDEX IF NOT EXISTS idx_completed ON tasks (completed)");
  $conn->exec("CREATE INDEX IF NOT EXISTS idx_due_date ON tasks (due_date)");
  echo "<p>✅ Índices de tareas configurados</p>";

  $sql2 = "CREATE TABLE IF NOT EXISTS usuarios (
    id SERIAL PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
  )";

  $conn->exec($sql2);
  echo "<p>✅ Tabla 'usuarios' creada correctamente</p>";

  echo "<p><strong>Base de datos configurada correctamente!</strong></p>";
  echo "<p><a href='index.php'>Ir a la aplicación →</a></p>";
} catch (PDOException $e) {
  echo "<p>❌ Error: " . $e->getMessage() . "</p>";
}
