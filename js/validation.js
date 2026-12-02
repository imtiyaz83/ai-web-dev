function validateForm() {

    var name = document.forms["contactUs"]["name"].value.trim();
    var email = document.forms["contactUs"]["email"].value.trim();
    var mobile = document.forms["contactUs"]["mobile"].value.trim();

    // Clear previous error messages
    document.getElementById("nameError").innerHTML = "";
    document.getElementById("emailError").innerHTML = "";
    document.getElementById("mobileError").innerHTML = "";

    var isValid = true;

    if (name == "") {
        document.getElementById("nameError").innerHTML =
            "Name field is required";
        isValid = false;
    }

    if (email == "") {
        document.getElementById("emailError").innerHTML =
            "Email field is required";
        isValid = false;
    }

    if (mobile == "") {
        document.getElementById("mobileError").innerHTML =
            "Mobile field is required";
        isValid = false;
    }

    return isValid;
}




function validateRegistration() {

    // Get form values
    var name = document.forms["registration"]["name"].value.trim();
    var email = document.forms["registration"]["email"].value.trim();
    var password = document.forms["registration"]["password"].value.trim();
    var mobile = document.forms["registration"]["mobile"].value.trim();

    // Clear previous error messages
    document.getElementById("nameError").innerHTML = "";
    document.getElementById("emailError").innerHTML = "";
    document.getElementById("passwordError").innerHTML = "";
    document.getElementById("mobileError").innerHTML = "";

    var isValid = true;

    // Name Validation
    if (name == "") {
        document.getElementById("nameError").innerHTML =
            "Name field is required";
        isValid = false;
    }

    // Email Validation
    var emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    if (email == "") {
        document.getElementById("emailError").innerHTML =
            "Email field is required";
        isValid = false;
    }
    else if (!emailPattern.test(email)) {
        document.getElementById("emailError").innerHTML =
            "Please enter a valid email address";
        isValid = false;
    }

    // Password Validation
    if (password == "") {
        document.getElementById("passwordError").innerHTML =
            "Password field is required";
        isValid = false;
    }

    // Mobile Validation
    if (mobile == "") {
        document.getElementById("mobileError").innerHTML =
            "Mobile field is required";
        isValid = false;
    }

    return isValid;
}

