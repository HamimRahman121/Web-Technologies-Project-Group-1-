

function showSignup() {
    document.getElementById('login-box').classList.add('hidden');
    document.getElementById('signup-box').classList.remove('hidden');
    
    // Switch Background to Signup Image
    document.body.classList.remove('bg-login');
    document.body.classList.add('bg-signup');
}

function showLogin() {
    document.getElementById('signup-box').classList.add('hidden');
    document.getElementById('login-box').classList.remove('hidden');

    // Switch Background to Login Image
    document.body.classList.remove('bg-signup');
    document.body.classList.add('bg-login');
}


function handleSignup(event) {
    event.preventDefault();
    
    const role = document.getElementById('signupRole').value;
    
    alert("Account created successfully! Please login.");
    
    // Switch back to login screen
    showLogin();
    
    // Pre-select the role in the login form for convenience
    document.getElementById('loginRole').value = role;
}

