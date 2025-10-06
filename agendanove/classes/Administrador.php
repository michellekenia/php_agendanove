<?php

// Inclui a classe pai
require_once 'Usuario.php';

/**
 * Classe Administrador - Usuário administrativo da plataforma de catálogo de filmes
 * Herda da classe abstrata Usuario - Versão MVP (simples)
 * 
 * @author Coautoria - TCC Plataforma de Catálogo de Filmes
 * @version 1.0
 */
class Administrador extends Usuario {
    
    // Atributos específicos do Administrador (MVP)
    private $nivelPermissao;
    private $ultimoLogin;
    
    // Array estático para simular catálogo de filmes
    private static $catalogoFilmes = [];
    private static $proximoIdFilme = 1;
    
    /**
     * Construtor da classe Administrador
     * 
     * @param string $nome Nome completo do administrador
     * @param string $email Email válido do administrador
     * @param string $senha Senha do administrador
     * @param string $nivelPermissao Nível de permissão (Admin ou Super Admin)
     */
    public function __construct($nome, $email, $senha, $nivelPermissao = 'Admin') {
        // Chama o construtor da classe pai
        parent::__construct($nome, $email, $senha);
        
        // Inicializa atributos específicos do administrador
        $this->nivelPermissao = $nivelPermissao;
        $this->ultimoLogin = null;
    }
    
    // Implementação dos métodos abstratos da classe pai
    
    /**
     * Retorna o tipo de usuário
     * 
     * @return string Tipo do usuário
     */
    public function getTipoUsuario() {
        return "Administrador";
    }
    
    /**
     * Retorna as permissões do administrador
     * 
     * @return array Array com as permissões
     */
    public function getPermissoes() {
        $permissoesBasicas = [
            'adicionar_filmes',
            'editar_filmes',
            'remover_filmes',
            'gerenciar_usuarios',
            'visualizar_relatorios'
        ];
        
        // Super Admin tem permissões extras
        if ($this->nivelPermissao === 'Super Admin') {
            $permissoesBasicas[] = 'gerenciar_admins';
            $permissoesBasicas[] = 'configuracoes_sistema';
        }
        
        return $permissoesBasicas;
    }
    
    // Getters e Setters específicos
    
    /**
     * Retorna o nível de permissão
     * 
     * @return string Nível de permissão
     */
    public function getNivelPermissao() {
        return $this->nivelPermissao;
    }
    
    /**
     * Define o nível de permissão
     * 
     * @param string $nivel Novo nível (Admin ou Super Admin)
     */
    public function setNivelPermissao($nivel) {
        if (in_array($nivel, ['Admin', 'Super Admin'])) {
            $this->nivelPermissao = $nivel;
        }
    }
    
    /**
     * Retorna o último login
     * 
     * @return string|null Data do último login ou null
     */
    public function getUltimoLogin() {
        return $this->ultimoLogin ? date('d/m/Y H:i:s', $this->ultimoLogin) : 'Nunca logou';
    }
    
    /**
     * Registra o login atual
     */
    public function registrarLogin() {
        $this->ultimoLogin = time();
    }
    
    // Métodos para gerenciar filmes (MVP)
    
    /**
     * Adiciona um filme ao catálogo
     * 
     * @param string $titulo Título do filme
     * @param string $genero Gênero do filme
     * @param int $ano Ano de lançamento
     * @param string $descricao Descrição do filme
     * @return int ID do filme criado
     */
    public function adicionarFilme($titulo, $genero, $ano, $descricao = '') {
        $filme = [
            'id' => self::$proximoIdFilme++,
            'titulo' => $titulo,
            'genero' => $genero,
            'ano' => $ano,
            'descricao' => $descricao,
            'data_cadastro' => time(),
            'admin_responsavel' => $this->getId(),
            'ativo' => true
        ];
        
        self::$catalogoFilmes[$filme['id']] = $filme;
        return $filme['id'];
    }
    
    /**
     * Edita um filme do catálogo
     * 
     * @param int $idFilme ID do filme
     * @param array $dadosNovos Array com os novos dados
     * @return bool True se editado com sucesso
     */
    public function editarFilme($idFilme, $dadosNovos) {
        if (isset(self::$catalogoFilmes[$idFilme])) {
            $filme = &self::$catalogoFilmes[$idFilme];
            
            // Atualiza apenas campos permitidos
            $camposPermitidos = ['titulo', 'genero', 'ano', 'descricao'];
            foreach ($camposPermitidos as $campo) {
                if (isset($dadosNovos[$campo])) {
                    $filme[$campo] = $dadosNovos[$campo];
                }
            }
            
            return true;
        }
        return false;
    }
    
