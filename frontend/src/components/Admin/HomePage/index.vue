<template>
  <div class="admin-dashboard-container p-4">
    <!-- Header Welcome Area -->
    <div class="welcome-banner mb-4">
      <h4 class="fw-800 text-dark mb-1" style="font-weight: bold;">Tổng Quan Hệ Thống</h4>
      <p class="text-muted text-sm mb-0">Chào mừng bạn quay trở lại. Dưới đây là thống kê thời gian thực về hoạt động chuyên cần, cấp chứng chỉ và doanh thu hệ thống DACHAIN.</p>
    </div>

    <!-- Spinner Loading Overlay -->
    <div v-if="loading && stats.tong_hoc_vien === 0" class="text-center py-5">
      <div class="spinner-border text-primary-theme" role="status">
        <span class="visually-hidden">Đang tải...</span>
      </div>
      <p class="text-muted text-sm mt-3 fw-600">Đang đồng bộ dữ liệu thống kê từ Blockchain & Hệ thống...</p>
    </div>

    <div v-else>
      <!-- Stats Row -->
      <div class="row g-4 mb-4">
        <!-- Card 1: Học viên -->
        <div class="col-xl-3 col-sm-6">
          <div class="stat-card h-100">
            <div class="stat-card-body">
              <div class="stat-info">
                <span class="stat-label">Tổng học viên</span>
                <h3 class="stat-value">{{ stats.tong_hoc_vien }}</h3>
                <span class="stat-trend trend-up text-nowrap">
                  <i class="bi bi-arrow-up-short"></i> Hoạt động tốt
                </span>
              </div>
              <div class="stat-icon-wrapper bg-terracotta-subtle">
                <i class="bi bi-people-fill text-terracotta"></i>
              </div>
            </div>
          </div>
        </div>

        <!-- Card 2: Khóa học -->
        <div class="col-xl-3 col-sm-6">
          <div class="stat-card h-100">
            <div class="stat-card-body">
              <div class="stat-info">
                <span class="stat-label">Khóa đào tạo</span>
                <h3 class="stat-value">{{ stats.tong_khoa_hoc }}</h3>
                <span class="stat-trend trend-up text-nowrap">
                  <i class="bi bi-journals me-1"></i> Chương trình học
                </span>
              </div>
              <div class="stat-icon-wrapper bg-terracotta-subtle">
                <i class="bi bi-journal-bookmark-fill text-terracotta"></i>
              </div>
            </div>
          </div>
        </div>

        <!-- Card 3: Doanh thu -->
        <div class="col-xl-3 col-sm-6">
          <div class="stat-card h-100">
            <div class="stat-card-body">
              <div class="stat-info">
                <span class="stat-label">Doanh thu hệ thống</span>
                <h3 class="stat-value text-success-custom">{{ formatShortCurrency(stats.tong_doanh_thu) }}</h3>
                <span class="stat-trend text-muted text-xs text-nowrap">
                  Tổng đăng ký học phí
                </span>
              </div>
              <div class="stat-icon-wrapper bg-success-subtle">
                <i class="bi bi-currency-exchange text-success"></i>
              </div>
            </div>
          </div>
        </div>

        <!-- Card 4: NFT chứng nhận -->
        <div class="col-xl-3 col-sm-6">
          <div class="stat-card h-100">
            <div class="stat-card-body">
              <div class="stat-info">
                <span class="stat-label">NFT Đã Đúc (Minted)</span>
                <h3 class="stat-value text-blockchain-color">{{ stats.tong_nft_minted }} / {{ stats.tong_chung_chi }}</h3>
                <span class="stat-trend text-nowrap" :class="stats.tong_nft_cho_ky > 0 ? 'text-warning-custom' : 'trend-up'">
                  <i class="bi bi-clock-history me-1" v-if="stats.tong_nft_cho_ky > 0"></i>
                  {{ stats.tong_nft_cho_ky > 0 ? `${stats.tong_nft_cho_ky} chứng chỉ chờ ký` : 'Mạng lưới đồng bộ' }}
                </span>
              </div>
              <div class="stat-icon-wrapper bg-blockchain-subtle">
                <i class="bi bi-patch-check-fill text-blockchain"></i>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Charts Layout Row -->
      <div class="row g-4 mb-4">
        <!-- Left charts columns (Revenue & Attendance Trend) -->
        <div class="col-lg-8">
          <div class="d-flex flex-column gap-4">
            <!-- Revenue Bar Chart -->
            <div class="content-card">
              <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                  <h5 class="fw-800 text-dark mb-1">Thống Kê Doanh Thu 6 Tháng Gần Nhất</h5>
                  <p class="text-muted text-xs mb-0">Biểu đồ doanh thu từ học phí học viên đăng ký trên hệ thống</p>
                </div>
                <div class="badge bg-light text-dark border px-3 py-1-5 fw-600 rounded-pill text-xs">
                  Tổng doanh thu: {{ formatCurrency(stats.tong_doanh_thu) }}
                </div>
              </div>
              
              <!-- SVG Bar Chart -->
              <div class="chart-container py-3">
                <svg class="w-100" height="200" viewBox="0 0 520 200" preserveAspectRatio="none">
                  <!-- Grid Lines -->
                  <line x1="40" y1="20" x2="490" y2="20" stroke="#FAF6F4" stroke-width="1" />
                  <line x1="40" y1="70" x2="490" y2="70" stroke="#FAF6F4" stroke-width="1" />
                  <line x1="40" y1="120" x2="490" y2="120" stroke="#FAF6F4" stroke-width="1" />
                  <line x1="40" y1="170" x2="490" y2="170" stroke="#8A6935" stroke-width="1.5" stroke-opacity="0.2" />
                  
                  <!-- Bars -->
                  <g v-for="(item, idx) in stats.doanh_thu_theo_thang" :key="idx" class="chart-bar-group">
                    <rect 
                      :x="65 + idx * 75" 
                      :y="170 - calculateBarHeight(item.amount)" 
                      width="32" 
                      :height="calculateBarHeight(item.amount) || 2" 
                      rx="6"
                      fill="url(#barGradient)" 
                      class="svg-bar-rect"
                    />
                    <!-- Label Month -->
                    <text 
                      :x="81 + idx * 75" 
                      y="190" 
                      text-anchor="middle" 
                      fill="#8c909a" 
                      font-size="11" 
                      font-family="Outfit"
                      font-weight="600"
                    >
                      {{ item.label }}
                    </text>
                    <!-- Label Value -->
                    <text 
                      :x="81 + idx * 75" 
                      :y="160 - calculateBarHeight(item.amount)" 
                      text-anchor="middle" 
                      fill="#8A6935"
                      font-size="10" 
                      font-family="Outfit"
                      font-weight="800"
                    >
                      {{ formatShortAmount(item.amount) }}
                    </text>
                  </g>
                  
                  <!-- Gradient definition -->
                  <defs>
                    <linearGradient id="barGradient" x1="0" y1="0" x2="0" y2="1">
                      <stop offset="0%" stop-color="#80612F" />
                      <stop offset="100%" stop-color="#8A6935" />
                    </linearGradient>
                  </defs>
                </svg>
              </div>
            </div>

            <!-- Attendance Line Chart -->
            <div class="content-card">
              <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                  <h5 class="fw-800 text-dark mb-1">Xu Hướng Chuyên Cần Lớp Học</h5>
                  <p class="text-muted text-xs mb-0">Biểu đồ tỷ lệ đi học trung bình qua các ngày học gần nhất</p>
                </div>
                <div class="badge bg-terracotta-subtle text-terracotta border px-3 py-1-5 fw-600 rounded-pill text-xs">
                  Tỷ lệ trung bình: {{ stats.ty_le_chuyen_can || 0 }}%
                </div>
              </div>

              <!-- SVG Line Chart -->
              <div class="chart-container py-3">
                <svg class="w-100" height="180" viewBox="0 0 520 180" preserveAspectRatio="none">
                  <!-- Grid Lines -->
                  <line x1="40" y1="20" x2="490" y2="20" stroke="#FAF6F4" stroke-width="1" />
                  <line x1="40" y1="70" x2="490" y2="70" stroke="#FAF6F4" stroke-width="1" />
                  <line x1="40" y1="120" x2="490" y2="120" stroke="#FAF6F4" stroke-width="1" />
                  <line x1="40" y1="160" x2="490" y2="160" stroke="#FAF6F4" stroke-width="1" />

                  <!-- Area Path -->
                  <path 
                    :d="generateAreaPath(stats.chuyen_can_theo_ngay)" 
                    fill="url(#areaGradient)" 
                    opacity="0.12"
                  />

                  <!-- Stroke Path -->
                  <path 
                    :d="generateLinePath(stats.chuyen_can_theo_ngay)" 
                    fill="none" 
                    stroke="#8A6935"
                    stroke-width="3" 
                    stroke-linecap="round"
                    stroke-linejoin="round"
                  />

                  <!-- Circles & Labels -->
                  <g v-for="(day, dIdx) in stats.chuyen_can_theo_ngay" :key="dIdx">
                    <circle 
                      :cx="55 + dIdx * 80" 
                      :cy="160 - (day.rate * 130) / 100" 
                      r="5.5" 
                      fill="#8A6935"
                      stroke="#ffffff" 
                      stroke-width="2" 
                    />
                    <!-- Percentage Value -->
                    <text 
                      :x="55 + dIdx * 80" 
                      :y="146 - (day.rate * 130) / 100" 
                      text-anchor="middle" 
                      fill="#8A6935"
                      font-size="10" 
                      font-family="Outfit"
                      font-weight="800"
                    >
                      {{ day.rate }}%
                    </text>
                    <!-- Date X-Label -->
                    <text 
                      :x="55 + dIdx * 80" 
                      y="176" 
                      text-anchor="middle" 
                      fill="#8c909a" 
                      font-size="11" 
                      font-family="Outfit"
                      font-weight="600"
                    >
                      {{ day.label }}
                    </text>
                  </g>

                  <!-- Defs for Line Area Gradient -->
                  <defs>
                    <linearGradient id="areaGradient" x1="0" y1="0" x2="0" y2="1">
                      <stop offset="0%" stop-color="#8A6935" />
                      <stop offset="100%" stop-color="#ffffff" />
                    </linearGradient>
                  </defs>
                </svg>
              </div>
            </div>
          </div>
        </div>

        <!-- Right side widgets (Attendance overview, Certificate Funnel & Top Courses) -->
        <div class="col-lg-4">
          <div class="d-flex flex-column gap-4 h-100">
            <!-- Attendance Rate Circular Graph -->
            <div class="content-card">
              <h6 class="fw-800 text-dark mb-3"><i class="bi bi-calendar-check-fill text-terracotta me-2"></i>Thống Kê Chuyên Cần</h6>
              <div class="d-flex align-items-center gap-4 py-2">
                <div class="attendance-radial-indicator position-relative flex-shrink-0 d-flex align-items-center justify-content-center">
                  <svg class="radial-svg" width="80" height="80">
                    <circle class="radial-track" cx="40" cy="40" r="34" stroke="#FAF6F4" stroke-width="6" fill="none" />
                    <circle 
                      class="radial-progress" 
                      cx="40" 
                      cy="40" 
                      r="34" 
                      stroke="#8A6935"
                      stroke-width="6" 
                      stroke-dasharray="213.6" 
                      :stroke-dashoffset="213.6 - (213.6 * (stats.ty_le_chuyen_can || 0)) / 100"
                      stroke-linecap="round" 
                      fill="none" 
                    />
                  </svg>
                  <div class="radial-center position-absolute text-center" style="top: 50%; left: 50%; transform: translate(-50%, -50%);">
                    <span class="fw-800 text-dark text-sm">{{ stats.ty_le_chuyen_can || 0 }}%</span>
                  </div>
                </div>
                <div class="flex-grow-1">
                  <div class="attendance-label-row d-flex justify-content-between mb-1-5">
                    <span class="text-xs text-muted fw-600">Đại diện có mặt</span>
                    <span class="text-xs fw-800 text-success">{{ stats.diem_danh_co_mat || 0 }} lượt</span>
                  </div>
                  <div class="attendance-label-row d-flex justify-content-between">
                    <span class="text-xs text-muted fw-600">Vắng mặt</span>
                    <span class="text-xs fw-800 text-danger">{{ stats.diem_danh_vang || 0 }} lượt</span>
                  </div>
                  <div class="mt-2.5 pt-2 border-top text-xxs text-muted fw-600">
                    Tổng lượt điểm danh: <strong>{{ stats.tong_diem_danh || 0 }} lượt</strong>
                  </div>
                </div>
              </div>
            </div>

            <!-- Certificate Issuance Funnel -->
            <div class="content-card">
              <h6 class="fw-800 text-dark mb-3"><i class="bi bi-shield-fill-check text-blockchain me-2"></i>Tiến Độ Phát Hành Chứng Chỉ</h6>
              <div class="d-flex flex-column gap-3">
                <!-- Item 1: Da Mint -->
                <div class="issuance-item">
                  <div class="d-flex justify-content-between text-xs fw-700 mb-1">
                    <span class="text-secondary-custom">Đã khóa NFT trên Blockchain</span>
                    <span class="text-dark">{{ stats.tong_nft_minted }} CC</span>
                  </div>
                  <div class="progress rounded-pill" style="height: 6px; background-color: #F0F4F8;">
                    <div 
                      class="progress-bar rounded-pill bg-blockchain-color" 
                      role="progressbar" 
                      :style="{ width: getPercent(stats.tong_nft_minted) + '%' }"
                    ></div>
                  </div>
                </div>

                <!-- Item 2: Cho ky -->
                <div class="issuance-item">
                  <div class="d-flex justify-content-between text-xs fw-700 mb-1">
                    <span class="text-secondary-custom">Đang chờ ký số xác thực</span>
                    <span class="text-dark">{{ stats.tong_nft_cho_ky }} CC</span>
                  </div>
                  <div class="progress rounded-pill" style="height: 6px; background-color: #FFF9E6;">
                    <div 
                      class="progress-bar rounded-pill bg-warning" 
                      role="progressbar" 
                      :style="{ width: getPercent(stats.tong_nft_cho_ky) + '%' }"
                    ></div>
                  </div>
                </div>

                <!-- Item 3: Chua khoa -->
                <div class="issuance-item">
                  <div class="d-flex justify-content-between text-xs fw-700 mb-1">
                    <span class="text-secondary-custom">Chưa khóa Blockchain (Khả dụng)</span>
                    <span class="text-dark">{{ stats.tong_chung_chi - stats.tong_nft_minted }} CC</span>
                  </div>
                  <div class="progress rounded-pill" style="height: 6px; background-color: #F8F1ED;">
                    <div 
                      class="progress-bar rounded-pill bg-terracotta" 
                      role="progressbar" 
                      :style="{ width: getPercent(stats.tong_chung_chi - stats.tong_nft_minted) + '%' }"
                    ></div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Top Registered Courses -->
            <div class="content-card flex-grow-1">
              <h6 class="fw-800 text-dark mb-3"><i class="bi bi-award-fill text-warning me-2"></i>Khóa Học Thu Hút Nhất</h6>
              <div class="d-flex flex-column gap-3">
                <div v-for="(course, cIdx) in stats.top_khoa_hoc_dang_ky" :key="cIdx" class="top-course-item">
                  <div class="d-flex justify-content-between text-xs fw-700 mb-1">
                    <span class="text-dark text-truncate me-2" style="max-width: 170px;">{{ course.ten_khoa }}</span>
                    <span class="text-terracotta text-nowrap">{{ course.total }} học viên</span>
                  </div>
                  <div class="progress rounded-pill" style="height: 6px; background-color: #FAF6F4;">
                    <div 
                      class="progress-bar rounded-pill bg-terracotta" 
                      role="progressbar" 
                      :style="{ width: getCoursePercent(course.total) + '%' }"
                    ></div>
                  </div>
                </div>
                <div v-if="!stats.top_khoa_hoc_dang_ky || stats.top_khoa_hoc_dang_ky.length === 0" class="text-center text-muted text-xs py-3">
                  Chưa có dữ liệu đăng ký khóa học.
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Main Content Layout Grid -->
      <div class="row g-4">
        <!-- Left side: Table of new students -->
        <div class="col-lg-8">
          <div class="content-card h-100">
            <div class="card-header-custom mb-4">
              <h5 class="fw-800 text-dark mb-0">Học Viên Mới Đăng Ký Hệ Thống</h5>
              <p class="text-muted text-xs mb-0">Danh sách các học viên vừa đăng ký tài khoản tham gia học tập</p>
            </div>
            <div class="table-responsive">
              <table class="table table-custom align-middle mb-0">
                <thead>
                  <tr>
                    <th class="text-nowrap">Học viên</th>
                    <th class="text-nowrap">Khóa học gần nhất</th>
                    <th class="text-nowrap text-center">Trạng thái</th>
                    <th class="text-nowrap text-center">Ngày đăng ký</th>
                  </tr>
                </thead>
                <tbody>
                  <tr v-for="std in stats.hoc_vien_moi" :key="std.email">
                    <td class="text-nowrap">
                      <div class="d-flex align-items-center gap-3">
                        <div class="student-avatar-wrapper rounded-circle bg-light d-flex align-items-center justify-content-center overflow-hidden border">
                          <img v-if="std.hinh_anh" :src="std.hinh_anh" alt="avatar" class="student-avatar object-fit-cover">
                          <span v-else class="fw-800 text-terracotta text-sm">{{ layKyTuDau(std.ho_va_ten) }}</span>
                        </div>
                        <div>
                          <h6 class="mb-0 text-sm fw-700 text-dark text-nowrap">{{ std.ho_va_ten }}</h6>
                          <span class="text-xs text-muted text-nowrap">{{ std.email }}</span>
                        </div>
                      </div>
                    </td>
                    <td class="text-nowrap">
                      <div class="course-info">
                        <span class="course-title text-sm fw-600 text-dark d-block text-truncate text-nowrap" style="max-width: 250px;">{{ std.ten_khoa }}</span>
                        <span class="course-meta text-xs text-muted text-nowrap" v-if="std.id_khoa">Mã lớp: {{ std.id_khoa }}</span>
                      </div>
                    </td>
                    <td class="text-nowrap text-center">
                      <span :class="Number(std.trang_thai) === 1 ? 'custom-badge badge-active text-nowrap' : 'custom-badge badge-pending text-nowrap'">
                        {{ Number(std.trang_thai) === 1 ? 'Đã kích hoạt' : 'Chờ kích hoạt' }}
                      </span>
                    </td>
                    <td class="text-nowrap text-center text-secondary text-xs fw-600">
                      {{ std.created_at || 'Mới cập nhật' }}
                    </td>
                  </tr>
                  <tr v-if="!stats.hoc_vien_moi || stats.hoc_vien_moi.length === 0">
                    <td colspan="4" class="text-center text-muted py-4 text-nowrap">Chưa có học viên đăng ký mới.</td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>

        <!-- Right side: Minting activities logs -->
        <div class="col-lg-4">
          <div class="content-card h-100">
            <div class="card-header-custom mb-4">
              <h5 class="fw-800 text-dark mb-0">Nhật Ký Giao Dịch Blockchain</h5>
              <p class="text-muted text-xs mb-0">Ghi nhận các sự kiện tương tác Smart Contract thời gian thực</p>
            </div>
            
            <div class="timeline-custom scrollbar-thin overflow-auto" style="max-height: 380px;">
              <div v-for="(log, lIdx) in stats.nhat_ky_blockchain" :key="lIdx" class="timeline-item">
                <div class="timeline-icon" :class="getTimelineIconBgClass(log.hanh_dong)">
                  <i :class="getTimelineIconClass(log.hanh_dong)"></i>
                </div>
                <div class="timeline-content w-100">
                  <div class="d-flex justify-content-between align-items-start gap-2">
                    <h6 class="text-sm fw-700 text-dark mb-1 text-truncate" style="max-width: 170px;">{{ log.hanh_dong }}</h6>
                    <span class="text-xxs text-muted fw-600 text-nowrap"><i class="bi bi-clock"></i> {{ log.created_at }}</span>
                  </div>
                  <p class="text-xs text-muted mb-1">{{ log.mo_ta }}</p>
                  
                  <div v-if="log.transaction_hash" class="tx-hash-badge d-inline-flex align-items-center gap-1.5 p-1 px-2 bg-light rounded text-xxs font-monospace">
                    <i class="bi bi-link-45deg text-blockchain"></i>
                    <a :href="'https://sepolia.etherscan.io/tx/' + log.transaction_hash" target="_blank" class="text-decoration-none text-blockchain fw-600">
                      Tx: {{ formatHash(log.transaction_hash) }}
                    </a>
                  </div>
                  
                  <div v-if="log.gas_used" class="gas-cost-text mt-1 text-xxs text-secondary">
                    <i class="bi bi-fuel-pump me-1"></i> Gas tiêu thụ: <strong>{{ log.gas_used }} units</strong>
                  </div>
                </div>
              </div>

              <!-- Empty log state -->
              <div v-if="!stats.nhat_ky_blockchain || stats.nhat_ky_blockchain.length === 0" class="text-center py-5 text-muted">
                <i class="bi bi-clipboard2-x d-block fs-3 opacity-50 mb-2"></i>
                <p class="text-xs fw-600 mb-0">Chưa có nhật ký giao dịch Blockchain nào được ghi nhận.</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="vi">
