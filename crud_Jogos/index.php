<?php
// INDEX.PHP: ponto de entrada do sistema.
// Recebe a ação solicitada pelo navegador e chama o Controller correto.

// __DIR__ representa a pasta onde este arquivo está salvo.
// Assim, o caminho funciona mesmo que o projeto esteja em outra unidade.
require_once __DIR__ . "/controllers/JogoController.php";

// Cria o objeto responsável por controlar as operações dos jogos.
$controller = new JogoController();

// Se nenhuma ação for informada na URL, a ação padrão será listar.
$acao = $_GET["acao"] ?? "listar";

// Descobre se o formulário foi enviado pelo método POST.
$metodo = $_SERVER["REQUEST_METHOD"];

// LISTAR: mostra todos os jogos cadastrados.
if ($acao === "listar" && $metodo === "GET") {
    $jogos = $controller->listar();

    // Envia os dados para a tela de listagem.
    require __DIR__ . "/views/jogos/listar.php";
}

// NOVO: abre o formulário vazio para cadastrar um jogo.
elseif ($acao === "novo" && $metodo === "GET") {
    $dadosFormulario = $controller->dadosFormulario();
    $erros = [];
    $dados = [];

    require __DIR__ . "/views/jogos/cadastrar.php";
}

// CADASTRAR: recebe os dados enviados pelo formulário.
elseif ($acao === "cadastrar" && $metodo === "POST") {
    $dados = $_POST;

    // O Controller valida os campos e, se estiverem corretos, chama o Model.
    $erros = $controller->cadastrar($dados);

    if (empty($erros)) {
        // Redireciona para a listagem depois de salvar.
        header("Location: index.php?mensagem=" . urlencode("Jogo cadastrado com sucesso!"));
        exit;
    }

    // Se houver erro, carrega novamente os SELECTs e mantém os dados digitados.
    $dadosFormulario = $controller->dadosFormulario();
    require __DIR__ . "/views/jogos/cadastrar.php";
}

// EDITAR: procura o jogo pelo ID e abre o formulário preenchido.
elseif ($acao === "editar" && $metodo === "GET") {
    $id = $_GET["id"] ?? "";

    // Confere se o ID recebido é um número inteiro positivo.
    if (!ctype_digit((string) $id) || (int) $id <= 0) {
        http_response_code(400);
        exit("ID inválido.");
    }

    $jogoAtual = $controller->buscar((int) $id);

    if (!$jogoAtual) {
        http_response_code(404);
        exit("Jogo não encontrado.");
    }

    $dados = [];
    $erros = [];
    $dadosFormulario = $controller->dadosFormulario();

    require __DIR__ . "/views/jogos/editar.php";
}

// ATUALIZAR: recebe o formulário de edição e salva as mudanças.
elseif ($acao === "atualizar" && $metodo === "POST") {
    $id = $_POST["id"] ?? "";

    if (!ctype_digit((string) $id) || (int) $id <= 0) {
        http_response_code(400);
        exit("ID inválido.");
    }

    $jogoAtual = $controller->buscar((int) $id);

    if (!$jogoAtual) {
        http_response_code(404);
        exit("Jogo não encontrado.");
    }

    $dados = $_POST;
    $erros = $controller->atualizar((int) $id, $dados);

    if (empty($erros)) {
        header("Location: index.php?mensagem=" . urlencode("Jogo atualizado com sucesso!"));
        exit;
    }

    // Se a validação falhar, mantém a tela com os dados digitados e os erros.
    $dadosFormulario = $controller->dadosFormulario();
    require __DIR__ . "/views/jogos/editar.php";
}

// EXCLUIR: só aceita exclusão por POST, pois altera o banco de dados.
elseif ($acao === "excluir" && $metodo === "POST") {
    $id = $_POST["id"] ?? "";

    if ($controller->excluir($id)) {
        header("Location: index.php?mensagem=" . urlencode("Jogo excluído com sucesso!"));
        exit;
    }

    http_response_code(400);
    exit("Não foi possível excluir o jogo. Verifique o ID.");
}

// Se a ação não existir ou for chamada pelo método errado, mostra erro 404.
else {
    http_response_code(404);
    echo "Página ou ação não encontrada.";
}
