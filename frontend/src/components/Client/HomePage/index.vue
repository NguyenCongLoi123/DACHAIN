<template>
  <div class="homepage">
    <section class="hero-section" id="home">
      <div class="hero-media" aria-hidden="true">
        <div class="image-wrapper hero-visual-card">
          <img src="/hero_classroom.png" alt="" class="hero-image" />
          <div class="visual-overlay"></div>
        </div>
      </div>

      <div class="container hero-container">
        <div class="hero-content" data-reveal>
          <p class="hero-kicker"><span class="tag-dot"></span> DACHAIN · HỌC TẬP THỜI ĐẠI SỐ</p>
          <div class="hero-main">
            <h1 class="hero-title">
              Học để<br />
              mở lối <em>tương lai</em>
            </h1>
            <div class="hero-aside">
              <p class="hero-subtitle">
                Một hành trình học tập linh hoạt, được thiết kế quanh mục tiêu của bạn — từ những kỹ năng đầu tiên đến
                chứng chỉ được xác thực trên blockchain.
              </p>
              <div class="hero-actions">
                <router-link to="/khoa-hoc" class="btn btn-primary me-3">
                  Khám phá chương trình <span aria-hidden="true">↗</span>
                </router-link>
                <router-link to="/register" class="hero-secondary-link">Bắt đầu ngay</router-link>
              </div>
            </div>
          </div>
        </div>

        <div class="hero-meta" data-reveal>
          <span>01 — DACHAIN ACADEMY</span>
          <span>Học tập · Kỹ năng · Chứng chỉ số</span>
          <a href="#about" class="hero-scroll">Cuộn để khám phá <span aria-hidden="true">↓</span></a>
        </div>
      </div>
    </section>

    <section class="learning-ribbon" aria-label="Điểm nổi bật của DACHAIN">
      <div class="ribbon-track" aria-hidden="true">
        <span><i>Học tập có định hướng</i></span><span><i>Kỹ năng cho tương lai</i></span>
        <span><i>Chứng chỉ số xác thực</i></span><span><i>Tiến bộ theo nhịp riêng</i></span>
        <span><i>Học tập có định hướng</i></span><span><i>Kỹ năng cho tương lai</i></span>
        <span><i>Chứng chỉ số xác thực</i></span><span><i>Tiến bộ theo nhịp riêng</i></span>
      </div>
    </section>

    <section class="features-section" id="about">
      <div class="container">
        <div class="features-card-wrapper">
          <div class="features-header" data-reveal>
            <span class="section-tag">01 / VỀ DACHAIN</span>
            <h2 class="section-title">Tri thức mở ra<br /><em>những chân trời mới.</em></h2>
            <p class="section-desc">
              Chúng tôi kết nối nội dung thực tiễn, người hướng dẫn tận tâm và công nghệ xác thực để biến việc học
              thành một hành trình có dấu ấn riêng.
            </p>
            <router-link to="/lien-he" class="about-link">Tìm hiểu về chúng tôi <span aria-hidden="true">↗</span></router-link>
          </div>

          <figure class="features-visual" data-reveal>
            <img src="/course3.png" alt="Học viên cùng phát triển kỹ năng và tri thức" />
            <figcaption><span>HỌC CÙNG NHAU, TIẾN XA HƠN</span><span>DACHAIN / 2026</span></figcaption>
          </figure>

          <div class="features-grid" aria-label="Lợi ích khi học cùng DACHAIN">
            <div class="feature-item" data-reveal>
              <span class="feature-index">01</span>
              <div class="feature-icon-box" aria-hidden="true">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2" />
                  <circle cx="12" cy="12" r="6" stroke="currentColor" stroke-width="2" />
                  <circle cx="12" cy="12" r="2" fill="currentColor" />
                </svg>
              </div>
              <h3 class="feature-title">Phương pháp cá nhân hóa</h3>
              <p class="feature-text">
                Lộ trình học được thiết kế riêng biệt, dựa trên năng lực và mục tiêu của từng học viên, đảm bảo sự tiến
                bộ vững chắc.
              </p>
            </div>

            <div class="feature-item" data-reveal>
              <span class="feature-index">02</span>
              <div class="feature-icon-box" aria-hidden="true">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path
                    d="M17 21V19C17 17.9391 16.5786 16.9217 15.8284 16.1716C15.0783 15.4214 14.0609 15 13 15H5C3.93913 15 2.92172 15.4214 2.17157 16.1716C1.42143 16.9217 1 17.9391 1 19V21"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                  <circle cx="9" cy="7" r="4" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                    stroke-linejoin="round" />
                  <path
                    d="M23 21V19C22.9993 18.1137 22.6908 17.2561 22.126 16.5714C21.5613 15.8868 20.7749 15.4183 19.9 15.25"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                  <path
                    d="M16 3.13C16.8847 3.29824 17.6787 3.77123 18.2454 4.46781C18.8122 5.16439 19.1178 6.03613 19.1178 6.935C19.1178 7.83387 18.8122 8.70561 18.2454 9.40219C17.6787 10.0988 16.8847 10.5718 16 10.74"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
              </div>
              <h3 class="feature-title">Đội ngũ chất lượng</h3>
              <p class="feature-text">
                Giảng viên tận tâm, giàu kinh nghiệm, không chỉ là người truyền đạt kiến thức mà còn là người truyền cảm
                hứng.
              </p>
            </div>

            <div class="feature-item" data-reveal>
              <span class="feature-index">03</span>
              <div class="feature-icon-box" aria-hidden="true">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path
                    d="M15 14C15 15.5913 14.3679 17.1174 13.2426 18.2426C12.1174 19.3679 10.5913 20 9 20C7.4087 20 5.88258 19.3679 4.75736 18.2426C3.63214 17.1174 3 15.5913 3 14C3 11.5 5.5 8.5 9 4C12.5 8.5 15 11.5 15 14Z"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                  <path d="M9 18V12" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                    stroke-linejoin="round" />
                  <path d="M19.5 8.5L21 6" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                    stroke-linejoin="round" />
                  <path d="M18.5 13.5L21 14" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                    stroke-linejoin="round" />
                  <path d="M19.5 18.5L21.5 20" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                    stroke-linejoin="round" />
                </svg>
              </div>
              <h3 class="feature-title">Môi trường truyền cảm hứng</h3>
              <p class="feature-text">
                Không gian học tập thân thiện, cơ sở vật chất hiện đại giúp học viên luôn cảm thấy thoải mái và tập
                trung cao độ.
              </p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="courses-section" id="courses">
      <div class="container">
        <div class="courses-header" data-reveal>
          <div class="title-left">
            <span class="section-tag">02 / CHỌN LỌC CHƯƠNG TRÌNH</span>
            <h2 class="section-heading">Khóa học<br /><em>nổi bật.</em></h2>
          </div>
          <p class="courses-intro">Những lộ trình được thiết kế để biến tò mò thành năng lực thực tiễn.</p>
          <router-link to="/khoa-hoc" class="view-all-link">
            Tất cả khóa học
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M5 12H19" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                stroke-linejoin="round" />
              <path d="M12 5L19 12L12 19" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                stroke-linejoin="round" />
            </svg>
          </router-link>
        </div>

        <div
          ref="workPinSectionRef"
          class="work-scroll-area"
          :style="{ height: workSectionHeight }"
          role="region"
          aria-label="Khóa học nổi bật"
        >
          <div class="work-pin">
            <div
              ref="workTrackRef"
              class="work-track"
              :style="{ transform: `translate3d(-${trackTranslateX}px, 0, 0)` }"
            >
              <div
                v-for="(course, index) in featuredCourses"
                :key="course.id"
                class="work-slide"
              >
                <div class="work-showcase" data-reveal>
                  <div class="work-showcase-media">
                    <img :src="course.hinh_anh || getCourseFallback(index)" :alt="course.ten_khoa" class="work-showcase-img" />
                    <span class="course-index">0{{ index + 1 }}</span>
                  </div>
                  <div class="work-showcase-info">
                    <div class="work-showcase-top">
                      <span class="course-tag">{{ getCategoryName(course.id_danh_muc) }}</span>
                      <span class="work-course-code" v-if="course.id_khoa">{{ course.id_khoa }}</span>
                    </div>
                    <h3 class="work-showcase-title">{{ course.ten_khoa }}</h3>
                    <p class="work-showcase-desc">{{ course.mo_ta }}</p>

                    <div class="work-specs-grid">
                      <div class="work-spec-item" v-if="course.giang_vien">
                        <span class="spec-label">Giảng viên</span>
                        <span class="spec-value">{{ course.giang_vien.ho_va_ten }}</span>
                      </div>
                      <div class="work-spec-item">
                        <span class="spec-label">Thời lượng</span>
                        <span class="spec-value">{{ course.thoi_luong }} tháng ({{ course.so_buoi }} buổi)</span>
                      </div>
                      <div class="work-spec-item" v-if="course.gio_bat_dau && course.gio_ket_thuc">
                        <span class="spec-label">Giờ học</span>
                        <span class="spec-value">{{ course.gio_bat_dau }} - {{ course.gio_ket_thuc }}</span>
                      </div>
                      <div class="work-spec-item">
                        <span class="spec-label">Sĩ số</span>
                        <span class="spec-value">{{ course.so_cho_thuc_te || 0 }} / {{ course.so_cho_toi_da }} học viên</span>
                      </div>
                    </div>

                    <div class="work-showcase-footer">
                      <div class="work-price-box">
                        <span v-if="Number(course.phan_tram_uu_dai) > 0" class="work-price-old">
                          {{ formatPrice(course.gia_goc) }}đ
                        </span>
                        <span class="course-price">
                          {{ formatPrice(calculateDiscountedPrice(course.gia_goc, course.phan_tram_uu_dai)) }}đ
                          <span class="price-unit">/ khóa</span>
                        </span>
                      </div>
                      <router-link :to="'/chi-tiet-khoa-hoc/' + course.id_khoa" class="card-action-link">
                        Xem chi tiết
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                          <path d="M5 12H19" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" />
                          <path d="M12 5L19 12L12 19" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" />
                        </svg>
                      </router-link>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div v-if="featuredCourses.length > 0" class="work-meta">
              <span><b>0{{ currentCourseIndex + 1 }}</b> / 0{{ featuredCourses.length }}</span>
              <span class="work-bar"><i :style="{ transform: `scaleX(${scrollProgress})` }"></i></span>
            </div>
          </div>
        </div>

        <div class="courses-outro" data-reveal>
          <span>ĐANG TÌM KIẾM ĐIỀU GÌ ĐÓ CỤ THỂ?</span>
          <router-link to="/khoa-hoc">Khám phá toàn bộ lộ trình <span aria-hidden="true">↗</span></router-link>
        </div>
      </div>
    </section>
  </div>
