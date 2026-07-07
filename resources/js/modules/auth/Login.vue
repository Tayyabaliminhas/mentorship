<script setup>
import { ref, computed, onMounted } from "vue";
import axios from "axios";

// Ensure axios handles session cookies
axios.defaults.withCredentials = true;

const email = ref("");
const password = ref("");
const showPassword = ref(false);
const remember = ref(false);
const errors = ref({});
const isLoading = ref(false);

// Logo path - using computed to avoid Vite import resolution
const logoPath = computed(() => {
    return `${window.location.origin}/images/logo-sm.png`;
});

const fallbackLogoPath = computed(() => {
    return `${window.location.origin}/images/logo.png`;
});

onMounted(() => {
    // Load remembered email if it exists
    const rememberedEmail = localStorage.getItem('remember_email');
    if (rememberedEmail) {
        email.value = rememberedEmail;
        remember.value = true;
    }
});

const submitForm = async () => {
    errors.value = {};
    isLoading.value = true;

    try {
        const response = await axios.post("/login", {
            email: email.value,
            password: password.value,
            remember: remember.value,
        });

        // Handle "Remember Me" persistence of the email field
        if (remember.value) {
            localStorage.setItem('remember_email', email.value);
        } else {
            localStorage.removeItem('remember_email');
        }

        // Redirect on successful login
        window.location.href = "/";
    } catch (error) {
        if (error.response && error.response.status === 422) {
            errors.value = error.response.data.errors;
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
            <!-- Login Card -->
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
                    <h2 class="login-title">Welcome Back</h2>
                    <p class="login-box-msg">Sign in to continue to your account</p>
                </div>

                <div class="login-card-body">
                    <form @submit.prevent="submitForm">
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

                        <!-- Password Input -->
                        <div class="form-group">
                            <div class="input-wrapper">
                                <input
                                    id="password"
                                    v-model="password"
                                    :type="showPassword ? 'text' : 'password'"
                                    class="form-input"
                                    :class="{ 'is-invalid': errors.password }"
                                    placeholder="Password"
                                    required
                                    style="padding-right: 40px;" 
                                />
                                <div class="input-icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                    </svg>
                                </div>
                                <div 
                                    class="password-toggle-icon" 
                                    @click="showPassword = !showPassword"
                                    style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); cursor: pointer; color: #6b7280;"
                                >
                                    <!-- Eye Icon (Show) -->
                                    <svg v-if="!showPassword" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="width: 20px; height: 20px;">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                    <!-- Eye Slash Icon (Hide) -->
                                    <svg v-else xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="width: 20px; height: 20px;">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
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

                        <!-- Remember Me & Forgot Password -->
                        <div class="form-options">
                            <div class="form-check-custom">
                                <input
                                    v-model="remember"
                                    type="checkbox"
                                    class="form-check-input-custom"
                                    id="remember"
                                />
                                <label class="form-check-label-custom" for="remember">
                                    Remember me
                                </label>
                            </div>
                            <a href="/forgot-password" class="forgot-password-link">Forgot password?</a>
                        </div>

                        <!-- Submit Button -->
                        <button
                            type="submit"
                            class="login-button"
                            :disabled="isLoading"
                        >
                            <span v-if="!isLoading" style="display: flex; align-items: center; gap: 0.5rem;">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                                </svg>
                                Sign In
                            </span>
                            <span v-else style="display: flex; align-items: center; gap: 0.5rem;">
                                <svg class="spinner" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                                </svg>
                                Signing in...
                            </span>
                        </button>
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

