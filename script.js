document.addEventListener('DOMContentLoaded', () => {
    const handleFormSubmit = (formId, responseId) => {
        const form = document.getElementById(formId);
        const responseDiv = document.getElementById(responseId);

        form.addEventListener('submit', (event) => {
            event.preventDefault();

            const formData = new FormData(form);

            fetch('api.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                responseDiv.innerHTML = data.message;
                if (data.success) {
                    responseDiv.className = 'response success';
                } else {
                    responseDiv.className = 'response error';
                }
            })
            .catch(error => {
                console.error('Error:', error);
                responseDiv.innerHTML = 'An error occurred. Please try again.';
                responseDiv.className = 'response error';
            });
        });
    };

    handleFormSubmit('humpy-dumpy-form', 'humpy-dumpy-response');
    handleFormSubmit('sweet-corn-form', 'sweet-corn-response');
    handleFormSubmit('chick-boy-form', 'chick-boy-response');
});