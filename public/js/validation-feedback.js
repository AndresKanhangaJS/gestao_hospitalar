/**
 * Validation Feedback Manager
 * Gerencia feedback visual de validação em tempo real
 */
class ValidationFeedbackManager {
    constructor(options = {}) {
        this.inputSelector = options.inputSelector || 'input, select, textarea';
        this.feedbackDelay = options.feedbackDelay || 500;
        this.customValidators = options.customValidators || {};

        this.init();
    }

    init() {
        this.bindEvents();
    }

    bindEvents() {
        $(document).on('blur input change', this.inputSelector, (e) => {
            const $input = $(e.target);
            this.validateField($input);
        });

        // Limpar feedback quando começar a digitar
        $(document).on('input', this.inputSelector, (e) => {
            const $input = $(e.target);
            this.clearFieldFeedback($input);
        });
    }

    validateField($input) {
        const fieldName = $input.attr('name');
        const value = $input.val();
        const rules = this.getFieldRules($input);

        // Limpar feedback anterior
        this.clearFieldFeedback($input);

        // Executar validações
        const errors = this.runValidations(value, rules);

        if (errors.length > 0) {
            this.showFieldError($input, errors[0]);
            return false;
        } else {
            this.showFieldSuccess($input);
            return true;
        }
    }

    getFieldRules($input) {
        const rules = [];

        // Required
        if ($input.attr('required')) {
            rules.push('required');
        }

        // Email
        if ($input.attr('type') === 'email') {
            rules.push('email');
        }

        // Numeric
        if ($input.attr('type') === 'number') {
            rules.push('numeric');
        }

        // Min/Max length
        const minLength = $input.attr('minlength');
        const maxLength = $input.attr('maxlength');
        if (minLength) rules.push(`minlength:${minLength}`);
        if (maxLength) rules.push(`maxlength:${maxLength}`);

        // Custom data attributes
        const customRules = $input.data('validation');
        if (customRules) {
            rules.push(...customRules.split('|'));
        }

        return rules;
    }

    runValidations(value, rules) {
        const errors = [];

        rules.forEach(rule => {
            const [ruleName, ruleParam] = rule.split(':');

            switch (ruleName) {
                case 'required':
                    if (!value || value.trim() === '') {
                        errors.push('Este campo é obrigatório');
                    }
                    break;

                case 'email':
                    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                    if (value && !emailRegex.test(value)) {
                        errors.push('E-mail inválido');
                    }
                    break;

                case 'numeric':
                    if (value && isNaN(value)) {
                        errors.push('Deve ser um número');
                    }
                    break;

                case 'minlength':
                    if (value && value.length < parseInt(ruleParam)) {
                        errors.push(`Mínimo ${ruleParam} caracteres`);
                    }
                    break;

                case 'maxlength':
                    if (value && value.length > parseInt(ruleParam)) {
                        errors.push(`Máximo ${ruleParam} caracteres`);
                    }
                    break;
            }

            // Custom validators
            if (this.customValidators[ruleName]) {
                const customError = this.customValidators[ruleName](value, ruleParam);
                if (customError) {
                    errors.push(customError);
                }
            }
        });

        return errors;
    }

    showFieldError($input, message) {
        $input.addClass('is-invalid').removeClass('is-valid');

        // Adicionar mensagem de erro
        let $feedback = $input.siblings('.invalid-feedback');
        if ($feedback.length === 0) {
            $feedback = $('<div class="invalid-feedback"></div>');
            $input.after($feedback);
        }
        $feedback.text(message).show();

        // Trigger event
        $input.trigger('validation-error', [message]);
    }

    showFieldSuccess($input) {
        if ($input.val() && $input.val().trim() !== '') {
            $input.addClass('is-valid').removeClass('is-invalid');
            $input.siblings('.invalid-feedback').hide();

            // Trigger event
            $input.trigger('validation-success');
        } else {
            this.clearFieldFeedback($input);
        }
    }

    clearFieldFeedback($input) {
        $input.removeClass('is-invalid is-valid');
        $input.siblings('.invalid-feedback').hide();
    }

    validateForm($form) {
        let isValid = true;
        $form.find(this.inputSelector).each((i, input) => {
            if (!this.validateField($(input))) {
                isValid = false;
            }
        });
        return isValid;
    }

    addCustomValidator(name, validatorFunction) {
        this.customValidators[name] = validatorFunction;
    }
}

// Inicializar automaticamente
$(document).ready(() => {
    new ValidationFeedbackManager();
});

// Export para uso global
window.ValidationFeedbackManager = ValidationFeedbackManager;
