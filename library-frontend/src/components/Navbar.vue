<template>
  <header
    class="sticky top-0 z-40 overflow-x-clip border-b border-[#e6ecf2] bg-white"
  >
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex items-center justify-between gap-3 h-16">
        <!-- Brand Logo -->
        <router-link to="/" class="flex min-w-0 flex-1 items-center gap-2.5 sm:gap-3 group" aria-label="PerpusKu - Beranda">
          <span class="relative shrink-0">
            <img
              :src="brandLogo"
              alt="Logo Perpustakaan SDN 027"
              class="h-9 w-14 sm:h-11 sm:w-[4.25rem] shrink-0 rounded-xl bg-white object-contain p-1 ring-1 ring-slate-200/80 transition-transform duration-200 group-hover:scale-[1.04]"
            />
            <span class="absolute -right-1 -top-1 h-3 w-3 rounded-full border-2 border-white bg-emerald-500" aria-hidden="true"></span>
          </span>
          <div class="min-w-0">
            <span
              class="block truncate text-lg sm:text-xl font-extrabold leading-none tracking-tight text-slate-900"
            >
              Perpus<span class="text-[#0b6fb8]">Ku</span>
            </span>
            <span
              class="mt-1 hidden truncate text-[11px] font-semibold uppercase tracking-[0.14em] text-slate-400 sm:block"
            >
              SDN 027 Balikpapan Utara
            </span>
          </div>
        </router-link>

        <!-- Grup kanan: menu + aksi akun (berdekatan) -->
        <div class="hidden items-center gap-4 md:flex">
        <!-- Desktop Navigation Links -->
        <nav
          aria-label="Navigasi utama"
          class="flex items-center gap-1"
        >
          <router-link
            to="/"
            class="rounded-full px-4 py-2 text-sm font-semibold transition-colors"
            :class="
              $route.path === '/'
                ? 'text-[#0c4a7a] hover:bg-[#eef6fc]'
                : 'text-[#738495] hover:bg-[#eef6fc] hover:text-[#0c4a7a]'
            "
          >
            
            <span>Katalog Ebook</span>
          </router-link>

          <router-link
            v-if="authStore.isAuthenticated()"
            to="/history"
            class="rounded-full px-4 py-2 text-sm font-semibold transition-colors"
            :class="
              $route.path === '/history'
                ? 'text-[#0c4a7a] hover:bg-[#eef6fc]'
                : 'text-[#738495] hover:bg-[#eef6fc] hover:text-[#0c4a7a]'
            "
          >
            
            <span>Riwayat</span>
          </router-link>

          <router-link
            v-if="authStore.isAuthenticated()"
            to="/reading-list"
            class="rounded-full px-4 py-2 text-sm font-semibold transition-colors"
            :class="
              $route.path === '/reading-list'
                ? 'text-[#0c4a7a] hover:bg-[#eef6fc]'
                : 'text-[#738495] hover:bg-[#eef6fc] hover:text-[#0c4a7a]'
            "
          >
            
            <span>Reading List</span>
          </router-link>

          <!-- Admin: Collection Management -->
          <router-link
            v-if="authStore.isAdmin()"
            to="/admin/books"
            class="rounded-full px-4 py-2 text-sm font-semibold transition-colors"
            :class="
              $route.path === '/admin/books'
                ? 'text-[#0c4a7a] hover:bg-[#eef6fc]'
                : 'text-[#738495] hover:bg-[#eef6fc] hover:text-[#0c4a7a]'
            "
          >
            
            <span>Koleksi Buku</span>
          </router-link>

          <router-link
            v-if="authStore.isAdmin()"
            to="/admin/users"
            class="rounded-full px-4 py-2 text-sm font-semibold transition-colors"
            :class="
              $route.path === '/admin/users'
                ? 'text-[#0c4a7a] hover:bg-[#eef6fc]'
                : 'text-[#738495] hover:bg-[#eef6fc] hover:text-[#0c4a7a]'
            "
          >
            
            <span>Kelola Akun</span>
          </router-link>
        </nav>

        <!-- Desktop User Actions -->
        <div class="flex items-center gap-3">
          <template v-if="authStore.isAuthenticated()">
            <div
              class="flex items-center gap-3 rounded-2xl border border-slate-200/80 bg-white py-1.5 pl-2 pr-3 shadow-[0_10px_30px_-22px_rgba(15,23,42,0.5)]"
            >
              <div
                class="flex h-9 w-9 items-center justify-center rounded-xl text-xs font-bold uppercase text-white"
                :class="
                  authStore.isAdmin()
                    ? 'bg-gradient-to-tr from-amber-500 to-orange-500'
                    : 'bg-gradient-to-tr from-[#0b6fb8] to-[#123350]'
                "
              >
                {{ getUserInitials() }}
              </div>
              <div class="text-left">
                <div class="max-w-[10rem] truncate text-xs font-bold leading-tight text-slate-800">
                  {{ authStore.user?.name }}
                </div>
                <div class="mt-1 flex items-center gap-1.5">
                  <span
                    class="rounded-md bg-[#0b6fb8] px-1.5 py-0.5 text-[10px] font-bold uppercase tracking-wider text-white"
                  >
                    {{ authStore.isAdmin() ? "Pustakawan" : "Anggota" }}
                  </span>
                </div>
              </div>
            </div>

            <button
              @click="handleLogout"
              title="Keluar dari akun"
              aria-label="Keluar dari akun"
              class="rounded-xl border border-transparent p-2.5 text-slate-500 transition hover:border-rose-100 hover:bg-rose-50 hover:text-rose-600 cursor-pointer"
            >
              
            </button>
          </template>

          <template v-else>
            <router-link
              to="/login"
              class="text-sm font-semibold text-[#0c4a7a] transition-colors hover:text-[#0b6fb8]"
            >
              Masuk Akun
            </router-link>
          </template>
        </div>

        </div>
        <!-- Mobile Menu Toggle Button -->
        <div class="flex shrink-0 md:hidden">
          <button
            @click="mobileMenuOpen = !mobileMenuOpen"
            class="rounded-full border border-[#e6ecf2] bg-white p-2 text-[#0c4a7a] transition hover:bg-[#eef6fc] cursor-pointer"
            :aria-expanded="mobileMenuOpen ? 'true' : 'false'"
            aria-label="Buka menu navigasi"
          >
            <Menu v-if="!mobileMenuOpen" class="w-6 h-6" />
            <X v-else class="w-6 h-6" />
          </button>
        </div>
      </div>
    </div>

    <!-- Mobile Drawer / Menu -->
    <transition
      enter-active-class="transition duration-200 ease-out"
      enter-from-class="transform -translate-y-4 opacity-0"
      enter-to-class="transform translate-y-0 opacity-100"
      leave-active-class="transition duration-150 ease-in"
      leave-from-class="transform translate-y-0 opacity-100"
      leave-to-class="transform -translate-y-4 opacity-0"
    >
      <div
        v-if="mobileMenuOpen"
        class="border-t border-[#e6ecf2] bg-white px-4 pt-3 pb-6 space-y-2 md:hidden"
      >
        <router-link
          @click="mobileMenuOpen = false"
          to="/"
          class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm font-semibold transition"
          :class="
            $route.path === '/'
              ? 'bg-[#eef6fc] text-[#0c4a7a]'
              : 'text-slate-700 hover:bg-slate-50'
          "
        >
          
          <span>Katalog Ebook</span>
        </router-link>

        <template v-if="authStore.isAuthenticated()">
          <router-link
            @click="mobileMenuOpen = false"
            to="/history"
            class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm font-semibold transition"
            :class="$route.path === '/history' ? 'bg-[#eef6fc] text-[#0c4a7a]' : 'text-slate-700 hover:bg-slate-50'"
          >
            
            <span>Riwayat</span>
          </router-link>
          <router-link
            @click="mobileMenuOpen = false"
            to="/reading-list"
            class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm font-semibold transition"
            :class="$route.path === '/reading-list' ? 'bg-[#eef6fc] text-[#0c4a7a]' : 'text-slate-700 hover:bg-slate-50'"
          >
            
            <span>Reading List</span>
          </router-link>
        </template>

        <router-link
          v-if="authStore.isAdmin()"
          @click="mobileMenuOpen = false"
          to="/admin/books"
          class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm font-semibold transition bg-[#0b6fb8] text-white"
        >
          
          <span>Koleksi Buku</span>
        </router-link>

        <router-link
          v-if="authStore.isAdmin()"
          @click="mobileMenuOpen = false"
          to="/admin/users"
          class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm font-semibold transition"
          :class="
            $route.path === '/admin/users'
              ? 'bg-[#0b6fb8] text-white'
              : 'text-slate-700 hover:bg-slate-50'
          "
        >
          
          <span>Kelola Akun</span>
        </router-link>

        <div class="pt-3 border-t border-slate-100">
          <template v-if="authStore.isAuthenticated()">
            <div
              class="mb-3 flex items-center justify-between rounded-xl bg-slate-50 px-3 py-2"
            >
              <div class="min-w-0">
                <p class="text-xs text-slate-500">Login sebagai</p>
                <p class="truncate text-sm font-bold text-slate-900">
                  {{ authStore.user?.name }}
                </p>
              </div>
              <span
                class="rounded-md bg-[#0b6fb8] px-2 py-0.5 text-xs font-semibold uppercase text-white"
              >
                {{ authStore.user?.role }}
              </span>
            </div>
            <button
              @click="handleLogout"
              class="flex w-full items-center justify-center gap-2 rounded-xl bg-rose-50 px-4 py-2.5 text-sm font-semibold text-rose-600 transition hover:bg-rose-100 cursor-pointer"
            >
              
              <span>Keluar (Logout)</span>
            </button>
          </template>
          <template v-else>
            <router-link
              @click="mobileMenuOpen = false"
              to="/login"
              class="flex w-full items-center justify-center gap-2 rounded-xl bg-[#0b6fb8] px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-[#0a5a94]"
            >
              
              <span>Masuk Akun</span>
            </router-link>
          </template>
        </div>
      </div>
    </transition>
  </header>
</template>

<script setup>
import { ref, watch } from "vue";
import { useRouter, useRoute } from "vue-router";
import { authStore } from "../stores/auth";
import { toastStore } from "../stores/toast";
import api from "../services/api";
import brandLogo from "../assets/logoperpus.png";
import { Menu, X } from 'lucide-vue-next';

const router = useRouter();
const route = useRoute();
const mobileMenuOpen = ref(false);

const getUserInitials = () => {
  const name = authStore.user?.name || "User";
  return name
    .split(" ")
    .map((w) => w[0])
    .join("")
    .slice(0, 2)
    .toUpperCase();
};

watch(
  () => route.path,
  () => {
    mobileMenuOpen.value = false;
  },
);

const handleLogout = async () => {
  try {
    await api.post("/logout");
  } catch (err) {
    console.error("Logout error:", err);
  } finally {
    authStore.logout();
    toastStore.info("Anda telah berhasil keluar.");
    mobileMenuOpen.value = false;
    router.push("/login");
  }
};
</script>
