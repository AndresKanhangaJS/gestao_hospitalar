/**
 * Faturacao Items Manager
 * Gerencia itens de fatura com cálculos automáticos
 */
class FaturacaoItemsManager extends DynamicItemsManager {
    constructor(options = {}) {
        super({
            container: '#faturacao-items-container',
            template: '#faturacao-item-template',
            addButton: '#btn-add-item-faturacao',
            removeButton: '.btn-remove-item-faturacao',
            minItems: 1,
            maxItems: 20,
            ...options
        });

        this.subtotalField = options.subtotalField || '#subtotal';
        this.descontoField = options.descontoField || '#desconto';
        this.totalField = options.totalField || '#total';
    }

    updateCalculations() {
        let subtotal = 0;

        $(this.container + ' tbody tr').each((index, row) => {
            const quantidade = parseFloat($(row).find('input[name*="[quantidade]"]').val()) || 0;
            const precoUnitario = parseFloat($(row).find('input[name*="[preco_unitario]"]').val()) || 0;
            const totalItem = quantidade * precoUnitario;

            // Atualizar campo total do item
            $(row).find('input[name*="[total_item]"]').val(totalItem.toFixed(2));
            $(row).find('.total-item-display').text(totalItem.toLocaleString('pt-AO', {style: 'currency', currency: 'AOA'}));

            subtotal += totalItem;
        });

        // Atualizar totais
        $(this.subtotalField).val(subtotal.toFixed(2));
        $(this.subtotalField).siblings('.subtotal-display').text(subtotal.toLocaleString('pt-AO', {style: 'currency', currency: 'AOA'}));

        const desconto = parseFloat($(this.descontoField).val()) || 0;
        const total = subtotal - desconto;

        $(this.totalField).val(total.toFixed(2));
        $(this.totalField).siblings('.total-display').text(total.toLocaleString('pt-AO', {style: 'currency', currency: 'AOA'}));
    }

    // Método específico para quando um produto é selecionado
    onProductChange(rowIndex, productData) {
        const row = $(this.container + ` tbody tr[data-index="${rowIndex}"]`);

        if (productData) {
            // Preencher preço unitário automaticamente
            row.find('input[name*="[preco_unitario]"]').val(productData.preco_venda_padrao || 0);

            // Atualizar unidade se disponível
            if (productData.unidade) {
                row.find('.unidade-display').text(productData.unidade);
            }
        }

        this.updateCalculations();
    }
}

// Export
window.FaturacaoItemsManager = FaturacaoItemsManager;
