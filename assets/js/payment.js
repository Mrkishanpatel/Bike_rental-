
    document.getElementById("paymentForm").addEventListener("submit", function(event) {
        event.preventDefault(); // Prevent default form submission

        let selectedPayment = document.querySelector('input[name="payment_method"]:checked');
        if (!selectedPayment) {
            alert("Please select a payment method.");
            return;
        }

        let paymentMethod = selectedPayment.value;

        if (paymentMethod === "upi") {
            window.location.href = "upi.php?booking_id=<?php echo $booking['id']; ?>&total_price=<?php echo $total_price; ?>";
        } else {
            this.submit(); // Continue with normal form submission for cash
        }
    });
