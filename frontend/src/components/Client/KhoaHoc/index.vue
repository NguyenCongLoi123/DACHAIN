<template>
  <div class="courses-page">
    <div class="container">
      <!-- HEADER HEADER -->
      <section class="courses-intro">
        <div class="tag-badge animate-fade">Môi trường học tập hiện đại</div>
        <h1 class="intro-title">
          Khám phá các khóa học <br />
          <span class="highlighted-text">nâng tầm tương lai</span>
        </h1>
        <p class="intro-desc">
          Tại DACHAIN, chúng tôi kết hợp giữa học thuật chuyên sâu và kỹ năng thực tiễn, giúp học viên tự tin bước vào môi trường quốc tế với nền tảng vững chắc nhất.
        </p>
      </section>

      <!-- FILTER & SEARCH BAR -->
      <section class="filter-search-section">
        <div class="filters-container">
          <button 
            :class="['filter-btn', { active: activeCategory === 'all' }]"
            @click="activeCategory = 'all'"
          >
            Tất cả khóa học
          </button>
          
          <!-- Hiển thị top 3 danh mục nổi bật (hoặc thêm danh mục đang active nếu ngoài top 3) -->
          <button 
            v-for="category in visibleCategories" 
            :key="category.id_danh_muc"
            :class="['filter-btn', { active: activeCategory === category.id_danh_muc }]"
            @click="activeCategory = category.id_danh_muc"
          >
            {{ category.ten_danh_muc }}
          </button>

          <!-- Nút Xem tất cả danh mục mở modal -->
          <button class="filter-btn btn-show-all" @click="isModalOpen = true">
            Xem tất cả
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" style="margin-left: 4px;">
              <path d="M4 6H20M4 12H20M4 18H20" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
          </button>
        </div>

        <div class="search-box">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="search-icon">
            <circle cx="11" cy="11" r="8" stroke="currentColor" stroke-width="2"/>
            <path d="M21 21L16.65 16.65" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
          </svg>
          <input 
            type="text" 
            placeholder="Tìm kiếm khóa học..." 
            v-model="searchQuery" 
            class="search-input"
          />
        </div>
      </section>

      <!-- COURSE GRID -->
      <section class="courses-grid-section">
        <div class="courses-grid">
          <div 
            v-for="(course, index) in displayCourses"
            :key="course.id" 
            class="course-card"
          >
            <div class="card-image-box">
              <img :src="course.hinh_anh || getCourseFallback(index)" :alt="course.ten_khoa" class="course-card-image" />
              <span class="course-index">0{{ index + 1 }}</span>
            </div>
            
            <div class="card-body">
              <span class="course-badge-tag">{{ getCategoryName(course.id_danh_muc) }}</span>
              <h3 class="course-title">{{ course.ten_khoa }}</h3>
              <p class="course-desc">{{ course.mo_ta }}</p>
              
              <div class="course-info-list">
                <div class="info-item">
                  <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M17 21V19C17 17.9391 16.5786 16.9217 15.8284 16.1716C15.0783 15.4214 14.0609 15 13 15H5C3.93913 15 2.92172 15.4214 2.17157 16.1716C1.42143 16.9217 1 17.9391 1 19V21" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <circle cx="9" cy="7" r="4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                  </svg>
                  <span>Sĩ số: <strong>{{ course.so_cho_thuc_te }}/{{ course.so_cho_toi_da }}</strong> học viên</span>
                </div>

                <div class="info-item">
                  <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <line x1="16" y1="2" x2="16" y2="6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <line x1="8" y1="2" x2="8" y2="6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <line x1="3" y1="10" x2="21" y2="10" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                  </svg>
                  <span>Khai giảng: <strong>{{ formatDate(course.ngay_bat_dau) }}</strong></span>
                </div>
              </div>

              <!-- Progress bar showing occupied seats -->
              <div class="progress-container">
                <div 
                  class="progress-bar" 
                  :style="{ width: getOccupiedPercentage(course) + '%' }"
                  :class="{ 'almost-full': (course.so_cho_toi_da - course.so_cho_thuc_te) <= 5 }"
                ></div>
              </div>

              <div class="card-footer">
                <span class="course-price">{{ formatPrice(calculateDiscountedPrice(course.gia_goc, course.phan_tram_uu_dai)) }}đ</span>
                <router-link :to="'/chi-tiet-khoa-hoc/' + course.id_khoa" class="card-action-link">
                  Xem chi tiết
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M5 12H19" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M12 5L19 12L12 19" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                  </svg>
                </router-link>
              </div>
            </div>
          </div>
        </div>

        <div v-if="allFilteredCourses.length === 0" class="no-results">
          Không tìm thấy khóa học nào phù hợp.
        </div>
        
        <div class="load-more-container" v-if="allFilteredCourses.length > 10 && limit === 10">
          <button class="btn-load-more" @click="limit = 9999">
            Xem tất cả khóa học
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M9 5L16 12L9 19" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
          </button>
        </div>
      </section>

      <!-- MODAL CHỌN DANH MỤC -->
      <div v-if="isModalOpen" class="modal-overlay" @click.self="isModalOpen = false">
        <div class="category-modal animate-fade">
          <div class="modal-header">
            <h3 class="modal-title">Chọn danh mục khóa học</h3>
            <button class="btn-close" @click="isModalOpen = false">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M18 6L6 18M6 6L18 18" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
              </svg>
            </button>
          </div>
          <div class="modal-body">
            <div class="category-grid">
              <button 
                class="modal-category-btn"
                :class="{ active: activeCategory === 'all' }"
                @click="selectCategory('all')"
              >
                Tất cả khóa học
              </button>
              <button 
                v-for="category in categories" 
                :key="category.id_danh_muc"
                class="modal-category-btn"
                :class="{ active: activeCategory === category.id_danh_muc }"
                @click="selectCategory(category.id_danh_muc)"
              >
                {{ category.ten_danh_muc }}
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="vi">
import { ref, computed, onMounted } from 'vue';
import axios from 'axios';

