
import java.util.Scanner;

public class Principal {

    public static void main(String[] args) {

        // Cria um Scanner para receber informações do teclado.
        Scanner entrada = new Scanner(System.in);

        // Cria o objeto da transportadora.
        Transportadora transportadora = new Transportadora();

        // Solicita o arquivo de configuração ao usuário.
        System.out.print("Nome do arquivo de configuração:");
        String arqConfig = entrada.nextLine();

        // Carrega os preços dos fretes.
        transportadora.carregarConfiguracoes(arqConfig);

        int opcao = 0;

        // Repete o menu enquanto o usuário não escolher sair.
        while (opcao != 4) {

            System.out.println("\n      SISTEMA DE TRANSPORTADORA     ");
            System.out.println("1 - Importar arquivo de encomendas");
            System.out.println("2 - Exibir encomendas Normais");
            System.out.println("3 - Exibir encomendas Expressas");
            System.out.println("4 - Sair");
            System.out.print("Escolha uma opção: ");

            // Recebe a opção digitada pelo usuário.
            String escolha = entrada.nextLine();

            try {
                opcao = Integer.parseInt(escolha);

                // Verifica qual opção foi escolhida.
                switch (opcao) {

                    case 1:

                        // Solicita o nome do arquivo de encomendas.
                        System.out.print("Digite o nome do arquivo de dados: ");
                        String arqDados = entrada.nextLine();

                        // Importa as encomendas do arquivo informado.
                        transportadora.importarDados(arqDados);

                        break;

                    case 2:

                        // Exibe a lista de encomendas normais.
                        transportadora.exibirEncomendasNormais();

                        break;

                    case 3:

                        // Exibe a lista de encomendas expressas.
                        transportadora.exibirEncomendasExpressas();

                        break;

                    case 4:

                        // Encerra o programa.
                        System.out.println("Sistema encerrado!");

                        break;

                    default:

                        System.out.println("Opção inválida!");

                        break;
                }

            } catch (NumberFormatException e) {

                // Acontece quando o usuário digita algo que não é número.
                System.out.println("Digite uma opção numérica válida!");

            }
        }

        // Fecha o Scanner ao terminar o programa.
        entrada.close();
    }
}
