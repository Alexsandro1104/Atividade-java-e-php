<?php
// CONEXAO.PHP: cria e mantém a conexão entre o PHP e o MySQL.

class Conexao
{
    // Guarda a conexão para que o sistema não precise abrir várias conexões.
    private static $conexao = null;

    public static function conectar()
    {
        if (self::$conexao === null) {
            // Dados de acesso padrão do XAMPP.
            $servidor = "localhost";
            $banco = "crud_jogos";
            $usuario = "root";
            $senha = "";

            try {
                // PDO é a ferramenta do PHP usada para conversar com o MySQL.
                self::$conexao = new PDO(
                    "mysql:host=$servidor;dbname=$banco;charset=utf8mb4",
                    $usuario,
                    $senha
                );

                // Faz o PDO apresentar exceções quando ocorrer um erro SQL.
                self::$conexao->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

                // Retorna os resultados do banco como arrays associativos.
                self::$conexao->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            } catch (PDOException $e) {
                // Em desenvolvimento, mostra uma mensagem clara sobre a conexão.
                die("Erro ao conectar ao banco de dados. Confira o nome do banco e os dados de acesso. Detalhe: " . $e->getMessage());
            }
        }

        return self::$conexao;
    }
}