</template>

<script setup lang="vi">
import { ref, onMounted, onUnmounted, nextTick } from 'vue';
import axios from 'axios';

const workPinSectionRef = ref(null);
const workTrackRef = ref(null);
const workSectionHeight = ref('auto');
const trackTranslateX = ref(0);
const scrollProgress = ref(0);
const currentCourseIndex = ref(0);

const updateWorkScroll = () => {
  const section = workPinSectionRef.value;
  const track = workTrackRef.value;
  if (!section || !track || featuredCourses.value.length <= 1) {
    workSectionHeight.value = 'auto';
    trackTranslateX.value = 0;
    scrollProgress.value = 0;
    currentCourseIndex.value = 0;
    return;
  }

  const maxTranslate = Math.max(0, track.scrollWidth - section.clientWidth);
  if (maxTranslate <= 0) {
    workSectionHeight.value = 'auto';
    trackTranslateX.value = 0;
    scrollProgress.value = 0;
    currentCourseIndex.value = 0;
    return;
  }

  const totalHeight = window.innerHeight + maxTranslate;
  workSectionHeight.value = `${totalHeight}px`;

  const rect = section.getBoundingClientRect();
  const scrollable = totalHeight - window.innerHeight;
  const scrolled = Math.min(Math.max(-rect.top, 0), scrollable);
  const progress = scrollable > 0 ? scrolled / scrollable : 0;

  scrollProgress.value = progress;
  trackTranslateX.value = progress * maxTranslate;
  currentCourseIndex.value = Math.min(
    featuredCourses.value.length - 1,
    Math.round(progress * (featuredCourses.value.length - 1))
  );
};

