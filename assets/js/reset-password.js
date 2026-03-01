$(document).ready(function() {
        $("#formChangePassword").submit(function(e) {
            e.preventDefault();

            const form = $(this);
            const btn = $("#btnSubmit");
            const originalText = btn.text();

            btn.prop('disabled', true).text('Procesando...');

            const sendRequest = (captchaToken = null) => {
                let data = form.serializeArray();
                if (captchaToken) {
                    data.push({ name: 'g-recaptcha-response', value: captchaToken });
                }

                $.ajax({
                    url: form.attr('action'),
                    type: 'POST',
                    data: $.param(data),
                    dataType: 'json',
                    success: function(res) {
                        if (res.status) {
                            notyf.success(res.message);
                            if (res.redirect_url) {
                                setTimeout(() => window.location.href = res.redirect_url, 2000);
                            }
                        } else {
                            notyf.error(res.message);
                            btn.prop('disabled', false).text(originalText);
                        }
                    },
                    error: function() {
                        notyf.error('Error de servidor. Inténtalo más tarde.');
                        btn.prop('disabled', false).text(originalText);
                    }
                });
            };

            if (publicSiteKey) {
                grecaptcha.ready(function() {
                    grecaptcha.execute(publicSiteKey, {action: 'reset_password'}).then(function(token) {
                        sendRequest(token);
                    });
                });
            } else {
                sendRequest();
            }
        });
    });