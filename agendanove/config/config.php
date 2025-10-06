<?php

/**
 * Arquivo de configuração principal
 * Arquivo: config/config.php
 * 
 * Centraliza todas as configurações do sistema
 */

// Proteção contra carregamento múltiplo
if (defined('CONFIG_LOADED')) {
    return;
}
define('CONFIG_LOADED', true);

// Configurações do sistema
if (!defined('APP_NAME')) define('APP_NAME', 'Plataforma de Catálogo de Filmes');
if (!defined('APP_VERSION')) define('APP_VERSION', '1.0.0');
if (!defined('APP_ENV')) define('APP_ENV', 'development'); // development, production

// Caminhos do sistema
if (!defined('ROOT_PATH')) define('ROOT_PATH', dirname(__DIR__));
if (!defined('CLASSES_PATH')) define('CLASSES_PATH', ROOT_PATH . '/classes');
if (!defined('DATA_PATH')) define('DATA_PATH', ROOT_PATH . '/data');
if (!defined('INCLUDES_PATH')) define('INCLUDES_PATH', ROOT_PATH . '/includes');

// Configurações de exibição
if (!defined('TIMEZONE')) define('TIMEZONE', 'America/Sao_Paulo');
if (!defined('DATE_FORMAT')) define('DATE_FORMAT', 'd/m/Y H:i:s');
if (!defined('LANGUAGE')) define('LANGUAGE', 'pt-BR');

// Configurações de segurança
if (!defined('PASSWORD_MIN_LENGTH')) define('PASSWORD_MIN_LENGTH', 6);
if (!defined('SESSION_TIMEOUT')) define('SESSION_TIMEOUT', 3600); // 1 hora em segundos

// Configurações de desenvolvimento
if (!defined('DEBUG_MODE')) define('DEBUG_MODE', true);
if (!defined('SHOW_ERRORS')) define('SHOW_ERRORS', true);

// Configurações padrão do sistema
$systemConfig = [
    'default_user_status' => true,
    'default_admin_level' => 'Admin',
    'max_login_attempts' => 3,
    'rating_scale' => [1, 2, 3, 4, 5], // Escala de avaliação
    'available_genres' => [
        'Ação',
        'Aventura', 
        'Animação',
        'Comédia',
        'Drama',
        'Ficção Científica',
        'Romance',
        'Suspense',
        'Thriller',
        'Terror'
    ]
];

// Configuração de timezone
date_default_timezone_set(TIMEZONE);

// Configuração de erros para desenvolvimento
if (APP_ENV === 'development' && SHOW_ERRORS) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
}

return $systemConfig;

?>
