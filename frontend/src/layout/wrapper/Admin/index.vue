<template>
  <div class="g-sidenav-show bg-neutral-bg min-vh-100">
    <!-- Sidebar -->
    <AdminSidebar :is-open="isSidebarOpen" @navigate="isSidebarOpen = false" />
    <button
      v-if="isSidebarOpen"
      class="mobile-sidebar-backdrop"
      aria-label="Đóng menu"
      @click="isSidebarOpen = false"
    />
    
    <!-- Main Content Area -->
    <main class="main-content position-relative border-radius-lg">
      <!-- Top Navbar -->
      <AdminNavbar @toggle-sidebar="isSidebarOpen = !isSidebarOpen" />
      
      <!-- Content Container -->
      <div class="container-fluid py-4 content-container">
        <!-- Render page components inside wrapper slot -->
        <slot></slot>
        
        <!-- Footer -->
        <footer class="footer pt-5">
          <div class="container-fluid">
            <div class="row align-items-center justify-content-lg-between">
              <div class="col-lg-6 mb-lg-0 mb-4">
                <div class="copyright text-center text-sm text-muted text-lg-start">
                  © {{ new Date().getFullYear() }}, DACHAIN.
                </div>
              </div>
              <div class="col-lg-6">
                <ul class="nav nav-footer justify-content-center justify-content-lg-end">
                  <li class="nav-item">
                    <a href="#" class="nav-link text-muted">Hỗ trợ</a>
                  </li>
                  <li class="nav-item">
                    <a href="#" class="nav-link text-muted">Điều khoản</a>
                  </li>
                </ul>
              </div>
            </div>
          </div>
        </footer>
      </div>
    </main>
  </div>
</template>

<script setup lang="vi">
import { ref } from 'vue';
import AdminSidebar from '../../components/Admin/Sidebar.vue'
import AdminNavbar from '../../components/Admin/Navbar.vue'

const isSidebarOpen = ref(false);
</script>

<style scoped>
.g-sidenav-show {
  overflow-x: clip;
}

.bg-neutral-bg {
  background: var(--secondary-color, #F1F0EC);
}

.main-content {
  margin-left: 320px;
  padding-right: 2rem;
  min-width: 0;
  overflow-x: clip;
  transition: margin 0.3s ease, padding 0.3s ease;
}

.admin-page-card {
  border-radius: 4px;
  border: 1px solid var(--surface-border, rgba(23, 23, 22, 0.13));
  min-height: 70vh;
  box-shadow: 0 12px 32px rgba(23, 23, 22, 0.045);
}

.nav-footer .nav-link {
  font-size: 0.85rem;
  font-weight: 500;
}

.nav-footer .nav-link:hover {
  color: var(--primary-hover, #A9864E) !important;
}

.mobile-sidebar-backdrop {
  display: none;
}

@media (max-width: 1199.98px) {
  .main-content {
    margin-left: 0;
    padding-left: 1.25rem;
    padding-right: 1.25rem;
  }

  .mobile-sidebar-backdrop {
    position: fixed;
    z-index: 1025;
    inset: 0;
    display: block;
    width: 100%;
    height: 100%;
    padding: 0;
    border: 0;
    border-radius: 0;
    background: rgba(15, 21, 40, 0.45);
    backdrop-filter: blur(3px);
  }
}
</style>
