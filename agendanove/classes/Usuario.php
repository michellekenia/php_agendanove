<?php

/**
 * Classe abstrata Usuario - Classe base para todos os tipos de usuários da plataforma
 * 
 * @author Coautoria - TCC Plataforma de Catálogo de Filmes
 * @version 1.0
 */
abstract class Usuario {
    
    // Atributos protegidos - acessíveis pelas classes filhas
    protected $id;
    protected $nome;
    protected $email;
    protected $senha;
    protected $dataCadastro;
    protected $ativo;
    
    // Array estático para simular armazenamento (futura integração com banco)
    protected static $usuarios = [];
    protected static $proximoId = 1;
    
    /**
     * Construtor da classe Usuario
     * 
     * @param string $nome Nome completo do usuário
     * @param string $email Email válido do usuário
     * @param string $senha Senha do usuário (será criptografada)
     */
    public function __construct($nome, $email, $senha) {
        // Valida email antes de criar o usuário
        if (!$this->validarEmail($email)) {
            throw new InvalidArgumentException("Email inválido: $email");
        }
        
        // Verifica se email já existe
        if (self::emailJaExiste($email)) {
            throw new InvalidArgumentException("Email já cadastrado: $email");
        }
        
        $this->id = self::$proximoId++;
        $this->nome = $nome;
        $this->email = $email;
        $this->senha = password_hash($senha, PASSWORD_DEFAULT); // Criptografia segura
        $this->dataCadastro = time(); // Timestamp Unix
        $this->ativo = true;
        
        // Armazena o usuário no array estático (simula banco)
        self::$usuarios[$this->id] = $this;
    }
    
    // Métodos Getters
    public function getId() {
        return $this->id;
    }
    
    public function getNome() {
        return $this->nome;
    }
    
    public function getEmail() {
        return $this->email;
    }
    
    public function getDataCadastro() {
        return date('d/m/Y H:i:s', $this->dataCadastro);
    }
    
    public function getDataCadastroTimestamp() {
        return $this->dataCadastro;
    }
    
    public function isAtivo() {
        return $this->ativo;
    }
    
    // Métodos Setters
    public function setNome($nome) {
        $this->nome = $nome;
    }
    
    public function setEmail($email) {
        if ($this->validarEmail($email)) {
            $this->email = $email;
            return true;
        }
        return false;
    }
    
    /**
     * Valida formato do email
     * 
     * @param string $email Email a ser validado
     * @return bool True se válido, False caso contrário
     */
    public function validarEmail($email) {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }
    
    /**
     * Verifica se email já está cadastrado no sistema
     * 
     * @param string $email Email a ser verificado
     * @return bool True se já existe, False caso contrário
     */
    public static function emailJaExiste($email) {
        foreach (self::$usuarios as $usuario) {
            if ($usuario->getEmail() === $email) {
                return true;
            }
        }
        return false;
    }
    
    /**
     * Realiza login do usuário
     * 
     * @param string $email Email do usuário
     * @param string $senha Senha do usuário
     * @return Usuario|false Retorna o objeto Usuario se login válido, false caso contrário
     */
    public static function login($email, $senha) {
        foreach (self::$usuarios as $usuario) {
            if ($usuario->getEmail() === $email && 
                password_verify($senha, $usuario->senha) && 
                $usuario->isAtivo()) {
                return $usuario;
            }
        }
        return false;
    }
    
    /**
     * Altera a senha do usuário
     * 
     * @param string $senhaAtual Senha atual do usuário
     * @param string $novaSenha Nova senha
     * @return bool True se alterada com sucesso, False caso contrário
     */
    public function alterarSenha($senhaAtual, $novaSenha) {
        if (password_verify($senhaAtual, $this->senha)) {
            $this->senha = password_hash($novaSenha, PASSWORD_DEFAULT);
            return true;
        }
        return false;
    }
    
    /**
     * Desativa a conta do usuário
     */
    public function desativarConta() {
        $this->ativo = false;
    }
    
    /**
     * Ativa a conta do usuário
     */
    public function ativarConta() {
        $this->ativo = true;
    }
    
    /**
     * Retorna todos os usuários cadastrados
     * 
     * @return array Array com todos os usuários
     */
    public static function getTodosUsuarios() {
        return self::$usuarios;
    }
    
    /**
     * Método abstrato - deve ser implementado pelas classes filhas
     * Define o tipo específico do usuário
     * 
     * @return string Tipo do usuário
     */
    abstract public function getTipoUsuario();
    
    /**
     * Método abstrato - deve ser implementado pelas classes filhas
     * Retorna as permissões específicas do usuário
     * 
     * @return array Array com as permissões
     */
    abstract public function getPermissoes();
    
    /**
     * Representação em string do usuário
     * 
     * @return string Informações básicas do usuário
     */
    public function __toString() {
        return "ID: {$this->id} | Nome: {$this->nome} | Email: {$this->email} | Tipo: {$this->getTipoUsuario()}";
    }
}

?>
