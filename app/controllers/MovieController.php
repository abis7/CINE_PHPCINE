<?php
namespace App\Controllers;
use App\Models\MovieModel;

class MovieController {
    
    // Listar todas las películas
    public static function getAllMovies($data) {
        echo json_encode(MovieModel::getAllMovies());
    }
    
    // Obtener una película específica
    public static function getMovieById($data) {
        if (!isset($data['id'])) {
            echo json_encode(['error' => true, 'msg' => 'missing_movie_id']);
            return;
        }
        echo json_encode(MovieModel::getMovieById($data['id']));
    }
    
    // Crear nueva película
    public static function createMovie($data) {
        $required = ['titulo', 'director', 'anio', 'duracion_minutos', 'genero', 'usuario_registro'];
        foreach ($required as $field) {
            if (!isset($data[$field]) || empty($data[$field])) {
                echo json_encode(['error' => true, 'msg' => 'missing_required_field: ' . $field]);
                return;
            }
        }
        
        echo json_encode(MovieModel::createMovie(
            $data['titulo'],
            $data['director'],
            $data['anio'],
            $data['duracion_minutos'],
            $data['genero'],
            $data['calificacion'] ?? null,
            $data['sinopsis'] ?? null,
            $data['pais_origen'] ?? null,
            $data['fecha_estreno'] ?? null,
            $data['usuario_registro']
        ));
    }
    
    // Actualizar película
    public static function updateMovie($data) {
        if (!isset($data['id'])) {
            echo json_encode(['error' => true, 'msg' => 'missing_movie_id']);
            return;
        }
        
        $required = ['titulo', 'director', 'anio', 'duracion_minutos', 'genero'];
        foreach ($required as $field) {
            if (!isset($data[$field]) || empty($data[$field])) {
                echo json_encode(['error' => true, 'msg' => 'missing_required_field: ' . $field]);
                return;
            }
        }
        
        echo json_encode(MovieModel::updateMovie(
            $data['id'],
            $data['titulo'],
            $data['director'],
            $data['anio'],
            $data['duracion_minutos'],
            $data['genero'],
            $data['calificacion'] ?? null,
            $data['sinopsis'] ?? null,
            $data['pais_origen'] ?? null,
            $data['fecha_estreno'] ?? null
        ));
    }
    
    // Eliminar película
    public static function deleteMovie($data) {
        if (!isset($data['id'])) {
            echo json_encode(['error' => true, 'msg' => 'missing_movie_id']);
            return;
        }
        echo json_encode(MovieModel::deleteMovie($data['id']));
    }
}
