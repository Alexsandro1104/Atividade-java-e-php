
import java.io.BufferedReader;
import java.io.FileReader;
import java.io.IOException;

//significa que a Transportadora deverá implementar os 
// dois métodos definidos na interface ImportacaoArquivo.java.
public class Transportadora implements ImportacaoArquivos {

    // Vetor que armazena até 1000 encomendas normais.
    private EncomendaNormal[] encomendasNormais = new EncomendaNormal[1000];

    // Vetor que armazena até 1000 encomendas expressas.
    private EncomendaExpressa[] encomendasExpressas = new EncomendaExpressa[1000];

    // Contadores que indicam quantas posições já estão ocupadas.
    private int qtdNormais = 0;
    private int qtdExpressas = 0;

    // Preços por KG carregados do arquivo de configuração.
    private double precoKgNormal;
    private double precoKgExpressa;

    // Carrega os preços do arquivo de configuração.
    @Override
    public void carregarConfiguracoes(String arqConfig) {

        try {
            BufferedReader br = new BufferedReader(
                    new FileReader(arqConfig));

            String linha;

            // Lê o arquivo linha por linha.
            while ((linha = br.readLine()) != null) {

                // Separa os dados usando o ponto e vírgula.
                String[] dados = linha.split(";");

                // Ignora o cabeçalho do arquivo.
                if (dados[0].equals("Tipo Encomenda")) {
                    continue;
                }

                String sigla = dados[1];
                double preco = Double.parseDouble(dados[2]);

                // Identifica o tipo de encomenda pela sigla.
                if (sigla.equals("EN")) {
                    precoKgNormal = preco;
                } else if (sigla.equals("EE")) {
                    precoKgExpressa = preco;
                }
            }

            br.close();

            System.out.println("Configurações carregadas!");

        } catch (IOException e) {
            System.out.println("Erro ao ler o arquivo de configuração.");
        }
    }

    // Importa os dados de um arquivo de encomendas.
    @Override
    public void importarDados(String arqDadosEntrada) {

        try {
            BufferedReader br = new BufferedReader(
                    new FileReader(arqDadosEntrada));

            String linha;

            // Lê cada encomenda do arquivo.
            while ((linha = br.readLine()) != null) {

                // Separa os campos de cada encomenda.
                String[] dados = linha.split(";", -1);

                // Ignora o cabeçalho do arquivo.
                if (dados[0].equals("Nro pedido")) {
                    continue;
                }

                int nroPedido = Integer.parseInt(dados[0]);
                String dataPostagem = dados[1];
                String tipo = dados[2];
                String prazo = dados[3];
                double peso = Double.parseDouble(dados[4]);
                String fone = dados[5];

                // Verifica se a encomenda é normal.
                if (tipo.equals("EN")) {

                    if (qtdNormais < 1000) {

                        EncomendaNormal encomenda = new EncomendaNormal();

                        encomenda.setNroPedido(nroPedido);
                        encomenda.setDataPostagem(dataPostagem);
                        encomenda.setPeso(peso);

                        // Guarda a encomenda na próxima posição livre.
                        encomendasNormais[qtdNormais] = encomenda;

                        qtdNormais++;
                    }

                    // Verifica se a encomenda é expressa.
                } else if (tipo.equals("EE")) {

                    if (qtdExpressas < 1000) {

                        EncomendaExpressa encomenda = new EncomendaExpressa();

                        encomenda.setNroPedido(nroPedido);
                        encomenda.setDataPostagem(dataPostagem);
                        encomenda.setPeso(peso);
                        encomenda.setPrazoEntrega(
                                Integer.parseInt(prazo));
                        encomenda.setFoneContato(fone);

                        // Guarda a encomenda na próxima posição livre.
                        encomendasExpressas[qtdExpressas] = encomenda;

                        qtdExpressas++;
                    }
                }
            }

            br.close();

            System.out.println("Arquivo importado com sucesso!");

        } catch (IOException e) {
            System.out.println("Erro ao ler o arquivo de encomendas.");
        }
    }

    // Exibe todas as encomendas normais.
    public void exibirEncomendasNormais() {

        System.out.println("\nENCOMENDAS NORMAIS");

        for (int i = 0; i < qtdNormais; i++) {

            double frete = encomendasNormais[i].calcularFrete(precoKgNormal);

            System.out.printf(
                    "Pedido: %d | Peso: %.2f | Frete: R$ %.2f%n",
                    encomendasNormais[i].getNroPedido(),
                    encomendasNormais[i].getPeso(),
                    frete);
        }
    }

    // Exibe todas as encomendas expressas.
    public void exibirEncomendasExpressas() {

        System.out.println("\nENCOMENDAS EXPRESSAS");

        for (int i = 0; i < qtdExpressas; i++) {

            double frete = encomendasExpressas[i].calcularFrete(precoKgExpressa);

            System.out.printf(
                    "Pedido: %d | Peso: %.2f | Frete: R$ %.2f%n",
                    encomendasExpressas[i].getNroPedido(),
                    encomendasExpressas[i].getPeso(),
                    frete);
        }
    }

}
