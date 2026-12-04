<template>
  <div class="chung-chi-instructor-container py-4">
    <div class="container">
      <!-- Title & Search Header -->
      <div class="row align-items-center mb-4 g-3">
        <div class="col-md-6">
          <h3 class="fw-800 text-dark mb-1" style="font-weight: bold;">Danh Sách Chứng Chỉ</h3>
          <p class="text-muted text-sm mb-0">Xem và xác thực chứng chỉ của học viên thuộc các khóa học bạn giảng dạy.</p>
        </div>
        <div class="col-md-6">
          <div class="d-flex gap-2 justify-content-md-end">
            <div class="input-group search-input-group rounded-pill overflow-hidden border">
              <span class="input-group-text bg-white border-0 text-muted">
                <i class="bi bi-search"></i>
              </span>
              <input 
                v-model="searchQuery" 
                type="text" 
                class="form-control border-0 px-2 text-sm" 
                placeholder="Tìm mã chứng chỉ, học viên, khóa học..." 
                @keyup.enter="handleSearch"
              />
              <button v-if="searchQuery" class="btn bg-white border-0 text-muted" @click="clearSearch">
                <i class="bi bi-x-lg"></i>
              </button>
            </div>
            <button class="btn btn-primary-theme rounded-pill px-4 text-white" @click="handleSearch">
              Tìm kiếm
            </button>
          </div>
        </div>
      </div>

      <!-- Loading State -->
      <div v-if="loading" class="text-center py-5">
        <div class="spinner-border text-primary-color" role="status"></div>
        <p class="text-muted text-sm mt-3">Đang tải danh sách chứng chỉ...</p>
      </div>

      <!-- Empty State -->
      <div v-else-if="certificates.length === 0" class="no-data-card text-center py-5 px-4 rounded-4 bg-white border">
        <i class="bi bi-patch-exclamation fs-1 text-muted opacity-50 d-block mb-3"></i>
        <h5 class="fw-800 text-dark mb-1">Không Tìm Thấy Chứng Chỉ</h5>
        <p class="text-muted text-sm mb-0">Học viên của bạn chưa có chứng chỉ được cấp hoặc không khớp từ khóa tìm kiếm.</p>
      </div>

      <!-- Content Grid -->
      <div v-else>
        <div class="row g-4">
          <div class="col-md-6 col-lg-4" v-for="cc in certificates" :key="cc.id">
            <div class="certificate-glass-card p-4 rounded-4 shadow-sm border border-light d-flex flex-column justify-content-between h-100 position-relative overflow-hidden">
              <div class="card-bg-gradient"></div>
              <div class="position-relative z-1">
                <div class="d-flex justify-content-between align-items-center mb-3">
                  <span class="badge-code font-monospace text-nowrap">{{ cc.id_chung_chi }}</span>
                  <span v-if="cc.is_block === 1" class="blockchain-badge text-xs text-nowrap" title="Đã được đồng bộ và xác thực trên blockchain">
                    <i class="bi bi-patch-check-fill text-success me-1"></i> Blockchain Verified
                  </span>
                  <span v-else class="blockchain-badge-pending text-xs text-muted text-nowrap" title="Chứng chỉ đang chờ để đồng bộ lên mạng blockchain">
                    <i class="bi bi-hourglass-split me-1"></i> Chờ đồng bộ
                  </span>
                </div>

                <h5 class="student-name fw-800 text-dark mb-1">{{ cc.dang_ky_khoa?.hoc_vien?.ho_va_ten || 'Học viên' }}</h5>
                <span class="student-code font-monospace text-xs text-muted d-block mb-3">Mã HV: {{ cc.dang_ky_khoa?.hoc_vien?.id_hoc_vien || 'N/A' }}</span>

                <div class="course-section bg-light p-2.5 rounded-3 mb-3">
                  <span class="text-xxs text-muted uppercase fw-700 d-block">Khóa học</span>
                  <strong class="text-dark text-xs truncate d-block">{{ cc.dang_ky_khoa?.khoa_hoc?.ten_khoa }}</strong>
                </div>

                <div class="certificate-info pt-3 border-top border-light">
                  <div class="d-flex justify-content-between text-xs mb-2 text-nowrap">
                    <span class="text-muted">Ngày cấp:</span>
                    <span class="fw-600 text-dark">{{ formatDate(cc.created_at) }}</span>
                  </div>
                  <div class="d-flex justify-content-between text-xs text-nowrap">
                    <span class="text-muted">Thành tích:</span>
                    <span class="fw-700 text-primary-theme">{{ cc.thanh_tich || 'Không xếp loại' }}</span>
                  </div>
                </div>
              </div>

              <div class="mt-4 pt-2 position-relative z-1">
                <button class="btn btn-outline-theme btn-sm w-100 rounded-pill" @click="viewCertificateDetails(cc)">
                  <i class="bi bi-eye-fill me-1"></i> Xem chi tiết chứng chỉ
                </button>
              </div>
            </div>
          </div>
        </div>

        <!-- Pagination -->
        <div v-if="pagination.total > pagination.per_page" class="d-flex align-items-center justify-content-between mt-5 flex-wrap gap-2">
          <span class="text-xs text-muted fw-600">
            Hiển thị {{ certificates.length }} trên tổng số {{ pagination.total }} chứng chỉ
          </span>
          <nav>
            <ul class="pagination pagination-custom mb-0 gap-1">
              <li class="page-item" :class="{ disabled: pagination.current_page === 1 }">
                <a class="page-link rounded-circle" href="#" @click.prevent="changePage(pagination.current_page - 1)">
                  <i class="bi bi-chevron-left"></i>
                </a>
              </li>
              <li 
                v-for="page in pagination.last_page" 
                :key="page" 
                class="page-item" 
                :class="{ active: pagination.current_page === page }"
              >
                <a class="page-link rounded-circle" href="#" @click.prevent="changePage(page)">
                  {{ page }}
                </a>
              </li>
              <li class="page-item" :class="{ disabled: pagination.current_page === pagination.last_page }">
                <a class="page-link rounded-circle" href="#" @click.prevent="changePage(pagination.current_page + 1)">
                  <i class="bi bi-chevron-right"></i>
                </a>
              </li>
            </ul>
          </nav>
        </div>
      </div>
    </div>

    <!-- Certificate Visual Modal -->
    <div v-if="showDetailModal" class="modal-overlay d-flex align-items-center justify-content-center p-3" @click.self="closeDetailModal">
      <div class="certificate-modal-wrapper bg-white rounded-4 shadow-lg border p-4 animate-fade" style="width: 100%; max-width: 700px;">
        <div class="d-flex justify-content-end mb-2">
          <button class="btn-close border-0 bg-transparent" @click="closeDetailModal">
            <i class="bi bi-x-lg"></i>
          </button>
        </div>

        <!-- Visual Certificate Design (Premium Paper style) -->
        <div class="certificate-paper p-5 rounded-3 border-gold text-center position-relative">
          <div class="watermark">DACHAIN</div>
          <div class="cert-header mb-4">
            <h5 class="font-serif fw-700 text-gold mb-1">DACHAIN</h5>
            <span class="text-uppercase tracking-wider text-xs text-muted">CHỨNG NHẬN HOÀN THÀNH KHÓA HỌC</span>
          </div>

          <p class="font-serif text-muted italic mb-2">Chứng chỉ này được trân trọng trao cho</p>
          <h2 class="student-name-cert font-serif fw-800 text-dark mb-4">{{ selectedCertificate.dang_ky_khoa?.hoc_vien?.ho_va_ten }}</h2>

          <p class="cert-text max-w-500 mx-auto text-sm text-muted mb-4">
            Vì đã hoàn thành khóa học <strong class="text-dark">{{ selectedCertificate.dang_ky_khoa?.khoa_hoc?.ten_khoa }}</strong> 
            với kết quả xếp loại học tập đạt: <strong>{{ selectedCertificate.thanh_tich || 'Không xếp loại' }}</strong>.
          </p>

          <div class="cert-footer mt-5 pt-3 d-flex justify-content-between align-items-end">
            <div class="text-start">
              <span class="text-xs text-muted d-block">Mã chứng chỉ:</span>
              <span class="font-monospace text-xs fw-700 text-dark">{{ selectedCertificate.id_chung_chi }}</span>
            </div>
            
            <div class="text-center signature-area">
              <span class="signature-line font-serif text-dark fw-600 italic">DACHAIN Director</span>
              <span class="text-xs text-muted d-block mt-2">Đà Nẵng, {{ formatDate(selectedCertificate.created_at) }}</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, getCurrentInstance } from 'vue';