import { ref, onMounted, computed, getCurrentInstance } from 'vue';
import baseRequestAdmin from '../../../core/baseRequestAdmin';

const { proxy } = getCurrentInstance();
const loading = ref(true);
const stats = ref({
  tong_hoc_vien: 0,
  tong_khoa_hoc: 0,
  tong_doanh_thu: 0,
  tong_chung_chi: 0,
  tong_nft_minted: 0,
  tong_nft_cho_ky: 0,
  doanh_thu_theo_thang: [],
  hoc_vien_moi: [],
  nhat_ky_blockchain: [],
  ty_le_xep_loai: [],
  blockchain_network: 'Sepolia Testnet',
  contract_address: '0x15e4D197F3d3f1E78817a32C8C6d93339E090FF1',
  tong_diem_danh: 0,
  diem_danh_vang: 0,
  diem_danh_co_mat: 0,
  ty_le_chuyen_can: 0,
  chuyen_can_theo_ngay: [],
  top_khoa_hoc_dang_ky: []
});

const formatCurrency = (val) => {
  return new Intl.NumberFormat('vi-VN', { style: 'currency', currency: 'VND' }).format(val);
};

const formatShortCurrency = (val) => {
  if (val >= 1e9) {
    return (val / 1e9).toFixed(2) + ' B';
  }
  if (val >= 1e6) {
    return (val / 1e6).toFixed(1) + ' M';
  }
  return formatCurrency(val);
};

