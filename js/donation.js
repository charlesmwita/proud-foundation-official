document.addEventListener('DOMContentLoaded', function() {
    const donationBtns = document.querySelectorAll('.donation-btn');

    donationBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            donationBtns.forEach(item => item.classList.remove('active'));
            this.classList.add('active');
            const input = this.querySelector('input');
            if (input) input.checked = true;
        });
    });
});