onMounted(() => {
  window.addEventListener('scroll', updateWorkScroll, { passive: true });
  window.addEventListener('resize', updateWorkScroll);
});

onUnmounted(() => {
  window.removeEventListener('scroll', updateWorkScroll);
  window.removeEventListener('resize', updateWorkScroll);
});

const componentName = 'HomePage';

// Khai báo reactive states
const categories = ref([]);
const featuredCourses = ref([]);
const fallbackCourseImages = ['/course1.png', '/course2.png', '/course3.png'];

const getCourseFallback = (index) => fallbackCourseImages[index % fallbackCourseImages.length];

// Hàm tính giá sau khi giảm (Giá gốc - (Giá gốc * phần trăm ưu đãi / 100))
const calculateDiscountedPrice = (giaGoc, phanTramUuDai) => {
  const reduction = parseFloat(giaGoc) * (parseFloat(phanTramUuDai) / 100);
  return parseFloat(giaGoc) - reduction;
};

// Định dạng hiển thị tiền tệ Việt Nam
const formatPrice = (value) => {
  return new Intl.NumberFormat('vi-VN').format(value);
};

// Ánh xạ tên danh mục từ id_danh_muc
const getCategoryName = (idDanhMuc) => {
  const category = categories.value.find(c => c.id_danh_muc === idDanhMuc);
  return category ? category.ten_danh_muc : 'Khóa học';
};

