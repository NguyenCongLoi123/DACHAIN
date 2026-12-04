<template>
  <div class="course-detail-page">
    <div class="container" v-if="course">
      <!-- HERO BANNER -->
      <section class="course-hero-banner"
        :style="{ backgroundImage: `linear-gradient(to right, rgba(0,0,0,0.85) 30%, rgba(0,0,0,0.4) 100%), url('${course.hinh_anh || '/hero_classroom.png'}')` }">
        <div class="hero-banner-content">
          <!-- Breadcrumbs -->
          <div class="breadcrumbs">
            <router-link to="/">Trang chủ</router-link>
            <span class="separator">&gt;</span>
            <router-link to="/khoa-hoc">Khóa học</router-link>
            <span class="separator">&gt;</span>
            <span class="current">{{ course.ten_khoa }}</span>
          </div>

          <!-- Badges & Ratings -->
          <div class="badges-row">
            <span class="badge-level" v-if="course.danh_muc">{{ course.danh_muc.ten_danh_muc }}</span>
          </div>

          <!-- Course Main Title -->
          <h1 class="course-main-title">{{ course.ten_khoa }}</h1>

          <!-- Banner Subtitle -->
          <p class="course-banner-desc">
            {{ course.mo_ta }}
          </p>
        </div>
      </section>

      <!-- TWO COLUMNS LAYOUT -->
      <section class="course-content-section">
        <div class="course-content-grid">
          <!-- Left: Detailed Info -->
          <div class="details-left">
            <!-- Part 1: Intro -->
            <div class="details-block">
              <h2 class="block-title">Giới thiệu khóa học</h2>
              <!-- Sử dụng v-html để render nội dung giới thiệu dạng HTML phong phú từ CSDL -->
              <div class="intro-rich-text" v-html="course.gioi_thieu_khoa_hoc || course.mo_ta">
              </div>
            </div>

            <!-- Part 2: Roadmap -->
            <div class="details-block roadmap-block">
              <h2 class="block-title">Lộ trình học tập</h2>
              <div class="roadmap-timeline">
                <div v-if="!course.lo_trinh_hocs || course.lo_trinh_hocs.length === 0" class="text-muted text-sm">
                  Chưa có lộ trình học cho khóa học này.
                </div>
                <div v-else v-for="step in course.lo_trinh_hocs" :key="step.id" class="timeline-step">
                  <div class="step-badge">{{ step.so_thu_tu_lo_trinh }}</div>
                  <div class="step-content">
                    <h3 class="step-title">{{ step.ten_lo_trinh }}</h3>
                    <p class="step-desc">
                      {{ step.mo_ta }}
                    </p>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Right: Sidebar Pricing Card -->
          <div class="details-sidebar">
            <div class="pricing-card animate-fade">
              <div class="pricing-heading">
                <span class="pricing-label">
                  <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <rect x="3" y="6" width="18" height="13" rx="2" stroke="currentColor" stroke-width="1.7" />
                    <path d="M3 10h18" stroke="currentColor" stroke-width="1.7" />
                    <circle cx="12" cy="14.5" r="2" stroke="currentColor" stroke-width="1.7" />
                  </svg>
                  HỌC PHÍ
                </span>
                <span v-if="course.phan_tram_uu_dai > 0" class="discount-badge">
                  -{{ course.phan_tram_uu_dai }}%
                </span>
              </div>
              <div class="price-row">
                <span class="current-price">{{ formatPrice(calculateDiscountedPrice(course.gia_goc, course.phan_tram_uu_dai)) }}đ</span>
                <span v-if="course.phan_tram_uu_dai > 0" class="old-price">{{ formatPrice(course.gia_goc) }}đ</span>
              </div>
              <p v-if="course.phan_tram_uu_dai > 0" class="pricing-savings">
                Tiết kiệm {{ formatPrice(course.gia_goc - calculateDiscountedPrice(course.gia_goc, course.phan_tram_uu_dai)) }}đ
              </p>

              <div class="duration-summary">
                <div class="duration-stat">
                  <span class="duration-icon" aria-hidden="true">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.7" />
                      <path d="M12 7v5l3 2" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                  </span>
                  <span class="duration-label">Thời lượng</span>
                  <strong>{{ course.thoi_luong }} tháng</strong>
                </div>
                <span class="duration-divider" aria-hidden="true"></span>
                <div class="duration-stat">
                  <span class="duration-icon" aria-hidden="true">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M5 3.5h14v17H7a2 2 0 0 1-2-2v-15Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round" />
                      <path d="M5 18a2.5 2.5 0 0 1 2.5-2.5H19M9 8h6M9 11.5h6" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" />
                    </svg>
                  </span>
                  <span class="duration-label">Số buổi học</span>
                  <strong>{{ course.so_buoi }} buổi</strong>
                </div>
              </div>

              <!-- Side Info Details -->
              <div class="sidebar-details-list">
                <!-- Opening Date -->
                <div class="sidebar-detail-item">
                  <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2" stroke="currentColor" stroke-width="2" />
                    <line x1="16" y1="2" x2="16" y2="6" stroke="currentColor" stroke-width="2" />
                    <line x1="8" y1="2" x2="8" y2="6" stroke="currentColor" stroke-width="2" />
                    <line x1="3" y1="10" x2="21" y2="10" stroke="currentColor" stroke-width="2" />
                  </svg>
                  <div class="detail-label">Khai giảng</div>
                  <div class="detail-value">{{ formatDate(course.ngay_bat_dau) }}</div>
                </div>

                <!-- Teacher -->
                <div class="sidebar-detail-item" v-if="course.giang_vien">
                  <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <circle cx="12" cy="7" r="4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                  </svg>
                  <div class="detail-label">Giảng viên</div>
                  <div class="detail-value">
                    {{ course.giang_vien.ho_va_ten }} <br />
                    <span class="danger-badge" style="background-color: var(--secondary-color); color: var(--primary-color);">Kinh nghiệm: {{ course.giang_vien.kinh_nghiem }} năm</span>
                  </div>
                </div>

                <!-- Tình trạng khóa học -->
                <div class="sidebar-detail-item">
                  <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2"/>
                    <path d="M12 6V12L16 14" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                  </svg>
                  <div class="detail-label">Tình trạng</div>
                  <div class="detail-value">
                    <span v-if="course.trang_thai === 2" class="danger-badge" style="background-color: #e8f5e9; color: #2e7d32;">Sắp bắt đầu</span>
                    <span v-else-if="course.trang_thai === 1" class="danger-badge" style="background-color: #fff3e0; color: #e65100;">Đang hoạt động</span>
                    <span v-else-if="course.trang_thai === 3" class="danger-badge" style="background-color: #e3f2fd; color: #1565c0;">Đã hoàn thành</span>
                    <span v-else class="danger-badge" style="background-color: #fce4ec; color: #c62828;">Không hoạt động</span>
                  </div>
                </div>

                <!-- Target size -->
                <div class="sidebar-detail-item">
                  <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path
                      d="M17 21V19C17 17.9391 16.5786 16.9217 15.8284 16.1716C15.0783 15.4214 14.0609 15 13 15H5C3.93913 15 2.92172 15.4214 2.17157 16.1716C1.42143 16.9217 1 17.9391 1 19V21"
                      stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    <circle cx="9" cy="7" r="4" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                      stroke-linejoin="round" />
                  </svg>
                  <div class="detail-label">Chỉ tiêu</div>
                  <div class="detail-value">
                    {{ course.so_cho_thuc_te }} / {{ course.so_cho_toi_da }} học viên <br />
                    <span v-if="course.so_cho_thuc_te >= course.so_cho_toi_da" class="danger-badge bg-danger text-white px-2 py-0.5 rounded-pill text-xs">Đã hết chỗ</span>
                    <span v-else-if="course.trang_thai === 2" class="danger-badge">Đang mở đăng ký</span>
                    <span v-else class="danger-badge" style="background-color: #fce4ec; color: #c62828;">Đã đóng đăng ký</span>
                  </div>
                </div>
              </div>

              <!-- Buttons -->
              <div class="sidebar-actions">
                <button v-if="course.trang_thai !== 2" class="btn btn-secondary btn-full" disabled style="opacity: 0.6; cursor: not-allowed;">
                  {{ course.trang_thai === 1 ? 'Khóa học đã bắt đầu' : course.trang_thai === 3 ? 'Khóa học đã hoàn thành' : 'Không thể đăng ký' }}
                </button>
                <button v-else-if="course.so_cho_thuc_te >= course.so_cho_toi_da" class="btn btn-secondary btn-full" disabled style="opacity: 0.6; cursor: not-allowed;">
                  Khóa học đã đầy chỗ
                </button>
                <button v-else class="btn btn-primary btn-full" @click="handleRegisterClick">Đăng ký ngay</button>
              </div>
            </div>
          </div>
        </div>
      </section>
    </div>
    <div class="container" v-else style="text-align: center; padding: 5rem 0;">
      <h3>Đang tải thông tin khóa học...</h3>
    </div>
  </div>
