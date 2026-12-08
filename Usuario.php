<?php

class Usuario {
    private $nome;

    public function __construct($nome) {
        $this->nome = $nome;
    }

    public function getNome() {
        return $this->nome;
    }

    public static function listarTodos() {
        $arquivoJson = 'us.json';
        $listaUsuarios = [];

        $usuariosPadrao = [
            ['nome' => 'João'],
            ['nome' => 'Maria'],
            ['nome' => 'Bernardo'],
            ['nome' => 'Cláudio'],
            ['nome' => 'José'],
            ['nome' => 'Pedro']
        ];

        if (file_exists($arquivoJson)) {
            $conteudo = file_get_contents($arquivoJson);
            $dados = json_decode($conteudo, true);
            $usuarios = $dados ?: $usuariosPadrao;
        } else {
            $usuarios = $usuariosPadrao;

            file_put_contents($arquivoJson, json_encode($usuariosPadrao, JSON_PRETTY_PRINT));
        }

        foreach ($usuarios as $usuario) {
            $listaUsuarios[] = new Usuario($usuario['nome']);
        }

        return $listaUsuarios;
    }
}
?>