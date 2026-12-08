/**
 * AJAX Form Handler
 * Gerencia submissões AJAX padronizadas com feedback visual
 */
class AjaxFormHandler {
    constructor(options = {}) {
        this.formSelector = options.formSelector || 'form[data-ajax="true"]';
        this.loadingText = options.loadingText || '<i class="spinner-border spinner-border-sm me-2"></i> Processando...';
        this.successCallback = options.successCallback || this.defaultSuccessCallback;
        this.errorCallback = options.errorCallback || this.defaultErrorCallback;

        this.init();
    }

    init() {
        $(document).on('submit', this.formSelector, (e) => {
            e.preventDefault();
            this.handleSubmit(e.target);
        });
    }

    handleSubmit(form) {
        const $form = $(form);
        const submitBtn = $form.find('button[type="submit"]');
        const originalBtnText = submitBtn.html();

        // Desabilitar botão e mostrar loading
        submitBtn.prop('disabled', true).html(this.loadingText);

        // Preparar dados
        const formData = this.prepareFormData($form);

        // Fazer requisição AJAX
        $.ajax({
            url: $form.attr('action'),
            method: $form.attr('method') || 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: (response) => {
                this.successCallback(response, $form, submitBtn, originalBtnText);
            },
            error: (xhr) => {
                this.errorCallback(xhr, $form, submitBtn, originalBtnText);
            }
        });
    }

    prepareFormData($form) {
        if ($form.attr('enctype') === 'multipart/form-data') {
            return new FormData($form[0]);
        } else {
            return $form.serialize();
        }
    }

    defaultSuccessCallback(response, $form, submitBtn, originalBtnText) {
        submitBtn.prop('disabled', false).html(originalBtnText);

        if (response.success) {
            // Mostrar sucesso
            this.showSuccess(response.message || 'Operação realizada com sucesso!');

            // Redirect se especificado
            if (response.data && response.data.redirect) {
                setTimeout(() => {
                    window.location.href = response.data.redirect;
                }, 1500);
            } else {
                // Reload da página
                setTimeout(() => {
                    location.reload();
                }, 1500);
            }
        } else {
            this.showError(response.message || 'Erro desconhecido');
        }
    }

    defaultErrorCallback(xhr, $form, submitBtn, originalBtnText) {
        submitBtn.prop('disabled', false).html(originalBtnText);

        if (xhr.status === 422) {
            // Erros de validação
            const errors = xhr.responseJSON.errors;
            this.showValidationErrors(errors);
        } else if (xhr.status === 419) {
            // CSRF token expirado
            this.showError('Sessão expirada. Recarregue a página.');
        } else {
            // Outros erros
            const message = xhr.responseJSON?.message || 'Erro na comunicação com o servidor';
            this.showError(message);
        }
    }

    showSuccess(message) {
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                icon: 'success',
                title: 'Sucesso!',
                text: message,
                timer: 2000,
                showConfirmButton: false
            });
        }

        if (typeof toastr !== 'undefined') {
            toastr.success(message);
        }
    }

    showError(message) {
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                icon: 'error',
                title: 'Erro!',
                text: message
            });
        } else {
            alert('Erro: ' + message);
        }

        if (typeof toastr !== 'undefined') {
            toastr.error(message);
        }
    }

    showValidationErrors(errors) {
        let errorHtml = '<ul class="text-start mb-0">';
        Object.values(errors).forEach(errorArray => {
            errorArray.forEach(error => {
                errorHtml += `<li>${error}</li>`;
            });
        });
        errorHtml += '</ul>';

        if (typeof Swal !== 'undefined') {
            Swal.fire({
                icon: 'warning',
                title: 'Dados Inválidos',
                html: errorHtml
            });
        } else {
            alert('Dados inválidos:\n' + Object.values(errors).flat().join('\n'));
        }
    }
}

// Inicializar automaticamente
$(document).ready(() => {
    new AjaxFormHandler();
});

// Export para uso global
window.AjaxFormHandler = AjaxFormHandler;
