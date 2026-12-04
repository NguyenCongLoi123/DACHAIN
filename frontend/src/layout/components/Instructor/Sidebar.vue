<template>
  <aside class="sidenav border-0 border-radius-xl" :class="{ 'is-open': isOpen }" id="sidenav-main">
    <div class="sidenav-header">
      <router-link class="navbar-brand m-0 d-flex align-items-center gap-2" to="/giang-vien">
        <div class="brand-logo-mini">DACHAIN</div>
        <span class="ms-1 font-weight-bold text-dark fs-5">DACHAIN Giảng Viên</span>
      </router-link>
    </div>
    <hr class="horizontal dark mt-0">
    <div class="sidenav-menu-wrapper" id="sidenav-collapse-main">
      <ul class="navbar-nav">
        <!-- Lịch dạy -->
        <li class="nav-item">
          <router-link class="nav-link" to="/giang-vien" exact-active-class="active">
            <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
              <i class="bi bi-calendar-event-fill text-primary-theme fs-6"></i>
            </div>
            <span class="nav-link-text ms-1">Lịch dạy</span>
          </router-link>
        </li>
        
        <!-- Xem chứng chỉ -->
        <li class="nav-item">
          <router-link class="nav-link" to="/giang-vien/chung-chi" exact-active-class="active">
            <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
              <i class="bi bi-award-fill text-primary-theme fs-6"></i>
            </div>
            <span class="nav-link-text ms-1">Xem chứng chỉ</span>
          </router-link>
        </li>
      </ul>
    </div>
    <div class="sidenav-footer mt-auto p-3">
      <div class="card card-plain bg-neutral-light border-0" id="sidenav-card">
        <div class="card-body text-center p-3 w-100">
          <div class="docs-info">
            <h6 class="mb-0 text-dark font-weight-bold">Cổng Giảng Viên</h6>
            <p class="text-xs text-muted mb-0 font-weight-bold mt-1">Hệ thống DACHAIN v1.0</p>
          </div>
        </div>
      </div>
    </div>
  </aside>
</template>

<script setup>
import { watch } from 'vue';
import { useRoute } from 'vue-router';

defineProps({
  isOpen: {
    type: Boolean,
    default: false,
  },
});

const emit = defineEmits(['navigate']);
const route = useRoute();

watch(() => route.fullPath, () => emit('navigate'));
</script>

<style scoped>
.sidenav {
  position: fixed;
  top: 1.5rem;
  bottom: 1.5rem;
  left: 1.5rem;
  width: 272px;
  background: #141413;
  box-shadow: 0 24px 60px rgba(0, 0, 0, 0.2);
  border-radius: 4px;
  z-index: 1030;
  transition: all 0.3s ease;
  display: flex;
  flex-direction: column;
  border: 1px solid rgba(255, 255, 255, 0.1);
  overflow: hidden;
}

.sidenav-header {
  padding: 1.6rem 1.35rem;
  flex-shrink: 0;
}

.sidenav .navbar-brand,
.sidenav .navbar-brand .text-dark {
  color: #fff !important;
}

.brand-logo-mini {
  background: #C4A46C;
  color: #171716;
  font-weight: 800;
  width: 76px;
  height: 36px;
  display: flex;
  align-items: center;
  justify-content: center;
  border-radius: 2px;
  font-size: 0.72rem;
  letter-spacing: 0.08em;
  box-shadow: none;
}

.text-primary-theme {
  color: #D7B97E !important;
}

.horizontal.dark {
  background-image: linear-gradient(to right, transparent, rgba(255, 255, 255, 0.16), transparent);
  height: 1px;
  border: none;
}

.sidenav-menu-wrapper {
  flex-grow: 1;
  overflow-y: auto;
  padding-bottom: 1rem;
  scrollbar-color: rgba(255, 255, 255, 0.18) transparent;
}

.navbar-nav {
  display: flex;
  flex-direction: column;
  padding-left: 0;
  margin-bottom: 0;
  list-style: none;
}

.navbar-nav .nav-link {
  padding: 0.75rem 1rem;
  margin: 0.25rem 1rem;
  display: flex;
  align-items: center;
  border-radius: 3px;
  color: #AAB4CC;
  font-size: 0.875rem;
  font-weight: 500;
  transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
  position: relative;
}

.navbar-nav .nav-link::before {
  content: '';
  position: absolute;
  left: 0;
  top: 15%;
  height: 70%;
  width: 4px;
  background-color: #C4A46C;
  border-radius: 0 4px 4px 0;
  transform: scaleY(0);
  transition: transform 0.25s ease;
}

.navbar-nav .nav-link:hover {
  background-color: rgba(255, 255, 255, 0.07);
  color: #fff;
  transform: translateX(5px);
}

.navbar-nav .nav-link:hover::before {
  transform: scaleY(1);
}

.navbar-nav .nav-link.active {
  background: #C4A46C !important;
  color: #171716 !important;
  box-shadow: none;
}

.navbar-nav .nav-link.active i {
  color: #171716 !important;
}

.icon-shape {
  width: 32px;
  height: 32px;
  background-color: rgba(255, 255, 255, 0.07);
  border-radius: 0.5rem;
  transition: all 0.2s ease;
}

.navbar-nav .nav-link:hover .icon-shape {
  background-color: rgba(255, 255, 255, 0.12);
}

.bg-neutral-light {
  background: rgba(255, 255, 255, 0.07) !important;
  border: 1px solid rgba(255, 255, 255, 0.08) !important;
}

.sidenav-footer .text-dark {
  color: #F7F8FF !important;
}

.sidenav-footer .text-muted,
.sidenav-menu-wrapper h6 {
  color: #9BA6C1 !important;
}

.text-xs {
  font-size: 0.75rem;
}

.font-weight-bolder {
  font-weight: 700;
}

@media (max-width: 1199.98px) {
  .sidenav {
    transform: translateX(calc(-100% - 2rem));
  }

  .sidenav.is-open {
    transform: translateX(0);
  }
}
</style>
