
var wholeNumberPattern = /^\d+$/;
var nidPattern = /^(\d{10}|\d{13}|\d{17})$/;
var filePattern = /\.(pdf|jpg|jpeg|png)$/i;

function validateBeneficiary() {

    var helpTypeIndex = document.getElementById("helpType").selectedIndex;
    var amount = document.getElementById("helpAmount").value.trim();
    var reason = document.getElementById("helpReason").value.trim();
    var fileInput = document.getElementById("helpFile");
    var nid = document.getElementById("nid").value.trim();

    var valid = true;

    document.getElementById("helpTypeError").innerHTML = "";
    document.getElementById("helpAmountError").innerHTML = "";
    document.getElementById("reasonError").innerHTML = "";
    document.getElementById("fileError").innerHTML = "";
    document.getElementById("nidError").innerHTML = "";
    document.getElementById("formMessage").innerHTML = "";

    if (helpTypeIndex === 0) {
        document.getElementById("helpTypeError").innerHTML = "Please select a type of help";
        valid = false;
    }

    if (amount === "") {
        document.getElementById("helpAmountError").innerHTML = "Amount cannot be empty";
        valid = false;
    } else if (!wholeNumberPattern.test(amount)) {
        document.getElementById("helpAmountError").innerHTML = "Amount must be a whole number";
        valid = false;
    } else if (parseInt(amount, 10) < 500 || parseInt(amount, 10) > 50000) {
        document.getElementById("helpAmountError").innerHTML = "Amount must be between 500 and 50000 BDT";
        valid = false;
    }

    if (reason === "") {
        document.getElementById("reasonError").innerHTML = "Reason cannot be empty";
        valid = false;
    } else if (reason.length < 20) {
        document.getElementById("reasonError").innerHTML = "Reason must be at least 20 characters";
        valid = false;
    }

    if (fileInput.files.length === 0) {
        document.getElementById("fileError").innerHTML = "Please upload a supporting document";
        valid = false;
    } else if (!filePattern.test(fileInput.files[0].name)) {
        document.getElementById("fileError").innerHTML = "Only PDF, JPG or PNG files are allowed";
        valid = false;
    } else if (fileInput.files[0].size > 2 * 1024 * 1024) {
        document.getElementById("fileError").innerHTML = "File size must be under 2 MB";
        valid = false;
    }

    if (nid === "") {
        document.getElementById("nidError").innerHTML = "NID cannot be empty";
        valid = false;
    } else if (!nidPattern.test(nid)) {
        document.getElementById("nidError").innerHTML = "NID must be 10, 13 or 17 digits";
        valid = false;
    }

    if (valid) {
        document.getElementById("formMessage").innerHTML = "Application Submitted Successfully!";
        document.getElementById("beneficiaryForm").reset();
    }

    return false;
}
