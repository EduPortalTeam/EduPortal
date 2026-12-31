import {
    loginWithEmail,
    loginWithGoogle,
} from './auth';

// UI elements
const loginForm = document.getElementById('login-form');
const googleButton = document.getElementById('google-login-button');
const loginButton = document.getElementById('login-button');
const errorBox = document.getElementById('auth-error');
const successBox = document.getElementById('auth-success');

// Display messages
function showError(message) {
    errorBox.textContent = message;
    errorBox.classList.remove('d-none');
    successBox.classList.add('d-none');
}

function showSuccess(message) {
    successBox.textContent = message;
    successBox.classList.remove('d-none');
    errorBox.classList.add('d-none');
}

// Convert Firebase errors into readable messages
function getErrorMessage(error) {
    const messages = {
        'auth/invalid-email': 'Please enter a valid email address.',
        'auth/invalid-credential': 'Incorrect email or password.',
        'auth/user-disabled': 'This account has been disabled.',
        'auth/too-many-requests': 'Too many attempts. Please try again later.',
        'auth/popup-closed-by-user': 'Google sign-in was cancelled.',
        'auth/popup-blocked': 'Your browser blocked the Google sign-in popup.',
        'auth/network-request-failed': 'Network error. Check your internet connection.',
    };

    return messages[error.code] || 'Authentication failed. Please try again.';
}

// Email and password login
loginForm.addEventListener('submit', async (event) => {
    event.preventDefault();

    errorBox.classList.add('d-none');
    loginButton.disabled = true;
    loginButton.textContent = 'Signing in...';

    const email = document.getElementById('email').value.trim();
    const password = document.getElementById('password').value;

    try {
        const user = await loginWithEmail(email, password);

        if (!user.emailVerified) {
            showError('Please verify your email before continuing. Check your inbox.');
            return;
        }

        showSuccess('Login successful! Redirecting...');

        // Backend synchronization will be added in the next phase.
        window.location.href = '/';
    } catch (error) {
        showError(getErrorMessage(error));
    } finally {
        loginButton.disabled = false;
        loginButton.textContent = 'Sign In';
    }
});

// Google login
googleButton.addEventListener('click', async () => {
    errorBox.classList.add('d-none');
    googleButton.disabled = true;
    googleButton.textContent = 'Connecting to Google...';

    try {
        await loginWithGoogle();

        showSuccess('Google login successful! Redirecting...');
        window.location.href = '/';
    } catch (error) {
        showError(getErrorMessage(error));
    } finally {
        googleButton.disabled = false;
        googleButton.textContent = 'Continue with Google';
    }
});
