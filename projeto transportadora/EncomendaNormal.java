
public class EncomendaNormal {

    // Atributos privados da encomenda.
    // Private impede que outras classes alterem diretamente esses dados.
    private int nroPedido;
    private String dataPostagem;
    private double peso;

    // Retorna o número do pedido.
    public int getNroPedido() {
        return this.nroPedido;
    }

    // Altera o número do pedido.
    public void setNroPedido(int nroPedido) {
        this.nroPedido = nroPedido;
    }

    // Retorna a data de postagem.
    public String getDataPostagem() {
        return this.dataPostagem;
    }

    // Altera a data de postagem.
    public void setDataPostagem(String dataPostagem) {
        this.dataPostagem = dataPostagem;
    }

    // Retorna o peso da encomenda.
    public double getPeso() {
        return this.peso;
    }

    // Altera o peso da encomenda.
    public void setPeso(double peso) {
        this.peso = peso;
    }

    // Calcula o frete de uma encomenda normal.
    // A regra é: peso multiplicado pelo preço por KG.
    public double calcularFrete(double precoKg) {
        return this.peso * precoKg;
    }

}
