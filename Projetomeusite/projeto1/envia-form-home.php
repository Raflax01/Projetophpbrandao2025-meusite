<?php

    $arquivo_ocorrido_json = "arquivo_ocorrido.json";

    $nome = $_POST['name'];
    $local = $_POST['local'];
    $mensagem = $_POST['mensage'];
    $telefone = $_POST['fone'];
    $plano = $_POST['plano'];

    if(file_exists($arquivo_ocorrido_json)){
        $json = file_get_contents($arquivo_ocorrido_json);
        $contatos = json_decode($json, true);

        if($contatos === null || !is_array($contatos)){
            $contatos = [];
        }
    }else{
        $contatos = [];
    }

    $novo_id = count($contatos) + 1;
    $novo_contato = [
        "id" => $novo_id,
        "name" => $nome,
        "local" => $local,
        "mensage" => $mensagem,
        "fone" => $telefone
    ];

    $contatos[] = $novo_contato;

    $novo_conteudo = json_encode($contatos, JSON_UNESCAPED_UNICODE);

    if(file_put_contents($arquivo_ocorrido_json, $novo_conteudo)) {
        echo "<p>Obrigado pelo contato, $nome</p>";
        echo "<p>Em breve seguiremos para a rua $local e entraremos em contato com o Sr(a) $nome pelo telefone:$telefone</p>";
    }else{
        echo "<h2>Erro ao enviar o fomrulário.</h2>";
    }