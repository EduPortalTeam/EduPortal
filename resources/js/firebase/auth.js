
import {
    createUserWithEmailAndPassword,
    signInWithEmailAndPassword,
    signInWithPopup,
    GoogleAuthProvider,
    signOut,
    sendPasswordResetEmail,
    sendEmailVerification,
    onAuthStateChanged,
} from 'firebase/auth';

import { auth } from './firebase';

// Google authentication provider
const googleProvider = new GoogleAuthProvider();

// Register using email and password
export async function registerWithEmail(email, password) {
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
    const userCredential = await signInWithEmailAndPassword(
        auth,
        email,
        password
    );

    return userCredential.user;
}

// Login using Google
export async function loginWithGoogle() {
    const result = await signInWithPopup(auth, googleProvider);

    return result.user;
}

// Logout
export async function logout() {
    await signOut(auth);
}

// Send password reset email
export async function resetPassword(email) {
    await sendPasswordResetEmail(auth, email);
}

// Get current Firebase ID token
export async function getFirebaseToken() {
    const user = auth.currentUser;

    if (!user) {
        throw new Error('No authenticated user found.');
    }

    return await user.getIdToken();
}

// Listen for authentication state changes
export function observeAuthState(callback) {
    return onAuthStateChanged(auth, callback);
}