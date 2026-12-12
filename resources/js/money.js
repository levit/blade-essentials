/*! Blade Essentials · money.js · componente <x-field.money> */
document.addEventListener('DOMContentLoaded', function() {
    const moneyInputs = document.querySelectorAll('[data-money="true"]');

    moneyInputs.forEach(function(input) {
        const decimals = parseInt(input.dataset.decimals) || 2;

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
            value = value.replace(/\./g, '').replace(',', '.');
        }

        value = parseFloat(value) || 0;

        return value.toLocaleString('pt-BR', {
            minimumFractionDigits: decimals,
            maximumFractionDigits: decimals,
        });
    }
});
