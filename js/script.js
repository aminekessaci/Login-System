const passwordInput = 
document.getElementById("password");
const togglePassword = 
document.getElementById("togglePassword");
const loginform = 
document.getElementById("loginform");
if (passwordInput && togglePassword) {
    togglePassword.addEventlistener("click" , function () {
        if (passwordInput.type === "password"){
            passwordInput.type = "text";
            togglePassword.textContent = "Hide";
        }
        else{
            passwordInput.type = "password";
            togglePassword.textContent = "Show";
        }
    });
}
if (loginForm) {
    loginForm.addEventlistener("submit" , function (event){
        const email = document.getElementById("email").valus.trim();
        const password = passwordInput.value;
        if (email === "" || password === ""){
            event.preventDefault();
            alert("Please fill in all fields.");
        }
    })
}