</template>

<script setup lang="vi">
import { ref, onMounted, getCurrentInstance } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import axios from 'axios';
import baseRequestHocVien from '../../../core/baseRequestHocVien';

const componentName = 'ChiTietKhoaHoc';
const route = useRoute();
const router = useRouter();
const { proxy } = getCurrentInstance();
const course = ref(null);

// Hàm tính giá sau khi giảm
const calculateDiscountedPrice = (giaGoc, phanTramUuDai) => {
  const reduction = parseFloat(giaGoc) * (parseFloat(phanTramUuDai) / 100);
  return parseFloat(giaGoc) - reduction;
};

// Định dạng tiền tệ
const formatPrice = (value) => {
  return new Intl.NumberFormat('vi-VN').format(value);
};

// Định dạng ngày hiển thị (d/m/Y)
const formatDate = (dateStr) => {
  if (!dateStr) return '';
  const date = new Date(dateStr);
  const day = String(date.getDate()).padStart(2, '0');
  const month = String(date.getMonth() + 1).padStart(2, '0');
  const year = date.getFullYear();
  return `${day}/${month}/${year}`;
};

const handleRegisterClick = async () => {
  const token = localStorage.getItem('hoc_vien_token');
  if (!token) {
    proxy.$toast.error('Bạn cần đăng nhập để đăng ký khóa học.');
    router.push('/login');
    return;
  }

  try {
    const res = await baseRequestHocVien.get('profile');
    if (res.data && res.data.status) {
      const studentProfile = res.data.data;
      if (!studentProfile.vi_hoc_vien || !studentProfile.vi_hoc_vien.dia_chi_vi) {
        proxy.$toast.warning('Bạn chưa cập nhật địa chỉ ví Blockchain. Vui lòng cập nhật ví để tiếp tục đăng ký.');
        router.push('/hoc-vien/setting?tab=wallet');
        return;
      }

      // Ví hợp lệ, chuyển sang trang xác nhận đăng ký
      router.push({
        name: 'confirm-registration',
        query: { id_khoa: course.value.id_khoa }
      });
    } else {
      proxy.$toast.error('Không thể lấy thông tin học viên. Vui lòng thử đăng nhập lại.');
    }
  } catch (error) {
    console.error('Lỗi khi kiểm tra thông tin đăng ký:', error);
    proxy.$toast.error('Có lỗi xảy ra, vui lòng thử lại sau.');
  }
};

