/**
 * Dynamic Items Manager
 * Gerencia adição/remoção dinâmica de linhas em tabelas
 */
class DynamicItemsManager {
    constructor(options = {}) {
        this.container = options.container || '#items-container';
        this.template = options.template || '#item-template';
        this.addButton = options.addButton || '#btn-add-item';
        this.removeButton = options.removeButton || '.btn-remove-item';
        this.minItems = options.minItems || 1;
        this.maxItems = options.maxItems || 50;
        this.itemCount = options.initialCount || 1;

        this.init();
    }

    init() {
        this.bindEvents();
        this.updateButtons();
    }

    bindEvents() {
        // Adicionar item
        $(document).on('click', this.addButton, (e) => {
            e.preventDefault();
            this.addItem();
        });

        // Remover item
        $(document).on('click', this.removeButton, (e) => {
            e.preventDefault();
            const row = $(e.target).closest('tr');
            this.removeItem(row);
        });

        // Atualizar cálculos quando valores mudam
        $(document).on('input change', `${this.container} input, ${this.container} select`, () => {
            this.updateCalculations();
        });
    }

    addItem() {
        if (this.itemCount >= this.maxItems) {
            this.showToast('Limite máximo de itens atingido', 'warning');
            return;
        }

        const template = $(this.template).html();
        const newItem = template.replace(/\{index\}/g, this.itemCount);

        $(this.container + ' tbody').append(newItem);
        this.itemCount++;
        this.updateButtons();
        this.updateCalculations();

        // Trigger custom event
        $(document).trigger('dynamic-item-added', [this.itemCount - 1]);
    }

    removeItem(row) {
        if ($(this.container + ' tbody tr').length <= this.minItems) {
            this.showToast('Mínimo de 1 item obrigatório', 'warning');
            return;
        }

        const index = row.data('index');
        row.fadeOut(300, () => {
            row.remove();
            this.reindexItems();
            this.updateButtons();
            this.updateCalculations();

            // Trigger custom event
            $(document).trigger('dynamic-item-removed', [index]);
        });
    }

    reindexItems() {
        $(this.container + ' tbody tr').each((index, row) => {
            $(row).find('input, select, textarea').each((i, input) => {
                const name = $(input).attr('name');
                if (name) {
                    $(input).attr('name', name.replace(/\[\d+\]/, `[${index}]`));
                }
            });
            $(row).attr('data-index', index);
        });
        this.itemCount = $(this.container + ' tbody tr').length;
    }

    updateButtons() {
        const itemCount = $(this.container + ' tbody tr').length;

        // Mostrar/esconder botão de remover
        $(this.container + ' tbody tr').each((index, row) => {
            const removeBtn = $(row).find(this.removeButton);
            if (itemCount > this.minItems) {
                removeBtn.show();
            } else {
                removeBtn.hide();
            }
        });

        // Desabilitar botão adicionar se atingiu limite
        const addBtn = $(this.addButton);
        if (itemCount >= this.maxItems) {
            addBtn.prop('disabled', true);
        } else {
            addBtn.prop('disabled', false);
        }
    }

    updateCalculations() {
        // Método para ser sobrescrito pelas subclasses específicas
        // Ex: calcular totais em faturas, verificar estoque em dispensações
    }

    getItemCount() {
        return this.itemCount;
    }

    getItemsData() {
        const items = [];
        $(this.container + ' tbody tr').each((index, row) => {
            const itemData = {};
            $(row).find('input, select, textarea').each((i, input) => {
                const name = $(input).attr('name');
                if (name) {
                    const value = $(input).val();
                    itemData[name] = value;
                }
            });
            items.push(itemData);
        });
        return items;
    }

    showToast(message, type = 'info') {
        // Implementação básica - pode ser integrada com Toastr
        console.log(`[${type.toUpperCase()}] ${message}`);

        if (typeof toastr !== 'undefined') {
            toastr[type](message);
        }
    }
}

// Export para uso global
window.DynamicItemsManager = DynamicItemsManager;
