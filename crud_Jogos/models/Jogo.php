<?php
// MODEL: concentra os comandos SQL e as operações realizadas no banco de dados.

require_once __DIR__ . "/../config/conexao.php";

class Jogo
{
    private $pdo;

    public function __construct()
    {
        // Obtém a conexão que será usada pelos métodos desta classe.
        $this->pdo = Conexao::conectar();
    }

    // READ: busca todos os jogos e os nomes das tabelas relacionadas.
    public function listar()
    {
        $sql = "SELECT
                    jogos.*,
                    generos.nome AS genero,
                    plataformas.nome AS plataforma,
                    classificacoes.nome AS classificacao
                FROM jogos
                INNER JOIN generos ON jogos.genero_id = generos.id
                INNER JOIN plataformas ON jogos.plataforma_id = plataformas.id
                INNER JOIN classificacoes ON jogos.classificacao_id = classificacoes.id
                ORDER BY jogos.id DESC";

        $consulta = $this->pdo->prepare($sql);
        $consulta->execute();

        return $consulta->fetchAll();
    }

    // READ individual: procura um jogo específico pelo ID.
    public function buscarPorId($id)
    {
        $sql = "SELECT * FROM jogos WHERE id = :id";
        $consulta = $this->pdo->prepare($sql);
        $consulta->bindValue(":id", (int) $id, PDO::PARAM_INT);
        $consulta->execute();

        // Retorna um array com o jogo ou false se não encontrar.
        return $consulta->fetch();
    }

    // CREATE: insere um novo jogo na tabela principal.
    public function cadastrar($dados)
    {
        $sql = "INSERT INTO jogos
                    (nome, ano_lancamento, genero_id, plataforma_id, classificacao_id)
                VALUES
                    (:nome, :ano, :genero, :plataforma, :classificacao)";

        $consulta = $this->pdo->prepare($sql);

        return $consulta->execute([
            ":nome" => $dados["nome"],
            ":ano" => (int) $dados["ano_lancamento"],
            ":genero" => (int) $dados["genero_id"],
            ":plataforma" => (int) $dados["plataforma_id"],
            ":classificacao" => (int) $dados["classificacao_id"]
        ]);
    }

    // UPDATE: altera os dados de um jogo que já existe.
    public function atualizar($id, $dados)
    {
        $sql = "UPDATE jogos SET
                    nome = :nome,
                    ano_lancamento = :ano,
                    genero_id = :genero,
                    plataforma_id = :plataforma,
                    classificacao_id = :classificacao
                WHERE id = :id";

        $consulta = $this->pdo->prepare($sql);

        return $consulta->execute([
            ":nome" => $dados["nome"],
            ":ano" => (int) $dados["ano_lancamento"],
            ":genero" => (int) $dados["genero_id"],
            ":plataforma" => (int) $dados["plataforma_id"],
            ":classificacao" => (int) $dados["classificacao_id"],
            ":id" => (int) $id
        ]);
    }

    // DELETE: exclui um jogo pelo ID.
    public function excluir($id)
    {
        $sql = "DELETE FROM jogos WHERE id = :id";
        $consulta = $this->pdo->prepare($sql);
        $consulta->bindValue(":id", (int) $id, PDO::PARAM_INT);

        return $consulta->execute();
    }

    // Busca os gêneros fixos para preencher o primeiro SELECT do formulário.
    public function listarGeneros()
    {
        $sql = "SELECT id, nome FROM generos ORDER BY nome";
        return $this->pdo->query($sql)->fetchAll();
    }

    // Busca as plataformas fixas para preencher o segundo SELECT.
    public function listarPlataformas()
    {
        $sql = "SELECT id, nome FROM plataformas ORDER BY nome";
        return $this->pdo->query($sql)->fetchAll();
    }

    // Busca as classificações fixas para preencher o terceiro SELECT.
    public function listarClassificacoes()
    {
        $sql = "SELECT id, nome FROM classificacoes ORDER BY id";
        return $this->pdo->query($sql)->fetchAll();
    }
}