onMounted(async () => {
  const idKhoa = route.params.id_khoa;
  try {
    const response = await axios.get(`http://127.0.0.1:8000/api/course/chi-tiet-khoa-hoc/${idKhoa}`);
    if (response.data && response.data.success) {
      course.value = response.data.data;
    }
  } catch (error) {
    console.error('Lỗi khi tải chi tiết khóa học:', error);
  }
});
</script>

<style scoped>
.course-detail-page {
  padding: 0 0 7rem;
  background-color: var(--secondary-color);
}

.container {
  max-width: none;
  margin: 0 auto;
  padding: 0;
}

/* HERO BANNER */
.course-hero-banner {
  position: relative;
  display: flex;
  align-items: flex-end;
  min-height: 580px;
  height: min(760px, 88svh);
  border-radius: 0;
  background-size: cover;
  background-position: center 42%;
  padding: 4rem max(5vw, calc((100vw - 1280px) / 2));
  color: #F1F0EC;
  box-shadow: none;
  margin-bottom: 5rem;
}

.hero-banner-content {
  width: 100%;
  max-width: 1180px;
  margin: 0 auto;
}

.breadcrumbs {
  display: flex;
  align-items: center;
  flex-wrap: wrap;
  gap: 0.7rem;
  margin-bottom: 2.2rem;
  color: rgba(241, 240, 236, 0.72);
  font-size: 0.68rem;
  letter-spacing: 0.1em;
  text-transform: uppercase;
}

