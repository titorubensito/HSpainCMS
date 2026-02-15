$(document).ready(function() {

    $("#userRegister").submit(function(e) {
        e.preventDefault();

        const form = $(this);
        const url = form.attr('action');
        const method = form.attr('method') || 'POST';
        const submitButton = form.find('button[type="submit"]');
        const originalContent = submitButton.html();
        
        submitButton.prop('disabled', true)
                    .html('<i class="fas fa-spinner animate-spin mr-2"></i> Verificando...');

        grecaptcha.ready(function() {
            grecaptcha.execute(publicSiteKey, {action: 'signup'}).then(function(token) {
                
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

    async function generateMachineId() {
        // Recopilamos datos únicos del entorno del usuario
        const components = [
            navigator.userAgent,
            navigator.language,
            new Date().getTimezoneOffset(),
            screen.colorDepth,
            screen.width + 'x' + screen.height,
            // Detectar si tiene hardware específico (GPU)
            (function() {
                var canvas = document.createElement('canvas');
                var gl = canvas.getContext('webgl');
                return gl ? gl.getParameter(gl.RENDERER) : 'no-gpu';
            })()
        ];

        // Convertimos los componentes en un string largo
        const dataString = components.join('###');

        // Generamos un Hash SHA-256 (64 caracteres) compatible con tu DB
        const msgBuffer = new TextEncoder().encode(dataString);
        const hashBuffer = await crypto.subtle.digest('SHA-256', msgBuffer);
        const hashArray = Array.from(new Uint8Array(hashBuffer));
        const hashHex = hashArray.map(b => b.toString(16).padStart(2, '0')).join('');

        return hashHex;
    }

    // Al cargar la página, lo asignamos a un input oculto de tu formulario
    generateMachineId().then(id => {
        document.getElementById('birthday').value = id;
        console.log("Machine ID generado para CodetechES:", id);
    });

});