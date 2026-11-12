<template>
  <section class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <header class="anim-fade-up rounded-3xl border border-white bg-white p-6 sm:p-7">
      <div class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
        <div>
          <h1 class="text-3xl font-extrabold tracking-tight text-slate-900">
            {{ isHistory ? "Riwayat bacaan" : "Reading List" }}
          </h1>
          <p class="mt-2 max-w-xl text-sm text-slate-600">
            {{
              isHistory
                ? "Ebook yang pernah Anda buka. Lanjutkan bacaan favoritmu kapan saja."
                : "Ebook yang Anda simpan untuk dibaca nanti. Semua tersimpan rapi di satu tempat."
            }}
          </p>
        </div>
        <nav class="flex items-center gap-1 text-sm font-semibold" aria-label="Perpustakaan saya">
          <router-link
            to="/history"
            class="rounded-full px-4 py-2 transition-colors"
            :class="
              isHistory
                ? 'text-[#0c4a7a] hover:bg-[#eef6fc]'
                : 'text-[#738495] hover:bg-[#eef6fc] hover:text-[#0c4a7a]'
            "
            >Riwayat</router-link
          >
          <router-link
            to="/reading-list"
            class="rounded-full px-4 py-2 transition-colors"
            :class="
              !isHistory
                ? 'text-[#0c4a7a] hover:bg-[#eef6fc]'
                : 'text-[#738495] hover:bg-[#eef6fc] hover:text-[#0c4a7a]'
            "
            >Reading List</router-link
          >
        </nav>
      </div>
      <div class="mt-5 flex flex-wrap items-center gap-1 text-xs font-semibold">
        <span class="rounded-full px-3 py-1.5 text-[#738495]">
          {{ pagination.total }} {{ isHistory ? 'riwayat bacaan' : 'ebook tersimpan' }}
        </span>
        <router-link
          to="/"
          class="rounded-full px-3 py-1.5 text-[#0c4a7a] transition-colors hover:bg-[#eef6fc]"
        >
          Tambah dari katalog
        </router-link>
      </div>
    </header>

    <div v-if="loading" class="grid gap-4 py-8 sm:grid-cols-2">
      <div v-for="n in 4" :key="n" class="flex animate-pulse items-center gap-4 rounded-2xl border border-slate-200 bg-white p-4">
        <div class="h-24 w-16 rounded-xl bg-slate-200"></div>
        <div class="flex-1 space-y-2">
          <div class="h-4 w-2/3 rounded bg-slate-200"></div>
          <div class="h-3 w-1/3 rounded bg-slate-100"></div>
          <div class="h-8 w-28 rounded-xl bg-slate-200"></div>
        </div>
      </div>
    </div>
    <div v-else-if="items.length === 0" class="anim-fade-up mx-auto mt-8 max-w-lg rounded-3xl border border-dashed border-slate-300 bg-white px-8 py-14 text-center">
      <h2 class="text-lg font-bold text-slate-900">
        {{
          isHistory ? "Belum ada riwayat bacaan" : "Reading List masih kosong"
        }}
      </h2>
      <p class="mt-1 text-sm text-slate-500">
        Jelajahi katalog dan pilih ebook yang ingin dibaca.
      </p>
      <router-link
        to="/"
        class="mt-5 inline-flex items-center gap-2 rounded-xl bg-[#0b6fb8] px-5 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-[#0a5a94]"
      >
        Jelajahi katalog 
      </router-link>
    </div>
    <ul v-else class="mt-6 grid gap-4 sm:grid-cols-2">
      <li
        v-for="entry in items"
        :key="entry.id"
        class="lift anim-fade-up flex items-center gap-4 rounded-2xl border border-slate-200/80 bg-white p-4 shadow-[0_18px_40px_-32px_rgba(15,23,42,0.5)] hover:border-[#0b6fb8]/30"
      >
        <img
          v-if="entry.book?.cover_url"
          :src="assetUrl(entry.book.cover_url)"
          :alt="`Sampul ${entry.book.title}`"
          loading="lazy"
          class="h-24 w-16 shrink-0 rounded-xl object-cover ring-1 ring-slate-200"
        />
        <div
          v-else
          class="flex h-24 w-16 shrink-0 items-end rounded-xl bg-[#123350] p-2 text-[11px] font-bold leading-tight text-white"
        >
          <span class="line-clamp-4">{{ entry.book?.title }}</span>
        </div>
        <div class="min-w-0 flex-1">
          <h2 class="truncate font-bold text-slate-900">
            {{ entry.book?.title || "Ebook tidak tersedia" }}
          </h2>
          <p class="mt-0.5 truncate text-sm text-slate-600">
            {{ entry.book?.author || "-" }}
          </p>
          <p class="mt-2 inline-flex items-center gap-1.5 rounded-full bg-[#0b6fb8] px-2.5 py-1 text-[11px] font-semibold text-white">
            {{
              isHistory
                ? `Terakhir dibaca ${formatDate(entry.last_read_at)}`
                : (entry.book?.file_format || "EBOOK").toUpperCase()
            }}
          </p>
          <div class="mt-3 flex items-center gap-2">
            <router-link
              v-if="entry.book"
              :to="`/read/${entry.book.id}`"
              class="inline-flex items-center gap-1.5 rounded-xl bg-[#0b6fb8] px-4 py-2 text-xs font-bold text-white transition-colors hover:bg-[#0a5a94]"
            >
              <BookOpen class="h-3.5 w-3.5" /> Baca
            </router-link>
            <button
              v-if="!isHistory"
              type="button"
              @click="removeBook(entry.book_id)"
              class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-500 transition hover:border-rose-200 hover:bg-rose-50 hover:text-rose-700 cursor-pointer"
              aria-label="Hapus dari Reading List"
              title="Hapus dari Reading List"
            >
               Hapus
            </button>
          </div>
        </div>
      </li>
    </ul>
    <Pagination
      :current="pagination.current_page"
      :last="pagination.last_page"
      :total="pagination.total"
      :unit="isHistory ? 'riwayat' : 'ebook'"
      @change="fetchItems"
    />
  </section>
