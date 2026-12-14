
var namePattern = /^[A-Za-z ]+$/;
var emailPattern = /^[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,}$/;
var phonePattern = /^01[3-9]\d{8}$/;

function validateDonor() {

    var name = document.getElementById("donorName").value.trim();
    var email = document.getElementById("donorEmail").value.trim();
    var phone = document.getElementById("donorPhone").value.trim();
    var typeIndex = document.getElementById("donationType").selectedIndex;
    var amount = document.getElementById("donationAmount").value.trim();

    var valid = true;

    document.getElementById("nameError").innerHTML = "";
    document.getElementById("emailError").innerHTML = "";
    document.getElementById("phoneError").innerHTML = "";
    document.getElementById("typeError").innerHTML = "";
    document.getElementById("amountError").innerHTML = "";
    document.getElementById("formMessage").innerHTML = "";

    if (name === "") {
        document.getElementById("nameError").innerHTML = "Name cannot be empty";
        valid = false;
    } else if (!namePattern.test(name)) {
        document.getElementById("nameError").innerHTML = "Name should contain only letters";
        valid = false;
    }

    if (email === "") {
        document.getElementById("emailError").innerHTML = "Email cannot be empty";
        valid = false;
    } else if (!emailPattern.test(email)) {
        document.getElementById("emailError").innerHTML = "Enter a valid email address";
        valid = false;
    }

    if (phone === "") {
        document.getElementById("phoneError").innerHTML = "Phone number cannot be empty";
        valid = false;
    } else if (!phonePattern.test(phone)) {
        document.getElementById("phoneError").innerHTML = "Enter a valid 11 digit number like 017XXXXXXXX";
        valid = false;
    }

    if (typeIndex === 0) {
        document.getElementById("typeError").innerHTML = "Please select a donation type";
        valid = false;
    }

    if (amount === "") {
        document.getElementById("amountError").innerHTML = "Amount cannot be empty";
        valid = false;
    } else if (isNaN(parseFloat(amount))) {
        document.getElementById("amountError").innerHTML = "Amount must be a number";
        valid = false;
    } else if (parseFloat(amount) < 100) {
        document.getElementById("amountError").innerHTML = "Minimum donation is 100 BDT";
        valid = false;
    }

    if (valid) {
        document.getElementById("formMessage").innerHTML = "Donation Successful!";
        document.getElementById("donorForm").reset();
    }

    return false;
}




function calculateZakat() {

    var cash = parseFloat(document.getElementById("cash").value) || 0;
    var gold = parseFloat(document.getElementById("gold").value) || 0;
    var biz = parseFloat(document.getElementById("biz").value) || 0;
    var debt = parseFloat(document.getElementById("debt").value) || 0;

    var total = cash + gold + biz - debt;

    if (total < 0) {
        total = 0;
    }

    var zakat = total * 0.025;

    document.getElementById("zakatResult").innerHTML =
        "Net wealth: ৳ " + total.toFixed(2) + "<br>" +
        "Zakat (2.5%): ৳ " + zakat.toFixed(2);
}
