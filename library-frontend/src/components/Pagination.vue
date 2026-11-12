<template>
  <div
    v-if="last > 1"
    class="mt-6 flex flex-wrap items-center justify-between gap-3 text-xs text-slate-500"
  >
    <span>
      Halaman {{ current }} dari {{ last }}
      <template v-if="total !== null"> · {{ total }} {{ unit }}</template>
    </span>
    <nav
      class="flex items-center gap-1 font-semibold"
      aria-label="Navigasi halaman"
    >
      <button
        type="button"
        :disabled="current <= 1"
        class="rounded-full px-3 py-1.5 text-[#738495] transition-colors hover:bg-[#eef6fc] hover:text-[#0c4a7a] disabled:pointer-events-none disabled:opacity-40"
        @click="go(current - 1)"
      >
        Sebelumnya
      </button>
      <button
        v-for="p in pages"
        :key="p"
        type="button"
        :aria-current="p === current ? 'page' : undefined"
        class="min-w-8 rounded-full px-2 py-1.5 transition-colors"
        :class="
          p === current
            ? 'bg-[#0b6fb8] text-white'
            : 'text-[#738495] hover:bg-[#eef6fc] hover:text-[#0c4a7a]'
        "
        @click="go(p)"
      >
        {{ p }}
      </button>
      <button
        type="button"
        :disabled="current >= last"
        class="rounded-full px-3 py-1.5 text-[#738495] transition-colors hover:bg-[#eef6fc] hover:text-[#0c4a7a] disabled:pointer-events-none disabled:opacity-40"
        @click="go(current + 1)"
      >
        Berikutnya
      </button>
    </nav>
  </div>
</template>

<script setup>
import { computed } from "vue";

const props = defineProps({
  current: { type: Number, default: 1 },
  last: { type: Number, default: 1 },
  total: { type: Number, default: null },
  unit: { type: String, default: "data" },
});
const emit = defineEmits(["change"]);

const go = (page) => {
  if (page !== props.current && page >= 1 && page <= props.last) emit("change", page);
};

// ponytail: jendela maksimal 5 nomor; cukup sampai puluhan halaman.
const pages = computed(() => {
  const start = Math.max(1, Math.min(props.current - 2, props.last - 4));
  return Array.from({ length: Math.min(5, props.last) }, (_, i) => start + i);
});
</script>