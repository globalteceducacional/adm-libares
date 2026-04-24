<?php
require("includes/connection.php");
require("includes/function.php");

if (isset($_POST['filename']) && isset($_POST['content'])) {
    $filename = $_POST['filename'];
    $content = $_POST['content'];
    
    // Criar diretório jogos se não existir
    if (!file_exists('jogos')) {
        mkdir('jogos', 0777, true);
    }
    
    // Salvar arquivo
    $filepath = 'jogos/' . $filename;
    if (file_put_contents($filepath, $content)) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'error' => 'Erro ao salvar arquivo']);
    }
} else {
    echo json_encode(['success' => false, 'error' => 'Parâmetros inválidos']);
} 