const formatHash = (hash) => {
  if (!hash) return '';
  return hash.substring(0, 8) + '...' + hash.substring(hash.length - 6);
};

const layKyTuDau = (name) => {
  if (!name) return 'HV';
  const parts = name.split(' ');
  if (parts.length >= 2) {
    return (parts[parts.length - 2].charAt(0) + parts[parts.length - 1].charAt(0)).toUpperCase();
  }
  return name.substring(0, 2).toUpperCase();
};

// Calculate SVG chart height
const maxRevenue = computed(() => {
  if (!stats.value.doanh_thu_theo_thang || stats.value.doanh_thu_theo_thang.length === 0) return 1;
  const max = Math.max(...stats.value.doanh_thu_theo_thang.map(item => item.amount));
  return max === 0 ? 1 : max;
});

const calculateBarHeight = (amount) => {
  return (amount / maxRevenue.value) * 140; // Max height in SVG container is 140px
};

const formatShortAmount = (amount) => {
  if (amount === 0) return '0';
  if (amount >= 1e6) {
    return (amount / 1e6).toFixed(1) + 'M';
  }
  if (amount >= 1e3) {
    return (amount / 1e3).toFixed(0) + 'k';
  }
  return amount.toString();
};

const getPercent = (value) => {
  if (stats.value.tong_chung_chi === 0) return 0;
  return (value / stats.value.tong_chung_chi) * 100;
};