    /**
     * Remove um filme do catálogo (desativa)
     * 
     * @param int $idFilme ID do filme
     * @return bool True se removido com sucesso
     */
    public function removerFilme($idFilme) {
        if (isset(self::$catalogoFilmes[$idFilme])) {
            self::$catalogoFilmes[$idFilme]['ativo'] = false;
            return true;
        }
        return false;
    }
    
    /**
     * Reativa um filme no catálogo
     * 
     * @param int $idFilme ID do filme
     * @return bool True se reativado com sucesso
     */
    public function reativarFilme($idFilme) {
        if (isset(self::$catalogoFilmes[$idFilme])) {
            self::$catalogoFilmes[$idFilme]['ativo'] = true;
            return true;
        }
        return false;
    }
    
    /**
     * Retorna todos os filmes do catálogo
     * 
     * @param bool $apenasAtivos Se deve retornar apenas filmes ativos
     * @return array Array com todos os filmes
     */
    public static function getTodosFilmes($apenasAtivos = true) {
        if (!$apenasAtivos) {
            return self::$catalogoFilmes;
        }
        
        return array_filter(self::$catalogoFilmes, function($filme) {
            return $filme['ativo'];
        });
    }
    
    /**
     * Busca um filme por ID
     * 
     * @param int $idFilme ID do filme
     * @return array|null Dados do filme ou null se não encontrado
     */
    public static function buscarFilmePorId($idFilme) {
        return isset(self::$catalogoFilmes[$idFilme]) ? self::$catalogoFilmes[$idFilme] : null;
    }
    
    // Métodos para gerenciar usuários (MVP)
    
    /**
     * Ativa um usuário
     * 
     * @param int $idUsuario ID do usuário
     * @return bool True se ativado com sucesso
     */
    public function ativarUsuario($idUsuario) {
        $usuarios = self::getTodosUsuarios();
        if (isset($usuarios[$idUsuario])) {
            $usuarios[$idUsuario]->ativarConta();
            return true;
        }
        return false;
    }
    
    /**
     * Desativa um usuário
     * 
     * @param int $idUsuario ID do usuário
     * @return bool True se desativado com sucesso
     */
    public function desativarUsuario($idUsuario) {
        $usuarios = self::getTodosUsuarios();
        if (isset($usuarios[$idUsuario])) {
            $usuarios[$idUsuario]->desativarConta();
            return true;
        }
        return false;
    }
    
    /**
     * Lista todos os usuários (apenas para admins)
     * 
     * @return array Array com informações dos usuários
     */
    public function listarUsuarios() {
        $usuarios = self::getTodosUsuarios();
        $lista = [];
        
        foreach ($usuarios as $usuario) {
            $lista[] = [
                'id' => $usuario->getId(),
                'nome' => $usuario->getNome(),
                'email' => $usuario->getEmail(),
                'tipo' => $usuario->getTipoUsuario(),
                'ativo' => $usuario->isAtivo(),
                'data_cadastro' => $usuario->getDataCadastro()
            ];
        }
        
        return $lista;
    }
    
    // Métodos de relatórios simples (MVP)
    
    /**
     * Retorna estatísticas básicas do sistema
     * 
     * @return array Array com estatísticas
     */
    public function gerarRelatorioBasico() {
        $usuarios = self::getTodosUsuarios();
        $filmes = self::getTodosFilmes(false);
        
        $stats = [
            'total_usuarios' => count($usuarios),
            'usuarios_ativos' => count(array_filter($usuarios, function($u) { return $u->isAtivo(); })),
            'total_filmes' => count($filmes),
            'filmes_ativos' => count(self::getTodosFilmes(true)),
            'total_clientes' => 0,
            'total_admins' => 0
        ];
        
        // Conta tipos de usuários
        foreach ($usuarios as $usuario) {
            if ($usuario->getTipoUsuario() === 'Cliente') {
                $stats['total_clientes']++;
            } elseif ($usuario->getTipoUsuario() === 'Administrador') {
                $stats['total_admins']++;
            }
        }
        
        return $stats;
    }
    
    /**
     * Verifica se tem permissão para uma ação
     * 
     * @param string $acao Nome da ação
     * @return bool True se tem permissão
     */
    public function temPermissao($acao) {
        return in_array($acao, $this->getPermissoes());
    }
    
    /**
     * Representação em string específica do administrador
     * 
     * @return string Informações do administrador
     */
    public function __toString() {
        $info = parent::__toString();
        $info .= " | Nível: " . $this->nivelPermissao;
        $info .= " | Último Login: " . $this->getUltimoLogin();
        return $info;
    }
}

?>