const activeCategory = ref('all');
const searchQuery = ref('');
const isModalOpen = ref(false);
const limit = ref(10);

const categories = ref([]);
const courses = ref([]);
const fallbackCourseImages = ['/course1.png', '/course2.png', '/course3.png'];

const getCourseFallback = (index) => fallbackCourseImages[index % fallbackCourseImages.length];

// Top 3 danh mục nổi bật (cộng thêm danh mục hiện tại nếu được chọn ngoài top 3)
const visibleCategories = computed(() => {
  const top3 = categories.value.slice(0, 3);
  if (activeCategory.value !== 'all' && !top3.some(c => c.id_danh_muc === activeCategory.value)) {
    const activeCat = categories.value.find(c => c.id_danh_muc === activeCategory.value);
    if (activeCat) {
      top3.push(activeCat);
    }
  }
  return top3;
});

// Lọc toàn bộ khóa học
const allFilteredCourses = computed(() => {
  return courses.value.filter(course => {
    const matchesCategory = activeCategory.value === 'all' || course.id_danh_muc === activeCategory.value;
    const matchesSearch = course.ten_khoa.toLowerCase().includes(searchQuery.value.toLowerCase()) || 
                          (course.mo_ta && course.mo_ta.toLowerCase().includes(searchQuery.value.toLowerCase()));
    return matchesCategory && matchesSearch;
  });
});

// Danh sách khóa học thực tế hiển thị (giới hạn 10 khóa ban đầu)
const displayCourses = computed(() => {
  return allFilteredCourses.value.slice(0, limit.value);
});

// Khi thay đổi bộ lọc, reset giới hạn hiển thị về 10
const selectCategory = (id) => {
  activeCategory.value = id;
  limit.value = 10;
  isModalOpen.value = false;
};

// Tính phần trăm sĩ số lớp học đã đăng ký
const getOccupiedPercentage = (course) => {
  if (!course.so_cho_toi_da) return 0;
  return Math.min(Math.round((course.so_cho_thuc_te / course.so_cho_toi_da) * 100), 100);
};

