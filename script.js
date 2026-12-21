
$(document).ready(function() {

    $("#registrationForm").submit(function(event) {

        let name = $("#fullname").val().trim();
        let phone = $("#phone").val();

        if (name.length < 3) {
            alert("Please enter a valid full name.");
            event.preventDefault();
            return;
        }

        if (!/^[0-9]{10}$/.test(phone)) {
            alert("Please enter a valid 10-digit phone number.");
            event.preventDefault();
            return;
        }

        alert("Registration form submitted successfully!");

    });

});
