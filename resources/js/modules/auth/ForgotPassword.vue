<script setup>
import { ref, computed } from "vue";
import axios from "axios";

const email = ref("");
const errors = ref({});
const isLoading = ref(false);
const isSuccess = ref(false);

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
        const response = await axios.post("/forgot-password", {
            email: email.value,
        });

        // Show success message
        isSuccess.value = true;
    } catch (error) {
        if (error.response && error.response.status === 422) {
            errors.value = error.response.data.errors;
        } else if (error.response && error.response.data.message) {
            errors.value = { email: [error.response.data.message] };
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

const goToLogin = () => {
    window.location.href = "/login";
};
</script>

<template>
    <div class="login-container">
        <div class="login-wrapper">
            <!-- Forgot Password Card -->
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
                    <h2 class="login-title">Forgot Password</h2>
                    <p class="login-box-msg">Enter your email to receive a password reset link</p>
                </div>

                <div class="login-card-body">
                    <!-- Success Message -->
                    <div v-if="isSuccess" class="success-message">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <div>
                            <strong>Email sent!</strong>
                            <p>If an account exists with that email, we've sent you a password reset link.</p>
                        </div>
                    </div>

                    <!-- Form -->
                    <form v-else @submit.prevent="submitForm">
                        <!-- Email Input -->
                        <div class="form-group">
                            <div class="input-wrapper">
                                <input
                                    id="email"
                                    v-model="email"
                                    type="email"
                                    class="form-input"
                                    :class="{ 'is-invalid': errors.email }"
                                    placeholder="Email Address"
                                    required
                                    autofocus
                                />
                                <div class="input-icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                    </svg>
                                </div>
                            </div>
                            <div class="error-message" v-if="errors.email">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                {{ errors.email[0] }}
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
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                                Send Reset Link
                            </span>
                            <span v-else style="display: flex; align-items: center; gap: 0.5rem;">
                                <svg class="spinner" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                                </svg>
                                Sending...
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

