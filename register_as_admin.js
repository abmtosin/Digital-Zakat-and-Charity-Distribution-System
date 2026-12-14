
var txnPattern = /^[A-Za-z0-9]{8,12}$/;
var wholeNumberPattern = /^\d+$/;

function validateAdmin() {

    var beneficiaryIndex = document.getElementById("adminBeneficiary").selectedIndex;
    var fundIndex = document.getElementById("fundSource").selectedIndex;
    var amount = document.getElementById("distAmount").value.trim();
    var txn = document.getElementById("txnId").value.trim();
    var note = document.getElementById("distNote").value.trim();

    var valid = true;

    document.getElementById("beneficiaryError").innerHTML = "";
    document.getElementById("fundError").innerHTML = "";
    document.getElementById("amountError").innerHTML = "";
    document.getElementById("txnError").innerHTML = "";
    document.getElementById("noteError").innerHTML = "";
    document.getElementById("formMessage").innerHTML = "";

    if (beneficiaryIndex === 0) {
        document.getElementById("beneficiaryError").innerHTML = "Please select a beneficiary";
        valid = false;
    }

    if (fundIndex === 0) {
        document.getElementById("fundError").innerHTML = "Please select a fund source";
        valid = false;
    }

    if (amount === "") {
        document.getElementById("amountError").innerHTML = "Amount cannot be empty";
        valid = false;
    } else if (!wholeNumberPattern.test(amount)) {
        document.getElementById("amountError").innerHTML = "Amount must be a whole number";
        valid = false;
    } else if (parseInt(amount, 10) < 500 || parseInt(amount, 10) > 100000) {
        document.getElementById("amountError").innerHTML = "Amount must be between 500 and 100000 BDT";
        valid = false;
    }

    if (txn === "") {
        document.getElementById("txnError").innerHTML = "Transaction ID cannot be empty";
        valid = false;
    } else if (!txnPattern.test(txn)) {
        document.getElementById("txnError").innerHTML = "Transaction ID must be 8 to 12 letters or numbers";
        valid = false;
    }

    if (note === "") {
        document.getElementById("noteError").innerHTML = "Note cannot be empty";
        valid = false;
    } else if (note.length < 10) {
        document.getElementById("noteError").innerHTML = "Note must be at least 10 characters";
        valid = false;
    }

    if (valid) {
        document.getElementById("formMessage").innerHTML = "Funds Distributed Successfully!";
        document.getElementById("adminForm").reset();
    }

    return false;
}
