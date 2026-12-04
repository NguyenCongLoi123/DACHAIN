<template>
  <header class="main-header" :class="{ 'is-scrolled': isScrolled }">
    <div class="header-container">
      <router-link to="/" class="logo">
        DACHAIN
      </router-link>

      <button
        class="mobile-menu-toggle"
        type="button"
        :aria-expanded="isNavOpen"
        :aria-label="isNavOpen ? 'Đóng menu' : 'Mở menu'"
        @click="isNavOpen = !isNavOpen"
      >
        <span></span><span></span><span></span>
      </button>

      <nav class="nav-menu" :class="{ 'is-open': isNavOpen }" style="margin-right: auto; margin-left: 2.5rem;" @click="isNavOpen = false">
        <router-link to="/" class="nav-item" exact-active-class="active">Trang chủ</router-link>
        <router-link to="/khoa-hoc" class="nav-item" exact-active-class="active">Khóa học</router-link>
        <router-link to="/lien-he" class="nav-item" exact-active-class="active">Liên hệ</router-link>
      </nav>

      <div class="header-actions-wrapper">
        <div class="user-profile-menu" v-if="user">
          <span class="user-name">{{ user.ho_va_ten }}</span>
          <div class="avatar-wrapper" @click="isDropdownOpen = !isDropdownOpen">
            <img :src="user.hinh_anh" alt="Avatar" class="user-avatar" />
          </div>
          <!-- Dropdown Menu -->
          <div class="profile-dropdown animate-fade" v-if="isDropdownOpen" v-click-outside="closeDropdown" @click="closeDropdown">
            <router-link to="/hoc-vien/setting" class="dropdown-item">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                <circle cx="12" cy="7" r="4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
              </svg>
              Thông tin cá nhân
            </router-link>
            <router-link to="/hoc-vien/lich-hoc" class="dropdown-item">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <rect x="3" y="4" width="18" height="18" rx="2" ry="2" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                <line x1="16" y1="2" x2="16" y2="6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                <line x1="8" y1="2" x2="8" y2="6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                <line x1="3" y1="10" x2="21" y2="10" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
              </svg>
              Lịch học
            </router-link>
            <router-link to="/hoc-vien/chung-chi" class="dropdown-item">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
              </svg>
              Chứng chỉ của tôi
            </router-link>
            <hr class="dropdown-divider" />
            <a href="#" class="dropdown-item text-danger" @click.prevent="handleLogout">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M9 21H5C4.46957 21 3.96086 20.7893 3.58579 20.4142C3.21071 20.0391 3 19.5304 3 19V5C3 4.46957 3.21071 3.96086 3.58579 3.58579C3.96086 3.21071 4.46957 3 5 3H9" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                <polyline points="16 17 21 12 16 7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                <line x1="21" y1="12" x2="9" y2="12" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
              </svg>
              Đăng xuất
            </a>
            <a href="#" class="dropdown-item text-danger" @click.prevent="handleLogoutAll">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
              </svg>
              Đăng xuất tất cả
            </a>
          </div>
        </div>
        <div class="header-actions" v-else>
          <router-link to="/login" class="btn btn-secondary btn-sm" style="margin-right: 10px">Đăng nhập</router-link>
          <router-link to="/register" class="btn btn-primary btn-sm">Đăng ký</router-link>
        </div>
      </div>
    </div>
  </header>
</template>

<script setup lang="vi">
import { ref, onMounted, onBeforeUnmount, getCurrentInstance, computed } from 'vue';
import { useRouter } from 'vue-router';
import axios from 'axios';
import { authStoreHocVien } from '../../../core/authStoreHocVien';

const componentName = 'Header';
const router = useRouter();
const isDropdownOpen = ref(false);
const isNavOpen = ref(false);
const isScrolled = ref(false);
const { proxy } = getCurrentInstance();

// Sử dụng computed để tự động cập nhật phản ứng theo authStoreHocVien
const user = computed(() => authStoreHocVien.user && Object.keys(authStoreHocVien.user).length > 0 ? authStoreHocVien.user : null);

const closeDropdown = () => {
  isDropdownOpen.value = false;
};

const updateScrollState = () => {
  isScrolled.value = window.scrollY > 24;
};

const handleLogout = async () => {
  let message = 'Đăng xuất thành công.';
  try {
    const token = localStorage.getItem('hoc_vien_token');
    if (token) {
      const response = await axios.post('http://127.0.0.1:8000/api/logout', {}, {
        headers: { Authorization: `Bearer ${token}` }
      });
      if (response.data && response.data.message) {
        message = response.data.message;
      }
    }
  } catch (error) {
    console.error('Lỗi khi đăng xuất:', error);
  } finally {
    // Xóa dữ liệu trong auth store để thay đổi trạng thái chứ không reset trang
    authStoreHocVien.clearUser();
    localStorage.clear();
    isDropdownOpen.value = false;
    proxy.$toast.success(message);
    router.push('/');
  }
};