.breadcrumbs a {
  color: var(--primary-light);
  font-weight: 500;
  opacity: 0.8;
  transition: opacity 0.2s ease;
}

.breadcrumbs a:hover {
  opacity: 1;
}

.breadcrumbs .separator {
  opacity: 0.5;
}

.breadcrumbs .current {
  opacity: 0.6;
}

.badges-row {
  display: flex;
  align-items: center;
  gap: 1rem;
  margin-bottom: 1.2rem;
}

.badge-level {
  border: 0;
  color: var(--primary-light);
  padding: 0;
  font-size: 0.68rem;
  font-weight: 600;
  letter-spacing: 0.15em;
  text-transform: uppercase;
}

.rating {
  display: flex;
  align-items: center;
  gap: 0.3rem;
  font-size: 0.88rem;
}

.star-icon {
  color: #FFD700;
}

.course-main-title {
  font-family: var(--font-heading);
  max-width: 1050px;
  margin-bottom: 1.2rem;
  color: #F1F0EC;
  font-size: clamp(3.4rem, 8vw, 7.8rem);
  font-weight: 300;
  line-height: 0.94;
  letter-spacing: -0.08em;
}

.course-banner-desc {
  max-width: 620px;
  color: rgba(241, 240, 236, 0.74);
  font-size: 0.98rem;
  line-height: 1.8;
}

/* TWO COLUMNS CONTENT */
.course-content-grid {
  display: grid;
  grid-template-columns: minmax(0, 1fr) minmax(300px, 0.42fr);
  gap: clamp(3rem, 7vw, 7rem);
  align-items: start;
}

.course-content-section {
  max-width: 1320px;
  margin: 0 auto;
  padding: 0 clamp(1.25rem, 5vw, 4rem);
}

.details-left {
  display: flex;
  flex-direction: column;
  gap: 0;
}

.details-block {
  padding: 2.5rem 0 3rem;
  border: 0 !important;
  border-top: 1px solid var(--surface-border) !important;
  border-radius: 0 !important;
  background: transparent;
  box-shadow: none !important;
}

.block-title {
  font-family: var(--font-heading);
  margin-bottom: 1.5rem;
  color: var(--neutral-dark);
  font-size: 1.55rem;
  font-weight: 500;
  letter-spacing: -0.04em;
}

.intro-rich-text {
  display: flex;
  flex-direction: column;
  gap: 1.2rem;
  font-size: 1rem;
  line-height: 1.7;
  color: #55534E;
  opacity: 1;
}

.intro-rich-text :deep(ul) {
  list-style: none;
  padding-left: 0;
  margin-top: 0.5rem;
  margin-bottom: 0.5rem;
  display: block;
}

.intro-rich-text :deep(li) {
  position: relative;
  padding-left: 1.8rem;
  margin-bottom: 0.8rem;
  line-height: 1.6;
}

