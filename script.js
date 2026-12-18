
function validateRegister() {
    let name = document.getElementById("name").value.trim();
    let password = document.getElementById("regpassword").value;

    if (name.length < 3) {
        alert("Name must contain at least 3 characters.");
        return false;
    }

    if (password.length < 6) {
        alert("Password must contain at least 6 characters.");
        return false;
    }

    return true;
}

function validateComplaint() {
    let category = document.getElementById("category").value;
    let description = document.getElementById("description").value.trim();

    if (category === "") {
        alert("Please select a complaint category.");
        return false;
    }

    if (description.length < 5) {
        alert("Please enter at least 5 characters.");
        return false;
    }

    alert("Submitting your complaint...");
    return true;
}
