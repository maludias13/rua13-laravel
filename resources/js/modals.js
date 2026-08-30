
function modalProduto(inicialAberto = false) {
    return {
        aberto: inicialAberto,

        abrir() {
            this.aberto = true;
        },

        fechar() {
            this.aberto = false;
        },
    };
}

window.modalProduto = modalProduto;