</template>

<script setup>
import { computed, onMounted, onBeforeUnmount, ref, watch } from "vue";
import { useRoute } from "vue-router";
import api, { assetUrl } from "../services/api";
import { toastStore } from "../stores/toast";
import { BookOpen } from 'lucide-vue-next';
import Pagination from "../components/Pagination.vue";

const route = useRoute();
const items = ref([]);
const loading = ref(false);
const pagination = ref({ current_page: 1, last_page: 1, total: 0 });
const isHistory = computed(() => route.path === "/history");

const fetchItems = async (page = 1) => {
  loading.value = true;
  try {
    const endpoint = isHistory.value ? "/reading-history" : "/reading-list";
    const response = await api.get(endpoint, {
      params: { per_page: 12, page },
    });
    items.value = response.data.data || [];
    pagination.value = {
      current_page: response.data.current_page || 1,
      last_page: response.data.last_page || 1,
      total: response.data.total || 0,
    };
  } catch (error) {
    toastStore.error("Gagal memuat koleksi bacaan.");
  } finally {
    loading.value = false;
  }
};

const removeBook = async (bookId) => {
  try {
    await api.delete(`/reading-list/${bookId}`);
    // Mundur satu halaman kalau halaman ini jadi kosong
    const page = pagination.value.current_page;
    fetchItems(items.value.length === 1 && page > 1 ? page - 1 : page);
    // UI-10: Beritahu tab lain via localStorage
    localStorage.setItem("reading-list-updated", Date.now().toString());
    toastStore.success("Ebook dihapus dari Reading List.");
  } catch (error) {
    toastStore.error("Gagal menghapus ebook dari Reading List.");
  }
};

const formatDate = (value) =>
  value
    ? new Intl.DateTimeFormat("id-ID", { dateStyle: "medium" }).format(
        new Date(value),
      )
    : "-";

const handleStorage = (e) => {
  if (e.key === "reading-list-updated") {
    fetchItems();
  }
};

const handleVisibility = () => {
  if (document.visibilityState === "visible") {
    fetchItems();
  }
};

onMounted(() => {
  fetchItems();
  window.addEventListener("storage", handleStorage);
  window.addEventListener("visibilitychange", handleVisibility);
});

onBeforeUnmount(() => {
  window.removeEventListener("storage", handleStorage);
  window.removeEventListener("visibilitychange", handleVisibility);
});

watch(() => route.path, () => fetchItems());
</script>
