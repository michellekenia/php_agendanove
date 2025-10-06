<?php

/**
 * Teste simples para verificar se as constantes estão sendo definidas corretamente
 */

echo "=== TESTE DE INICIALIZAÇÃO ===\n";

// Carrega o sistema
require_once 'config/config.php';
require_once 'includes/autoloader.php';
require_once 'includes/bootstrap.php';
require_once 'includes/utils.php';

echo "✅ Arquivos carregados com sucesso\n";

// Testa as constantes
echo "APP_NAME: " . APP_NAME . "\n";
echo "APP_VERSION: " . APP_VERSION . "\n";
echo "ROOT_PATH: " . ROOT_PATH . "\n";

// Inicializa o sistema
SystemBootstrap::init();

echo "✅ Sistema inicializado\n";

// Testa estatísticas
$stats = SystemBootstrap::getStats();
echo "Usuários carregados: " . $stats['total_usuarios'] . "\n";
echo "Filmes carregados: " . $stats['total_filmes'] . "\n";

echo "=== TESTE CONCLUÍDO ===\n";

?>
