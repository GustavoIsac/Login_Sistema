document.addEventListener('DOMContentLoaded', () => {
    const forms = document.querySelectorAll('form');
    
    forms.forEach(form => {
        // Validação em tempo real
        const inputs = form.querySelectorAll('input[required], textarea[required]');
        
        inputs.forEach(input => {
            input.addEventListener('input', () => {
                validateField(input);
            });
            
            input.addEventListener('blur', () => {
                validateField(input);
            });
        });
        
        // Validação no submit
        form.addEventListener('submit', (e) => {
            let isValid = true;
            
            inputs.forEach(input => {
                if (!validateField(input)) {
                    isValid = false;
                }
            });
            
            if (!isValid) {
                e.preventDefault();
                
                // Rola até o primeiro erro
                const firstInvalid = form.querySelector(':invalid');
                if (firstInvalid) {
                    firstInvalid.scrollIntoView({
                        behavior: 'smooth',
                        block: 'center'
                    });
                }
            }
        });
    });
    
    function validateField(field) {
        const errorMessage = field.nextElementSibling;
        
        if (field.validity.valid) {
            if (errorMessage && errorMessage.classList.contains('error-message')) {
                errorMessage.style.display = 'none';
            }
            return true;
        } else {
            if (errorMessage && errorMessage.classList.contains('error-message')) {
                errorMessage.style.display = 'block';
                
                if (field.validity.valueMissing) {
                    errorMessage.textContent = 'Este campo é obrigatório';
                } else if (field.validity.tooShort) {
                    errorMessage.textContent = `Mínimo de ${field.minLength} caracteres`;
                } else if (field.validity.patternMismatch) {
                    errorMessage.textContent = 'Formato inválido';
                }
            }
            return false;
        }
    }
});