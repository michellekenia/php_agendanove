<?php

// Inclui a classe pai
require_once 'Usuario.php';

/**
 * Classe Cliente - Usuário comum da plataforma de catálogo de filmes
 * Herda da classe abstrata Usuario
 * 
 * @author Coautoria - TCC Plataforma de Catálogo de Filmes
 * @version 1.0
 */
class Cliente extends Usuario {
    
    // Atributos específicos do Cliente
    private $preferenciasGenero;
    private $avaliacoes;
    private $filmesFavoritos;
    private $historicoAssistidos;
    
    // Array estático para armazenar avaliações (simula tabela de avaliações)
    private static $todasAvaliacoes = [];
    
    /**
     * Construtor da classe Cliente
     * 
     * @param string $nome Nome completo do cliente
     * @param string $email Email válido do cliente
     * @param string $senha Senha do cliente
     * @param array $preferenciasGenero Array com gêneros preferidos (opcional)
     */
    public function __construct($nome, $email, $senha, $preferenciasGenero = []) {
        // Chama o construtor da classe pai
        parent::__construct($nome, $email, $senha);
        
        // Inicializa atributos específicos do cliente
        $this->preferenciasGenero = is_array($preferenciasGenero) ? $preferenciasGenero : [];
        $this->avaliacoes = [];
        $this->filmesFavoritos = [];
        $this->historicoAssistidos = [];
    }
    
    // Implementação dos métodos abstratos da classe pai
    
    /**
     * Retorna o tipo de usuário
     * 
     * @return string Tipo do usuário
     */
    public function getTipoUsuario() {
        return "Cliente";
    }
    
    /**
     * Retorna as permissões do cliente
     * 
     * @return array Array com as permissões
     */
    public function getPermissoes() {
        return [
            'visualizar_filmes',
            'avaliar_filmes',
            'adicionar_favoritos',
            'editar_perfil',
            'visualizar_avaliacoes'
        ];
    }
    
    // Métodos para gerenciar preferências de gênero
    
    /**
     * Adiciona um gênero às preferências
     * 
     * @param string $genero Nome do gênero
     * @return bool True se adicionado com sucesso
     */
    public function adicionarPreferenciaGenero($genero) {
        if (!in_array($genero, $this->preferenciasGenero)) {
            $this->preferenciasGenero[] = $genero;
            return true;
        }
        return false; // Gênero já existe nas preferências
    }
    
    /**
     * Remove um gênero das preferências
     * 
     * @param string $genero Nome do gênero
     * @return bool True se removido com sucesso
     */
    public function removerPreferenciaGenero($genero) {
        $key = array_search($genero, $this->preferenciasGenero);
        if ($key !== false) {
            unset($this->preferenciasGenero[$key]);
            $this->preferenciasGenero = array_values($this->preferenciasGenero); // Reindexar array
            return true;
        }
        return false;
    }
    
    /**
     * Retorna as preferências de gênero
     * 
     * @return array Array com os gêneros preferidos
     */
    public function getPreferenciasGenero() {
        return $this->preferenciasGenero;
    }
    
    /**
     * Define todas as preferências de gênero
     * 
     * @param array $generos Array com os gêneros
     */
    public function setPreferenciasGenero($generos) {
        $this->preferenciasGenero = is_array($generos) ? $generos : [];
    }
    
    // Métodos para sistema de avaliações (1-5 estrelas)
    
    /**
     * Avalia um filme (escala 1-5 estrelas)
     * 
     * @param int $idFilme ID do filme
     * @param int $estrelas Nota de 1 a 5 estrelas
     * @param string $comentario Comentário opcional
     * @return bool True se avaliação foi salva com sucesso
     */
    public function avaliarFilme($idFilme, $estrelas, $comentario = '') {
        // Valida a nota (1-5 estrelas)
        if ($estrelas < 1 || $estrelas > 5) {
            return false;
        }
        
        // Cria a avaliação
        $avaliacao = [
            'usuario_id' => $this->getId(),
            'filme_id' => $idFilme,
            'estrelas' => $estrelas,
            'comentario' => $comentario,
            'data_avaliacao' => time()
        ];
        
        // Armazena na lista pessoal do usuário
        $this->avaliacoes[$idFilme] = $avaliacao;
        
        // Armazena no array estático global
        self::$todasAvaliacoes[] = $avaliacao;
        
        return true;
    }
    
    /**
     * Remove uma avaliação de filme
     * 
     * @param int $idFilme ID do filme
     * @return bool True se removida com sucesso
     */
    public function removerAvaliacao($idFilme) {
        if (isset($this->avaliacoes[$idFilme])) {
            unset($this->avaliacoes[$idFilme]);
            return true;
        }
        return false;
    }
    