// Top Course Percentage Helper
const maxCourseEnrollment = computed(() => {
  if (!stats.value.top_khoa_hoc_dang_ky || stats.value.top_khoa_hoc_dang_ky.length === 0) return 1;
  const max = Math.max(...stats.value.top_khoa_hoc_dang_ky.map(item => item.total));
  return max === 0 ? 1 : max;
});

const getCoursePercent = (total) => {
  return (total / maxCourseEnrollment.value) * 100;
};

// SVG Line Chart path generators
const generateLinePath = (data) => {
  if (!data || data.length === 0) return 'M 55 160';
  return data.map((day, idx) => {
    const x = 55 + idx * 80;
    const y = 160 - (day.rate * 130) / 100;
    return `${idx === 0 ? 'M' : 'L'} ${x} ${y}`;
  }).join(' ');
};

const generateAreaPath = (data) => {
  if (!data || data.length === 0) return 'M 55 160';
  const linePath = generateLinePath(data);
  const startX = 55;
  const endX = 55 + (data.length - 1) * 80;
  return `${linePath} L ${endX} 160 L ${startX} 160 Z`;
};

// Map action in blockchain timeline logs to icon classes
const getTimelineIconClass = (action) => {
  const acts = String(action).toLowerCase();
  if (acts.includes('đúc') || acts.includes('mint')) return 'bi bi-patch-check-fill text-blockchain';
  if (acts.includes('ký') || acts.includes('sign')) return 'bi bi-shield-fill-check text-success';
  if (acts.includes('thu hồi') || acts.includes('revoke') || acts.includes('burn')) return 'bi bi-trash3-fill text-danger';
  return 'bi bi-activity text-warning';
};

