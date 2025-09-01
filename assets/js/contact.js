document.addEventListener("DOMContentLoaded", function () {
    const contactForm = document.querySelector(".contact-form form");

    contactForm.addEventListener("submit", function (event) {
        event.preventDefault(); // Prevent form from reloading the page

        // Get input values
        let name = document.querySelector("input[name='name']").value.trim();
        let email = document.querySelector("input[name='email']").value.trim();
        let message = document.querySelector("textarea[name='message']").value.trim();

        // Validation
        if (name === "" || email === "" || message === "") {
            alert("All fields are required.");
            return;
        }

        if (!validateEmail(email)) {
            alert("Please enter a valid email address.");
            return;
        }

        // Send data using AJAX
        let formData = new FormData();
        formData.append("name", name);
        formData.append("email", email);
        formData.append("message", message);

        fetch("process_contact.php", {
            method: "POST",
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert("Your message has been sent successfully!");
                contactForm.reset(); // Reset form fields
            } else {
                alert("Error sending message. Please try again.");
            }
        })
        .catch(error => console.error("Error:", error));
    });

    function validateEmail(email) {
        let re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return re.test(email);
    }
});