.intro-rich-text :deep(li::before) {
  content: "";
  position: absolute;
  left: 0;
  top: 0.2rem;
  width: 1.2rem;
  height: 1.2rem;
  background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23c4a46c' stroke-width='3' stroke-linecap='round' stroke-linejoin='round'%3E%3Ccircle cx='12' cy='12' r='10'%3E%3C/circle%3E%3Cpolyline points='8 12 11 15 16 10'%3E%3C/polyline%3E%3C/svg%3E");
  background-size: contain;
  background-repeat: no-repeat;
}

/* CHECKPOINT LIST */
.checkpoint-list {
  list-style: none;
  display: flex;
  flex-direction: column;
  gap: 1.2rem;
  margin-top: 2rem;
}

.checkpoint-item {
  display: flex;
  align-items: flex-start;
  gap: 0.8rem;
  font-size: 0.95rem;
  color: var(--neutral-dark);
  opacity: 0.9;
  line-height: 1.5;
}

.check-icon {
  color: var(--primary-color);
  flex-shrink: 0;
  margin-top: 0.1rem;
}

/* ROADMAP TIMELINE */
.roadmap-timeline {
  display: flex;
  flex-direction: column;
  position: relative;
  padding-left: 2rem;
  margin-left: 1rem;
  border-left: 1px solid rgba(196, 164, 108, 0.55);
  gap: 2.5rem;
}

.timeline-step {
  position: relative;
}

.step-badge {
  position: absolute;
  left: -3rem;
  top: 0;
  width: 30px;
  height: 30px;
  border-radius: 50%;
  background-color: #F1F0EC;
  color: #A9864E;
  display: flex;
  align-items: center;
  justify-content: center;
  font-family: var(--font-heading);
  font-weight: 700;
  font-size: 0.9rem;
  box-shadow: none;
  border: 1px solid var(--primary-color);
}

.step-content {
  display: flex;
  flex-direction: column;
  gap: 0.6rem;
}

.step-title {
  font-family: var(--font-heading);
  font-size: 1.05rem;
  font-weight: 600;
  color: var(--neutral-dark);
}

.step-desc {
  font-size: 0.92rem;
  line-height: 1.6;
  color: #77756F;
  opacity: 1;
}

/* SIDEBAR PRICING CARD */
.pricing-card {
  background: var(--white);
  color: var(--neutral-dark);
  border: 1px solid var(--surface-border);
  border-top: 3px solid var(--primary-color);
  border-radius: 4px;
  padding: 1.65rem;
  box-shadow: 0 18px 42px rgba(23, 23, 22, 0.08);
  position: sticky;
  top: 6rem;
}

.pricing-heading {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 0.75rem;
}

.pricing-label {
  display: inline-flex;
  align-items: center;
  gap: 0.55rem;
  font-family: var(--font-heading);
  font-size: 0.68rem;
  font-weight: 700;
  letter-spacing: 0.14em;
  color: var(--text-muted);
  opacity: 1;
}

.pricing-label svg {
  flex: 0 0 auto;
  color: var(--primary-hover);
}

.discount-badge {
  flex-shrink: 0;
  padding: 0.3rem 0.55rem;
  border-radius: 3px;
  background: var(--secondary-color);
  color: #171716;
  font-size: 0.65rem;
  font-weight: 700;
  letter-spacing: 0.02em;
}

.price-row {
  display: flex;
  flex-wrap: wrap;
  align-items: baseline;
  gap: 0.35rem 0.75rem;
  margin-top: 0.7rem;
}

.current-price {
  font-family: var(--font-heading);
  font-size: clamp(1.7rem, 2.4vw, 2.1rem);
  font-weight: 600;
  color: var(--neutral-dark);
  line-height: 1;
  letter-spacing: -0.055em;
}

.old-price {
  font-size: 0.82rem;
  text-decoration: line-through;
  color: var(--text-muted);
  opacity: 1;
}