const handleLogoutAll = async () => {
  let message = 'Đăng xuất tất cả thiết bị thành công.';
  try {
    const token = localStorage.getItem('hoc_vien_token');
    if (token) {
      const response = await axios.post('http://127.0.0.1:8000/api/logout-all', {}, {
        headers: { Authorization: `Bearer ${token}` }
      });
      if (response.data && response.data.message) {
        message = response.data.message;
      }
    }
  } catch (error) {
    console.error('Lỗi khi đăng xuất tất cả thiết bị:', error);
  } finally {
    authStoreHocVien.clearUser();
    localStorage.clear();
    isDropdownOpen.value = false;
    proxy.$toast.success(message);
    router.push('/');
  }
};

onMounted(() => {
  window.addEventListener('scroll', updateScrollState, { passive: true });
  updateScrollState();

  // Đồng bộ user từ localStorage vào Store khi tải lại trang
  const storedUser = localStorage.getItem('user_hoc_vien') || localStorage.getItem('user');
  if (storedUser) {
    try {
      authStoreHocVien.updateUser(JSON.parse(storedUser));
    } catch (e) {
      console.error('Lỗi parse user info:', e);
    }
  }
});

onBeforeUnmount(() => {
  window.removeEventListener('scroll', updateScrollState);
});

// Custom directive để click ra ngoài đóng dropdown
const vClickOutside = {
  mounted(el, binding) {
    el.clickOutsideEvent = (event) => {
      // Check xem click có nằm ngoài element hoặc avatar-wrapper hay không
      if (!(el === event.target || el.contains(event.target) || event.target.closest('.avatar-wrapper'))) {
        binding.value(event);
      }
    };
    document.addEventListener('click', el.clickOutsideEvent);
  },
  unmounted(el) {
    document.removeEventListener('click', el.clickOutsideEvent);
  }
};
</script>

<style scoped>
.main-header {
  position: sticky;
  top: 0;
  z-index: 100;
  background-color: rgba(250, 251, 255, 0.82);
  backdrop-filter: blur(12px);
  -webkit-backdrop-filter: blur(12px);
  border-bottom: 1px solid rgba(31, 42, 68, 0.07);
  transition: all 0.3s ease;
}

.header-container {
  max-width: 1480px;
  margin: 0 auto;
  padding: 1.25rem clamp(1.25rem, 5vw, 5.25rem);
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 1.5rem;
}

.logo {
  font-family: var(--font-heading);
  font-size: 1.35rem;
  font-weight: 800;
  letter-spacing: -0.055em;
  color: var(--primary-color);
  transition: opacity 0.2s ease;
}

.logo:hover {
  opacity: 0.9;
}

.nav-menu {
  display: flex;
  align-items: center;
  gap: 2rem;
}

.mobile-menu-toggle {
  display: none;
}

.nav-item {
  font-family: var(--font-heading);
  font-size: 0.95rem;
  font-weight: 500;
  color: var(--neutral-dark);
  position: relative;
  padding: 0.25rem 0;
  opacity: 0.8;
}

.nav-item:hover,
.nav-item.active {
  opacity: 1;
  color: var(--primary-color);
}

.nav-item::after {
  content: '';
  position: absolute;
  bottom: 0;
  left: 0;
  width: 100%;
  height: 2px;
  background-color: var(--primary-color);
  transform: scaleX(0);
  transform-origin: right;
  transition: transform 0.35s cubic-bezier(0.16, 1, 0.3, 1);
}

.nav-item:hover::after,
.nav-item.active::after {
  transform: scaleX(1);
  transform-origin: left;
}

.header-actions-wrapper {
  display: flex;
  align-items: center;
}

.btn-sm {
  padding: 0.6rem 1.4rem;
  font-size: 0.9rem;
}

.header-actions .btn-secondary {
  color: #171716;
}

/* USER PROFILE LAYOUT */
.user-profile-menu {
  position: relative;
  display: flex;
  align-items: center;
  gap: 0.8rem;
}

.user-name {
  font-family: var(--font-heading);
  font-size: 0.95rem;
  font-weight: 700;
  color: var(--neutral-dark);
}

.avatar-wrapper {
  width: 44px;
  height: 44px;
  border-radius: 50%;
  padding: 2px;
  border: 2px solid var(--primary-color);
  display: flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
  transition: transform 0.25s ease;
  overflow: hidden;
}

.avatar-wrapper:hover {
  transform: scale(1.05);
}

.user-avatar {
  width: 100%;
  height: 100%;
  border-radius: 50%;
  object-fit: cover;
}

.profile-dropdown {
  position: absolute;
  top: 115%;
  right: 0;
  background-color: var(--white);
  border-radius: 12px;
  box-shadow: 0 18px 48px rgba(28, 35, 75, 0.14);
  border: 1px solid var(--surface-border);
  padding: 0.4rem;
  min-width: 180px;
  z-index: 10;
}

