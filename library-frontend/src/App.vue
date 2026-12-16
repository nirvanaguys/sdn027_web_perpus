<template>
  <div
    class="min-h-screen bg-[#f5f7fa] flex flex-col font-sans selection:bg-[#0b6fb8] selection:text-white text-slate-900"
  >
    <Navbar v-if="!isReader" />
    <main :class="isReader ? '' : 'flex-1'">
      <router-view />
    </main>

    <!-- Footer -->
    <footer
      v-if="!isReader"
      class="relative mt-16 overflow-hidden border-t border-white/10 bg-[#0b2236] text-white/80"
    >
      <div
        class="pointer-events-none absolute inset-0 opacity-40"
        aria-hidden="true"
        style="
          background-image:
            radial-gradient(560px 180px at 15% 0%, rgba(26, 131, 204, 0.35), transparent 65%),
            radial-gradient(520px 200px at 88% 100%, rgba(18, 51, 80, 0.6), transparent 60%);
        "
      ></div>
      <div
        class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 grid gap-8 sm:grid-cols-[1.2fr_1fr_1fr]"
      >
        <div>
          <div class="flex items-center gap-2.5">
            <img
              :src="brandLogo"
              alt="Logo Perpustakaan SDN 027"
              class="h-9 w-9 shrink-0 rounded-xl bg-white object-contain p-1 ring-1 ring-white/25"
            />
            <div>
              <p class="text-base font-extrabold tracking-tight text-white">
                Perpus<span class="text-[#7fb8e8]">Ku</span>
              </p>
              <p class="text-[11px] font-medium text-white/70">
                SDN 027 Balikpapan Utara
              </p>
            </div>
          </div>
          <p class="mt-3 max-w-sm text-xs leading-relaxed text-white/70">
            Perpustakaan ebook digital sekolah. Cari koleksi, simpan ke Reading
            List, dan baca langsung dari peramban.
          </p>
        </div>

        <nav aria-label="Navigasi perpustakaan">
          <p class="text-xs font-bold uppercase tracking-widest text-white/60">
            Jelajahi
          </p>
          <ul class="mt-3 space-y-2 text-sm font-medium">
            <li>
              <router-link to="/" class="text-white/85 transition hover:text-white">
                Katalog Ebook
              </router-link>
            </li>
            <li>
              <router-link to="/history" class="text-white/85 transition hover:text-white">
                Riwayat Bacaan
              </router-link>
            </li>
            <li>
              <router-link to="/reading-list" class="text-white/85 transition hover:text-white">
                Reading List
              </router-link>
            </li>
          </ul>
        </nav>

        <div>
          <p class="text-xs font-bold uppercase tracking-widest text-white/60">
            Sekolah
          </p>
          <ul class="mt-3 space-y-2 text-xs leading-relaxed text-white/75">
            <li>Perpustakaan Ebook Digital</li>
            <li>SDN 027 Balikpapan Utara</li>
            <li class="pt-1 text-white/60">
              &copy; {{ new Date().getFullYear() }} PerpusKu. Seluruh koleksi
              untuk kegiatan belajar.
            </li>
          </ul>
        </div>
      </div>
    </footer>

    <!-- Global Floating Toast Container -->
    <ToastContainer />
  </div>
</template>

<script setup>
import { computed } from "vue";
import { useRoute } from "vue-router";
import Navbar from "./components/Navbar.vue";
import ToastContainer from "./components/ToastContainer.vue";
import brandLogo from "./assets/logoperpus.png";

const route = useRoute();
// Pembaca ebook tampil layar penuh: tanpa navbar & footer global agar kontrol
// paginasi PDF selalu muat di viewport (mis. 1280x800).
const isReader = computed(() => route.name === "EbookReader");
</script>
