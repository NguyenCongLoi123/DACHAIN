<template>
  <div class="student-certificates-container py-5">
    <div class="container">
      <!-- Title & Intro -->
      <div class="intro-area mb-5">
        <span class="tag-badge animate-fade">Thành quả học tập</span>
        <h2 class="intro-title mt-2 mb-3">Chứng Chỉ <span class="highlighted-text">Của Tôi</span></h2>
        <p class="intro-desc text-muted">Chúc mừng bạn đã hoàn thành các khóa học tại DACHAIN. Dưới đây là chứng chỉ ghi nhận nỗ lực của bạn.</p>
      </div>

      <!-- Loading State -->
      <div v-if="loading" class="text-center py-5">
        <div class="spinner-border text-primary-theme" role="status">
          <span class="visually-hidden">Đang tải...</span>
        </div>
        <p class="text-muted text-sm mt-3">Đang kết nối hệ thống và tải chứng chỉ của bạn...</p>
      </div>

      <!-- No Certificates State -->
      <div v-else-if="certificates.length === 0" class="no-certificates-card text-center py-5 px-4 rounded-4 shadow-sm bg-white border border-light">
        <div class="empty-icon-wrapper mb-3 mx-auto">
          <i class="bi bi-patch-question-fill fs-1 text-muted opacity-50"></i>
        </div>
        <h4 class="fw-800 text-dark mb-2">Chưa Có Chứng Chỉ</h4>
        <p class="text-muted text-sm mb-4 max-w-400 mx-auto">Bạn sẽ tự động nhận được chứng chỉ sau khi các khóa học bạn tham gia kết thúc và ở trạng thái hoàn thành.</p>
        <router-link to="/khoa-hoc" class="btn btn-primary-theme rounded-pill px-4 text-white">Khám phá khóa học ngay</router-link>
      </div>

      <!-- Certificates Grid -->
      <div v-else class="row g-4">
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

              <h4 class="course-title fw-800 text-dark mb-2">{{ cc.dang_ky_khoa?.khoa_hoc?.ten_khoa || 'Khóa học' }}</h4>
              
              <div class="certificate-info mt-3 pt-3 border-top border-light">
                <div class="d-flex justify-content-between text-sm mb-2 text-nowrap">
                  <span class="text-muted">Ngày cấp:</span>
                  <span class="fw-600 text-dark">{{ formatDate(cc.created_at) }}</span>
                </div>
                <div class="d-flex justify-content-between text-sm text-nowrap">
                  <span class="text-muted">Thành tích:</span>
                  <span class="fw-700 text-primary-theme">{{ cc.thanh_tich || 'Không xếp loại' }}</span>
                </div>
              </div>
            </div>

            <div class="mt-4 pt-2 position-relative z-1 d-flex gap-2">
              <button class="btn btn-primary-theme btn-sm flex-grow-1 rounded-pill shadow-sm text-white" @click="viewCertificateDetails(cc)">
                <i class="bi bi-eye-fill me-1"></i> Xem chi tiết chứng chỉ
              </button>
              <button 
                v-if="cc.is_block === 1 && cc.nft_van_bangs?.[0]?.token_id !== null && cc.nft_van_bangs?.[0]?.token_id !== undefined"
                class="btn btn-outline-theme btn-sm rounded-circle d-flex align-items-center justify-content-center"
                style="width: 36px; height: 36px; padding: 0; flex-shrink: 0;"
                title="Mã QR Xác thực"
                @click="openQrModal(cc)"
              >
                <i class="bi bi-qr-code"></i>
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Certificate Visual Modal -->
    <div v-if="showDetailModal" class="modal-overlay d-flex align-items-center justify-content-center p-3" @click.self="closeDetailModal">
      <div class="certificate-modal-wrapper bg-white rounded-4 shadow-lg border p-4 animate-fade" style="width: 100%; max-width: 1100px;">
        <div class="d-flex justify-content-end mb-2">
          <button class="btn-close border-0 bg-transparent" @click="closeDetailModal">
            <i class="bi bi-x-lg"></i>
          </button>
        </div>

        <!-- Visual Certificate Design (Premium Paper style with side-by-side English/Vietnamese) -->
        <div class="certificate-paper p-5 rounded-3 border-gold text-center position-relative">
          <div class="watermark">DACHAIN</div>
          <div class="row g-4 align-items-stretch">
            <!-- Left Column: English -->
            <div class="col-md-6 border-end border-gold-light pe-md-4 text-center">
              <div class="cert-header mb-4">
                <h5 class="font-serif fw-700 text-gold mb-1">DACHAIN</h5>
                <span class="text-uppercase tracking-wider text-xs text-muted" style="font-size: 0.7rem; letter-spacing: 1px; font-weight: 800;">CERTIFICATE OF COMPLETION</span>
              </div>

              <p class="font-serif text-muted italic mb-2 text-xs">This certificate is proudly presented to</p>
              <h3 class="student-name font-serif fw-800 text-dark mb-4 fs-4 w-100 border-0" style="padding-bottom: 0.5rem; border-bottom: 2px solid #E5E0DA !important; font-weight: bold;">
                {{ studentName }}
              </h3>

              <p class="cert-text mx-auto text-xs text-muted mb-4" style="line-height: 1.6;">
                for successfully completing the training course <strong class="text-dark">{{ getTenKhoaHocEn(selectedCertificate) }}</strong>
                with an academic standing of: <strong class="text-dark">{{ translateThanhTichEn(selectedCertificate.thanh_tich) }}</strong>.
              </p>

              <div class="cert-footer mt-5 pt-3 d-flex justify-content-between align-items-end">
                <div class="text-start">
                  <span class="text-xs text-muted d-block" style="font-size: 0.65rem;">Certificate ID:</span>
                  <span class="font-monospace text-xs fw-700 text-dark">{{ selectedCertificate.id_chung_chi }}</span>
                </div>
                
                <div class="text-center signature-area">
                  <span class="signature-line font-serif text-dark fw-600 italic text-xs mx-auto" style="width: 110px;">DACHAIN Director</span>
                  <span class="text-xs text-muted d-block mt-2" style="font-size: 0.65rem;">Da Nang, {{ formatDateEn(selectedCertificate.created_at) }}</span>
                </div>
              </div>
            </div>

            <!-- Right Column: Vietnamese -->
            <div class="col-md-6 ps-md-4 text-center">
              <div class="cert-header mb-4">
                <h5 class="font-serif fw-700 text-gold mb-1">DACHAIN</h5>
                <span class="text-uppercase tracking-wider text-xs text-muted" style="font-size: 0.7rem; letter-spacing: 1px; font-weight: 800;">CHỨNG NHẬN HOÀN THÀNH KHÓA HỌC</span>
              </div>

              <p class="font-serif text-muted italic mb-2 text-xs">Chứng chỉ này được trân trọng trao cho</p>
              <h3 class="student-name font-serif fw-800 text-dark mb-4 fs-4 w-100 border-0" style="padding-bottom: 0.5rem; border-bottom: 2px solid #E5E0DA !important; font-weight: bold;">
                {{ studentName }}
              </h3>

              <p class="cert-text mx-auto text-xs text-muted mb-4" style="line-height: 1.6;">
                Vì đã hoàn thành khóa học <strong class="text-dark">{{ selectedCertificate.dang_ky_khoa?.khoa_hoc?.ten_khoa }}</strong> 
                với kết quả xếp loại học tập đạt: <strong class="text-dark">{{ selectedCertificate.thanh_tich || 'Không xếp loại' }}</strong>.
              </p>

              <div class="cert-footer mt-5 pt-3 d-flex justify-content-between align-items-end">
                <div class="text-start">
                  <span class="text-xs text-muted d-block" style="font-size: 0.65rem;">Mã chứng chỉ:</span>
                  <span class="font-monospace text-xs fw-700 text-dark">{{ selectedCertificate.id_chung_chi }}</span>
                </div>
                
                <div class="text-center signature-area">
                  <span class="signature-line font-serif text-dark fw-600 italic text-xs mx-auto" style="width: 110px;">DACHAIN Director</span>
                  <span class="text-xs text-muted d-block mt-2" style="font-size: 0.65rem;">Đà Nẵng, {{ formatDate(selectedCertificate.created_at) }}</span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- Modal QR Code Verification -->
    <ModalQR ref="modalQRRef" :item="selectedItemForQr" />
  </div>
