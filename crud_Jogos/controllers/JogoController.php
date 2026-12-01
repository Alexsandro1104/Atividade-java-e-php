<?php
// CONTROLLER: recebe as ações da tela, valida os dados e chama o Model.

require_once __DIR__ . "/../models/Jogo.php";

class JogoController
{
    private $jogo;

    public function __construct()
    {
        // Cria o Model que fará as operações no banco.
        $this->jogo = new Jogo();
    }

    // Solicita ao Model a lista de jogos.
    public function listar()
    {
        return $this->jogo->listar();
    }

    // Reúne as opções que serão exibidas nos três campos SELECT.
    public function dadosFormulario()
    {
        return [
            "generos" => $this->jogo->listarGeneros(),
            "plataformas" => $this->jogo->listarPlataformas(),
            "classificacoes" => $this->jogo->listarClassificacoes()
        ];
    }

    // Valida todos os campos no servidor. O atributo HTML required não é usado.
    private function validar($dados)
    {
        $erros = [];

        // Confere se os valores recebidos são textos simples antes de usar trim().
        $nome = isset($dados["nome"]) && is_string($dados["nome"]) ? trim($dados["nome"]) : "";
        $ano = $dados["ano_lancamento"] ?? "";
        $genero = $dados["genero_id"] ?? "";
        $plataforma = $dados["plataforma_id"] ?? "";
        $classificacao = $dados["classificacao_id"] ?? "";

        // Valida o nome do jogo.
        if ($nome === "") {
            $erros[] = "O nome do jogo é obrigatório.";
        } elseif (strlen($nome) > 100) {
            $erros[] = "O nome deve ter no máximo 100 caracteres.";
        }

        // O ano precisa ser um número inteiro dentro do intervalo permitido.
        if ($ano === "" || !is_scalar($ano) || !ctype_digit((string) $ano)) {
            $erros[] = "Informe um ano válido.";
        } elseif ((int) $ano < 1950 || (int) $ano > (int) date("Y") + 5) {
            $erros[] = "O ano de lançamento está fora do intervalo permitido.";
        }

        // Busca as opções verdadeiras do banco para impedir IDs inventados no formulário.
        $opcoes = $this->dadosFormulario();

        $idsGeneros = array_map("strval", array_column($opcoes["generos"], "id"));
        $idsPlataformas = array_map("strval", array_column($opcoes["plataformas"], "id"));
        $idsClassificacoes = array_map("strval", array_column($opcoes["classificacoes"], "id"));

        // Verifica se cada SELECT recebeu um ID existente.
        if (!is_scalar($genero) || !in_array((string) $genero, $idsGeneros, true)) {
            $erros[] = "Selecione um gênero válido.";
        }

        if (!is_scalar($plataforma) || !in_array((string) $plataforma, $idsPlataformas, true)) {
            $erros[] = "Selecione uma plataforma válida.";
        }

        if (!is_scalar($classificacao) || !in_array((string) $classificacao, $idsClassificacoes, true)) {
            $erros[] = "Selecione uma classificação válida.";
        }

        return $erros;
    }

    // CREATE: valida os dados antes de pedir ao Model para cadastrar.
    public function cadastrar($dados)
    {
        $erros = $this->validar($dados);

        if (!empty($erros)) {
            return $erros;
        }

        // Remove espaços extras no começo e no final dos textos.
        $dados["nome"] = trim($dados["nome"]);

        $this->jogo->cadastrar($dados);

        return [];
    }

    // Busca um jogo para preencher o formulário de edição.
    public function buscar($id)
    {
        return $this->jogo->buscarPorId($id);
    }

    // UPDATE: valida os novos dados antes de atualizar o registro.
    public function atualizar($id, $dados)
    {
        $erros = $this->validar($dados);

        if (!empty($erros)) {
            return $erros;
        }

        $dados["nome"] = trim($dados["nome"]);

        $this->jogo->atualizar($id, $dados);

        return [];
    }

    // DELETE: só permite excluir quando o ID for um inteiro positivo.
    public function excluir($id)
    {
        if (!is_scalar($id) || !ctype_digit((string) $id) || (int) $id <= 0) {
            return false;
        }

        return $this->jogo->excluir((int) $id);
    }
}
