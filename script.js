// Έλεγχος φόρμας εγγραφής πριν σταλούν τα δεδομένα

function validateRegisterForm() {
    let username = document.getElementById("username").value;
    let email = document.getElementById("email").value;
    let password = document.getElementById("password").value;

    if (username.length < 3) {
        alert("Username must be at least 3 characters.");
        return false;
    }

    if (!email.includes("@")) {
        alert("Please enter a valid email address.");
        return false;
    }

    if (password.length < 6) {
        alert("Password must be at least 6 characters.");
        return false;
    }

    return true;
}
// Έλεγχος φόρμας συνταγής πριν γίνει το upload
    
function validateRecipeForm() {
    let title = document.getElementById("title").value;
    let description = document.getElementById("description").value;
    let ingredients = document.getElementById("ingredients").value;
    let instructions = document.getElementById("instructions").value;
    let image = document.getElementById("image").value;

    if (title.length < 3) {
        alert("Recipe title must be at least 3 characters.");
        return false;
    }

    if (description.length < 10) {
        alert("Description must be at least 10 characters.");
        return false;
    }

    if (ingredients.length < 5) {
        alert("Please add more ingredients.");
        return false;
    }

    if (instructions.length < 10) {
        alert("Instructions must be at least 10 characters.");
        return false;
    }

    if (image === "") {
        alert("Please choose an image.");
        return false;
    }

    return true;
}