const getTimelineIconBgClass = (action) => {
  const acts = String(action).toLowerCase();
  if (acts.includes('đúc') || acts.includes('mint')) return 'bg-blockchain-subtle';
  if (acts.includes('ký') || acts.includes('sign')) return 'bg-success-subtle';
  if (acts.includes('thu hồi') || acts.includes('revoke') || acts.includes('burn')) return 'bg-danger-subtle';
  return 'bg-warning-subtle';
};

const fetchStats = async () => {
  loading.value = true;
  try {
    const res = await baseRequestAdmin.get('dashboard/thong-ke');
    if (res.data && res.data.success) {
      stats.value = res.data.data;
    } else {
      proxy.$toast.error(res.data.message || 'Lỗi lấy thống kê.');
    }
  } catch (err) {
    console.error('Lỗi thống kê:', err);
    proxy.$toast.error('Không thể kết nối với máy chủ để cập nhật thống kê.');
  } finally {
    loading.value = false;
  }
};

onMounted(() => {
  fetchStats();
});
</script>

<style scoped>
.admin-dashboard-container {
  font-family: 'Outfit', sans-serif;
  background-color: #FAF8F6;
  min-height: 90vh;
}

.fw-800 { font-weight: 800; }
.fw-700 { font-weight: 700; }
.fw-600 { font-weight: 600; }

