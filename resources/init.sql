-- Base de datos para Películas (PostgreSQL)
CREATE DATABASE movies_db;

\c movies_db;

-- Tabla de películas
CREATE TABLE IF NOT EXISTS peliculas (
    id CHAR(36) PRIMARY KEY,
    titulo VARCHAR(200) NOT NULL,
    director VARCHAR(100) NOT NULL,
    anio INTEGER NOT NULL,
    duracion_minutos INTEGER NOT NULL,
    genero VARCHAR(50) NOT NULL,
    calificacion DECIMAL(2,1) CHECK (calificacion >= 0 AND calificacion <= 10),
    sinopsis TEXT,
    pais_origen VARCHAR(50),
    fecha_estreno DATE,
    usuario_registro CHAR(36) NOT NULL,
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    fecha_actualizacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE INDEX idx_titulo ON peliculas(titulo);
CREATE INDEX idx_usuario_registro ON peliculas(usuario_registro);
CREATE INDEX idx_genero ON peliculas(genero);

docker exec -it postgres_movies psql -U postgres -d movies_db
ver tablas movies_db=# \dt
\q
movies_db=# SELECT * FROM peliculas;

Probar endopints
curl -X POST http://localhost:8080/movies \
  -H "Content-Type: application/json" \
  -d '{
    "titulo": "Inception",
    "director": "Christopher Nolan",
    "anio": 2010,
    "duracion_minutos": 148,
    "genero": "Ciencia Ficción",
    "calificacion": 8.8,
    "sinopsis": "Un ladrón que roba secretos del subconsciente",
    "pais_origen": "Estados Unidos",
    "fecha_estreno": "2010-07-16",
    "usuario_registro": "user-123"
  }'

  lista
  curl http://localhost:8080/movies

  ver pelicula especifica
  curl http://localhost:8080/movies/4a9cfae8-0e74-4b2f-b502-d199c45ab56e

borrar
curl -X DELETE http://localhost:8080/movies/4a9cfae8-0e74-4b2f-b502-d199c45ab56e