import axios from 'axios';

const { proxy } = getCurrentInstance();

const loading = ref(false);
const searchQuery = ref('');
const certificates = ref([]);
const pagination = ref({
  current_page: 1,
  per_page: 10,
  total: 0,
  last_page: 1
});

const showDetailModal = ref(false);
const selectedCertificate = ref({});

const fetchCertificates = async (page = 1) => {
  loading.value = true;
  const token = localStorage.getItem('giang_vien_token');
  try {
    const res = await axios.get(`http://127.0.0.1:8000/api/instructor/chung-chi?page=${page}&search=${searchQuery.value}`, {
      headers: { Authorization: `Bearer ${token}` }
    });
    if (res.data && res.data.success) {
      certificates.value = res.data.data.data;
      pagination.value = {
        current_page: res.data.data.current_page,
        per_page: res.data.data.per_page,
        total: res.data.data.total,
        last_page: res.data.data.last_page
      };
    } else {
      proxy.$toast.error(res.data.message || 'Lấy danh sách chứng chỉ thất bại.');
    }
  } catch (err) {
    console.error(err);
    proxy.$toast.error('Có lỗi xảy ra khi tải dữ liệu.');
  } finally {
    loading.value = false;
  }
};

const handleSearch = () => {
  fetchCertificates(1);
};

const clearSearch = () => {
  searchQuery.value = '';
  fetchCertificates(1);
};

const changePage = (page) => {
  if (page >= 1 && page <= pagination.value.last_page) {
    fetchCertificates(page);
  }
};

