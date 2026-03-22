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

    $('#btn-olvide-pass').on('click', function(e) {
        e.preventDefault();

        Swal.fire({
            title: 'Recuperar contraseña',
            text: 'Introduce tu correo electrónico:',
            input: 'email',
            inputPlaceholder: 'ejemplo@correo.com',
            showCancelButton: true,
            confirmButtonText: 'Enviar enlace',
            cancelButtonText: 'Cancelar',
            showLoaderOnConfirm: true,
            preConfirm: (email) => {
                if (!email) {
                    Swal.showValidationMessage('Por favor, ingresa un correo válido');
                }
                return email;
            },
            allowOutsideClick: () => !Swal.isLoading()
        }).then((result) => {
            if (result.isConfirmed) {
                // Aquí ejecutamos el AJAX
                $.ajax({
                    url: '/api/auth/reset-password', // <--- CAMBIA ESTO
                    type: 'POST',
                    dataType: 'json',
                    data: {
                        email: result.value,
                        // Si usas reCAPTCHA v3 invisible, deberías obtener el token aquí
                        'g-recaptcha-response': '' 
                    },
                    beforeSend: function() {
                        Swal.fire({
                            title: 'Procesando...',
                            didOpen: () => { Swal.showLoading(); }
                        });
                    },
                    success: function(response) {
                        if (response.status === 'success') {
                            Swal.fire('¡Enviado!', response.message, 'success');
                        } else {
                            Swal.fire('Error', response.message, 'error');
                        }
                    },
                    error: function() {
                        Swal.fire('Error', 'No se pudo conectar con el servidor.', 'error');
                    }
                });
            }
        });
    });
});