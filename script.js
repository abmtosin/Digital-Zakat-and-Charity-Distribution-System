function getField(name) 
{
    return document.querySelector('[name="' + name + '"]');
}

function getValue(name) 
{
    var field = getField(name);
    if (field === null)
         {
        return "";
    }
    return field.value.trim();
}

function isOnlyDigits(text) 
{
    return /^[0-9]+$/.test(text);
}

function isValidEmail(email) 

{
    return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
}

function getMessageBox()


{


    var box = document.getElementById("messageBox");
    if (box === null) {
        box = document.createElement("div");
        box.id = "messageBox";
        var place = document.querySelector(".navbar");
        if (place === null) {
            place = document.querySelector(".header");
        }
        if (place !== null) {
            place.parentNode.insertBefore(box, place.nextSibling);
        }
         else {
            document.body.insertBefore(box, document.body.firstChild);
        }
    }
    return box;
}

function showMessage(message, color)

{
    var box = getMessageBox();
    box.innerHTML =
        '<p style="text-align:center; font-size:20px; font-weight:bold; ' +
        'color:' + color + '; background-color:white; ' +
        'width:500px; max-width:90%; margin:15px auto; padding:10px; border-radius:8px;">' +
        message + '</p>';
    window.scrollTo(0, 0);
}

function showError(message) 
{
    showMessage(message, "red");
    return false;
}

function showSuccess(message, nextPage)

{
    showMessage(message, "green");
    setTimeout(function () {
        window.location.href = nextPage;
    }, 1500);
}

function validateLogin() {
    if (getValue("username") === "")
    {
        return showError("Please enter your username");
    }
    if (getValue("password").length < 6) 
        
{
        return showError("Password must be at least 6 characters");
    }
    return true;
}

function validateRegistration() {
    if (getValue("fullName") === "")
        
        
    {
        return showError("Please enter your full name");
    }
    if (getValue("username").length < 4) 
    {
        return showError("Username must be at least 4 characters");
    }
if (getValue("password").length < 6) 
    {
        return showError("Password must be at least 6 characters");
    }
    if (getValue("password") !== getValue("retypePassword")) 
    {
        return showError("Passwords do not match");
    }
    var nid = getValue("nid");
    if (!isOnlyDigits(nid) || nid.length < 10 || nid.length > 17) 
        
    {
        return showError("NID must be 10 to 17 digits");
    }
    var phone = getValue("phone");
if (!isOnlyDigits(phone) || phone.length !== 11)

{
        return showError("Phone number must be 11 digits");
    }
    if (getValue("fathersName") === "")
    {
     return showError("Please enter your father's name");
    }
    if (getValue("mothersName") === "")
        

        {
        return showError("Please enter your mother's name");
    }
    if (getValue("dob") === "") {
        return showError("Please select your date of birth");
    }
    if (!isValidEmail(getValue("email"))) {
          return showError("Please enter a valid email");
    }
    if (getValue("permanentAddress") === "") 
        
        {
        return showError("Please enter your permanent address");
    }
    if (getValue("presentAddress") === "")
         {
        return showError("Please enter your present address");
    }
    return true;
}

function validateApplyForAid() {
    if (getValue("address") === "") {
        return showError("Please enter your address");
    }
    var income = getValue("monthly income");
    if (income === "" || Number(income) < 0) {
        return showError("Please enter a valid monthly income");
    }
    var members = getValue("number of family member's");
    if (members === "" || Number(members) < 1) {
        return showError("Number of family members must be at least 1");
    }
    var nid = getValue("NID");
    if (!isOnlyDigits(nid) || nid.length < 10 || nid.length > 17) {
        return showError("NID must be 10 to 17 digits");
    }
    return true;
}

function validateEditProfile() {
    if (getValue("Full Name") === "") {
        return showError("Please enter your full name");
    }
    var income = getValue("Monthly Income(BDT)");
    if (income === "" || Number(income) < 0) {
        return showError("Please enter a valid monthly income");
    }
    if (!isValidEmail(getValue("email"))) {
        return showError("Please enter a valid email");
    }
    var members = getValue("number of family member's");
    if (members === "" || Number(members) < 1) {
        return showError("Number of family members must be at least 1");
    }
    var nid = getValue("NID");
    if (!isOnlyDigits(nid) || nid.length < 10 || nid.length > 17) {
        return showError("NID must be 10 to 17 digits");
    }
    var phone = getValue("Phone");
    if (!isOnlyDigits(phone) || phone.length !== 11) {
        return showError("Phone number must be 11 digits");
    }
    if (getValue("address") === "") {
        return showError("Please enter your address");
    }
    return true;
}

var loginForm = document.getElementById("loginForm");
if (loginForm !== null) {
    loginForm.addEventListener("submit", function (event) {
        event.preventDefault();
        if (!validateLogin()) {
            return;
        }
        var category = getValue("userCategory");
        if (category === "Beneficiary") {
            showSuccess("Login successful", "beneficiary.html");
        } else {
            showError(category + " page is not ready yet");
        }
    });
}

var signupLink = document.querySelector(".signupbutton a");
if (signupLink !== null) {
    signupLink.addEventListener("click", function (event) {
        event.preventDefault();
        if (validateRegistration()) {
            showSuccess("Registration successful", "beneficiary.html");
        }
    });
}

var allButtons = document.querySelectorAll("button");
for (var i = 0; i < allButtons.length; i++) {
    var button = allButtons[i];
    var buttonText = button.textContent.trim();
    var insideLink = button.closest("a") !== null;

    if (buttonText === "Back" && !insideLink) 
        {
        button.addEventListener("click", function () 
        {
            window.location.href = "beneficiary.html";
        });
    }

    if (buttonText === "Apply") {
        button.addEventListener("click", function () 
        {
            if (validateApplyForAid()) {
                showSuccess("Your application has been submitted", "aidhistory.html");
            }
        });
    }

    if (buttonText === "Confirm") {
        button.addEventListener("click", function ()
         {
            if (validateEditProfile()) {
                showSuccess("Profile updated successfully", "beneficiary.html");
            }
        });
    }
}