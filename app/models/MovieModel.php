<?php
namespace App\Models;
use App\Services\MovieService;
use Config\utils\utils;

class MovieModel {
    
    // Obtener todas las películas
    public static function getAllMovies() {
        return MovieService::getAllMovies();
    }
    
    // Obtener una película por ID
    public static function getMovieById($id) {
        return MovieService::getMovieById($id);
    }
    
    // Crear nueva película
    public static function createMovie(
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
        // Generar UUID para la película
        $id = utils::generateUUID();
        
        // Validar calificación si se proporciona
        if ($calificacion !== null) {
            $calificacion = floatval($calificacion);
            if ($calificacion < 0 || $calificacion > 10) {
                return ['error' => true, 'msg' => 'invalid_rating_range'];
            }
        }
        
        return MovieService::createMovie(
            $id,
            $titulo,
            $director,
            intval($anio),
            intval($duracion_minutos),
            $genero,
            $calificacion,
            $sinopsis,
            $pais_origen,
            $fecha_estreno,
            $usuario_registro
        );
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
        // Validar calificación si se proporciona
        if ($calificacion !== null) {
            $calificacion = floatval($calificacion);
            if ($calificacion < 0 || $calificacion > 10) {
                return ['error' => true, 'msg' => 'invalid_rating_range'];
            }
        }
        
        return MovieService::updateMovie(
            $id,
            $titulo,
            $director,
            intval($anio),
            intval($duracion_minutos),
            $genero,
            $calificacion,
            $sinopsis,
            $pais_origen,
            $fecha_estreno
        );
    }
    
    // Eliminar película
    public static function deleteMovie($id) {
        return MovieService::deleteMovie($id);
    }
}