// Fetch API dữ liệu khi Component được mount
onMounted(async () => {
  try {
    // Gọi API lấy danh mục
    const responseDanhMuc = await axios.get('http://127.0.0.1:8000/api/home/get-data-danh-muc');
    if (responseDanhMuc.data && responseDanhMuc.data.success) {
      categories.value = responseDanhMuc.data.data;
    }

    // Gọi API lấy danh sách khóa học
    const responseKhoaHoc = await axios.get('http://127.0.0.1:8000/api/home/get-data-khoa-hoc');
    if (responseKhoaHoc.data && responseKhoaHoc.data.success) {
      // Chỉ lấy tối đa 3 khóa học nổi bật
      featuredCourses.value = responseKhoaHoc.data.data.slice(0, 3);
      await nextTick();
      updateWorkScroll();
    }
  } catch (error) {
    console.error('Lỗi khi tải dữ liệu trang chủ:', error);
  }
});
</script>

<style scoped>
.homepage {
  color: var(--neutral-dark);
  background: var(--secondary-color);
}

.homepage .container {
  width: 100%;
  max-width: 1480px;
  padding-right: clamp(1.25rem, 5vw, 5.25rem);
  padding-left: clamp(1.25rem, 5vw, 5.25rem);
}

.homepage .hero-section {
  position: relative;
  height: min(920px, 100svh);
  min-height: 680px;
  padding: 8rem 0 2.2rem;
  display: flex;
  align-items: stretch;
  isolation: isolate;
  overflow: hidden;
  background: #10100f;
}

.homepage .hero-section::before {
  display: none;
}

.homepage .hero-media {
  position: absolute;
  z-index: -1;
  inset: 0;
  min-height: 0;
  perspective: none;
  margin: 0;
}

.homepage .image-wrapper.hero-visual-card {
  position: absolute;
  inset: 0;
  width: 100%;
  height: 100%;
  max-width: none;
  border: 0;
  border-radius: 0;
  background: #10100f;
  box-shadow: none;
  transform: none;
  transition: none;
}

.homepage .hero-image {
  display: block;
  width: 100%;
  height: 100%;
  aspect-ratio: auto;
  object-fit: cover;
  object-position: center 50%;
  border-radius: 0;
  filter: saturate(0.62) brightness(0.48);
}

.homepage .hero-media .visual-overlay {
  position: absolute;
  z-index: 1;
  inset: 0;
  background:
    linear-gradient(90deg, rgba(10, 10, 9, 0.94), rgba(10, 10, 9, 0.72) 42%, rgba(10, 10, 9, 0.38) 76%),
    linear-gradient(0deg, rgba(10, 10, 9, 0.76), transparent 48%);
  border-radius: 0;
  padding: 0;
  pointer-events: none;
}

.homepage .hero-container {
  display: flex;
  flex-direction: column;
  justify-content: space-between;
  align-items: stretch;
  gap: 2rem;
  min-height: 100%;
}

.homepage .hero-content {
  width: 100%;
  max-width: none;
  display: block;
  padding-top: clamp(2rem, 8vh, 6rem);
}

.homepage .hero-kicker,
.homepage .section-tag {
  color: var(--primary-color);
  font-size: 0.68rem;
  font-weight: 600;
  letter-spacing: 0.17em;
  line-height: 1.5;
  text-transform: uppercase;
}

.homepage .hero-kicker {
  display: flex;
  align-items: center;
  gap: 0.8rem;
  margin-bottom: clamp(1.5rem, 4vh, 3rem);
}

.homepage .tag-dot {
  flex: 0 0 auto;
  width: 6px;
  height: 6px;
  background: var(--primary-color);
  box-shadow: none;
}

.homepage .hero-main {
  display: grid;
  grid-template-columns: minmax(0, 1fr) minmax(260px, 390px);
  align-items: end;
  gap: clamp(2rem, 7vw, 8rem);
}

.homepage .hero-title {
  margin: 0;
  color: #F3F0E9;
  font-size: clamp(4.5rem, 9.2vw, 9.25rem);
  font-weight: 300;
  line-height: 0.9;
  letter-spacing: -0.085em;
}

.homepage .hero-title em,
.homepage .section-title em,
.homepage .section-heading em {
  color: var(--primary-color);
  font-style: normal;
  font-weight: 300;
}

.homepage .hero-aside {
  padding-bottom: 0.45rem;
}

.homepage .hero-subtitle {
  max-width: 390px;
  margin: 0 0 1.65rem;
  color: rgba(243, 240, 233, 0.76);
  font-size: clamp(0.9rem, 1.2vw, 1.05rem);
  line-height: 1.85;
}

.homepage .hero-actions {
  align-items: center;
  flex-wrap: wrap;
  gap: 1.4rem;
}

.homepage .hero-actions .btn {
  min-height: 48px;
  padding: 0.85rem 1.35rem;
  border: 0;
  border-radius: 999px;
  background: var(--primary-color);
  color: #171716;
  font-size: 0.76rem;
  font-weight: 600;
  letter-spacing: 0.025em;
}

