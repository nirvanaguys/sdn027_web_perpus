import vue from '@vitejs/plugin-vue'
import tailwindcss from '@tailwindcss/vite'
import { defineConfig } from 'vite'

// https://vite.dev/config/
export default defineConfig({
  plugins: [vue(), tailwindcss()],
  server: {
    host: '0.0.0.0',
    port: 5173,
    // Sama seperti .htaccess di produksi: /api dan /covers diteruskan ke backend.
    proxy: {
      '/api': 'http://127.0.0.1:8001',
      '/covers': 'http://127.0.0.1:8001',
    },
  },
})
