import { defineConfig } from 'vite'
import vue from '@vitejs/plugin-vue'

// Custom plugin để chuyển đổi lang="vi" thành lang="ts" trước khi plugin-vue xử lý
const langViPlugin = () => {
  return {
    name: 'vite-plugin-lang-vi',
    enforce: 'pre',
    transform(code, id) {
      if (id.endsWith('.vue')) {
        return {
          code: code.replace(/<script setup lang=["']vi["']>/g, '<script setup lang="ts">'),
          map: null
        }
      }
    }
  }
}

// https://vitejs.dev/config/
export default defineConfig({
  plugins: [
    langViPlugin(),
    vue()
  ],
  server: {
    port: 5173,
    strictPort: true
  }
})