/* Welcome Banner */
.welcome-banner {
  margin-bottom: 2rem;
}

/* Stat Cards */
.stat-card {
  background: #ffffff;
  border-radius: 1.25rem;
  padding: 1.5rem;
  box-shadow: 0 4px 20px rgba(196, 164, 108, 0.02);
  border: 1px solid rgba(196, 164, 108, 0.05);
  transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.3s ease;
}
.stat-card:hover {
  transform: translateY(-4px);
  box-shadow: 0 10px 30px rgba(196, 164, 108, 0.08);
}
.stat-card-body {
  display: flex;
  justify-content: space-between;
  align-items: flex-start;
}
.stat-info {
  display: flex;
  flex-direction: column;
}
.stat-label {
  font-size: 0.72rem;
  font-weight: 800;
  text-transform: uppercase;
  color: #8c909a;
  letter-spacing: 0.8px;
  margin-bottom: 0.35rem;
}
.stat-value {
  font-size: 1.7rem;
  font-weight: 800;
  color: #4a4543;
  margin: 0 0 0.3rem 0;
  letter-spacing: -0.5px;
}
.stat-value.text-success-custom {
  color: #2e7d32 !important;
}
.stat-value.text-blockchain-color {
  color: #1a73e8 !important;
}
.stat-trend {
  font-size: 0.72rem;
  font-weight: 700;
  display: inline-flex;
  align-items: center;
}
.trend-up {
  color: #2dce89;
}
.text-warning-custom {
  color: #fb6340;
}

