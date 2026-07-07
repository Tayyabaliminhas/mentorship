import "./bootstrap";
import "admin-lte/plugins/jquery/jquery.min.js";
import "admin-lte/plugins/bootstrap/js/bootstrap.bundle.min.js";
import "admin-lte/dist/js/adminlte.min.js";

import { createApp } from "vue/dist/vue.esm-bundler.js";
import { createPinia } from "pinia";
import { createRouter, createWebHistory } from "vue-router";
import { QueryClient, VueQueryPlugin } from "@tanstack/vue-query";
import PrimeVue from "primevue/config";
import ConfirmationService from "primevue/confirmationservice";
import ToastService from "primevue/toastservice";

import Aura from "@/presets/aura";
import registerPrimeVueComponents from "./primevue-components";
import Routes from "./routes";
import Login from "./modules/auth/Login.vue";

const queryClient = new QueryClient();
const app = createApp({});
const router = createRouter({
    routes: Routes,
    history: createWebHistory(),
});

app.use(router);
app.use(createPinia());
app.use(PrimeVue, {
    unstyled: true,
    pt: Aura,
});
app.use(ConfirmationService);
app.use(ToastService);
app.use(VueQueryPlugin, { queryClient });

app.component("Login", Login);
registerPrimeVueComponents(app);

app.mount("#app");
