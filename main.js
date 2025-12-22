document.addEventListener('DOMContentLoaded', function() {
    const contactForm = document.getElementById('contactForm');
    const successOverlay = document.getElementById('success-overlay');
    const sendAgainBtn = document.getElementById('send-again-btn');
    const submitting = document.querySelector('.submitting');

    contactForm.addEventListener('submit', function(e) {
        e.preventDefault();

        submitting.style.display = 'block';

        const formData = new FormData(contactForm);
        
        fetch('contact.php', {
            method: 'POST',
            body: formData
        })
        .then(response => {
            if (response.ok) {
                return response.text();
            }
            throw new Error('Network response was not ok.');
        })
        .then(data => {
            submitting.style.display = 'none';
            contactForm.reset();
            successOverlay.classList.add('visible');
        })
        .catch(error => {
            console.error('There was a problem with the fetch operation:', error);
            submitting.style.display = 'none';
            alert('An error occurred. Please try again later.');
        });
    });

    sendAgainBtn.addEventListener('click', function() {
        successOverlay.classList.remove('visible');
    });
});
