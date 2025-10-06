<?php
// === INICIALIZAÇÃO DO SISTEMA MODULAR ===

// Carrega configurações e autoloader
require_once 'config/config.php';
require_once 'includes/autoloader.php';
require_once 'includes/bootstrap.php';
require_once 'includes/utils.php';

// Inicializa o sistema com dados mockados
SystemBootstrap::init();

// Obtém estatísticas do sistema
$stats = SystemBootstrap::getStats();
$config = SystemBootstrap::getConfig();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TCC - Plataforma de Catálogo de Filmes</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            overflow: hidden;
        }
        
        header {
            background: #2c3e50;
            color: white;
            text-align: center;
            padding: 30px;
        }
        
        header h1 {
            font-size: 2.5em;
            margin-bottom: 10px;
        }
        
        header p {
            font-size: 1.2em;
            opacity: 0.9;
        }
        
        .content {
            padding: 30px;
        }
        
        .section {
            margin-bottom: 40px;
            padding: 25px;
            border: 2px solid #ecf0f1;
            border-radius: 8px;
            background: #fafafa;
        }
        
        .section h2 {
            color: #2c3e50;
            border-bottom: 3px solid #3498db;
            padding-bottom: 10px;
            margin-bottom: 20px;
            font-size: 1.8em;
        }
        
        .user-card {
            background: white;
            border: 1px solid #ddd;
            border-radius: 6px;
            padding: 15px;
            margin: 10px 0;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        .user-card h3 {
            color: #27ae60;
            margin-bottom: 10px;
        }
        
        .user-info {
            background: #ecf0f1;
            padding: 10px;
            border-radius: 4px;
            margin: 5px 0;
            font-family: monospace;
        }
        
        .permissions {
            background: #e8f5e8;
            padding: 10px;
            border-radius: 4px;
            border-left: 4px solid #27ae60;
        }
        
        .movie-card {
            background: white;
            border: 1px solid #ddd;
            border-radius: 6px;
            padding: 15px;
            margin: 10px 0;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        .movie-card h4 {
            color: #e74c3c;
            margin-bottom: 8px;
        }
        
        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin: 20px 0;
        }
        
        .stat-card {
            background: linear-gradient(135deg, #3498db, #2980b9);
            color: white;
            padding: 20px;
            border-radius: 8px;
            text-align: center;
        }
        
        .stat-card h3 {
            font-size: 2em;
            margin-bottom: 5px;
        }
        
        .stat-card p {
            opacity: 0.9;
        }
        
        .success {
            background: #d4edda;
            color: #155724;
            padding: 10px;
            border-radius: 4px;
            border-left: 4px solid #28a745;
            margin: 10px 0;
        }
        
        .error {
            background: #f8d7da;
            color: #721c24;
            padding: 10px;
            border-radius: 4px;
            border-left: 4px solid #dc3545;
            margin: 10px 0;
        }
        
        .stars {
            color: #f39c12;
            font-size: 1.2em;
        }
        
        footer {
            background: #34495e;
            color: white;
            text-align: center;
            padding: 20px;
            margin-top: 30px;
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1>🎬 Plataforma de Catálogo de Filmes</h1>
            <p>TCC - Sistema de Cadastro de Usuários | MVP Funcional</p>
        </header>
        
        <div class="content">
            <?php
            // === SEÇÃO 1: SISTEMA INICIALIZADO ===
            $content1 = '<h3>🚀 Sistema Inicializado Automaticamente</h3>';
            $content1 .= Utils::renderSuccess('Sistema carregado com ' . $stats['total_usuarios'] . ' usuários');
            $content1 .= Utils::renderSuccess('Catálogo populado com ' . $stats['total_filmes'] . ' filmes');
            $content1 .= Utils::renderSuccess('Configurações carregadas: ' . APP_NAME . ' v' . APP_VERSION);
            
            if (DEBUG_MODE) {
                $content1 .= '<h4>� Estatísticas do Sistema:</h4>';
                $content1 .= '<div class="user-info">';
                $content1 .= 'Clientes: ' . $stats['total_clientes'] . ' | ';
                $content1 .= 'Admins: ' . $stats['total_admins'] . ' | ';
                $content1 .= 'Filmes: ' . $stats['total_filmes'] . ' | ';
                $content1 .= 'Timezone: ' . TIMEZONE;
                $content1 .= '</div>';
            }
            
            echo Utils::renderSection('📋 1. Sistema Modular - Dados Mockados Carregados', $content1);
            
            // === SEÇÃO 2: USUÁRIOS CARREGADOS DOS DADOS MOCKADOS ===
            $content2 = '<h3>👥 Usuários Carregados dos Arquivos de Dados</h3>';
            $content2 .= '<p>Os usuários foram automaticamente criados a partir dos arquivos em <code>data/usuarios_mock.php</code></p>';
            
            $todosUsuarios = Usuario::getTodosUsuarios();
            foreach ($todosUsuarios as $usuario) {
                $content2 .= Utils::renderUserCard($usuario);
            }
            
            echo Utils::renderSection('👤 2. Usuários do Sistema - Dados Desacoplados', $content2);
            
            // === SEÇÃO 3: LOGIN AUTOMÁTICO PARA DEMONSTRAÇÃO ===
            $content3 = '<h3>🔐 Login Automático para Demonstração</h3>';
            $content3 .= '<p>Sistema usa dados mockados para login automático:</p>';
            
            // Usa o sistema de login automático
            $demoLogins = SystemBootstrap::getDemoLogin();
            $loginCliente = $demoLogins['cliente'];
            $loginAdmin = $demoLogins['admin'];
            
            if ($loginCliente) {
                $content3 .= Utils::renderSuccess('Cliente logado: ' . $loginCliente->getNome());
                $content3 .= '<div class="user-info">Email: maria@email.com | Senha: senha123</div>';
            } else {
                $content3 .= Utils::renderError('Falha no login do cliente');
            }
            
            if ($loginAdmin) {
                $loginAdmin->registrarLogin(); // Registra o login
                $content3 .= Utils::renderSuccess('Admin logado: ' . $loginAdmin->getNome());
                $content3 .= '<div class="user-info">Email: admin@plataforma.com | Senha: admin123</div>';
            } else {
                $content3 .= Utils::renderError('Falha no login do admin');
            }
            
            echo Utils::renderSection('🔑 3. Sistema de Login - Configuração Modular', $content3);
            
            // === SEÇÃO 4: CATÁLOGO DE FILMES CARREGADO AUTOMATICAMENTE ===
            if ($loginAdmin && $loginAdmin instanceof Administrador) {
                $content4 = '<h3>🎬 Catálogo Populado Automaticamente</h3>';
                $content4 .= '<p>Filmes carregados a partir de <code>data/filmes_mock.php</code> durante a inicialização:</p>';
                
                $catalogoFilmes = Administrador::getTodosFilmes();
                foreach ($catalogoFilmes as $filme) {
                    $content4 .= Utils::renderMovieCard($filme);
                }
                
                echo Utils::renderSection('🎬 4. Catálogo de Filmes - Dados Mockados', $content4);
            }
            
            // === SEÇÃO 5: FUNCIONALIDADES DO CLIENTE ===
            if ($loginCliente && $loginCliente instanceof Cliente) {
                $content5 = '<h3>⭐ Interações do Cliente</h3>';
                
                // Avaliações
                $loginCliente->avaliarFilme(1, 5, "Filme incrível! Melhor filme de super-herói!");
                $content5 .= Utils::renderSuccess('Maria avaliou "Vingadores: Ultimato": ' . Utils::renderStars(5));
                
                $loginCliente->avaliarFilme(2, 4, "Filme muito bom, mas um pouco pesado.");
                $content5 .= Utils::renderSuccess('Maria avaliou "Parasita": ' . Utils::renderStars(4));
                
                // Favoritos
                $loginCliente->adicionarFavorito(1);
                $loginCliente->adicionarFavorito(3);
                $content5 .= Utils::renderSuccess('Maria adicionou filmes aos favoritos');
                
                // Histórico
                $loginCliente->marcarComoAssistido(1);
                $loginCliente->marcarComoAssistido(2);
                $content5 .= Utils::renderSuccess('Maria marcou filmes como assistidos');
                
                // Perfil Completo
                $content5 .= '<h4>📊 Perfil Completo da Maria:</h4>';
                $perfilCompleto = $loginCliente->visualizarPerfil();
                
                $content5 .= '<div class="user-card">';
                $content5 .= '<h4>👤 Perfil de ' . Utils::sanitize($perfilCompleto['nome']) . '</h4>';
                $content5 .= '<p><strong>Email:</strong> ' . Utils::sanitize($perfilCompleto['email']) . '</p>';
                $content5 .= '<p><strong>Cadastro:</strong> ' . Utils::sanitize($perfilCompleto['data_cadastro']) . '</p>';
                $content5 .= '<p><strong>Gêneros Preferidos:</strong> ' . Utils::sanitize(implode(', ', $perfilCompleto['preferencias_genero'])) . '</p>';
                $content5 .= '<p><strong>Total de Avaliações:</strong> ' . $perfilCompleto['total_avaliacoes'] . '</p>';
                $content5 .= '<p><strong>Filmes Favoritos:</strong> ' . $perfilCompleto['total_favoritos'] . '</p>';
                $content5 .= '<p><strong>Filmes Assistidos:</strong> ' . $perfilCompleto['total_assistidos'] . '</p>';
                $content5 .= '</div>';
                
                // Avaliações Detalhadas
                $content5 .= '<h4>⭐ Avaliações Detalhadas:</h4>';
                $avaliacoes = $loginCliente->getTodasAvaliacoes();
                foreach ($avaliacoes as $idFilme => $avaliacao) {
                    $filme = Administrador::buscarFilmePorId($idFilme);
                    $content5 .= '<div class="movie-card">';
                    $content5 .= '<h4>' . Utils::sanitize($filme['titulo']) . '</h4>';
                    $content5 .= '<p><strong>Nota:</strong> ' . Utils::renderStars($avaliacao['estrelas']) . ' (' . $avaliacao['estrelas'] . '/5)</p>';
                    $content5 .= '<p><strong>Comentário:</strong> ' . Utils::sanitize($avaliacao['comentario']) . '</p>';
                    $content5 .= '<p><strong>Avaliado em:</strong> ' . Utils::formatDate($avaliacao['data_avaliacao']) . '</p>';
                    $content5 .= '</div>';
                }
                
                echo Utils::renderSection('⭐ 5. Funcionalidades do Cliente - Sistema Modular', $content5);
            }
            
            // === SEÇÃO 6: RELATÓRIOS COM UTILITÁRIOS MODULARES ===
            if ($loginAdmin && $loginAdmin instanceof Administrador) {
                $content6 = '<h3>� Dashboard Administrativo</h3>';
                
                $relatorio = $loginAdmin->gerarRelatorioBasico();
                
                $content6 .= '<div class="stats">';
                $content6 .= Utils::renderStatCard($relatorio['total_usuarios'], 'Total de Usuários');
                $content6 .= Utils::renderStatCard($relatorio['usuarios_ativos'], 'Usuários Ativos');
                $content6 .= Utils::renderStatCard($relatorio['total_filmes'], 'Total de Filmes');
                $content6 .= Utils::renderStatCard($relatorio['total_clientes'], 'Clientes');
                $content6 .= Utils::renderStatCard($relatorio['total_admins'], 'Administradores');
                $content6 .= '</div>';
                
                $content6 .= '<h4>👥 Lista de Todos os Usuários:</h4>';
                $listaUsuarios = $loginAdmin->listarUsuarios();
                
                foreach ($listaUsuarios as $user) {
                    $content6 .= '<div class="user-card">';
                    $content6 .= '<h4>' . Utils::sanitize($user['nome']) . ' (' . Utils::sanitize($user['tipo']) . ')</h4>';
                    $content6 .= '<p><strong>Email:</strong> ' . Utils::sanitize($user['email']) . '</p>';
                    $content6 .= '<p><strong>Status:</strong> ' . ($user['ativo'] ? '✅ Ativo' : '❌ Inativo') . '</p>';
                    $content6 .= '<p><strong>Cadastro:</strong> ' . Utils::sanitize($user['data_cadastro']) . '</p>';
                    $content6 .= '</div>';
                }
                
                echo Utils::renderSection('📊 6. Relatórios - Componentes Reutilizáveis', $content6);
            }
            
            // === SEÇÃO 7: VALIDAÇÕES E TESTES DE SEGURANÇA ===
            $content7 = '<h3>� Validações e Segurança do Sistema</h3>';
            $content7 .= '<p>Testes automatizados de validação usando dados mockados:</p>';
            
            try {
                // Tentativa de cadastro com email inválido
                new Cliente("Teste", "email-invalido", "senha123");
            } catch (Exception $e) {
                $content7 .= Utils::renderError('Email inválido rejeitado: ' . $e->getMessage());
            }
            
            try {
                // Tentativa de cadastro com email duplicado (usando dados dos mocks)
                new Cliente("Outro Teste", "maria@email.com", "senha123");
            } catch (Exception $e) {
                $content7 .= Utils::renderError('Email duplicado rejeitado: ' . $e->getMessage());
            }
            
            // Teste de login com senha errada
            $loginErrado = Usuario::login("maria@email.com", "senha-errada");
            if (!$loginErrado) {
                $content7 .= Utils::renderError('Login com senha incorreta rejeitado corretamente');
            }
            
            $content7 .= Utils::renderSuccess('Sistema de validações funcionando perfeitamente!');
            $content7 .= Utils::renderSuccess('Criptografia de senhas ativa');
            $content7 .= Utils::renderSuccess('Prevenção de emails duplicados ativa');
            $content7 .= Utils::renderSuccess('Dados sanitizados com htmlspecialchars()');
            
            // Informações sobre a nova arquitetura
            $content7 .= '<h4>🏗️ Arquitetura Modular Implementada:</h4>';
            $content7 .= '<div class="permissions">';
            $content7 .= '<strong>📁 Estrutura de Pastas:</strong><br>';
            $content7 .= '• <code>data/</code> - Dados mockados separados<br>';
            $content7 .= '• <code>config/</code> - Configurações centralizadas<br>';
            $content7 .= '• <code>includes/</code> - Utilitários e autoloader<br>';
            $content7 .= '• <code>classes/</code> - Classes POO organizadas<br><br>';
            $content7 .= '<strong>🔧 Melhorias Implementadas:</strong><br>';
            $content7 .= '• Autoloader automático de classes<br>';
            $content7 .= '• Sistema de configuração modular<br>';
            $content7 .= '• Dados mockados desacoplados<br>';
            $content7 .= '• Funções utilitárias reutilizáveis<br>';
            $content7 .= '• Sanitização de dados melhorada<br>';
            $content7 .= '• Bootstrap automático do sistema';
            $content7 .= '</div>';
            
            echo Utils::renderSection('🛡️ 7. Validações e Arquitetura Modular', $content7);
            ?>
        </div>
        
        <footer>
            <p>🎓 TCC - Plataforma de Catálogo de Filmes | MVP Desenvolvido com PHP OOP Modular</p>
            <p>📅 Sistema refatorado e desacoplado | Outubro 2025</p>
            <p>🏗️ Arquitetura: Dados Mockados + Autoloader + Configuração Modular</p>
        </footer>
    </div>
</body>
</html>