.dropdown-item {
  display: flex;
  align-items: center;
  gap: 0.6rem;
  padding: 0.6rem 1rem;
  font-size: 0.88rem;
  font-weight: 600;
  color: var(--neutral-dark);
  border-radius: 8px;
  transition: all 0.2s ease;
  white-space: nowrap;
}

.dropdown-item:hover {
  background-color: var(--neutral-light);
  color: var(--primary-color);
}

.dropdown-divider {
  border: 0;
  border-top: 1px solid var(--surface-border);
  margin: 0.4rem 0;
}

.text-danger {
  color: #dc3545 !important;
}

.text-danger:hover {
  background-color: rgba(220, 53, 69, 0.05) !important;
  color: #dc3545 !important;
}

@media (max-width: 768px) {
  .header-container {
    position: relative;
    padding: 0.85rem 1.25rem;
    gap: 0.75rem;
  }

  .nav-menu {
    position: absolute;
    top: calc(100% + 0.5rem);
    left: 1rem;
    right: 1rem;
    display: none;
    flex-direction: column;
    align-items: stretch;
    gap: 0.25rem;
    margin: 0 !important;
    padding: 0.65rem;
    border: 1px solid var(--surface-border);
    border-radius: 18px;
    background: rgba(255, 255, 255, 0.97);
    box-shadow: 0 20px 50px rgba(28, 35, 75, 0.13);
  }

  .nav-menu.is-open {
    display: flex;
  }

  .nav-item {
    padding: 0.8rem 0.9rem;
    border-radius: 11px;
  }

  .nav-item:hover,
  .nav-item.active {
    background: var(--neutral-light);
  }

  .nav-item::after {
    display: none;
  }

  .mobile-menu-toggle {
    width: 42px;
    height: 42px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 5px;
    margin-left: auto;
    padding: 0;
    border: 1px solid var(--surface-border);
    border-radius: 13px;
    background: #fff;
  }

  .mobile-menu-toggle span {
    width: 17px;
    height: 2px;
    border-radius: 2px;
    background: #343E59;
  }

  .user-name {
    display: none;
  }

  .header-actions .btn {
    padding: 0.55rem 0.8rem;
    font-size: 0.77rem;
  }

  .header-actions-wrapper {
    margin-left: auto;
  }

  .logo {
    font-size: 1.2rem;
  }
}

:global(.master-layout:has(.hero-section) .main-header) {
  position: fixed;
  inset: 0 0 auto;
  width: 100%;
  background: transparent;
  border-bottom: 1px solid rgba(243, 240, 233, 0.2);
  box-shadow: none;
  backdrop-filter: none;
  -webkit-backdrop-filter: none;
}

:global(.master-layout:has(.hero-section) .main-header.is-scrolled) {
  background: rgba(23, 23, 22, 0.96);
  border-bottom-color: rgba(243, 240, 233, 0.12);
  box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
  backdrop-filter: blur(14px);
  -webkit-backdrop-filter: blur(14px);
}

:global(.master-layout:has(.hero-section) .logo),
:global(.master-layout:has(.hero-section) .nav-item),
:global(.master-layout:has(.hero-section) .user-name) {
  color: #F3F0E9;
}

:global(.master-layout:has(.hero-section) .nav-item:hover),
:global(.master-layout:has(.hero-section) .nav-item.active) {
  color: var(--primary-color);
}

:global(.master-layout:has(.hero-section) .nav-item::after) {
  background: var(--primary-color);
}

:global(.master-layout:has(.hero-section) .header-actions .btn) {
  min-height: 42px;
  border-radius: 999px;
}

:global(.master-layout:has(.hero-section) .header-actions .btn-secondary) {
  color: #fff;
}

:global(.master-layout:has(.hero-section) .mobile-menu-toggle) {
  border-color: rgba(243, 240, 233, 0.35);
  border-radius: 4px;
  background: rgba(16, 16, 15, 0.35);
}

:global(.master-layout:has(.hero-section) .mobile-menu-toggle span) {
  background: #F3F0E9;
}

@media (max-width: 768px) {
  :global(.master-layout:has(.hero-section) .header-container) {
    padding: 0.85rem 1.25rem;
  }

  :global(.master-layout:has(.hero-section) .nav-menu) {
    border-color: rgba(243, 240, 233, 0.18);
    border-radius: 4px;
    background: rgba(16, 16, 15, 0.96);
    box-shadow: 0 20px 50px rgba(0, 0, 0, 0.28);
  }

  :global(.master-layout:has(.hero-section) .nav-item) {
    color: #F3F0E9;
  }

  :global(.master-layout:has(.hero-section) .nav-item:hover),
  :global(.master-layout:has(.hero-section) .nav-item.active) {
    background: rgba(196, 164, 108, 0.13);
    color: var(--primary-color);
  }
}
</style>
