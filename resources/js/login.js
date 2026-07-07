import "./bootstrap";
import { createApp } from "vue/dist/vue.esm-bundler.js";
import Login from "./modules/auth/Login.vue";

// Minimal Vue app for login page only - no router, no heavy dependencies
const app = createApp(Login);
app.mount("#app");
