<?php
// Esta tela recebe $dadosFormulario, $erros e $dados do index.php.
// Os valores padrão evitam avisos caso a tela seja carregada sem algum deles.
$dadosFormulario = $dadosFormulario ?? ["generos" => [], "plataformas" => [], "classificacoes" => []];
$erros = $erros ?? [];
$dados = $dados ?? [];
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar Jogo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="card shadow-sm">
        <div class="card-body">
            <h2>Cadastrar Novo Jogo</h2>
            <p class="text-muted">Preencha os dados do jogo.</p>

            <!-- Mostra todos os erros de validação retornados pelo Controller. -->
            <?php if (!empty($erros)): ?>
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        <?php foreach ($erros as $erro): ?>
                            <li><?php echo htmlspecialchars($erro, ENT_QUOTES, "UTF-8"); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <!-- O formulário envia os dados ao index.php, que chama o Controller. -->
            <form action="index.php?acao=cadastrar" method="POST">
                <div class="mb-3">
                    <label class="form-label">Nome do jogo</label>
                    <input type="text" name="nome" class="form-control" maxlength="100"
                        value="<?php echo htmlspecialchars($dados["nome"] ?? "", ENT_QUOTES, "UTF-8"); ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label">Ano de lançamento</label>
                    <input type="number" name="ano_lancamento" class="form-control" min="1950"
                        max="<?php echo (int) date("Y") + 5; ?>"
                        value="<?php echo htmlspecialchars($dados["ano_lancamento"] ?? "", ENT_QUOTES, "UTF-8"); ?>">
                </div>

                <!-- SELECT 1: as opções vêm da tabela generos do banco de dados. -->
                <div class="mb-3">
                    <label class="form-label">Gênero</label>
                    <select name="genero_id" class="form-select">
                        <option value="">Selecione o gênero</option>
                        <?php foreach ($dadosFormulario["generos"] as $genero): ?>
                            <option value="<?php echo (int) $genero["id"]; ?>"
                                <?php echo (($dados["genero_id"] ?? "") == $genero["id"]) ? "selected" : ""; ?>>
                                <?php echo htmlspecialchars($genero["nome"], ENT_QUOTES, "UTF-8"); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- SELECT 2: as opções vêm da tabela plataformas. -->
                <div class="mb-3">
                    <label class="form-label">Plataforma</label>
                    <select name="plataforma_id" class="form-select">
                        <option value="">Selecione a plataforma</option>
                        <?php foreach ($dadosFormulario["plataformas"] as $plataforma): ?>
                            <option value="<?php echo (int) $plataforma["id"]; ?>"
                                <?php echo (($dados["plataforma_id"] ?? "") == $plataforma["id"]) ? "selected" : ""; ?>>
                                <?php echo htmlspecialchars($plataforma["nome"], ENT_QUOTES, "UTF-8"); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- SELECT 3: as opções vêm da tabela classificacoes. -->
                <div class="mb-3">
                    <label class="form-label">Classificação indicativa</label>
                    <select name="classificacao_id" class="form-select">
                        <option value="">Selecione a classificação</option>
                        <?php foreach ($dadosFormulario["classificacoes"] as $classificacao): ?>
                            <option value="<?php echo (int) $classificacao["id"]; ?>"
                                <?php echo (($dados["classificacao_id"] ?? "") == $classificacao["id"]) ? "selected" : ""; ?>>
                                <?php echo htmlspecialchars($classificacao["nome"], ENT_QUOTES, "UTF-8"); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Não usamos required: a validação obrigatória acontece no PHP, no servidor. -->
                <button type="submit" class="btn btn-success">Salvar Jogo</button>
                <a href="index.php" class="btn btn-secondary">Voltar</a>
            </form>
        </div>
    </div>
</div>
</body>
</html>