// Tính giá sau ưu đãi
const calculateDiscountedPrice = (giaGoc, phanTramUuDai) => {
  const reduction = parseFloat(giaGoc) * (parseFloat(phanTramUuDai) / 100);
  return parseFloat(giaGoc) - reduction;
};

// Định dạng giá tiền
const formatPrice = (value) => {
  return new Intl.NumberFormat('vi-VN').format(value);
};

// Định dạng ngày (d/m/Y)
const formatDate = (dateStr) => {
  if (!dateStr) return '';
  const date = new Date(dateStr);
  const day = String(date.getDate()).padStart(2, '0');
  const month = String(date.getMonth() + 1).padStart(2, '0');
  const year = date.getFullYear();
  return `${day}/${month}/${year}`;
};

// Lấy tên danh mục qua id_danh_muc
const getCategoryName = (idDanhMuc) => {
  const category = categories.value.find(c => c.id_danh_muc === idDanhMuc);
  return category ? category.ten_danh_muc : 'Khóa học';
};

onMounted(async () => {
  try {
    // Tải danh mục
    const resDanhMuc = await axios.get('http://127.0.0.1:8000/api/home/get-data-danh-muc');
    if (resDanhMuc.data && resDanhMuc.data.success) {
      categories.value = resDanhMuc.data.data;
    }

    // Tải khóa học
    const resKhoaHoc = await axios.get('http://127.0.0.1:8000/api/home/get-data-khoa-hoc');
    if (resKhoaHoc.data && resKhoaHoc.data.success) {
      courses.value = resKhoaHoc.data.data;
    }
  } catch (error) {
    console.error('Lỗi khi tải dữ liệu trang khóa học:', error);
  }
});
</script>

<style scoped>
.courses-page {
  padding: clamp(4rem, 8vw, 7rem) 0;
  background-color: var(--secondary-color);
}

.container {
  max-width: 1480px;
  margin: 0 auto;
  padding: 0 clamp(1.25rem, 5vw, 5.25rem);
}

/* INTRO SECTION */
.courses-intro {
  margin-bottom: 3.5rem;
  max-width: 1080px;
}

.tag-badge {
  background: transparent;
  color: #A9864E;
  padding: 0;
  border-radius: 0;
  font-family: var(--font-body);
  font-size: 0.68rem;
  font-weight: 600;
  margin-bottom: 1.2rem;
  letter-spacing: 0.15em;
  text-transform: uppercase;
  display: inline-block;
}

.intro-title {
  font-family: var(--font-heading);
  font-size: clamp(3.2rem, 7vw, 7rem);
  font-weight: 300;
  line-height: 0.96;
  color: var(--neutral-dark);
  margin-bottom: 1.2rem;
  letter-spacing: -0.08em;
}

.highlighted-text {
  color: #A9864E;
}

.intro-desc {
  max-width: 680px;
  font-size: 0.98rem;
  color: var(--text-muted);
  opacity: 1;
  line-height: 1.85;
}

/* FILTER & SEARCH BAR */
.filter-search-section {
  display: flex;
  align-items: center;
  justify-content: space-between;
  margin-bottom: 2rem;
  gap: 1.5rem;
  flex-wrap: wrap;
}

.filters-container {
  display: flex;
  gap: 0.55rem;
  flex-wrap: wrap;
  overflow-x: auto;
  padding-bottom: 6px;
  -webkit-overflow-scrolling: touch;
  flex-grow: 1;
}

.filters-container::-webkit-scrollbar {
  display: none;
}

.filter-btn {
  background: transparent;
  border: 1px solid rgba(23, 23, 22, 0.2);
  color: var(--neutral-dark);
  padding: 0.6rem 1.05rem;
  border-radius: 999px;
  font-size: 0.76rem;
  font-weight: 500;
  font-family: var(--font-heading);
  cursor: pointer;
  transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
  display: inline-flex;
  align-items: center;
  white-space: nowrap;
  flex-shrink: 0;
}

