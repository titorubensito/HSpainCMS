function formulario(selector) {
    const $form = $(selector);

    if (!$form.length) return;

    $form.on('submit', function(e) {
        e.preventDefault();

        const $submitBtn = $form.find('button[type="submit"]');
        const originalText = $submitBtn.html();
        const actionUrl = $form.attr('action');
        const method = $form.attr('method') || 'POST';
        
        const captchaAction = $form.data('captcha-action') || 'generic_form';

        $submitBtn.prop('disabled', true)
                  .html('<span class="animate-pulse">Verificando...</span>');

        grecaptcha.ready(function() {
            grecaptcha.execute(window.publicSiteKey, { action: captchaAction }).then(function(token) {
                
                let formData = $form.serializeArray();
                formData.push({ name: 'g-recaptcha-response', value: token });

                $.ajax({
                    type: method,
                    url: actionUrl,
                    data: $.param(formData),
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success') {
                            notyf.success(response.message);
                            
                            if (response.redirect_url) {
                                setTimeout(() => {
                                    window.location.href = response.redirect_url;
                                }, 1200);
                            }
                        } else {
                            notyf.error(response.message || 'Error de validación');
                            resetBtn();
                        }
                    },
                    error: function(xhr) {
                        const errorMsg = xhr.responseJSON?.message || 'Error de conexión fatal';
                        notyf.error(errorMsg);
                        resetBtn();
                    }
                });
            });
        });

        function resetBtn() {
            $submitBtn.prop('disabled', false).html(originalText);
        }
    });
}