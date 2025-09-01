document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('signup');
    
    form.addEventListener('submit', function(event) {
        // Prevent the form from submitting automatically
        event.preventDefault();
        
        // Get all form fields
        const username = document.getElementById('username').value.trim();
        const email = document.getElementById('email').value.trim();
        const password = document.getElementById('password').value.trim();
        const dob = document.getElementById('dob').value.trim();
        
        // Reset all error messages
        document.querySelector('.username-error').textContent = '';
        document.querySelector('.email-error').textContent = '';
        document.querySelector('.password-error').textContent = '';
        document.querySelector('.dob-error').textContent = '';
        
        // Flag to track if form has errors
        let hasErrors = false;
        
        // Validate username
        if (username === '') {
            document.querySelector('.username-error').textContent = 'Please enter a username';
            hasErrors = true;
        }
        
        // Validate email
        if (email === '') {
            document.querySelector('.email-error').textContent = 'Please enter an email address';
            hasErrors = true;
        } else if (!isValidEmail(email)) {
            document.querySelector('.email-error').textContent = 'Please enter a valid email address';
            hasErrors = true;
        }
        
        // Validate password
        if (password === '') {
            document.querySelector('.password-error').textContent = 'Please enter a password';
            hasErrors = true;
        } else if (password.length < 6) {
            document.querySelector('.password-error').textContent = 'Password must be at least 6 characters long';
            hasErrors = true;
        }
        
        // Validate date of birth
        if (dob === '') {
            const dobError = document.querySelector('.dob-error');
            dobError.textContent = 'Please enter your date of birth';
            dobError.style.display = 'block';
            hasErrors = true;
        }
        
        // If no errors, submit the form
        if (!hasErrors) {
            form.submit();
        }
    });
    
    // Function to validate email format
    function isValidEmail(email) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(email);
    }
});