    /**
     * Retorna a avaliação de um filme específico
     * 
     * @param int $idFilme ID do filme
     * @return array|null Array com a avaliação ou null se não encontrada
     */
    public function getAvaliacaoFilme($idFilme) {
        return isset($this->avaliacoes[$idFilme]) ? $this->avaliacoes[$idFilme] : null;
    }
    
    /**
     * Retorna todas as avaliações do cliente
     * 
     * @return array Array com todas as avaliações
     */
    public function getTodasAvaliacoes() {
        return $this->avaliacoes;
    }
    
    // Métodos para gerenciar filmes favoritos
    
    /**
     * Adiciona um filme aos favoritos
     * 
     * @param int $idFilme ID do filme
     * @return bool True se adicionado com sucesso
     */
    public function adicionarFavorito($idFilme) {
        if (!in_array($idFilme, $this->filmesFavoritos)) {
            $this->filmesFavoritos[] = $idFilme;
            return true;
        }
        return false; // Filme já está nos favoritos
    }
    
    /**
     * Remove um filme dos favoritos
     * 
     * @param int $idFilme ID do filme
     * @return bool True se removido com sucesso
     */
    public function removerFavorito($idFilme) {
        $key = array_search($idFilme, $this->filmesFavoritos);
        if ($key !== false) {
            unset($this->filmesFavoritos[$key]);
            $this->filmesFavoritos = array_values($this->filmesFavoritos); // Reindexar
            return true;
        }
        return false;
    }
    
    /**
     * Verifica se um filme está nos favoritos
     * 
     * @param int $idFilme ID do filme
     * @return bool True se está nos favoritos
     */
    public function isFavorito($idFilme) {
        return in_array($idFilme, $this->filmesFavoritos);
    }
    
    /**
     * Retorna a lista de filmes favoritos
     * 
     * @return array Array com IDs dos filmes favoritos
     */
    public function getFilmesFavoritos() {
        return $this->filmesFavoritos;
    }
    
    /**
     * Retorna o número de filmes favoritos
     * 
     * @return int Quantidade de favoritos
     */
    public function getQuantidadeFavoritos() {
        return count($this->filmesFavoritos);
    }
    
    // Métodos para histórico de filmes assistidos
    
    /**
     * Marca um filme como assistido
     * 
     * @param int $idFilme ID do filme
     * @return bool True se marcado com sucesso
     */
    public function marcarComoAssistido($idFilme) {
        if (!in_array($idFilme, $this->historicoAssistidos)) {
            $this->historicoAssistidos[] = $idFilme;
            return true;
        }
        return false;
    }
    
    /**
     * Verifica se já assistiu um filme
     * 
     * @param int $idFilme ID do filme
     * @return bool True se já assistiu
     */
    public function jaAssistiu($idFilme) {
        return in_array($idFilme, $this->historicoAssistidos);
    }
    
    /**
     * Retorna o histórico de filmes assistidos
     * 
     * @return array Array com IDs dos filmes assistidos
     */
    public function getHistoricoAssistidos() {
        return $this->historicoAssistidos;
    }
    
    // Método para visualizar perfil completo
    
    /**
     * Retorna informações completas do perfil do cliente
     * 
     * @return array Array com todas as informações do perfil
     */
    public function visualizarPerfil() {
        return [
            'id' => $this->getId(),
            'nome' => $this->getNome(),
            'email' => $this->getEmail(),
            'data_cadastro' => $this->getDataCadastro(),
            'tipo_usuario' => $this->getTipoUsuario(),
            'ativo' => $this->isAtivo(),
            'preferencias_genero' => $this->preferenciasGenero,
            'total_avaliacoes' => count($this->avaliacoes),
            'total_favoritos' => count($this->filmesFavoritos),
            'total_assistidos' => count($this->historicoAssistidos)
        ];
    }
    
    /**
     * Retorna todas as avaliações de todos os usuários (método estático)
     * 
     * @return array Array com todas as avaliações do sistema
     */
    public static function getTodasAvaliacoesGlobais() {
        return self::$todasAvaliacoes;
    }
    
    /**
     * Representação em string específica do cliente
     * 
     * @return string Informações do cliente
     */
    public function __toString() {
        $info = parent::__toString();
        $info .= " | Favoritos: " . $this->getQuantidadeFavoritos();
        $info .= " | Avaliações: " . count($this->avaliacoes);
        return $info;
    }
}

?>
