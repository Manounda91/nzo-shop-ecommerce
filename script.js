document.addEventListener('DOMContentLoaded', () => {
    let count = 0;
    const cartCountElement = document.getElementById('cart-count');
    const buttons = document.querySelectorAll('.btn-buy');

    buttons.forEach(button => {
        button.addEventListener('click', () => {
            count++;
            cartCountElement.textContent = count;

            // Petit effet visuel sur le bouton
            const originalText = button.textContent;
            button.textContent = '✓ Ajouté !';
            button.style.backgroundColor = '#28a745';

            setTimeout(() => {
                button.textContent = originalText;
                button.style.backgroundColor = '';
            }, 1000);
        });
    });
});