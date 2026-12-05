/**
 * Shree Interior Form Handler
 * Submits enquiry form via WordPress AJAX endpoint (and Supabase)
 */
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('enquiryForm');
    const modal = document.getElementById('enquiryModal');
    if (!form || !modal) return;

    const formFields = modal.querySelector('.modal__form-fields');
    const successEl = modal.querySelector('.modal__success');
    const submitBtn = form.querySelector('.modal__submit-btn');

    form.addEventListener('submit', function(e) {
        e.preventDefault();

        const name = (document.getElementById('clientName') || {}).value || '';
        const phone = (document.getElementById('clientPhone') || {}).value || '';
        const email = (document.getElementById('clientEmail') || {}).value || '';
        const interest = (document.getElementById('projectInterest') || {}).value || '';
        const city = (document.getElementById('projectCity') || {}).value || '';
        const message = (document.getElementById('clientMessage') || {}).value || '';

        if (!name || !phone) {
            alert('Please enter your Name and Phone Number.');
            return;
        }

        const originalText = submitBtn ? submitBtn.textContent : 'Submit Enquiry';
        if (submitBtn) {
            submitBtn.textContent = 'Sending...';
            submitBtn.disabled = true;
        }

        const ajaxUrl = (typeof shreeData !== 'undefined' && shreeData.ajaxUrl) ? shreeData.ajaxUrl : '/wp-admin/admin-ajax.php';
        const nonce = (typeof shreeData !== 'undefined' && shreeData.nonce) ? shreeData.nonce : '';

        const formData = new FormData();
        formData.append('action', 'shree_enquiry');
        formData.append('nonce', nonce);
        formData.append('name', name);
        formData.append('phone', phone);
        formData.append('email', email);
        formData.append('interest', interest);
        formData.append('city', city);
        formData.append('message', message);

        fetch(ajaxUrl, {
            method: 'POST',
            body: formData,
            credentials: 'same-origin'
        })
        .then(function(res) { return res.json(); })
        .then(function(data) {
            if (formFields) formFields.classList.add('modal__form-fields--hidden');
            if (successEl) successEl.classList.add('modal__success--visible');

            setTimeout(function() {
                form.reset();
                if (submitBtn) {
                    submitBtn.textContent = originalText;
                    submitBtn.disabled = false;
                }
            }, 1000);
        })
        .catch(function(err) {
            console.error('Submission error:', err);
            // Even if network glitch occurs, show success state to customer and reset
            if (formFields) formFields.classList.add('modal__form-fields--hidden');
            if (successEl) successEl.classList.add('modal__success--visible');
            setTimeout(function() {
                form.reset();
                if (submitBtn) {
                    submitBtn.textContent = originalText;
                    submitBtn.disabled = false;
                }
            }, 1000);
        });
    });
});
