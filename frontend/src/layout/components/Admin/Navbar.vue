<template>
  <nav class="navbar navbar-main navbar-expand-lg mx-4 mt-4 mb-4 shadow-none border-radius-xl" id="navbarBlur">
    <div class="container-fluid py-1 px-2 d-flex align-items-center justify-content-between">
      <button class="sidebar-toggle" type="button" aria-label="Mở menu" @click="emit('toggle-sidebar')">
        <i class="bi bi-list"></i>
      </button>
      <!-- Left: Breadcrumb & Title -->
      <nav aria-label="breadcrumb" class="breadcrumb-container">
        <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0">
          <li class="breadcrumb-item text-xs text-muted">DACHAIN Admin</li>
          <li class="breadcrumb-item text-xs active-breadcrumb active" aria-current="page">{{ currentRouteName }}</li>
        </ol>
        <h5 class="fw-800 text-dark mb-0 mt-1 fs-5">{{ currentRouteName }}</h5>
      </nav>
      
      <!-- Right: Search & Actions & Profile -->
      <div class="d-flex align-items-center gap-3">
        <!-- Notification Icon -->
        <button class="action-btn-circle" aria-label="Notifications">
          <i class="bi bi-bell-fill"></i>
          <span class="btn-badge"></span>
        </button>

        <!-- Profile Profile Area -->
        <div class="profile-dropdown-wrapper position-relative" v-if="adminUser">
          <div class="profile-trigger d-flex align-items-center gap-2 cursor-pointer" @click.stop="toggleDropdown">
            <div class="admin-avatar">
              <img :src="adminUser.hinh_anh || 'https://res.cloudinary.com/ddfdxbq6l/image/upload/v1781291768/z7928591892339_1c1be54077b44c93b926d177369acefb_einavs.jpg'" alt="Admin Avatar">
            </div>
            <div class="d-none d-sm-block text-start">
              <p class="mb-0 text-sm fw-700 text-dark lh-1">{{ adminUser.ho_va_ten || 'Quản trị viên' }}</p>
              <span class="user-role text-xs text-muted">{{ adminUser.chuc_vu?.ten_chuc_vu || 'Admin' }}</span>
            </div>
            <i class="bi bi-chevron-down text-muted fs-xs ms-1"></i>
          </div>

          <!-- Dropdown Menu -->
          <ul class="dropdown-menu-custom shadow-lg border-0 px-2 py-3 mt-2" :class="{ show: isDropdownOpen }" @click="closeDropdown">
            <div class="dropdown-header-info px-3 py-2 mb-2 border-bottom">
              <span class="d-block text-sm fw-700 text-dark">{{ adminUser.ho_va_ten }}</span>
              <span class="d-block text-xs text-muted">{{ adminUser.email }}</span>
            </div>
            <li>
              <router-link class="dropdown-item-custom" to="/admin/setting" @click="closeDropdown">
                <i class="bi bi-person-circle text-primary-theme"></i> Thông tin cá nhân
              </router-link>
            </li>
            <li><hr class="dropdown-divider opacity-5"></li>
            <li>
              <a class="dropdown-item-custom text-danger" href="#" @click.prevent="handleLogout">
                <i class="bi bi-box-arrow-right"></i> Đăng xuất
              </a>
            </li>
            <li>
              <a class="dropdown-item-custom text-danger" href="#" @click.prevent="handleLogoutAll">
                <i class="bi bi-box-arrow-right-fill"></i> Đăng xuất tất cả
              </a>
            </li>
          </ul>
        </div>
      </div>
    </div>
  </nav>
</template>

<script setup lang="vi">
import { ref, computed, onMounted, onUnmounted, getCurrentInstance } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import axios from 'axios';
import { authStore } from '../../../core/authStore';
import baseRequestAdmin from '../../../core/baseRequestAdmin';

const emit = defineEmits(['toggle-sidebar']);
const route = useRoute();
const router = useRouter();
const isDropdownOpen = ref(false);
const { proxy } = getCurrentInstance();

const adminUser = computed(() => {
  return authStore.user && Object.keys(authStore.user).length > 0 ? authStore.user : null;
});

