<template>
  <nav class="navbar navbar-main navbar-expand-lg mx-4 mt-4 mb-4 shadow-none border-radius-xl" id="navbarBlur">
    <div class="container-fluid py-1 px-2 d-flex align-items-center justify-content-between">
      <button class="sidebar-toggle" type="button" aria-label="Mở menu" @click="emit('toggle-sidebar')">
        <i class="bi bi-list"></i>
      </button>
      <!-- Left: Breadcrumb & Title -->
      <nav aria-label="breadcrumb" class="breadcrumb-container">
        <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0">
          <li class="breadcrumb-item text-xs text-muted">DACHAIN Giảng Viên</li>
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
        <div class="profile-dropdown-wrapper position-relative" v-if="instructorUser">
          <div class="profile-trigger d-flex align-items-center gap-2 cursor-pointer" @click.stop="toggleDropdown">
            <div class="instructor-avatar">
              <img :src="instructorUser.hinh_anh || 'https://res.cloudinary.com/ddfdxbq6l/image/upload/v1781291768/z7928591892339_1c1be54077b44c93b926d177369acefb_einavs.jpg'" alt="Instructor Avatar">
            </div>
            <div class="d-none d-sm-block text-start">
              <p class="mb-0 text-sm fw-700 text-dark lh-1">{{ instructorUser.ho_va_ten || 'Giảng viên' }}</p>
              <span class="user-role text-xs text-muted">Giảng viên</span>
            </div>
            <i class="bi bi-chevron-down text-muted fs-xs ms-1"></i>
          </div>

          <!-- Dropdown Menu -->
          <ul class="dropdown-menu-custom shadow-lg border-0 px-2 py-3 mt-2" :class="{ show: isDropdownOpen }" @click="closeDropdown">
            <div class="dropdown-header-info px-3 py-2 mb-2 border-bottom">
              <span class="d-block text-sm fw-700 text-dark">{{ instructorUser.ho_va_ten }}</span>
              <span class="d-block text-xs text-muted">{{ instructorUser.email }}</span>
            </div>
            <li>
              <router-link class="dropdown-item-custom" to="/giang-vien/setting" @click="closeDropdown">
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

<script setup>
import { ref, computed, onMounted, onUnmounted, getCurrentInstance } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import axios from 'axios';

const emit = defineEmits(['toggle-sidebar']);
const route = useRoute();
const router = useRouter();
const isDropdownOpen = ref(false);
const { proxy } = getCurrentInstance();
const instructorUser = ref(null);

const loadUser = () => {
  const userStr = localStorage.getItem('giang_vien_user');
  if (userStr) {
    try {
      instructorUser.value = JSON.parse(userStr);
    } catch (e) {
      console.error(e);
    }
  }
};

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
    const token = localStorage.getItem('giang_vien_token');
    if (token) {
      const response = await axios.post('http://127.0.0.1:8000/api/instructor/logout', {}, {
        headers: { Authorization: `Bearer ${token}` }
      });
      if (response.data && response.data.message) {
        message = response.data.message;
      }
    }
  } catch (error) {
    console.error('Lỗi khi gọi API đăng xuất:', error);
  } finally {
    localStorage.removeItem('giang_vien_token');
    localStorage.removeItem('giang_vien_user');
    isDropdownOpen.value = false;
    proxy.$toast.success(message);
    router.push('/giang-vien/login');
  }
};

const handleLogoutAll = async () => {
  let message = 'Đăng xuất khỏi tất cả các thiết bị thành công.';
  try {
    const token = localStorage.getItem('giang_vien_token');
    if (token) {
      const response = await axios.post('http://127.0.0.1:8000/api/instructor/logout-all', {}, {
        headers: { Authorization: `Bearer ${token}` }
      });
      if (response.data && response.data.message) {
        message = response.data.message;
      }
    }
  } catch (error) {
    console.error('Lỗi khi gọi API đăng xuất tất cả:', error);
  } finally {
    localStorage.removeItem('giang_vien_token');
    localStorage.removeItem('giang_vien_user');
    isDropdownOpen.value = false;
    proxy.$toast.success(message);
    router.push('/giang-vien/login');
  }
};

const handleOutsideClick = (event) => {
  if (isDropdownOpen.value && !event.target.closest('.profile-dropdown-wrapper')) {
    closeDropdown();
  }
};

onMounted(() => {
  loadUser();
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

.instructor-avatar {
  width: 38px;
  height: 38px;
  border-radius: 50%;
  border: 2px solid var(--primary-color, #5B5CE2);
  padding: 1.5px;
  overflow: hidden;
}

.instructor-avatar img {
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
