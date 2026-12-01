<?php
// Esta tela recebe a variável $jogos enviada pelo index.php.
// htmlspecialchars protege a página ao exibir textos digitados pelo usuário.
$titulo = "Sistema de Cadastro de Jogos";
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $titulo; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2>Sistema de Cadastro de Jogos</h2>
            <p class="text-muted">Gerenciamento de jogos cadastrados</p>
        </div>
        <!-- Link para abrir o formulário de cadastro. -->
        <a href="index.php?acao=novo" class="btn btn-primary">+ Novo Jogo</a>
    </div>

    <!-- Exibe a mensagem de sucesso enviada na URL depois de cadastrar, editar ou excluir. -->
    <?php if (!empty($_GET["mensagem"])): ?>
        <div class="alert alert-success">
            <?php echo htmlspecialchars($_GET["mensagem"], ENT_QUOTES, "UTF-8"); ?>
        </div>
    <?php endif; ?>

    <div class="card shadow-sm">
        <div class="card-body">
            <h5 class="mb-3">Jogos cadastrados</h5>
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Nome</th>
                            <th>Ano</th>
                            <th>Gênero</th>
                            <th>Plataforma</th>
                            <th>Classificação</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if (!empty($jogos)): ?>
                        <?php foreach ($jogos as $jogo): ?>
                            <tr>
                                <td><?php echo (int) $jogo["id"]; ?></td>
                                <td><?php echo htmlspecialchars($jogo["nome"], ENT_QUOTES, "UTF-8"); ?></td>
                                <td><?php echo (int) $jogo["ano_lancamento"]; ?></td>
                                <td><?php echo htmlspecialchars($jogo["genero"], ENT_QUOTES, "UTF-8"); ?></td>
                                <td><?php echo htmlspecialchars($jogo["plataforma"], ENT_QUOTES, "UTF-8"); ?></td>
                                <td><?php echo htmlspecialchars($jogo["classificacao"], ENT_QUOTES, "UTF-8"); ?></td>
                                <td>
                                    <!-- Envia o ID pela URL para abrir a edição daquele jogo. -->
                                    <a href="index.php?acao=editar&id=<?php echo (int) $jogo["id"]; ?>" class="btn btn-warning btn-sm">Editar</a>

                                    <!-- A exclusão usa POST para não excluir só por abrir um link. -->
                                    <form action="index.php?acao=excluir" method="POST" style="display:inline;">
                                        <input type="hidden" name="id" value="<?php echo (int) $jogo["id"]; ?>">
                                        <button type="submit" class="btn btn-danger btn-sm"
                                            onclick="return confirm('Deseja realmente excluir este jogo?')">
                                            Excluir
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-center">Nenhum jogo cadastrado.</td>
                        </tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
</body>
</html>
