/**
 * Farmacia Items Manager
 * Gerencia itens de dispensação com verificação de estoque
 */
class FarmaciaItemsManager extends DynamicItemsManager {
    constructor(options = {}) {
        super({
            container: '#farmacia-items-container',
            template: '#farmacia-item-template',
            addButton: '#btn-add-item-farmacia',
            removeButton: '.btn-remove-item-farmacia',
            minItems: 1,
            maxItems: 10,
            ...options
        });

        this.totalField = options.totalField || '#total-dispensacao';
    }

    updateCalculations() {
        let total = 0;

        $(this.container + ' tbody tr').each((index, row) => {
            const quantidade = parseFloat($(row).find('input[name*="[quantidade]"]').val()) || 0;
            const precoUnitario = parseFloat($(row).find('input[name*="[preco_unitario]"]').val()) || 0;
            const totalItem = quantidade * precoUnitario;

            // Atualizar campo total do item
            $(row).find('input[name*="[total_item]"]').val(totalItem.toFixed(2));
            $(row).find('.total-item-display').text(totalItem.toLocaleString('pt-AO', {style: 'currency', currency: 'AOA'}));

            total += totalItem;
        });

        // Atualizar total
        $(this.totalField).val(total.toFixed(2));
        $(this.totalField).siblings('.total-display').text(total.toLocaleString('pt-AO', {style: 'currency', currency: 'AOA'}));
    }

    // Verificar disponibilidade de estoque
    checkStockAvailability(rowIndex) {
        const row = $(this.container + ` tbody tr[data-index="${rowIndex}"]`);
        const loteId = row.find('select[name*="[lote_id]"]').val();
        const quantidade = parseFloat(row.find('input[name*="[quantidade]"]').val()) || 0;

        if (loteId && quantidade > 0) {
            // AJAX call para verificar estoque
            $.get(`/api/estoque/lotes/${loteId}/disponibilidade`, { quantidade: quantidade })
                .done((response) => {
                    if (!response.disponivel) {
                        this.showStockWarning(row, response.mensagem);
                    } else {
                        this.clearStockWarning(row);
                    }
                })
                .fail(() => {
                    console.warn('Erro ao verificar estoque');
                });
        }
    }

    showStockWarning(row, message) {
        row.addClass('table-warning');
        let warningDiv = row.find('.stock-warning');
        if (warningDiv.length === 0) {
            warningDiv = $('<small class="stock-warning text-danger d-block"></small>');
            row.find('td').last().append(warningDiv);
        }
        warningDiv.text(message);
    }

    clearStockWarning(row) {
        row.removeClass('table-warning');
        row.find('.stock-warning').remove();
    }

    // Método específico para quando um lote é selecionado
    onLoteChange(rowIndex, loteData) {
        const row = $(this.container + ` tbody tr[data-index="${rowIndex}"]`);

        if (loteData) {
            // Preencher preço unitário automaticamente
            row.find('input[name*="[preco_unitario]"]').val(loteData.preco_venda || 0);

            // Mostrar informações do lote
            row.find('.lote-info').text(`${loteData.lote_codigo} - Exp: ${loteData.data_validade}`);

            // Verificar estoque
            this.checkStockAvailability(rowIndex);
        }

        this.updateCalculations();
    }
}

// Export
window.FarmaciaItemsManager = FarmaciaItemsManager;