.homepage .hero-actions .btn:hover {
  background: #E1C58E;
  color: #171716;
  transform: translateY(-2px);
}

.homepage .hero-secondary-link {
  color: #F3F0E9;
  font-size: 0.82rem;
  font-weight: 500;
}

.homepage .hero-secondary-link:hover {
  color: var(--primary-color);
}

.homepage .hero-meta {
  display: grid;
  grid-template-columns: 1fr 1fr 1fr;
  align-items: center;
  gap: 1rem;
  padding-top: 1rem;
  border-top: 1px solid rgba(243, 240, 233, 0.28);
  color: rgba(243, 240, 233, 0.75);
  font-size: 0.62rem;
  font-weight: 500;
  letter-spacing: 0.11em;
  text-transform: uppercase;
}

.homepage .hero-scroll {
  display: inline-flex;
  justify-self: end;
  align-items: center;
  gap: 0.65rem;
  color: rgba(243, 240, 233, 0.75);
}

.homepage .hero-scroll span {
  color: var(--primary-color);
  font-size: 1rem;
}

.learning-ribbon {
  overflow: hidden;
  background: var(--primary-color);
  color: #171716;
}

.ribbon-track {
  display: flex;
  width: max-content;
  align-items: center;
  gap: clamp(1.5rem, 3vw, 3.5rem);
  padding: 1.05rem 0;
  animation: ribbon-scroll 34s linear infinite;
}

.ribbon-track span {
  font-size: 0.68rem;
  font-weight: 600;
  letter-spacing: 0.13em;
  text-transform: uppercase;
  white-space: nowrap;
}

.ribbon-track i {
  color: rgba(23, 23, 22, 0.65);
  font-size: 0.9rem;
  font-style: normal;
}

@keyframes ribbon-scroll {
  to {
    transform: translateX(-50%);
  }
}

.homepage .features-section {
  padding: clamp(5rem, 10vw, 10rem) 0;
  background: #F1F0EC;
}

.homepage .features-card-wrapper {
  display: grid;
  grid-template-columns: minmax(0, 1fr) minmax(0, 0.88fr);
  align-items: center;
  gap: clamp(2.5rem, 6vw, 6rem);
  padding: 0;
  border: 0;
  border-radius: 0;
  background: transparent;
  box-shadow: none;
}

.homepage .features-header {
  max-width: 570px;
  margin: 0;
}

.homepage .section-tag {
  display: block;
  margin-bottom: 1.3rem;
}

.homepage .section-title,
.homepage .section-heading {
  color: #171716;
  font-size: clamp(3rem, 5.6vw, 5.5rem);
  font-weight: 300;
  line-height: 0.98;
  letter-spacing: -0.075em;
}

.homepage .section-title {
  margin: 0 0 1.5rem;
}

.homepage .section-title em,
.homepage .section-heading em {
  color: #A9864E;
}

.homepage .section-desc {
  max-width: 490px;
  color: #73716B;
  font-size: 0.95rem;
  line-height: 1.85;
  opacity: 1;
}

.homepage .about-link {
  display: inline-flex;
  align-items: center;
  gap: 0.75rem;
  margin-top: 1.8rem;
  padding-bottom: 0.45rem;
  border-bottom: 1px solid #A9864E;
  color: #171716;
  font-size: 0.77rem;
  font-weight: 600;
}

.homepage .about-link span {
  color: #A9864E;
}

.homepage .features-visual {
  position: relative;
  aspect-ratio: 1.28;
  margin: 0;
  overflow: hidden;
  background: #D9D5CB;
}

.homepage .features-visual img {
  display: block;
  width: 100%;
  height: 100%;
  object-fit: cover;
  transition: transform 0.8s cubic-bezier(0.2, 0.8, 0.2, 1);
}

.homepage .features-visual:hover img {
  transform: scale(1.035);
}

.homepage .features-visual figcaption {
  position: absolute;
  right: 0;
  bottom: 0;
  left: 0;
  display: flex;
  justify-content: space-between;
  gap: 1rem;
  padding: 1.1rem 1.25rem;
  background: linear-gradient(0deg, rgba(15, 15, 14, 0.72), transparent);
  color: #F1F0EC;
  font-size: 0.58rem;
  font-weight: 500;
  letter-spacing: 0.12em;
}

.homepage .features-grid {
  display: grid;
  grid-column: 1 / -1;
  grid-template-columns: repeat(3, minmax(0, 1fr));
  gap: 0;
  margin-top: 0.5rem;
  border-top: 1px solid var(--surface-border);
  border-bottom: 1px solid var(--surface-border);
}

