CREATE TABLE IF NOT EXISTS users (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  -- Se guarda siempre en minúsculas: el usuario no distingue mayúsculas.
  username TEXT NOT NULL UNIQUE,
  password_hash TEXT NOT NULL,
  created_at TEXT NOT NULL DEFAULT (datetime('now'))
);

CREATE TABLE IF NOT EXISTS noticias (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  titulo TEXT NOT NULL,
  titulo_en TEXT NOT NULL DEFAULT '',
  extracto TEXT NOT NULL DEFAULT '',
  extracto_en TEXT NOT NULL DEFAULT '',
  contenido TEXT NOT NULL DEFAULT '',
  contenido_en TEXT NOT NULL DEFAULT '',
  imagen TEXT NOT NULL DEFAULT '',
  categoria TEXT NOT NULL DEFAULT '',
  estado TEXT NOT NULL DEFAULT 'draft' CHECK (estado IN ('draft', 'published')),
  autor_id INTEGER,
  vistas INTEGER NOT NULL DEFAULT 0,
  created_at TEXT NOT NULL DEFAULT (datetime('now')),
  updated_at TEXT NOT NULL DEFAULT (datetime('now')),
  published_at TEXT,
  FOREIGN KEY (autor_id) REFERENCES users(id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS productos (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  nombre TEXT NOT NULL,
  nombre_en TEXT NOT NULL DEFAULT '',
  descripcion TEXT NOT NULL DEFAULT '',
  descripcion_en TEXT NOT NULL DEFAULT '',
  imagen TEXT NOT NULL DEFAULT '',
  ficha_tecnica TEXT NOT NULL DEFAULT '',
  nota_blog TEXT NOT NULL DEFAULT '',
  -- Catálogo Pharma / VetPharma / Suplementos (vacíos en Nutrición Animal):
  -- nombre_comercial = "Título para desplegable" de la planilla;
  -- representada     = marca/proveedor ("Representada / Otros");
  -- categoria        = categoría del filtro lateral (Excipientes, APIs, Vitaminas...);
  -- subgrupo         = encabezado dentro de la categoría (grupo terapéutico de
  --                    los APIs, tipo de vitamina). Se validan en PHP, no con
  --                    CHECK, para sumar categorías sin reconstruir la tabla.
  nombre_comercial TEXT NOT NULL DEFAULT '',
  nombre_comercial_en TEXT NOT NULL DEFAULT '',
  representada TEXT NOT NULL DEFAULT '',
  categoria TEXT NOT NULL DEFAULT '',
  subgrupo TEXT NOT NULL DEFAULT '',
  area_negocio TEXT NOT NULL CHECK (area_negocio IN ('Nutricion Animal', 'Pharma', 'VetPharma', 'Suplementos')),
  estado TEXT NOT NULL DEFAULT 'draft' CHECK (estado IN ('draft', 'published')),
  -- Checklist de contenido que viene de la planilla (NULL = sin dato).
  tiene_imagen INTEGER,
  tiene_ficha INTEGER,
  tiene_blog INTEGER,
  producto_terminado INTEGER,
  -- Nota "REPLICAR EN ..." de la planilla: instrucción de carga, no una categoría.
  nota_replicar TEXT NOT NULL DEFAULT '',
  -- Procedencia del registro, ej. 'import:AVES'. Vacío = cargado a mano.
  origen TEXT NOT NULL DEFAULT '',
  created_at TEXT NOT NULL DEFAULT (datetime('now')),
  updated_at TEXT NOT NULL DEFAULT (datetime('now'))
);

-- Un producto vive en N especies. Catálogo único: aplica por igual a
-- Nutrición Animal, Pharma y VetPharma.
CREATE TABLE IF NOT EXISTS producto_especies (
  producto_id INTEGER NOT NULL REFERENCES productos(id) ON DELETE CASCADE,
  especie TEXT NOT NULL CHECK (especie IN ('Aves', 'Porcinos', 'Ganadería', 'Mascotas',
                                           'Lechería', 'Equinos', 'Ovinos')),
  PRIMARY KEY (producto_id, especie)
);

-- Países en los que se comercializa un producto (Pharma / VetPharma /
-- Suplementos). "TODOS" en la planilla = una fila por cada país.
CREATE TABLE IF NOT EXISTS producto_paises (
  producto_id INTEGER NOT NULL REFERENCES productos(id) ON DELETE CASCADE,
  pais TEXT NOT NULL CHECK (pais IN ('Uruguay', 'Argentina', 'Paraguay')),
  PRIMARY KEY (producto_id, pais)
);

CREATE TABLE IF NOT EXISTS tutoriales (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  titulo TEXT NOT NULL,
  titulo_en TEXT NOT NULL DEFAULT '',
  descripcion TEXT NOT NULL DEFAULT '',
  descripcion_en TEXT NOT NULL DEFAULT '',
  youtube_url TEXT NOT NULL DEFAULT '',
  youtube_id TEXT NOT NULL DEFAULT '',
  estado TEXT NOT NULL DEFAULT 'draft' CHECK (estado IN ('draft', 'published')),
  autor_id INTEGER,
  vistas INTEGER NOT NULL DEFAULT 0,
  created_at TEXT NOT NULL DEFAULT (datetime('now')),
  updated_at TEXT NOT NULL DEFAULT (datetime('now')),
  published_at TEXT,
  FOREIGN KEY (autor_id) REFERENCES users(id) ON DELETE SET NULL
);

CREATE INDEX IF NOT EXISTS idx_noticias_estado ON noticias(estado);
CREATE INDEX IF NOT EXISTS idx_tutoriales_estado ON tutoriales(estado);
CREATE INDEX IF NOT EXISTS idx_productos_estado ON productos(estado);
CREATE INDEX IF NOT EXISTS idx_productos_area ON productos(area_negocio);
CREATE INDEX IF NOT EXISTS idx_productos_categoria ON productos(area_negocio, categoria);
CREATE INDEX IF NOT EXISTS idx_producto_especies_especie ON producto_especies(especie);
CREATE INDEX IF NOT EXISTS idx_producto_paises_pais ON producto_paises(pais);

-- Identidad de un producto: mismo nombre + nombre comercial + representada +
-- área es la misma ficha. En Nutrición los dos del medio quedan vacíos, así
-- que sigue siendo (nombre, área). En Pharma el compuesto solo se repite (ej.
-- "Grasa dura" con 13 nombres comerciales distintos). Permite que las
-- importaciones sean idempotentes (re-correrlas no duplica).
CREATE UNIQUE INDEX IF NOT EXISTS idx_productos_unico
  ON productos(nombre, nombre_comercial, representada, area_negocio);
