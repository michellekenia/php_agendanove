<?php

/**
 * Autoloader do sistema
 * Arquivo: includes/autoloader.php
 * 
 * Carrega automaticamente as classes quando necessário
 */

/**
 * Função autoloader personalizada
 */
function autoloadClasses($className) {
    $classFile = CLASSES_PATH . '/' . $className . '.php';
    
    if (file_exists($classFile)) {
        require_once $classFile;
        return true;
    }
    
    return false;
}

// Registra o autoloader
spl_autoload_register('autoloadClasses');

/**
 * Carrega dados mockados
 */
class DataLoader {
    
    /**
     * Carrega dados de usuários mockados
     */
    public static function loadUsuarios() {
        $dataFile = DATA_PATH . '/usuarios_mock.php';
        if (file_exists($dataFile)) {
            return require $dataFile;
        }
        return ['clientes' => [], 'administradores' => []];
    }
    
    /**
     * Carrega dados de filmes mockados
     */
    public static function loadFilmes() {
        $dataFile = DATA_PATH . '/filmes_mock.php';
        if (file_exists($dataFile)) {
            return require $dataFile;
        }
        return [];
    }
    
    /**
     * Carrega configurações do sistema
     */
    public static function loadConfig() {
        $configFile = ROOT_PATH . '/config/config.php';
        if (file_exists($configFile)) {
            return require $configFile;
        }
        return [];
    }
}

?>
