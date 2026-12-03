document.addEventListener('DOMContentLoaded', function () {
    
    const paymentInput = document.getElementById('payment_amount');
    if (!paymentInput) {
        console.error('payment_amount input not found!');
        return;
    }
    
    const numButtons = document.querySelectorAll('.num-btn');
    const deleteBtn = document.getElementById('delBtn');
    
    numButtons.forEach(btn => {
        btn.addEventListener('click', () => {
            console.log(`Button clicked: ${btn.textContent}`);
            paymentInput.value += btn.textContent;

            calculateChange();
        });
    });

    deleteBtn.addEventListener('click', () => {
        console.log('Delete button clicked');
        paymentInput.value = paymentInput.value.slice(0, -1);
    });
});