.homepage .feature-item {
  display: grid;
  grid-template-columns: 2.25rem 1fr;
  align-content: start;
  column-gap: 0.75rem;
  min-height: 0;
  padding: 1.6rem 1.5rem 1.8rem;
  border: 0;
  border-right: 1px solid var(--surface-border);
  border-radius: 0;
  background: transparent;
  box-shadow: none;
}

.homepage .feature-item:last-child {
  border-right: 0;
}

.homepage .feature-item:hover {
  transform: translateY(-3px);
  border-color: var(--surface-border);
  box-shadow: none;
}

.homepage .feature-index {
  grid-row: span 2;
  padding-top: 0.2rem;
  color: #A9864E;
  font-size: 0.65rem;
  font-weight: 600;
  letter-spacing: 0.08em;
}

.homepage .feature-icon-box {
  display: none;
}

.homepage .feature-title {
  margin: 0 0 0.55rem;
  color: #171716;
  font-size: 1rem;
  font-weight: 500;
  letter-spacing: -0.02em;
}

.homepage .feature-text {
  color: #77756F;
  font-size: 0.79rem;
  line-height: 1.75;
  opacity: 1;
}

.homepage .courses-section {
  padding: clamp(5rem, 9vw, 9rem) 0 clamp(4rem, 7vw, 7rem);
  background: #10100F;
  color: #F1F0EC;
}

.homepage .courses-header {
  display: grid;
  grid-template-columns: minmax(0, 1fr) minmax(220px, 0.7fr) auto;
  align-items: end;
  gap: 2.5rem;
  margin-bottom: 3.5rem;
}

.homepage .courses-header .section-tag {
  color: var(--primary-color);
}

.homepage .section-heading {
  margin: 0;
  color: #F1F0EC;
}

.homepage .section-heading em {
  color: var(--primary-color);
}

.homepage .courses-intro {
  max-width: 320px;
  padding-bottom: 0.3rem;
  color: rgba(241, 240, 236, 0.63);
  font-size: 0.88rem;
  line-height: 1.8;
}

.homepage .view-all-link {
  padding-bottom: 0.35rem;
  color: var(--primary-color);
  font-size: 0.75rem;
  font-weight: 600;
  white-space: nowrap;
}

.homepage .view-all-link:hover,
.homepage .card-action-link:hover {
  color: #F1F0EC;
}

.homepage .work-scroll-area {
  position: relative;
  width: 100%;
}

.homepage .work-pin {
  position: sticky;
  top: 0;
  height: 100vh;
  display: flex;
  flex-direction: column;
  justify-content: center;
  overflow: hidden;
}

.homepage .work-track {
  display: flex;
  align-items: stretch;
  gap: 0;
  width: 100%;
  will-change: transform;
  padding: 1rem 0;
}

.homepage .work-slide {
  flex: 0 0 100%;
  width: 100%;
  display: flex;
  justify-content: center;
  padding: 0 1rem;
  box-sizing: border-box;
}

.homepage .work-showcase {
  width: 100%;
  max-width: 1140px;
  display: grid;
  grid-template-columns: 1.05fr 1fr;
  gap: clamp(1.5rem, 3.5vw, 3.5rem);
  align-items: center;
  background: linear-gradient(135deg, #171716 0%, #24221e 100%);
  color: #f1f0ec;
  border: 1px solid rgba(196, 164, 108, 0.3);
  border-radius: 1.5rem;
  padding: clamp(1.25rem, 2.5vw, 2.25rem);
  box-shadow: 0 24px 60px rgba(23, 23, 22, 0.16);
}

.homepage .work-showcase-media {
  position: relative;
  border-radius: 1.15rem;
  overflow: hidden;
  height: clamp(240px, 34vh, 380px);
  border: 1px solid rgba(196, 164, 108, 0.2);
}

.homepage .work-showcase-img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  display: block;
}

.homepage .work-showcase-info {
  display: flex;
  flex-direction: column;
  gap: 0.9rem;
}

.homepage .work-showcase-top {
  display: flex;
  align-items: center;
  gap: 0.75rem;
  flex-wrap: wrap;
}

.homepage .work-showcase .course-tag {
  background: rgba(196, 164, 108, 0.16);
  color: #d9be8b;
  border: 1px solid rgba(196, 164, 108, 0.35);
}

.homepage .work-course-code {
  font-size: 0.78rem;
  font-weight: 600;
  color: rgba(241, 240, 236, 0.7);
  background: rgba(255, 255, 255, 0.08);
  padding: 0.25rem 0.65rem;
  border-radius: 999px;
}

.homepage .work-showcase-title {
  font-size: clamp(1.35rem, 2.2vw, 1.9rem);
  font-weight: 800;
  color: #ffffff;
  margin: 0;
  line-height: 1.25;
}

