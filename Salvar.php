<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['nome'])) {
    $novoNome = trim($_POST['nome']);
    $arquivoJson = 'us.json';

    $dados = [];
    if (file_exists($arquivoJson)) {
        $conteudo = file_get_contents($arquivoJson);
        $dados = json_decode($conteudo, true) ?? [];
    }

    $dados[] = ['nome' => $novoNome];

    file_put_contents($arquivoJson, json_encode($dados, JSON_PRETTY_PRINT));
}

header('Location: index.php');
exit;