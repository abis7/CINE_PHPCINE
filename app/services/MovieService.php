<?php
namespace App\Services;
use Config\database\Methods;

class MovieService {
    
    // Obtener todas las películas con información del usuario que la registró
    public static function getAllMovies() {
        $sql = (object) [
            'query' => "SELECT 
                p.id,
                p.titulo,
                p.director,
                p.anio,
                p.duracion_minutos,
                p.genero,
                p.calificacion,
                p.sinopsis,
                p.pais_origen,
                p.fecha_estreno,
                p.usuario_registro,
                p.fecha_registro,
                p.fecha_actualizacion
            FROM peliculas p
            ORDER BY p.fecha_registro DESC",
            'params' => []
        ];
        
        return Methods::query($sql);
    }
    
    // Obtener una película por ID
    public static function getMovieById($id) {
        $sql = (object) [
            'query' => "SELECT * FROM peliculas WHERE id = ?",
            'params' => [$id]
        ];
        
        return Methods::query_one($sql);
    }
    
    // Crear nueva película
    public static function createMovie(
        $id,
        $titulo,
        $director,
        $anio,
        $duracion_minutos,
        $genero,
        $calificacion,
        $sinopsis,
        $pais_origen,
        $fecha_estreno,
        $usuario_registro
    ) {
        $sql = (object) [
            'query' => "INSERT INTO peliculas (
                id, 
                titulo, 
                director, 
                anio, 
                duracion_minutos, 
                genero, 
                calificacion, 
                sinopsis, 
                pais_origen, 
                fecha_estreno, 
                usuario_registro,
                fecha_registro,
                fecha_actualizacion
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())",
            'params' => [
                $id,
                $titulo,
                $director,
                $anio,
                $duracion_minutos,
                $genero,
                $calificacion,
                $sinopsis,
                $pais_origen,
                $fecha_estreno,
                $usuario_registro
            ]
        ];
        
        return Methods::save($sql);
    }
    
    // Actualizar película
    public static function updateMovie(
        $id,
        $titulo,
        $director,
        $anio,
        $duracion_minutos,
        $genero,
        $calificacion,
        $sinopsis,
        $pais_origen,
        $fecha_estreno
    ) {
        $sql = (object) [
            'query' => "UPDATE peliculas SET 
                titulo = ?,
                director = ?,
                anio = ?,
                duracion_minutos = ?,
                genero = ?,
                calificacion = ?,
                sinopsis = ?,
                pais_origen = ?,
                fecha_estreno = ?,
                fecha_actualizacion = NOW()
            WHERE id = ?",
            'params' => [
                $titulo,
                $director,
                $anio,
                $duracion_minutos,
                $genero,
                $calificacion,
                $sinopsis,
                $pais_origen,
                $fecha_estreno,
                $id
            ]
        ];
        
        return Methods::save($sql);
    }
    
    // Eliminar película
    public static function deleteMovie($id) {
        $sql = (object) [
            'query' => "DELETE FROM peliculas WHERE id = ?",
            'params' => [$id]
        ];
        
        return Methods::save($sql);
    }
}