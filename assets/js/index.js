$(document).ready(function() {

    $("#userLogin").submit(function(e) {
        e.preventDefault();

        const form = $(this);
        const url = form.attr('action');
        const method = form.attr('method') || 'POST';
        const submitButton = form.find('button[type="submit"]');
        const originalContent = submitButton.html();
        
        submitButton.prop('disabled', true)
                    .html('<i class="fas fa-spinner animate-spin mr-2"></i> Verificando...');

        grecaptcha.ready(function() {
            grecaptcha.execute(publicSiteKey, {action: 'login'}).then(function(token) {
                
                let formData = form.serializeArray(); 
                formData.push({ name: 'g-recaptcha-response', value: token });

                $.ajax({
                    type: method,
                    url: url,
                    data: $.param(formData), 
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === true) {
                            notyf.success(response.message); 
                            
                            if (response.redirect_url) {
                                setTimeout(function() {
                                    window.location.href = response.redirect_url; 
                                }, 2000);
                            }
                        } else {
                            notyf.error(response.message || 'Credenciales inválidas');
                            resetButton();
                        }
                    },
                    error: function(xhr) {
                        let errorMessage = 'Error de conexión. Inténtalo de nuevo.';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMessage = xhr.responseJSON.message;
                        }
                        notyf.error(errorMessage);
                        resetButton();
                    }
                });
            });
        });

        function resetButton() {
            submitButton.prop('disabled', false).html(originalContent);
        }

    });

});