.homepage .work-showcase-desc {
  font-size: 0.95rem;
  line-height: 1.6;
  color: rgba(241, 240, 236, 0.75);
  margin: 0;
  display: -webkit-box;
  -webkit-line-clamp: 3;
  -webkit-box-orient: vertical;
  overflow: hidden;
}

.homepage .work-specs-grid {
  display: grid;
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: 0.75rem 1.25rem;
  padding: 0.9rem 0;
  border-top: 1px solid rgba(196, 164, 108, 0.2);
  border-bottom: 1px solid rgba(196, 164, 108, 0.2);
}

.homepage .work-spec-item {
  display: flex;
  flex-direction: column;
  gap: 0.15rem;
}

.homepage .spec-label {
  font-size: 0.75rem;
  text-transform: uppercase;
  letter-spacing: 0.04em;
  color: #c4a46c;
  font-weight: 600;
}

.homepage .spec-value {
  font-size: 0.9rem;
  font-weight: 600;
  color: #f1f0ec;
}

.homepage .work-showcase-footer {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 1rem;
  padding-top: 0.25rem;
}

.homepage .work-price-box {
  display: flex;
  flex-direction: column;
}

.homepage .work-price-old {
  font-size: 0.85rem;
  color: rgba(241, 240, 236, 0.45);
  text-decoration: line-through;
}

.homepage .work-showcase .course-price {
  color: #e4c78e;
}

.homepage .work-showcase .price-unit {
  color: rgba(241, 240, 236, 0.6);
}

.homepage .work-showcase .card-action-link {
  color: #171716;
  background: #c4a46c;
  padding: 0.55rem 1.15rem;
  border-radius: 999px;
}

.homepage .work-showcase .card-action-link:hover {
  background: #d9be8b;
  color: #171716;
}

@media (max-width: 900px) {
  .homepage .work-showcase {
    grid-template-columns: 1fr;
  }
}

