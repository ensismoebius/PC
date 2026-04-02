function exibirMensagem(mensagem) {
    alert(mensagem);
}

function calcularSoma(a, b) {
    return a + b;
}

function calcularMedia(a, b) {
    return (a + b) / 2;
}

function calcularProduto(a, b) {
    return a * b;
}

function calcularFator(a, b){
    if (b === 0) {
        return 0;
    }

    let soma = calcularSoma(a, b);
    let produto = calcularProduto(soma, b);
    let media = calcularMedia(soma, produto);
    return media;
}

function mostrarHoraAtual() {
    let dataAtual = new Date();
    
    let hora = dataAtual.getHours();
    let minutos = dataAtual.getMinutes();
    let segundos = dataAtual.getSeconds();

    document.getElementById("hora").textContent = "Hora atual: " + hora + ":" + minutos + ":" + segundos;

    // formata dataAtual para exibir a data completa e hora atual da localidade do usuário
    // let dataFormatada = dataAtual.toLocaleString();
    // document.getElementById("hora").textContent = "Data e hora atual: " + dataFormatada;
}