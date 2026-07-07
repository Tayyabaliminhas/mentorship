import "./bootstrap";
import { createApp } from "vue/dist/vue.esm-bundler.js";
import ResetPassword from "./modules/auth/ResetPassword.vue";

// Minimal Vue app for reset password page only - no router, no heavy dependencies
const app = createApp(ResetPassword);
app.mount("#app");
