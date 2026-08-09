document.addEventListener("DOMContentLoaded", function () {

    function setupPasswordToggle(buttonId, inputId) {

        const button = document.getElementById(buttonId);
        const input = document.getElementById(inputId);

        if (!button || !input) return;

        button.addEventListener("click", function (e) {

            e.preventDefault();

            console.log(buttonId + " clicked");

            if (input.type === "password") {
                input.type = "text";
                this.innerHTML = '<i class="fa-solid fa-eye-slash"></i>';
            } else {
                input.type = "password";
                this.innerHTML = '<i class="fa-solid fa-eye"></i>';
            }

        });
    }

    setupPasswordToggle("togglePassword", "password");
    setupPasswordToggle("toggleConfirmPassword", "confirm_password");

});