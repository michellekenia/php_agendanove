<?php

/**
 * Utilitários do sistema
 * Arquivo: includes/utils.php
 * 
 * Funções auxiliares para formatação e display
 */

/**
 * Classe com utilitários para o sistema
 */
class Utils {
    
    /**
     * Formata timestamp para exibição
     */
    public static function formatDate($timestamp, $format = DATE_FORMAT) {
        return date($format, $timestamp);
    }
    
    /**
     * Gera card HTML para usuário
     */
    public static function renderUserCard($usuario) {
        $html = '<div class="user-card">';
        $html .= '<h3>' . $usuario->getTipoUsuario() . ': ' . htmlspecialchars($usuario->getNome()) . '</h3>';
        $html .= '<div class="user-info">' . htmlspecialchars($usuario) . '</div>';
        
        $html .= '<div class="permissions">';
        $html .= '<strong>🔐 Permissões:</strong><br>';
        $html .= htmlspecialchars(implode(' | ', $usuario->getPermissoes()));
        $html .= '</div>';
        
        // Informações específicas por tipo
        if ($usuario instanceof Cliente) {
            $perfil = $usuario->visualizarPerfil();
            $html .= '<p><strong>Gêneros Preferidos:</strong> ' . htmlspecialchars(implode(', ', $perfil['preferencias_genero'])) . '</p>';
        }
        
        if ($usuario instanceof Administrador) {
            $html .= '<p><strong>Nível:</strong> ' . htmlspecialchars($usuario->getNivelPermissao()) . '</p>';
            $html .= '<p><strong>Último Login:</strong> ' . htmlspecialchars($usuario->getUltimoLogin()) . '</p>';
        }
        
        $html .= '</div>';
        return $html;
    }
    
    /**
     * Gera card HTML para filme
     */
    public static function renderMovieCard($filme) {
        $html = '<div class="movie-card">';
        $html .= '<h4>🎭 ' . htmlspecialchars($filme['titulo']) . ' (' . $filme['ano'] . ')</h4>';
        $html .= '<p><strong>Gênero:</strong> ' . htmlspecialchars($filme['genero']) . '</p>';
        $html .= '<p><strong>Descrição:</strong> ' . htmlspecialchars($filme['descricao']) . '</p>';
        $html .= '<p><strong>ID:</strong> ' . $filme['id'] . ' | <strong>Cadastrado em:</strong> ' . self::formatDate($filme['data_cadastro']) . '</p>';
        $html .= '</div>';
        return $html;
    }
    
    /**
     * Gera estrelas para avaliação
     */
    public static function renderStars($rating, $maxStars = 5) {
        $html = '';
        for ($i = 1; $i <= $maxStars; $i++) {
            $html .= ($i <= $rating) ? '⭐' : '☆';
        }
        return $html;
    }
    
    /**
     * Gera card de estatística
     */
    public static function renderStatCard($value, $label) {
        $html = '<div class="stat-card">';
        $html .= '<h3>' . $value . '</h3>';
        $html .= '<p>' . htmlspecialchars($label) . '</p>';
        $html .= '</div>';
        return $html;
    }
    
    /**
     * Gera mensagem de sucesso
     */
    public static function renderSuccess($message) {
        return '<div class="success">✅ ' . htmlspecialchars($message) . '</div>';
    }
    
    /**
     * Gera mensagem de erro
     */
    public static function renderError($message) {
        return '<div class="error">❌ ' . htmlspecialchars($message) . '</div>';
    }
    
    /**
     * Gera seção HTML
     */
    public static function renderSection($title, $content) {
        $html = '<div class="section">';
        $html .= '<h2>' . htmlspecialchars($title) . '</h2>';
        $html .= $content;
        $html .= '</div>';
        return $html;
    }
    
    /**
     * Sanitiza string para output HTML
     */
    public static function sanitize($string) {
        return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
    }
    
    /**
     * Debug helper - só mostra em modo desenvolvimento
     */
    public static function debug($data, $label = 'Debug') {
        if (defined('DEBUG_MODE') && DEBUG_MODE) {
            echo '<div style="background: #f5f5f5; padding: 10px; margin: 10px 0; border-radius: 4px; border-left: 4px solid #666;">';
            echo '<strong>' . $label . ':</strong><br>';
            echo '<pre>' . print_r($data, true) . '</pre>';
            echo '</div>';
        }
    }
}

?>