.pricing-savings {
  margin: 0.5rem 0 0;
  color: var(--primary-hover);
  font-size: 0.72rem;
  font-weight: 600;
}

.duration-summary {
  display: grid;
  grid-template-columns: minmax(0, 1fr) 1px minmax(0, 1fr);
  align-items: center;
  gap: 0.8rem;
  margin: 1.35rem 0 0.35rem;
  padding: 0.85rem;
  border: 1px solid var(--surface-border);
  border-radius: 3px;
  background: #F5F3EE;
}

.duration-stat {
  display: grid;
  grid-template-columns: 26px minmax(0, 1fr);
  grid-template-rows: auto auto;
  align-items: center;
  column-gap: 0.4rem;
  row-gap: 0.25rem;
  min-width: 0;
}

.duration-icon {
  grid-row: 1 / 3;
  display: grid;
  width: 26px;
  height: 26px;
  place-items: center;
  border-radius: 50%;
  background: var(--white);
  color: var(--primary-hover);
}

.duration-icon svg {
  width: 17px;
  height: 17px;
}

.duration-label {
  color: var(--text-muted);
  font-size: 0.58rem;
  font-weight: 600;
  letter-spacing: 0.04em;
  text-transform: uppercase;
  white-space: nowrap;
}

.duration-stat strong {
  color: var(--neutral-dark);
  font-family: var(--font-heading);
  font-size: 0.95rem;
  font-weight: 600;
  line-height: 1.25;
}

.duration-divider {
  align-self: stretch;
  background: var(--surface-border);
}

.sidebar-details-list {
  display: flex;
  flex-direction: column;
  gap: 0;
  margin: 0.75rem 0 1.35rem;
}

.sidebar-detail-item {
  display: grid;
  grid-template-columns: 18px minmax(64px, 0.8fr) minmax(0, 1.2fr);
  align-items: start;
  gap: 0.65rem;
  padding: 0.85rem 0;
  border-top: 1px solid var(--surface-border);
  font-size: 0.76rem;
}

.sidebar-detail-item svg {
  width: 18px;
  height: 18px;
  color: var(--primary-color);
  opacity: 1;
  margin-top: 0.1rem;
}

.detail-label {
  color: var(--text-muted);
  line-height: 1.45;
}

.detail-value {
  min-width: 0;
  color: var(--neutral-dark);
  font-weight: 500;
  line-height: 1.45;
  text-align: right;
  overflow-wrap: anywhere;
}

.danger-badge {
  background-color: #F1F0EC;
  border: 1px solid rgba(196, 164, 108, 0.25);
  color: #80612F;
  padding: 0.2rem 0.55rem;
  border-radius: 2px;
  font-size: 0.68rem;
  font-weight: 700;
  display: inline-block;
  margin-top: 0.3rem;
  line-height: 1.35;
}

.sidebar-actions {
  display: flex;
  flex-direction: column;
  gap: 1rem;
}

.btn-full {
  width: 100%;
}

/* RESPONSIVE */
@media (max-width: 1024px) {
  .course-content-grid {
    grid-template-columns: 1fr;
    gap: 2rem;
  }

  .pricing-card {
    position: static;
  }
}

@media (max-width: 768px) {
  .course-hero-banner {
    height: auto;
    min-height: 660px;
    padding: 7rem 1.25rem 3rem;
    margin-bottom: 3.5rem;
  }

  .course-main-title {
    font-size: clamp(3rem, 12vw, 5rem);
  }

  .details-block {
    padding: 2rem 0;
  }

  .course-content-section {
    padding: 0 1.25rem;
  }

  .pricing-card {
    padding: 1.4rem;
  }
}

@media (max-width: 480px) {
  .course-hero-banner {
    min-height: 620px;
    background-position: 55% center;
  }

  .breadcrumbs {
    font-size: 0.58rem;
  }

  .sidebar-detail-item {
    grid-template-columns: 18px minmax(58px, 0.75fr) minmax(0, 1.25fr);
  }
}
</style>