.homepage .work-meta {
  display: flex;
  align-items: center;
  gap: 1.25rem;
  margin-top: 2rem;
  font-size: 0.9rem;
  font-weight: 600;
  color: var(--neutral-dark, #171716);
}

.homepage .work-bar {
  position: relative;
  flex: 1;
  max-width: 240px;
  height: 2px;
  background: rgba(23, 23, 22, 0.15);
  overflow: hidden;
}

.homepage .work-bar i {
  display: block;
  width: 100%;
  height: 100%;
  background: var(--primary-color, #C4A46C);
  transform-origin: left center;
}

.homepage .course-card {
  flex: 0 0 clamp(280px, calc((100vw - 14rem) / 3), 390px);
  display: flex;
  flex-direction: column;
  overflow: visible;
  border: 0;
  border-radius: 0;
  background: transparent;
  box-shadow: none;
}

.homepage .course-card:hover {
  transform: translateY(-4px);
  border-color: transparent;
  box-shadow: none;
}

.homepage .card-image-box {
  position: relative;
  width: 100%;
  aspect-ratio: 1.15;
  margin-bottom: 1.35rem;
  overflow: hidden;
  background: #252522;
}

.homepage .card-image-box::after {
  position: absolute;
  inset: 0;
  background: linear-gradient(0deg, rgba(10, 10, 9, 0.28), transparent 48%);
  content: '';
  pointer-events: none;
}

.homepage .course-card-image {
  display: block;
  width: 100%;
  height: 100%;
  object-fit: cover;
  filter: saturate(0.82);
  transition: transform 0.5s ease;
}

.homepage .course-card:hover .course-card-image {
  transform: scale(1.04);
}

.homepage .course-index {
  position: absolute;
  z-index: 1;
  top: 1rem;
  left: 1rem;
  color: var(--primary-color);
  font-size: 0.62rem;
  font-weight: 500;
  letter-spacing: 0.1em;
  text-transform: uppercase;
}

.homepage .course-tag {
  display: block;
  max-width: 100%;
  margin-bottom: 0.45rem;
  overflow: hidden;
  color: var(--primary-color);
  font-size: 0.62rem;
  font-weight: 600;
  letter-spacing: 0.1em;
  text-transform: uppercase;
  text-overflow: ellipsis;
  white-space: nowrap;
}

.homepage .card-body {
  display: flex;
  flex-direction: column;
  flex-grow: 1;
  padding: 0;
}

.homepage .course-title {
  margin-bottom: 0.55rem;
  color: #F1F0EC;
  font-size: 1.2rem;
  font-weight: 500;
  letter-spacing: -0.035em;
}

.homepage .course-desc {
  display: -webkit-box;
  min-height: 3.2em;
  margin-bottom: 1.2rem;
  overflow: hidden;
  color: rgba(241, 240, 236, 0.6);
  font-size: 0.8rem;
  line-height: 1.65;
  opacity: 1;
  -webkit-box-orient: vertical;
  -webkit-line-clamp: 2;
}

.homepage .card-footer {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding-top: 0.9rem;
  border-top: 1px solid rgba(241, 240, 236, 0.18);
}

.homepage .course-price {
  color: var(--primary-color);
  font-size: 1rem;
  font-weight: 500;
}

.homepage .course-price .price-unit {
  color: rgba(241, 240, 236, 0.48);
  opacity: 1;
}

.homepage .card-action-link {
  color: #F1F0EC;
  font-size: 0.75rem;
}

.homepage .courses-outro {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 1rem;
  margin-top: 4rem;
  padding-top: 1.2rem;
  border-top: 1px solid rgba(241, 240, 236, 0.2);
}

.homepage .courses-outro > span {
  color: rgba(241, 240, 236, 0.5);
  font-size: 0.62rem;
  letter-spacing: 0.12em;
}

.homepage .courses-outro a {
  color: var(--primary-color);
  font-size: 0.78rem;
  font-weight: 500;
}

@media (max-width: 1024px) {
  .homepage .hero-main {
    grid-template-columns: minmax(0, 1fr) minmax(240px, 0.58fr);
    gap: 2rem;
  }

  .homepage .hero-title {
    font-size: clamp(4rem, 9vw, 7rem);
  }

  .homepage .features-card-wrapper {
    gap: 3rem;
  }

  .homepage .courses-header {
    grid-template-columns: 1fr 0.7fr;
  }

  .homepage .view-all-link {
    grid-column: 2;
    justify-self: start;
  }

}

@media (max-width: 768px) {
  .homepage .hero-section {
    height: min(820px, 100svh);
    min-height: 680px;
    padding: 7rem 0 1.5rem;
  }

  .homepage .hero-content {
    padding-top: 1.4rem;
  }

  .homepage .hero-kicker {
    margin-bottom: 1.5rem;
    font-size: 0.6rem;
  }

  .homepage .hero-main {
    grid-template-columns: 1fr;
    gap: 1.6rem;
  }

  .homepage .hero-title {
    font-size: clamp(3.8rem, 13.5vw, 6.5rem);
  }

  .homepage .hero-aside {
    max-width: 460px;
  }

  .homepage .hero-subtitle {
    margin-bottom: 1.2rem;
    font-size: 0.9rem;
  }

  .homepage .hero-actions {
    justify-content: flex-start;
  }

  .homepage .hero-meta {
    grid-template-columns: 1fr auto;
    font-size: 0.55rem;
  }

  .homepage .hero-meta > span:nth-child(2) {
    display: none;
  }

  .homepage .features-section {
    padding: 5rem 0;
  }

  .homepage .features-card-wrapper {
    grid-template-columns: 1fr;
    gap: 2.4rem;
  }

  .homepage .features-visual {
    aspect-ratio: 1.3;
  }

  .homepage .features-grid {
    grid-template-columns: 1fr;
    margin-top: 0;
  }

  .homepage .feature-item {
    border-right: 0;
    border-bottom: 1px solid var(--surface-border);
  }

  .homepage .feature-item:last-child {
    border-bottom: 0;
  }

  .homepage .courses-header {
    grid-template-columns: 1fr auto;
    align-items: end;
    gap: 1.2rem;
    margin-bottom: 2.5rem;
  }

  .homepage .courses-header .title-left {
    grid-column: 1 / -1;
  }

  .homepage .courses-intro {
    max-width: 360px;
  }

  .homepage .view-all-link {
    grid-column: auto;
    justify-self: end;
  }

  .homepage .course-card {
    flex-basis: min(82vw, 360px);
  }
}

@media (max-width: 480px) {
  .homepage .hero-title {
    font-size: clamp(3.45rem, 13.2vw, 4.3rem);
  }

  .homepage .hero-actions {
    gap: 1rem;
  }

  .homepage .hero-actions .btn {
    min-height: 44px;
    padding: 0.7rem 1rem;
    font-size: 0.68rem;
  }

  .homepage .hero-meta {
    font-size: 0.48rem;
    letter-spacing: 0.08em;
  }

  .homepage .section-title,
  .homepage .section-heading {
    font-size: clamp(2.7rem, 12vw, 3.6rem);
  }

  .homepage .courses-header {
    grid-template-columns: 1fr;
  }

  .homepage .view-all-link {
    grid-column: 1;
    justify-self: start;
  }

  .homepage .courses-outro {
    align-items: flex-start;
    flex-direction: column;
  }
}

@media (prefers-reduced-motion: reduce) {
  .ribbon-track {
    animation: none;
  }

  .homepage .courses-track {
    animation: none;
  }

  .homepage .courses-group[aria-hidden='true'] {
    display: none;
  }

  .homepage .courses-marquee {
    overflow-x: auto;
  }
}
</style>
