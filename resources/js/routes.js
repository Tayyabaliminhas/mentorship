export default [
    {
        path: "/login",
        name: "login",
        component: () => import("./modules/auth/Login.vue"),
        meta: { requiresAuth: false },
    },
    {
        path: "/",
        redirect: "/mentorship-programs",
    },
    {
        path: "/mentorship-programs",
        name: "admin.mentorship",
        component: () => import("@/modules/mentorship/MentorshipProgram/Index.vue"),
    },
    {
        path: "/consent-form",
        name: "admin.consent-form",
        component: () => import("@/modules/mentorship/ConsentForm/Index.vue"),
    },
    {
        path: "/faculty-willingness",
        name: "admin.faculty-willingness",
        component: () => import("@/modules/mentorship/FacultyWillingness/Index.vue"),
    },
    {
        path: "/agreement-form",
        name: "admin.agreement-form",
        component: () => import("@/modules/mentorship/AgreementForm/Index.vue"),
    },
];