const viewCertificateDetails = (cc) => {
  selectedCertificate.value = cc;
  showDetailModal.value = true;
};

const closeDetailModal = () => {
  showDetailModal.value = false;
};

const formatDate = (dateStr) => {
  if (!dateStr) return '';
  const date = new Date(dateStr);
  const day = String(date.getDate()).padStart(2, '0');
  const month = String(date.getMonth() + 1).padStart(2, '0');
  const year = date.getFullYear();
  return `${day}/${month}/${year}`;
};

onMounted(() => {
  fetchCertificates();
});
</script>

<style scoped>
.chung-chi-instructor-container {
  min-height: 80vh;
}

.text-primary-color {
  color: var(--primary-color, #8A6935);
}

.text-primary-theme {
  color: var(--primary-color, #8A6935);
}

.btn-primary-theme {
  background-color: var(--primary-color, #8A6935);
  border-color: var(--primary-color, #8A6935);
}

.btn-primary-theme:hover {
  background-color: #71552D;
  border-color: #71552D;
}

.search-input-group {
  max-width: 320px;
  background-color: #ffffff;
  border-color: #EBE2D6 !important;
}

.search-input-group input:focus {
  box-shadow: none;
}

.no-data-card {
  border-color: #EBE2D6 !important;
}

/* Glass card styles */
.certificate-glass-card {
  position: relative;
  background: rgba(255, 255, 255, 0.7);
  backdrop-filter: blur(16px);
  -webkit-backdrop-filter: blur(16px);
  border: 1px solid rgba(196, 164, 108, 0.08) !important;
  box-shadow: 0 8px 32px 0 rgba(196, 164, 108, 0.04);
  transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
  display: flex;
  flex-direction: column;
}

.certificate-glass-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 15px 35px 0 rgba(196, 164, 108, 0.08);
  border-color: rgba(196, 164, 108, 0.15) !important;
}

.card-bg-gradient {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: linear-gradient(135deg, rgba(196, 164, 108, 0.02) 0%, rgba(255, 255, 255, 0) 100%);
  pointer-events: none;
  z-index: 0;
}

.badge-code {
  background-color: #F8F1ED;
  color: var(--primary-color, #8A6935);
  padding: 0.35rem 0.75rem;
  border-radius: 6px;
  font-size: 0.8rem;
  font-weight: 600;
}

.blockchain-badge {
  color: #2e7d32;
  font-weight: 700;
}

.blockchain-badge-pending {
  font-weight: 600;
}

.student-name {
  font-size: 1.15rem;
}

.student-code {
  font-size: 0.75rem;
}

.course-section {
  background-color: #FCFAF8 !important;
  border: 1px solid rgba(196, 164, 108, 0.04);
}

.btn-outline-theme {
  border: 1px solid var(--primary-color, #8A6935);
  color: var(--primary-color, #8A6935);
  background-color: transparent;
  transition: all 0.2s ease;
}

.btn-outline-theme:hover {
  background-color: var(--primary-color, #8A6935);
  color: #ffffff;
}

/* Modal and visual certificate styles */
.modal-overlay {
  position: fixed;
  top: 0;
  left: 0;
  width: 100vw;
  height: 100vh;
  background-color: rgba(0, 0, 0, 0.5);
  backdrop-filter: blur(5px);
  z-index: 1050;
}

.certificate-paper {
  background-color: #FCF9F5;
  border: 15px double #D4AF37; /* Gold borders */
  box-shadow: inset 0 0 20px rgba(0, 0, 0, 0.03);
  position: relative;
  z-index: 1;
}

.text-gold {
  color: #C5A02B;
}

.border-gold {
  border-color: #D4AF37;
}

.font-serif {
  font-family: Georgia, 'Times New Roman', Times, serif;
}

.italic {
  font-style: italic;
}

.tracking-wider {
  letter-spacing: 2px;
}

.student-name-cert {
  color: #2B2A27;
  font-size: 2rem;
  border-bottom: 2px solid #E5E0DA;
  display: inline-block;
  padding-bottom: 0.5rem;
  width: 80%;
}

.watermark {
  position: absolute;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%) rotate(-15deg);
  font-size: 8rem;
  font-weight: 900;
  color: rgba(212, 175, 55, 0.03);
  z-index: -1;
  user-select: none;
}

.max-w-500 {
  max-width: 500px;
}

.signature-line {
  border-bottom: 1px solid #c8c8c8;
  display: block;
  width: 140px;
  padding-bottom: 0.5rem;
}

/* Pagination styles */
.pagination-custom .page-link {
  border: 1px solid #EBE2D6;
  color: #5A5452;
  width: 36px;
  height: 36px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-weight: 700;
  font-size: 13px;
  background-color: #ffffff;
}

.pagination-custom .page-item.active .page-link {
  background-color: var(--primary-color, #8A6935) !important;
  border-color: var(--primary-color, #8A6935) !important;
  color: #ffffff !important;
}

.pagination-custom .page-item.disabled .page-link {
  opacity: 0.5;
  background-color: #FCFAF8;
}
</style>
