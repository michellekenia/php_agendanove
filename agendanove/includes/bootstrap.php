<?php

/**
 * Inicializador do sistema
 * Arquivo: includes/bootstrap.php
 * 
 * Prepara o ambiente e popula o sistema com dados mockados
 */

/**
 * Classe responsável por inicializar o sistema
 */
class SystemBootstrap {
    
    private static $usuarios = [];
    private static $filmes = [];
    private static $config = [];
    private static $initialized = false;
    
    /**
     * Inicializa o sistema completo
     */
    public static function init() {
        if (self::$initialized) {
            return;
        }
        
        // Carrega configurações
        self::$config = DataLoader::loadConfig();
        
        // Popula usuários mockados
        self::populateUsuarios();
        
        // Popula filmes mockados
        self::populateFilmes();
        
        self::$initialized = true;
        
        if (defined('DEBUG_MODE') && DEBUG_MODE) {
            echo '<div style="background: #e3f2fd; padding: 10px; margin: 10px 0; border-radius: 4px; border-left: 4px solid #2196f3;">';
            echo '🚀 <strong>Sistema inicializado:</strong> ';
            echo count(self::$usuarios) . ' usuários, ';
            echo count(self::$filmes) . ' filmes carregados';
            echo '</div>';
        }
    }
    
    /**
     * Popula o sistema com usuários mockados
     */
    private static function populateUsuarios() {
        $dadosUsuarios = DataLoader::loadUsuarios();
        
        // Cria clientes
        foreach ($dadosUsuarios['clientes'] as $dadosCliente) {
            try {
                $cliente = new Cliente(
                    $dadosCliente['nome'],
                    $dadosCliente['email'],
                    $dadosCliente['senha'],
                    $dadosCliente['preferencias_genero']
                );
                self::$usuarios[] = $cliente;
            } catch (Exception $e) {
                if (defined('DEBUG_MODE') && DEBUG_MODE) {
                    echo '<div style="background: #ffebee; padding: 8px; margin: 5px 0; border-radius: 4px; color: #c62828;">';
                    echo '⚠️ Erro ao criar cliente ' . $dadosCliente['nome'] . ': ' . $e->getMessage();
                    echo '</div>';
                }
            }
        }
        
        // Cria administradores
        foreach ($dadosUsuarios['administradores'] as $dadosAdmin) {
            try {
                $admin = new Administrador(
                    $dadosAdmin['nome'],
                    $dadosAdmin['email'],
                    $dadosAdmin['senha'],
                    $dadosAdmin['nivel_permissao']
                );
                self::$usuarios[] = $admin;
            } catch (Exception $e) {
                if (defined('DEBUG_MODE') && DEBUG_MODE) {
                    echo '<div style="background: #ffebee; padding: 8px; margin: 5px 0; border-radius: 4px; color: #c62828;">';
                    echo '⚠️ Erro ao criar admin ' . $dadosAdmin['nome'] . ': ' . $e->getMessage();
                    echo '</div>';
                }
            }
        }
    }
    
    /**
     * Popula o sistema com filmes mockados
     */
    private static function populateFilmes() {
        $dadosFilmes = DataLoader::loadFilmes();
        
        // Encontra um administrador para adicionar os filmes
        $admin = self::getFirstAdmin();
        if (!$admin) {
            if (defined('DEBUG_MODE') && DEBUG_MODE) {
                echo '<div style="background: #fff3e0; padding: 8px; margin: 5px 0; border-radius: 4px; color: #f57c00;">';
                echo '⚠️ Nenhum administrador encontrado para adicionar filmes';
                echo '</div>';
            }
            return;
        }
        
        // Adiciona filmes ao catálogo
        foreach ($dadosFilmes as $dadosFilme) {
            $filmeId = $admin->adicionarFilme(
                $dadosFilme['titulo'],
                $dadosFilme['genero'],
                $dadosFilme['ano'],
                $dadosFilme['descricao']
            );
            self::$filmes[] = $filmeId;
        }
    }
    
    /**
     * Encontra o primeiro administrador disponível
     */
    private static function getFirstAdmin() {
        foreach (Usuario::getTodosUsuarios() as $usuario) {
            if ($usuario instanceof Administrador) {
                return $usuario;
            }
        }
        return null;
    }
    
    /**
     * Retorna estatísticas do sistema inicializado
     */
    public static function getStats() {
        $usuarios = Usuario::getTodosUsuarios();
        $clientes = array_filter($usuarios, function($u) { return $u instanceof Cliente; });
        $admins = array_filter($usuarios, function($u) { return $u instanceof Administrador; });
        
        return [
            'total_usuarios' => count($usuarios),
            'total_clientes' => count($clientes),
            'total_admins' => count($admins),
            'total_filmes' => count(Administrador::getTodosFilmes()),
            'sistema_inicializado' => self::$initialized,
            'config_carregada' => !empty(self::$config)
        ];
    }
    
    /**
     * Retorna as configurações carregadas
     */
    public static function getConfig() {
        return self::$config;
    }
    
    /**
     * Realiza login automático para demonstração
     */
    public static function getDemoLogin() {
        return [
            'cliente' => Usuario::login('maria@email.com', 'senha123'),
            'admin' => Usuario::login('admin@plataforma.com', 'admin123')
        ];
    }
}

?>
