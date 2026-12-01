
public class EncomendaExpressa extends EncomendaNormal {

    // Atributos exclusivos da encomenda expressa.
    private int prazoEntrega;
    private String foneContato;

    // Retorna o prazo de entrega.
    public int getPrazoEntrega() {
        return this.prazoEntrega;
    }

    // Altera o prazo de entrega.
    public void setPrazoEntrega(int prazoEntrega) {
        this.prazoEntrega = prazoEntrega;
    }

    // Retorna o telefone de contato do recebedor.
    public String getFoneContato() {
        return this.foneContato;
    }

    // Altera o telefone de contato do recebedor.
    public void setFoneContato(String foneContato) {
        this.foneContato = foneContato;
    }

    // Sobrescrita do método calcularFrete da classe EncomendaNormal.
    @Override
    public double calcularFrete(double precoKg) {

        // Primeiro calcula o frete normal.
        double valorFrete = super.calcularFrete(precoKg);
        //essa porte e responsavel pelo acrescimo dos 25% ao valor
        // Se o prazo for de até 2 dias.
        if (this.prazoEntrega <= 2) {
            valorFrete = valorFrete * 1.25;
        }

        return valorFrete;
    }

}