</template>

<script setup>
import { ref, onMounted, getCurrentInstance } from 'vue';
import baseRequestHocVien from '../../../core/baseRequestHocVien';
import ModalQR from '../../Common/ModalQR.vue';

const { proxy } = getCurrentInstance();

const loading = ref(false);
const certificates = ref([]);
const showDetailModal = ref(false);
const selectedCertificate = ref({});
const studentName = ref('');

const modalQRRef = ref(null);
const selectedItemForQr = ref(null);

const fetchCertificates = async () => {
  loading.value = true;
  try {
    const res = await baseRequestHocVien.get('http://127.0.0.1:8000/api/client/chung-chi');
    if (res.data && res.data.success) {
      certificates.value = res.data.data;
    } else {
      proxy.$toast.error('Không thể tải danh sách chứng chỉ.');
    }
  } catch (err) {
    console.error(err);
    proxy.$toast.error('Có lỗi xảy ra khi tải dữ liệu.');
  } finally {
    loading.value = false;
  }
};

const viewCertificateDetails = (cc) => {
  selectedCertificate.value = cc;
  // Lấy tên học viên từ localStorage
  const storedUser = localStorage.getItem('user_hoc_vien') || localStorage.getItem('user');
  if (storedUser) {
    try {
      const u = JSON.parse(storedUser);
      studentName.value = u.ho_va_ten || 'Học Viên';
    } catch (e) {
      studentName.value = 'Học Viên';
    }
  } else {
    studentName.value = 'Học Viên';
  }
  showDetailModal.value = true;
};

