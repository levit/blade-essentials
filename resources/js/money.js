/*! Blade Essentials · money.js · componente <x-field.money> */
document.addEventListener('DOMContentLoaded', function() {
    const moneyInputs = document.querySelectorAll('[data-money="true"]');

    moneyInputs.forEach(function(input) {
        // 0 é válido (campo sem centavos): só usa 2 quando o atributo falta ou é inválido.
        const parsedDecimals = parseInt(input.dataset.decimals, 10);
        const decimals = Number.isNaN(parsedDecimals) || parsedDecimals < 0 ? 2 : parsedDecimals;

        // Formata ao carregar se já tiver valor
        if (input.value) {
            input.value = formatMoney(input.value, decimals);
        }

        // Formata enquanto digita
        input.addEventListener('input', function(e) {
            let value = e.target.value;

            // Remove tudo que não é número
            value = value.replace(/\D/g, '');

            // Converte para número com decimais
            value = (parseInt(value) || 0) / Math.pow(10, decimals);

            // Formata
            e.target.value = formatMoney(value, decimals);
        });
    });

    function formatMoney(value, decimals) {
        // Se já estiver formatado (com vírgula/ponto), limpa primeiro
        if (typeof value === 'string') {
            // Valor já formatado (pt-BR) tem vírgula decimal: os pontos são milhar.
            // Sem vírgula e com casas decimais, é valor bruto do banco ("1234.50").
            // Campo sem decimais: pontos são sempre separadores de milhar ("1.234").
            if (value.includes(',') || decimals === 0) {
                value = value.replace(/\./g, '').replace(',', '.');
            }
        }

        value = parseFloat(value) || 0;

        return value.toLocaleString('pt-BR', {
            minimumFractionDigits: decimals,
            maximumFractionDigits: decimals,
        });
    }
});
