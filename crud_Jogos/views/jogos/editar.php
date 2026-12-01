<?php
// Esta tela recebe o jogo atual, as opções dos SELECTs, os erros e os dados enviados.
$dadosFormulario = $dadosFormulario ?? ["generos" => [], "plataformas" => [], "classificacoes" => []];
$erros = $erros ?? [];
$dados = $dados ?? [];
$jogoAtual = $jogoAtual ?? [];

// Se o Controller não encontrou o jogo, não é possível montar o formulário.
if (empty($jogoAtual)) {
    exit("Jogo não encontrado.");
}

// Esta função escolhe o valor digitado novamente (se houve erro) ou o valor salvo no banco.
function valorEdicao($campo, $dados, $jogoAtual)
{
    return $dados[$campo] ?? $jogoAtual[$campo] ?? "";
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Jogo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="card shadow-sm">
        <div class="card-body">
            <h2>Editar Jogo</h2>

            <!-- Apresenta os erros caso algum campo não passe pela validação. -->
            <?php if (!empty($erros)): ?>
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        <?php foreach ($erros as $erro): ?>
                            <li><?php echo htmlspecialchars($erro, ENT_QUOTES, "UTF-8"); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <!-- O ID fica oculto, pois identifica qual registro será atualizado. -->
            <form action="index.php?acao=atualizar" method="POST">
                <input type="hidden" name="id" value="<?php echo (int) $jogoAtual["id"]; ?>">

                <div class="mb-3">
                    <label class="form-label">Nome do jogo</label>
                    <input type="text" name="nome" class="form-control" maxlength="100"
                        value="<?php echo htmlspecialchars(valorEdicao("nome", $dados, $jogoAtual), ENT_QUOTES, "UTF-8"); ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label">Ano de lançamento</label>
                    <input type="number" name="ano_lancamento" class="form-control" min="1950"
                        max="<?php echo (int) date("Y") + 5; ?>"
                        value="<?php echo htmlspecialchars(valorEdicao("ano_lancamento", $dados, $jogoAtual), ENT_QUOTES, "UTF-8"); ?>">
                </div>

                <!-- SELECT 1: deixa selecionado o gênero atual do jogo. -->
                <div class="mb-3">
                    <label class="form-label">Gênero</label>
                    <?php $generoSelecionado = valorEdicao("genero_id", $dados, $jogoAtual); ?>
                    <select name="genero_id" class="form-select">
                        <option value="">Selecione o gênero</option>
                        <?php foreach ($dadosFormulario["generos"] as $genero): ?>
                            <option value="<?php echo (int) $genero["id"]; ?>"
                                <?php echo ((string) $generoSelecionado === (string) $genero["id"]) ? "selected" : ""; ?>>
                                <?php echo htmlspecialchars($genero["nome"], ENT_QUOTES, "UTF-8"); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- SELECT 2: deixa selecionada a plataforma atual. -->
                <div class="mb-3">
                    <label class="form-label">Plataforma</label>
                    <?php $plataformaSelecionada = valorEdicao("plataforma_id", $dados, $jogoAtual); ?>
                    <select name="plataforma_id" class="form-select">
                        <option value="">Selecione a plataforma</option>
                        <?php foreach ($dadosFormulario["plataformas"] as $plataforma): ?>
                            <option value="<?php echo (int) $plataforma["id"]; ?>"
                                <?php echo ((string) $plataformaSelecionada === (string) $plataforma["id"]) ? "selected" : ""; ?>>
                                <?php echo htmlspecialchars($plataforma["nome"], ENT_QUOTES, "UTF-8"); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- SELECT 3: deixa selecionada a classificação atual. -->
                <div class="mb-3">
                    <label class="form-label">Classificação indicativa</label>
                    <?php $classificacaoSelecionada = valorEdicao("classificacao_id", $dados, $jogoAtual); ?>
                    <select name="classificacao_id" class="form-select">
                        <option value="">Selecione a classificação</option>
                        <?php foreach ($dadosFormulario["classificacoes"] as $classificacao): ?>
                            <option value="<?php echo (int) $classificacao["id"]; ?>"
                                <?php echo ((string) $classificacaoSelecionada === (string) $classificacao["id"]) ? "selected" : ""; ?>>
                                <?php echo htmlspecialchars($classificacao["nome"], ENT_QUOTES, "UTF-8"); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- A validação dos campos obrigatórios é feita pelo Controller no servidor. -->
                <button type="submit" class="btn btn-primary">Atualizar Jogo</button>
                <a href="index.php" class="btn btn-secondary">Voltar</a>
            </form>
        </div>
    </div>
</div>
</body>
</html>