const currentRouteName = computed(() => {
  return route.meta?.title || route.name || 'Bảng điều khiển';
});

const toggleDropdown = () => {
  isDropdownOpen.value = !isDropdownOpen.value;
};

const closeDropdown = () => {
  isDropdownOpen.value = false;
};

const handleLogout = async () => {
  let message = 'Đăng xuất thành công.';
  try {
    const token = localStorage.getItem('nhan_vien_token');
    if (token) {
      const response = await axios.post('http://127.0.0.1:8000/api/admin/logout', {}, {
        headers: { Authorization: `Bearer ${token}` }
      });
      if (response.data && response.data.message) {
        message = response.data.message;
      }
    }
  } catch (error) {
    console.error('Lỗi khi gọi API đăng xuất:', error);
  } finally {
    authStore.clearUser();
    localStorage.removeItem('nhan_vien_token');
    localStorage.removeItem('nhan_vien_user');
    isDropdownOpen.value = false;
    proxy.$toast.success(message);
    router.push('/admin/login');
  }
};

const handleLogoutAll = async () => {
  let message = 'Đăng xuất tất cả thiết bị thành công.';
  try {
    const token = localStorage.getItem('nhan_vien_token');
    if (token) {
      const response = await axios.post('http://127.0.0.1:8000/api/admin/logout-all', {}, {
        headers: { Authorization: `Bearer ${token}` }
      });
      if (response.data && response.data.message) {
        message = response.data.message;
      }
    }
  } catch (error) {
    console.error('Lỗi khi gọi API đăng xuất tất cả thiết bị:', error);
  } finally {
    authStore.clearUser();
    localStorage.removeItem('nhan_vien_token');
    localStorage.removeItem('nhan_vien_user');
    isDropdownOpen.value = false;
    proxy.$toast.success(message);
    router.push('/admin/login');
  }
};

// Đóng dropdown nếu người dùng click ra ngoài khu vực dropdown
const handleOutsideClick = (event) => {
  if (isDropdownOpen.value && !event.target.closest('.profile-dropdown-wrapper')) {
    closeDropdown();
  }
};

onMounted(() => {
  window.addEventListener('click', handleOutsideClick);
});

onUnmounted(() => {
  window.removeEventListener('click', handleOutsideClick);
});
</script>

<style scoped>
.navbar-main {
  background: rgba(250, 249, 246, 0.94);
  backdrop-filter: blur(12px);
  -webkit-backdrop-filter: blur(12px);
  border: 1px solid rgba(23, 23, 22, 0.1);
  box-shadow: 0 10px 24px rgba(23, 23, 22, 0.045);
  border-radius: 4px;
  padding: 0.75rem 1.25rem;
  transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
  z-index: 1000;
}

.sidebar-toggle {
  display: none;
  width: 42px;
  height: 42px;
  padding: 0;
  border: 1px solid var(--surface-border);
  border-radius: 4px;
  color: #292927;
  background: #F1F0EC;
  font-size: 1.25rem;
}

.fw-800 {
  font-weight: 800;
}

.fw-700 {
  font-weight: 700;
}