.filter-btn:hover {
  border-color: var(--primary-color);
  color: #171716;
  background-color: rgba(196, 164, 108, 0.12);
}

.filter-btn.active {
  background-color: var(--primary-color);
  border-color: var(--primary-color);
  color: #171716;
}

.btn-show-all {
  border-style: dashed;
  background-color: transparent;
  color: #A9864E;
  border-color: rgba(196, 164, 108, 0.6);
}

.btn-show-all:hover {
  background-color: var(--primary-color);
  color: #171716;
  border-style: solid;
}

.search-box {
  position: relative;
  width: 100%;
  max-width: 320px;
  display: flex;
  align-items: center;
  flex-shrink: 0;
}

.search-icon {
  position: absolute;
  left: 1.2rem;
  color: var(--neutral-dark);
  opacity: 0.45;
  pointer-events: none;
}

.search-input {
  width: 100%;
  padding: 0.75rem 1rem 0.75rem 2.8rem;
  border-radius: 4px;
  border: 1px solid var(--surface-border);
  background-color: #F7F6F2;
  font-family: var(--font-body);
  font-size: 0.92rem;
  color: var(--neutral-dark);
  outline: none;
  transition: all 0.3s ease;
}

.search-input:focus {
  border-color: var(--primary-color);
  box-shadow: 0 4px 15px rgba(23, 23, 22, 0.06);
}

/* COURSE GRID */
.courses-grid-section {
  display: flex;
  flex-direction: column;
  gap: 4rem;
}

.courses-grid {
  display: grid;
  grid-template-columns: repeat(3, minmax(0, 1fr));
  gap: clamp(1.2rem, 2.5vw, 2.4rem);
}

.course-card {
  background: transparent;
  border-radius: 0;
  overflow: visible;
  box-shadow: none;
  transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
  border: 0;
  display: flex;
  flex-direction: column;
}

.course-card:hover {
  transform: translateY(-4px);
  box-shadow: none;
  border-color: transparent;
}

.card-image-box {
  position: relative;
  width: 100%;
  aspect-ratio: 1.2;
  margin-bottom: 1.2rem;
  overflow: hidden;
  background-color: var(--neutral-light);
}

.course-card-image {
  width: 100%;
  height: 100%;
  object-fit: cover;
  filter: saturate(0.82);
  transition: transform 0.5s ease;
}

.course-card:hover .course-card-image {
  transform: scale(1.04);
}

.course-badge-tag {
  display: block;
  margin-bottom: 0.5rem;
  color: #A9864E;
  font-size: 0.65rem;
  font-weight: 600;
  letter-spacing: 0.12em;
  text-transform: uppercase;
}

.course-index {
  position: absolute;
  top: 1rem;
  left: 1rem;
  color: var(--primary-color);
  font-size: 0.65rem;
  font-weight: 600;
  letter-spacing: 0.12em;
}

.card-body {
  padding: 0;
  display: flex;
  flex-direction: column;
  flex-grow: 1;
}

.course-title {
  font-family: var(--font-heading);
  font-size: 1.25rem;
  font-weight: 500;
  margin-bottom: 0.6rem;
  letter-spacing: -0.035em;
  color: var(--neutral-dark);
}

.course-desc {
  font-size: 0.82rem;
  color: var(--text-muted);
  opacity: 1;
  line-height: 1.7;
  margin-bottom: 1.4rem;
  flex-grow: 1;
  display: -webkit-box;
  -webkit-line-clamp: 3;
  -webkit-box-orient: vertical;
  overflow: hidden;
}

/* Info list style */
.course-info-list {
  display: flex;
  flex-direction: column;
  gap: 0.6rem;
  margin-bottom: 1.2rem;
}

.info-item {
  display: flex;
  align-items: center;
  gap: 0.6rem;
  font-size: 0.78rem;
  color: var(--neutral-dark);
  opacity: 0.9;
}

.info-item svg {
  color: #A9864E;
  opacity: 1;
}

