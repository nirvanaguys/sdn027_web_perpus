import { createRouter, createWebHistory } from "vue-router";
import { authStore } from "../stores/auth";
import { toastStore } from "../stores/toast";
import BookCatalog from "../views/BookCatalog.vue";
import Login from "../views/Login.vue";
import ResetPassword from "../views/ResetPassword.vue";
import AdminDashboard from "../views/AdminDashboard.vue";
import EbookReader from "../views/EbookReader.vue";
import ReadingLibrary from "../views/ReadingLibrary.vue";
import UserManagement from "../views/UserManagement.vue";

const routes = [
  {
    path: "/",
    name: "BookCatalog",
    component: BookCatalog,
    meta: { requiresAuth: false },
  },
  {
    path: "/read/:id",
    name: "EbookReader",
    component: EbookReader,
    meta: { requiresAuth: false },
  },
  {
    path: "/history",
    name: "ReadingHistory",
    component: ReadingLibrary,
    meta: { requiresAuth: true },
  },
  {
    path: "/reading-list",
    name: "ReadingList",
    component: ReadingLibrary,
    meta: { requiresAuth: true },
  },
  {
    path: "/reset-password",
    name: "ResetPassword",
    component: ResetPassword,
    alias: "/forgot-password",
  },
  {
    path: "/login",
    name: "Login",
    component: Login,
    meta: { guestOnly: true },
  },
  {
    path: "/admin/books",
    name: "AdminDashboard",
    component: AdminDashboard,
    meta: { requiresAuth: true, role: "admin" },
  },
  {
    path: "/admin/users",
    name: "UserManagement",
    component: UserManagement,
    meta: { requiresAuth: true, role: "admin" },
  },
  {
    path: "/:pathMatch(.*)*",
    redirect: "/",
  },
];

const router = createRouter({
  history: createWebHistory(),
  routes,
  scrollBehavior() {
    return { top: 0 };
  },
});

// Navigation Guard
router.beforeEach((to, from, next) => {
  const isAuthenticated = authStore.isAuthenticated();
  const isAdmin = authStore.isAdmin();

  if (to.meta.guestOnly && isAuthenticated) {
    return next({ path: "/" });
  }

  if (to.meta.requiresAuth && !isAuthenticated) {
    const authMessages = {
      "/history": "Silakan masuk untuk melihat Riwayat Bacaan.",
      "/reading-list": "Silakan masuk untuk membuka Reading List.",
    };
    toastStore.warning(
      authMessages[to.path] ||
        "Silakan masuk ke akun Anda terlebih dahulu.",
    );
    return next({ path: "/login", query: { redirect: to.fullPath } });
  }

  if (to.meta.role === "admin" && !isAdmin) {
    toastStore.error("Akses Ditolak: Hanya Pustakawan/Admin yang diizinkan.");
    return next({ path: "/" });
  }

  next();
});

export default router;
