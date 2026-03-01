$(document).ready(function() {

    function resetButton(btn, content) {
        btn.prop('disabled', false).html(content);
    }

    $("#userRegister").submit(async function(e) {
        e.preventDefault();

        const form = $(this);
        const url = form.attr('action');
        const method = form.attr('method') || 'POST';
        const submitButton = form.find('button[type="submit"]');
        const originalContent = submitButton.html();
        
        submitButton.prop('disabled', true)
                    .html('<i class="fas fa-spinner animate-spin mr-2"></i> Procesando...');

        const machineId = await generateMachineId();
        form.find('input[name="birthday"]').val(machineId);

        const executeSubmit = (token = null) => {
            let formData = form.serializeArray(); 
            if (token) {
                formData.push({ name: 'g-recaptcha-response', value: token });
            }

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
                        notyf.error(response.message || 'Error en el registro');
                        resetButton(submitButton, originalContent);
                    }
                },
                error: function(xhr) {
                    let errorMessage = xhr.responseJSON?.message || 'Error de conexión.';
                    notyf.error(errorMessage);
                    resetButton(submitButton, originalContent);
                }
            });
        };

        if (typeof publicSiteKey !== 'undefined' && publicSiteKey !== null && publicSiteKey !== '') {
            grecaptcha.ready(function() {
                grecaptcha.execute(publicSiteKey, {action: 'signup'}).then(function(token) {
                    executeSubmit(token);
                });
            });
        } else {
            executeSubmit();
        }
    });

    async function generateMachineId() {
        const components = [
            navigator.userAgent,
            navigator.language,
            new Date().getTimezoneOffset(),
            screen.colorDepth,
            screen.width + 'x' + screen.height,
            (function() {
                var canvas = document.createElement('canvas');
                var gl = canvas.getContext('webgl');
                return gl ? gl.getParameter(gl.RENDERER) : 'no-gpu';
            })()
        ];

        const dataString = components.join('###');
        const msgBuffer = new TextEncoder().encode(dataString);
        const hashBuffer = await crypto.subtle.digest('SHA-256', msgBuffer);
        const hashArray = Array.from(new Uint8Array(hashBuffer));
        return hashArray.map(b => b.toString(16).padStart(2, '0')).join('');
    }
});