/* Seats progress bar */
.progress-container {
  width: 100%;
  height: 3px;
  background-color: var(--neutral-light);
  border-radius: 0;
  overflow: hidden;
  margin-bottom: 1.8rem;
}

.progress-bar {
  height: 100%;
  background-color: var(--primary-color);
  border-radius: 0;
  transition: width 0.8s ease;
}

.progress-bar.almost-full {
  background-color: #7A5A36;
}

/* Card footer */
.card-footer {
  display: flex;
  align-items: center;
  justify-content: space-between;
  border-top: 1px solid var(--surface-border);
  padding-top: 0.9rem;
  margin-top: auto;
}

.course-price {
  font-family: var(--font-heading);
  font-size: 1rem;
  font-weight: 500;
  color: var(--primary-color);
}

.card-action-link {
  display: inline-flex;
  align-items: center;
  gap: 0.3rem;
  font-size: 0.74rem;
  font-weight: 500;
  color: #A9864E;
  transition: gap 0.2s ease;
}

.card-action-link:hover {
  gap: 0.5rem;
}

.no-results {
  text-align: center;
  padding: 4rem 0;
  font-size: 1.1rem;
  color: var(--neutral-dark);
  opacity: 0.6;
}

.btn-load-more {
  display: inline-flex;
  align-items: center;
  gap: 0.75rem;
  padding: 0.85rem 1.4rem;
  border: 1px solid var(--primary-color);
  border-radius: 999px;
  background: var(--primary-color);
  color: #171716;
  font-size: 0.78rem;
  font-weight: 600;
}

.load-more-container {
  display: flex;
  justify-content: center;
}

/* MODAL STYLES */
.modal-overlay {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background-color: rgba(0, 0, 0, 0.5);
  backdrop-filter: blur(8px);
  -webkit-backdrop-filter: blur(8px);
  display: flex;
  align-items: center;
  justify-content: center;
  z-index: 1000;
}

.category-modal {
  background-color: var(--white);
  border-radius: 4px;
  width: 90%;
  max-width: 500px;
  box-shadow: 0 20px 50px rgba(0, 0, 0, 0.15);
  border: 1px solid var(--surface-border);
  overflow: hidden;
}

.modal-header {
  padding: 1.5rem 2rem;
  border-bottom: 1px solid var(--surface-border);
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.modal-title {
  font-family: var(--font-heading);
  font-size: 1.35rem;
  font-weight: 700;
  color: var(--neutral-dark);
}

.btn-close {
  background: transparent;
  border: none;
  color: var(--neutral-dark);
  cursor: pointer;
  opacity: 0.5;
  transition: opacity 0.2s ease;
}

.btn-close:hover {
  opacity: 1;
}

.modal-body {
  padding: 2rem;
}

.category-grid {
  display: flex;
  flex-direction: column;
  gap: 1rem;
}

.modal-category-btn {
  background-color: var(--secondary-color);
  border: 1px solid var(--surface-border);
  padding: 1rem 1.5rem;
  border-radius: 4px;
  text-align: left;
  font-family: var(--font-heading);
  font-size: 1rem;
  font-weight: 600;
  color: var(--neutral-dark);
  cursor: pointer;
  transition: all 0.3s ease;
}

.modal-category-btn:hover {
  border-color: var(--primary-color);
  background-color: rgba(196, 164, 108, 0.12);
}

.modal-category-btn.active {
  background-color: var(--primary-color);
  color: #171716;
  border-color: var(--primary-color);
}

/* RESPONSIVE */
@media (max-width: 1024px) {
  .courses-grid {
    grid-template-columns: repeat(2, 1fr);
  }
  .intro-title {
    font-size: 2.8rem;
  }
}

@media (max-width: 768px) {
  .courses-grid {
    grid-template-columns: 1fr;
    max-width: 450px;
    margin: 0 auto;
  }
  .intro-title {
    font-size: clamp(3rem, 12vw, 4.2rem);
  }

  .filter-search-section {
    align-items: stretch;
  }

  .search-box {
    max-width: none;
  }

  .card-footer {
    gap: 1rem;
  }
}
</style>
