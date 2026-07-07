import "./bootstrap";
import { createApp } from "vue/dist/vue.esm-bundler.js";
import ForgotPassword from "./modules/auth/ForgotPassword.vue";

// Minimal Vue app for forgot password page only - no router, no heavy dependencies
const app = createApp(ForgotPassword);
app.mount("#app");

