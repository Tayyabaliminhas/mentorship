<script setup>
import { ref, computed } from "vue";
import axios from "axios";

const email = ref("");
const token = ref("");
const password = ref("");
const passwordConfirmation = ref("");
const errors = ref({});
const isLoading = ref(false);
const isSuccess = ref(false);

// Get email and token from window object (set by Blade template) or URL
if (window.resetPasswordData) {
    email.value = window.resetPasswordData.email || "";
    token.value = window.resetPasswordData.token || "";
}

// Fallback to URL parameters if not set via window
if (!email.value || !token.value) {
    const urlParams = new URLSearchParams(window.location.search);
    const pathParts = window.location.pathname.split("/").filter(p => p);
    
    email.value = email.value || urlParams.get("email") || "";
    token.value = token.value || urlParams.get("token") || "";
    
    // If token is in the path (e.g., /reset-password/{token}?email=...)
    if (!token.value && pathParts.length > 1) {
        const possibleToken = pathParts[pathParts.length - 1];
        if (possibleToken && possibleToken.length > 20) {
            token.value = possibleToken;
        }
    }
}

// Logo path - using computed to avoid Vite import resolution
const logoPath = computed(() => {
    return `${window.location.origin}/images/logo-sm.png`;
});

const fallbackLogoPath = computed(() => {
    return `${window.location.origin}/images/logo.png`;
});

const submitForm = async () => {
    errors.value = {};
    isLoading.value = true;
    isSuccess.value = false;

    try {
        const response = await axios.post("/reset-password", {
            email: email.value,
            token: token.value,
            password: password.value,
            password_confirmation: passwordConfirmation.value,
        });

        // Show success message
        isSuccess.value = true;
        
        // Redirect to login after 3 seconds
        setTimeout(() => {
            window.location.href = "/login";
        }, 3000);
    } catch (error) {
        if (error.response && error.response.status === 422) {
            errors.value = error.response.data.errors;
        } else if (error.response && error.response.data.message) {
            errors.value = { password: [error.response.data.message] };
        } else {
            errors.value = { password: ["An unexpected error occurred."] };
        }
    } finally {
        isLoading.value = false;
    }
};

const handleImageError = (event) => {
    // Fallback to logo.png if logo-sm.png doesn't exist
    if (event.target.src.includes('logo-sm.png')) {
        event.target.src = fallbackLogoPath.value;
    }
};
</script>

<template>
    <div class="login-container">
        <div class="login-wrapper">
            <!-- Reset Password Card -->
            <div class="login-card">
                <!-- Logo Section -->
                <div class="login-logo-1">
                    <img
                        :src="logoPath"
                        loading="eager"
                        decoding="async"
                        alt="CMH Medical College Lahore Logo"
                        class="logo"
                        @error="handleImageError"
                    />
                </div>
                
                <div class="login-card-header">
                    <h2 class="login-title">Reset Password</h2>
                    <p class="login-box-msg">Enter your new password</p>
                </div>

                <div class="login-card-body">
                    <!-- Success Message -->
                    <div v-if="isSuccess" class="success-message">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <div>
                            <strong>Password reset successful!</strong>
                            <p>Your password has been reset. Redirecting to login...</p>
                        </div>
                    </div>

                    <!-- Form -->
                    <form v-else @submit.prevent="submitForm">
                        <!-- Email (hidden) -->
                        <input type="hidden" v-model="email" />
                        <input type="hidden" v-model="token" />

                        <!-- Password Input -->
                        <div class="form-group">
                            <div class="input-wrapper">
                                <input
                                    id="password"
                                    v-model="password"
                                    type="password"
                                    class="form-input"
                                    :class="{ 'is-invalid': errors.password }"
                                    placeholder="New Password"
                                    required
                                    autofocus
                                />
                                <div class="input-icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                    </svg>
                                </div>
                            </div>
                            <div class="error-message" v-if="errors.password">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                {{ errors.password[0] }}
                            </div>
                        </div>

                        <!-- Password Confirmation Input -->
                        <div class="form-group">
                            <div class="input-wrapper">
                                <input
                                    id="password_confirmation"
                                    v-model="passwordConfirmation"
                                    type="password"
                                    class="form-input"
                                    :class="{ 'is-invalid': errors.password_confirmation }"
                                    placeholder="Confirm New Password"
                                    required
                                />
                                <div class="input-icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                    </svg>
                                </div>
                            </div>
                            <div class="error-message" v-if="errors.password_confirmation">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                {{ errors.password_confirmation[0] }}
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <button
                            type="submit"
                            class="login-button"
                            :disabled="isLoading"
                        >
                            <span v-if="!isLoading" style="display: flex; align-items: center; gap: 0.5rem;">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                Reset Password
                            </span>
                            <span v-else style="display: flex; align-items: center; gap: 0.5rem;">
                                <svg class="spinner" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                                </svg>
                                Resetting...
                            </span>
                        </button>

                        <!-- Back to Login -->
                        <div class="back-to-login">
                            <a href="/login" class="forgot-password-link">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="width: 16px; height: 16px;">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                                </svg>
                                Back to Login
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Footer -->
            <div class="login-footer">
                <p>&copy; {{ new Date().getFullYear() }} CMH Medical College Lahore. All rights reserved.</p>
            </div>
        </div>
    </div>
</template>

