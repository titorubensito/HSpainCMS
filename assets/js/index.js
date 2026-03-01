$(document).ready(function() {
        $("#userLogin").submit(function(e) {
            e.preventDefault();

            const form = $(this);
            const url = form.attr('action');
            const submitButton = form.find('button[type="submit"]');
            const originalContent = submitButton.html();
            
            submitButton.prop('disabled', true)
                        .html('<i class="fas fa-spinner animate-spin mr-2"></i> Verificando...');

            const sendForm = (token = null) => {
                let formData = form.serializeArray(); 
                if (token) {
                    formData.push({ name: 'g-recaptcha-response', value: token });
                }

                $.ajax({
                    type: 'POST',
                    url: url,
                    data: $.param(formData), 
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === true) {
                            notyf.success(response.message); 
                            if (response.redirect_url) {
                                setTimeout(() => { window.location.href = response.redirect_url; }, 2000);
                            }
                        } else {
                            notyf.error(response.message || 'Error');
                            resetButton();
                        }
                    },
                    error: function(xhr) {
                        notyf.error(xhr.responseJSON?.message || 'Error de conexión');
                        resetButton();
                    }
                });
            };

            if (typeof publicSiteKey !== 'undefined' && publicSiteKey !== null && publicSiteKey !== '') {
                grecaptcha.ready(function() {
                    grecaptcha.execute(publicSiteKey, {action: 'login'}).then(function(token) {
                        sendForm(token);
                    });
                });
            } else {
                sendForm();
            }

            function resetButton() {
                submitButton.prop('disabled', false).html(originalContent);
            }
        });
    });