const closeDetailModal = () => {
  showDetailModal.value = false;
};

const openQrModal = (cc) => {
  const nft = cc.nft_van_bangs?.[0];
  if (!nft || nft.token_id === null || nft.token_id === undefined) {
    proxy.$toast.warning('Chứng chỉ này chưa được đồng bộ trên Blockchain!');
    return;
  }
  
  // Set student name from localStorage
  const storedUser = localStorage.getItem('user_hoc_vien') || localStorage.getItem('user');
  if (storedUser) {
    try {
      const u = JSON.parse(storedUser);
      studentName.value = u.ho_va_ten || 'Học Viên';
    } catch (e) {}
  }
  
  selectedItemForQr.value = {
    token_id: nft.token_id,
    sinh_vien: {
      ho_ten: studentName.value
    },
    ten_ho_so: cc.dang_ky_khoa?.khoa_hoc?.ten_khoa || 'N/A'
  };
  
  if (modalQRRef.value) {
    modalQRRef.value.show();
  }
};

const formatDate = (dateStr) => {
  if (!dateStr) return '';
  const date = new Date(dateStr);
  const day = String(date.getDate()).padStart(2, '0');
  const month = String(date.getMonth() + 1).padStart(2, '0');
  const year = date.getFullYear();
  return `${day}/${month}/${year}`;
};

const getTenKhoaHocEn = (cc) => {
  const name = cc?.dang_ky_khoa?.khoa_hoc?.ten_khoa || cc?.ten_ho_so || '';
  if (name.includes('IELTS')) return 'IELTS Intensive Preparation';
  if (name.includes('Giao tiếp')) return 'Basic English Communication';
  return name;
};

const translateThanhTichEn = (thanhTich) => {
  if (!thanhTich) return 'Passed';
  const mapping = {
    'Xuất Sắc': 'Excellent',
    'Giỏi': 'Very Good',
    'Khá': 'Good',
    'Trung Bình': 'Average'
  };
  return mapping[thanhTich] || 'Passed';
};

const formatDateEn = (dateStr) => {
  if (!dateStr) return '';
  const date = new Date(dateStr);
  return date.toLocaleDateString('en-US', {
    year: 'numeric',
    month: 'long',
    day: 'numeric'
  });
};

onMounted(() => {
  fetchCertificates();
});
</script>

<style scoped>
.student-certificates-container {
  min-height: 80vh;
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

.tag-badge {
  background-color: var(--neutral-light, #F8F1ED);
  color: var(--primary-color, #8A6935);
  padding: 0.5rem 1.2rem;
  border-radius: 50px;
  font-size: 0.85rem;
  font-weight: 600;
  display: inline-block;
}

.intro-title {
  font-family: var(--font-heading);
  font-size: 2.2rem;
  font-weight: 800;
  color: var(--neutral-dark, #2B2A27);
}

.highlighted-text {
  color: var(--primary-color, #8A6935);
}

.intro-desc {
  font-size: 1rem;
  max-width: 600px;
}

.no-certificates-card {
  border: 1px solid rgba(196, 164, 108, 0.08);
}

.empty-icon-wrapper {
  width: 70px;
  height: 70px;
  background-color: var(--neutral-light, #F8F1ED);
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
}

.max-w-400 {
  max-width: 400px;
}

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

.course-title {
  font-size: 1.2rem;
  line-height: 1.4;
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

.student-name {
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
.border-gold-light {
  border-color: rgba(212, 175, 55, 0.3) !important;
}
</style>
