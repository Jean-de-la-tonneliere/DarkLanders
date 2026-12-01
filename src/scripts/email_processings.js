document.getElementById('contactForm')
    .addEventListener('submit', async function (e) {

        e.preventDefault();

        const form = this;
        const responseDiv = document.getElementById('formResponse');

        responseDiv.innerHTML = 'Envoi en cours...';

        try {
            const response = await fetch(window.location.href, {
                method: 'POST',
                body: new FormData(form)
            });

            const result = await response.json();

            if (result.success) {
                responseDiv.innerHTML =
                    '<div class="alert alert-success">' +
                    result.message +
                    '</div>';

                form.reset();

            } else {
                responseDiv.innerHTML =
                    '<div class="alert alert-danger">' +
                    result.message +
                    '</div>';
            }

        } catch (error) {
            responseDiv.innerHTML =
                '<div class="alert alert-danger">' +
                'Une erreur est survenue. Veuillez réessayer.' +
                '</div>';
        }
    });