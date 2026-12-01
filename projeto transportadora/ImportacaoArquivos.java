
public interface ImportacaoArquivos {

    // Método responsável por carregar os preços do arquivo de configuração.
    void carregarConfiguracoes(String arqConfig);

    // Método responsável por importar os dados das encomendas.
    void importarDados(String arqDadosEntrada);

}
