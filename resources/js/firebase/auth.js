
import {
    createUserWithEmailAndPassword,
    signInWithEmailAndPassword,
    signInWithPopup,
    GoogleAuthProvider,
    signOut,
    sendPasswordResetEmail,
    sendEmailVerification,
    onAuthStateChanged,
    reload,
} from 'firebase/auth';

import { auth, firebaseConfigured, firebaseConfigurationMessage } from './firebase';

// Google authentication provider
const googleProvider = new GoogleAuthProvider();

function ensureFirebaseConfigured() {
    if (!firebaseConfigured || !auth) {
        throw Object.assign(new Error(firebaseConfigurationMessage), { code: 'auth/configuration-missing' });
    }
}

// Register using email and password
export async function registerWithEmail(email, password) {
    ensureFirebaseConfigured();
    const userCredential = await createUserWithEmailAndPassword(
        auth,
        email,
        password
    );

    await sendEmailVerification(userCredential.user);

    return userCredential.user;
}

// Login using email and password
export async function loginWithEmail(email, password) {
    ensureFirebaseConfigured();
    const userCredential = await signInWithEmailAndPassword(
        auth,
        email,
        password
    );

    const user = userCredential.user;

    if (!user.emailVerified) {
        await signOut(auth);
        throw Object.assign(new Error('Please verify your email before signing in.'), {
            code: 'auth/email-not-verified',
            email,
        });
    }

    return user;
}

// Login using Google
export async function loginWithGoogle() {
    ensureFirebaseConfigured();
    const result = await signInWithPopup(auth, googleProvider);

    return result.user;
}

// Logout
export async function logout() {
    ensureFirebaseConfigured();
    await signOut(auth);
}

// Send password reset email
export async function resetPassword(email) {
    ensureFirebaseConfigured();
    await sendPasswordResetEmail(auth, email);
}

export async function resendEmailVerification(email, password) {
    ensureFirebaseConfigured();
    const userCredential = await signInWithEmailAndPassword(auth, email, password);

    if (userCredential.user.emailVerified) {
        await signOut(auth);
        throw Object.assign(new Error('This email address is already verified.'), {
            code: 'auth/email-already-verified',
        });
    }

    try {
        await sendEmailVerification(userCredential.user);
    } finally {
        await signOut(auth);
    }
}

export async function refreshEmailVerification() {
    ensureFirebaseConfigured();
    const user = auth.currentUser;

    if (!user) {
        return false;
    }

    await reload(user);

    return user.emailVerified;
}

export async function checkEmailVerification(email, password) {
    ensureFirebaseConfigured();
    const userCredential = await signInWithEmailAndPassword(auth, email, password);
    try {
        await reload(userCredential.user);

        return userCredential.user.emailVerified;
    } finally {
        if (!userCredential.user.emailVerified) {
            await signOut(auth);
        }
    }
}

// Get current Firebase ID token
export async function getFirebaseToken() {
    ensureFirebaseConfigured();
    const user = auth.currentUser;

    if (!user) {
        throw new Error('No authenticated user found.');
    }

    return await user.getIdToken();
}

// Listen for authentication state changes
export function observeAuthState(callback) {
    ensureFirebaseConfigured();
    return onAuthStateChanged(auth, callback);
}