.stat-icon-wrapper {
  width: 46px;
  height: 46px;
  border-radius: 12px;
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
}
.bg-terracotta-subtle {
  background-color: #F8F1ED;
}
.text-terracotta {
  color: #8A6935;
}

.bg-success-subtle {
  background-color: #E6F4EA;
}
.text-success {
  color: #137333;
}

.bg-blockchain-subtle {
  background-color: #E8F0FE;
}
.text-blockchain {
  color: #1a73e8;
}

/* Content Cards */
.content-card {
  background: #ffffff;
  border-radius: 1.25rem;
  padding: 1.6rem;
  box-shadow: 0 4px 20px rgba(196, 164, 108, 0.02);
  border: 1px solid rgba(196, 164, 108, 0.05);
}

/* Revenue Chart */
.chart-container {
  overflow: hidden;
}
.chart-bar-group:hover .svg-bar-rect {
  filter: brightness(0.9);
}
.svg-bar-rect {
  transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
}

/* Attendance Radial Styles */
.attendance-radial-indicator {
  width: 80px;
  height: 80px;
}
.radial-svg {
  transform: rotate(-90deg);
}
.radial-progress {
  transition: stroke-dashoffset 0.6s ease;
}

.progress-bar.bg-blockchain-color {
  background: linear-gradient(90deg, #1a73e8, #64b5f6);
}
.progress-bar.bg-terracotta {
  background: linear-gradient(90deg, #8A6935, #80612F);
}

/* Table Style */
.table-custom thead th {
  font-size: 0.72rem;
  font-weight: 800;
  text-transform: uppercase;
  color: #8c909a;
  border-bottom: 2px solid rgba(196, 164, 108, 0.06);
  padding: 1.1rem 0.75rem;
  letter-spacing: 0.5px;
}
.table-custom tbody td {
  padding: 1.1rem 0.75rem;
  border-bottom: 1px solid rgba(196, 164, 108, 0.04);
}
.student-avatar-wrapper {
  width: 40px;
  height: 40px;
  flex-shrink: 0;
  border: 1.5px solid rgba(196, 164, 108, 0.1);
}
.student-avatar {
  width: 100%;
  height: 100%;
}
.custom-badge {
  font-size: 0.72rem;
  font-weight: 700;
  padding: 0.3rem 0.75rem;
  border-radius: 50px;
  display: inline-block;
}
.badge-active {
  background-color: #E6F4EA;
  color: #137333;
}
.badge-pending {
  background-color: #FFF2F0;
  color: #C5221F;
}

/* Timeline Activity */
.timeline-custom {
  position: relative;
  padding-left: 0.5rem;
}
.timeline-item {
  position: relative;
  display: flex;
  gap: 1rem;
  margin-bottom: 1.5rem;
  border-bottom: 1px solid rgba(0, 0, 0, 0.02);
  padding-bottom: 1rem;
}
.timeline-item:last-child {
  margin-bottom: 0;
  border-bottom: none;
  padding-bottom: 0;
}
.timeline-icon {
  width: 32px;
  height: 32px;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
  box-shadow: 0 3px 8px rgba(0, 0, 0, 0.05);
}
.bg-success-subtle {
  background-color: #E6F4EA;
}
.bg-danger-subtle {
  background-color: #FCE8E6;
}
.bg-warning-subtle {
  background-color: #FEF7E0;
}

/* Scrollbar styling */
.scrollbar-thin::-webkit-scrollbar {
  width: 4px;
}
.scrollbar-thin::-webkit-scrollbar-track {
  background: #FAF8F6;
}
.scrollbar-thin::-webkit-scrollbar-thumb {
  background: #EBE2D6;
  border-radius: 4px;
}
.scrollbar-thin::-webkit-scrollbar-thumb:hover {
  background: #8A6935;
}
</style>
