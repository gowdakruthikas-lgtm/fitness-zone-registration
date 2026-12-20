$(document).ready(function () {

    $("form").submit(function () {

        let name = $("#name").val().trim();
        let phone = $("#phone").val().trim();

        if (name.length < 3) {
            alert("Please enter a valid name.");
            return false;
        }

        if (!/^[0-9]{10}$/.test(phone)) {
            alert("Please enter a valid 10-digit phone number.");
            return false;
        }

        return true;
    });

});