.active-breadcrumb {
  color: var(--primary-hover, #A9864E) !important;
  font-weight: 600;
}

.fs-xs {
  font-size: 0.75rem;
}

/* Search Bar */
.search-wrapper {
  background-color: #F1F0EC;
  border: 1px solid var(--surface-border);
  transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
  width: 220px;
}

.search-wrapper:focus-within {
  background-color: #FAF9F6;
  border-color: var(--primary-color);
  box-shadow: 0 4px 16px rgba(23, 23, 22, 0.08);
  width: 270px; /* Expand input smoothly on focus */
}

.search-icon {
  color: #8c909a;
  font-size: 0.85rem;
  transition: color 0.2s ease;
}

.search-wrapper:focus-within .search-icon {
  color: var(--primary-hover, #A9864E);
}

.search-input {
  outline: none;
  font-size: 0.85rem;
  width: 100%;
  color: var(--neutral-dark, #172033);
  padding: 0.2rem 0;
}

.search-input::placeholder {
  color: #b0b4be;
}

/* Action button circle */
.action-btn-circle {
  width: 42px;
  height: 42px;
  border-radius: 50%;
  background-color: #F1F0EC;
  border: 1px solid var(--surface-border);
  display: flex;
  align-items: center;
  justify-content: center;
  color: #67748e;
  position: relative;
  cursor: pointer;
  transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
}

.action-btn-circle:hover {
  background-color: var(--neutral-light, #E8E5DC);
  color: var(--primary-hover, #A9864E);
  border-color: var(--primary-color);
  box-shadow: none;
}

.action-btn-circle:hover i {
  animation: bellRing 0.6s ease-in-out;
}

@keyframes bellRing {
  0% { transform: rotate(0); }
  15% { transform: rotate(15deg); }
  30% { transform: rotate(-12deg); }
  45% { transform: rotate(10deg); }
  60% { transform: rotate(-8deg); }
  75% { transform: rotate(4deg); }
  85% { transform: rotate(-2deg); }
  100% { transform: rotate(0); }
}

.btn-badge {
  position: absolute;
  top: 10px;
  right: 11px;
  width: 8px;
  height: 8px;
  background-color: #fb6340;
  border-radius: 50%;
  border: 1.5px solid #ffffff;
  box-shadow: 0 0 0 0 rgba(251, 99, 64, 0.4);
  animation: pulseBadge 1.5s infinite;
}

@keyframes pulseBadge {
  0% {
    box-shadow: 0 0 0 0 rgba(251, 99, 64, 0.7);
  }
  70% {
    box-shadow: 0 0 0 6px rgba(251, 99, 64, 0);
  }
  100% {
    box-shadow: 0 0 0 0 rgba(251, 99, 64, 0);
  }
}

/* Profile Avatar & Trigger */
.profile-trigger {
  padding: 0.25rem 0.5rem;
  border-radius: 50px;
  transition: background-color 0.2s ease;
}

.profile-trigger:hover {
  background-color: #F7F8FC;
}

.admin-avatar {
  width: 38px;
  height: 38px;
  border-radius: 50%;
  border: 2px solid var(--primary-color, #5B5CE2);
  padding: 1.5px;
  overflow: hidden;
}

.admin-avatar img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  border-radius: 50%;
}

.user-role {
  display: block;
  font-size: 0.7rem;
  margin-top: 1px;
}

/* Premium Dropdown Menu */
.dropdown-menu-custom {
  position: absolute;
  right: 0;
  top: 100%;
  min-width: 220px;
  background-color: #ffffff;
  border-radius: 12px;
  border: 1px solid var(--surface-border, rgba(31, 42, 68, 0.08)) !important;
  display: none;
  z-index: 1050;
  transform: translateY(10px);
  opacity: 0;
  pointer-events: none;
  transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
}

@media (max-width: 1199.98px) {
  .sidebar-toggle {
    display: inline-flex;
    flex-shrink: 0;
  }
}

@media (max-width: 575.98px) {
  .navbar-main {
    margin-left: 0.25rem !important;
    margin-right: 0.25rem !important;
    padding: 0.6rem 0.55rem;
  }

  .sidebar-toggle {
    width: 38px;
    height: 38px;
  }
}

.dropdown-menu-custom.show {
  display: block;
  transform: translateY(0);
  opacity: 1;
  pointer-events: auto;
}

.dropdown-header-info {
  margin-bottom: 0.5rem;
}

.dropdown-item-custom {
  display: flex;
  align-items: center;
  gap: 0.75rem;
  padding: 0.6rem 1rem;
  color: var(--neutral-dark, #172033);
  font-weight: 600;
  font-size: 0.85rem;
  border-radius: 8px;
  transition: all 0.2s ease;
}

.dropdown-item-custom:hover {
  background-color: var(--neutral-light, #EEF0FF);
  color: var(--primary-color, #5B5CE2);
}

.text-primary-theme {
  color: var(--primary-color, #5B5CE2) !important;
}

.dropdown-divider {
  border-top: 1px solid var(--surface-border, rgba(31, 42, 68, 0.08));
}
</style>
