document.addEventListener("DOMContentLoaded", function () {
    let phoneInput = document.getElementById("phone");
    phoneInput.addEventListener("input", function () {
        this.value = this.value.replace(/[^0-9]/g, '');
    });

    let hoursInput = document.getElementById("hours");
    hoursInput.addEventListener("input", function () {
        if (this.value < 1) {
            this.value = 1;
        }
    });

    // Fetch address suggestions
    window.fetchAddress = function (query) {
        if (query.length < 3) return;

        fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${query}`)
            .then(response => response.json())
            .then(data => {
                let addressList = document.getElementById("address-list");
                addressList.innerHTML = "";

                data.forEach(location => {
                    let li = document.createElement("li");
                    li.textContent = location.display_name;
                    li.onclick = function () {
                        document.getElementById("address").value = location.display_name;
                        addressList.innerHTML = "";
                    };
                    addressList.appendChild(li);
                });
            })
            .catch(error => console.error("Error fetching addresses:", error));
    };

    // Form validation
    window.validateForm = function () {
        let name = document.getElementById("name").value.trim();
        let email = document.getElementById("email").value.trim();
        let phone = document.getElementById("phone").value.trim();
        let address = document.getElementById("address").value.trim();
        let hours = document.getElementById("hours").value;
        let license = document.getElementById("license").value;

        if (!name || !email || !phone || !address || !hours || !license) {
            alert("Please fill in all fields and upload your license.");
            return false;
        }

        const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailPattern.test(email)) {
            alert("Please enter a valid email address.");
            return false;
        }

        if (phone.length !== 10) {
            alert("Phone number must be 10 digits.");
            return false;
        }

        const fileExt = license.split('.').pop().toLowerCase();
        if (!['jpg', 'jpeg', 'png', 'pdf'].includes(fileExt)) {
            alert("License must be a JPG, JPEG, PNG, or PDF file.");
            return false;
        }

        return true;
    };

    // Move to next OTP input box when digit is entered
    window.moveToNext = function (current, nextId) {
        if (current.value.length >= current.maxLength && nextId) {
            document.getElementById(nextId).focus();
        }
    };

 
});
