import {
    getFirebaseToken,
    checkEmailVerification,
    loginWithEmail,
    loginWithGoogle,
    resendEmailVerification,
    resetPassword,
} from './auth';
import { firebaseConfigured, firebaseConfigurationMessage } from './firebase';

const loginForm = document.getElementById('login-form');
const googleButton = document.getElementById('google-login-button');
const loginButton = document.getElementById('login-button');
const resetButton = document.getElementById('password-reset-button');
const resendButton = document.getElementById('verification-resend-button');
const checkButton = document.getElementById('verification-check-button');
const passwordToggle = document.getElementById('password-toggle');
const passwordInput = document.getElementById('password');
const errorBox = document.getElementById('auth-error');
const successBox = document.getElementById('auth-success');
const verificationActions = document.getElementById('verification-actions');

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

function getErrorMessage(error) {
    const messages = {
        'auth/configuration-missing': error.message,
        'auth/invalid-email': 'Please enter a valid email address.',
        'auth/invalid-credential': 'Incorrect email or password.',
        'auth/user-not-found': 'No account was found for that email address.',
        'auth/wrong-password': 'Incorrect email or password.',
        'auth/email-not-verified': error.message,
        'auth/email-already-verified': error.message,
        'auth/email-already-in-use': 'An account already exists for that email address.',
        'auth/weak-password': 'Choose a stronger password with at least 6 characters.',
        'auth/too-many-requests': 'Too many attempts. Please wait before trying again.',
        'auth/network-request-failed': 'Network error. Check your connection and try again.',
        'auth/popup-closed-by-user': 'Google sign-in was cancelled.',
        'auth/popup-blocked': 'Your browser blocked the Google sign-in window. Allow popups and try again.',
        'auth/unauthorized-domain': 'This website is not authorized for Firebase sign-in. Add its domain in Firebase Authentication settings.',
        'auth/expired-action-code': 'This verification or reset link has expired. Request a new one.',
        'auth/invalid-action-code': 'This verification or reset link is invalid. Request a new one.',
        'auth/invalid-user-token': 'Your Firebase session expired. Sign in again.',
        'auth/user-token-expired': 'Your Firebase session expired. Sign in again.',
        'auth/user-disabled': 'This account has been disabled. Contact the site team for help.',
    };

    return messages[error?.code] || 'Authentication failed. Please try again.';
}

function setBusy(button, busy, label) {
    button.disabled = busy;
    button.textContent = busy ? label : button.dataset.defaultLabel;
}

function currentEmail() {
    return document.getElementById('email').value.trim();
}

if (!firebaseConfigured) {
    showError(firebaseConfigurationMessage);
}

loginForm.addEventListener('submit', async (event) => {
    event.preventDefault();
    verificationActions.classList.add('d-none');
    setBusy(loginButton, true, 'Signing in…');

    try {
        await loginWithEmail(currentEmail(), passwordInput.value);
        await getFirebaseToken();
        showSuccess('Firebase sign-in succeeded. Laravel session access is not configured for this application yet.');
    } catch (error) {
        showError(getErrorMessage(error));

        if (error?.code === 'auth/email-not-verified') {
            verificationActions.classList.remove('d-none');
        }
    } finally {
        setBusy(loginButton, false, 'Sign In');
    }
});

googleButton.addEventListener('click', async () => {
    setBusy(googleButton, true, 'Connecting to Google…');

    try {
        await loginWithGoogle();
        await getFirebaseToken();
        showSuccess('Google sign-in succeeded. Laravel session access is not configured for this application yet.');
    } catch (error) {
        showError(getErrorMessage(error));
    } finally {
        setBusy(googleButton, false, 'Continue with Google');
    }
});

resetButton.addEventListener('click', async () => {
    const email = currentEmail();

    if (!email) {
        showError('Enter your email address first, then request a password reset link.');
        document.getElementById('email').focus();
        return;
    }

    setBusy(resetButton, true, 'Sending…');

    try {
        await resetPassword(email);
        showSuccess('If an account exists for that address, Firebase has sent a password reset email.');
    } catch (error) {
        showError(getErrorMessage(error));
    } finally {
        setBusy(resetButton, false, 'Send password reset email');
    }
});

resendButton.addEventListener('click', async () => {
    setBusy(resendButton, true, 'Sending…');

    try {
        await resendEmailVerification(currentEmail(), passwordInput.value);
        showSuccess('A new verification email has been sent. Check your inbox and spam folder.');
    } catch (error) {
        showError(getErrorMessage(error));
    } finally {
        setBusy(resendButton, false, 'Resend verification email');
    }
});

checkButton.addEventListener('click', async () => {
    setBusy(checkButton, true, 'Checking…');

    try {
        const verified = await checkEmailVerification(currentEmail(), passwordInput.value);
        showSuccess(verified
            ? 'Your email is verified. Sign in with your email and password to continue.'
            : 'Your email is not verified yet. Open the link in your inbox, then check again.');
    } catch (error) {
        showError(getErrorMessage(error));
    } finally {
        setBusy(checkButton, false, 'I verified my email');
    }
});

passwordToggle.addEventListener('click', () => {
    const isVisible = passwordInput.type === 'text';
    passwordInput.type = isVisible ? 'password' : 'text';
    passwordToggle.textContent = isVisible ? 'Show' : 'Hide';
    passwordToggle.setAttribute('aria-pressed', String(!isVisible));
});
