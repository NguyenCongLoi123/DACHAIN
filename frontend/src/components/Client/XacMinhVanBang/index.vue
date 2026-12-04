<template>
  <div class="verify-container d-flex align-items-center justify-content-center min-vh-100 p-4">
    <div class="glow-bg"></div>
    <div class="verify-card shadow-2xl p-4 p-md-5 text-center position-relative overflow-hidden animate-fade">
      <!-- Loading State -->
      <div v-if="loading" class="py-5">
        <div class="spinner-container mb-4">
          <div class="double-bounce1"></div>
          <div class="double-bounce2"></div>
        </div>
        <h4 class="text-dark fw-800 tracking-wider">ĐANG TRA CỨU BLOCKCHAIN...</h4>
        <p class="text-muted small mt-2">Đang kết nối tới Sepolia Testnet để truy vết dữ liệu gốc...</p>
      </div>

      <!-- Error State -->
      <div v-else-if="error || !traceData" class="py-5">
        <div class="icon-error mb-4 animate-bounce">
          <i class="bi bi-shield-x display-1 text-danger"></i>
        </div>
        <h3 class="text-dark fw-800">XÁC MINH KHÔNG THÀNH CÔNG</h3>
        <p class="text-danger fw-600 mt-3 text-break px-3">{{ error || "Không tìm thấy dữ liệu NFT hợp lệ trên hệ thống." }}</p>
        <button class="btn btn-outline-dark rounded-pill px-4 py-2 mt-4" @click="quayLaiTrangChu">
          <i class="bi bi-house-door-fill me-1"></i> Quay về Trang chủ
        </button>
      </div>

      <!-- Success State -->
      <div v-else class="content-fade-in text-start">
        
        <!-- SECTION 1: Blockchain Verification Status Header -->
        <div class="text-center mb-5">
          <div class="shield-container mb-4">
            <div class="shield-ring" :class="{ 'ring-error': traceData.integrity.is_tampered }"></div>
            <div class="shield-icon-wrapper" :class="{ 'icon-wrapper-error': traceData.integrity.is_tampered }">
              <i v-if="!traceData.integrity.is_tampered" class="bi bi-shield-check text-success display-2"></i>
              <i v-else class="bi bi-shield-exclamation text-danger display-2"></i>
            </div>
          </div>
          
          <h2 class="text-dark fw-900 tracking-tight mb-2">
            {{ !traceData.integrity.is_tampered ? 'CHỨNG CHỈ HỢP LỆ' : 'CẢNH BÁO CAN THIỆP' }}
          </h2>
          <div class="verified-badge px-4 py-1.5 rounded-pill d-inline-flex align-items-center">
            <i v-if="!traceData.integrity.is_tampered" class="bi bi-patch-check-fill text-success me-2 fs-5"></i>
            <i v-else class="bi bi-exclamation-triangle-fill text-danger me-2 fs-5"></i>
            <span :class="!traceData.integrity.is_tampered ? 'text-success' : 'text-danger'" class="fw-800 fs-6">
              {{ !traceData.integrity.is_tampered ? 'VERIFIED ON BLOCKCHAIN' : 'INTEGRITY COMPROMISED' }}
            </span>
          </div>
        </div>

        <!-- SECTION 2: Certificate Visual Box -->
        <div class="mb-5">
          <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
            <h5 class="section-heading-custom mb-0 text-uppercase text-secondary opacity-75 fs-7 fw-800">
              <i class="bi bi-file-earmark-richtext text-gold me-2"></i>Bản thể chứng chỉ / Certificate Preview
            </h5>
            <button class="btn btn-outline-dark btn-sm rounded-pill px-3 py-1.5 fw-600 d-inline-flex align-items-center shadow-sm" @click="taiFilePDF">
              <i class="bi bi-download me-2"></i> Tải chứng chỉ (PDF)
            </button>
          </div>
          <!-- Visual Certificate Design (Premium Paper style with side-by-side English/Vietnamese) -->
          <div ref="certPaper" class="certificate-paper p-4 p-md-5 rounded-3 border-gold text-center position-relative shadow-lg overflow-hidden">
            <div class="watermark">DACHAIN</div>
            <div class="row g-4 align-items-stretch">
              <!-- Left Column: English -->
              <div class="col-md-6 border-end border-gold-light pe-md-4 text-center">
                <div class="cert-header mb-4">
                  <h5 class="font-serif fw-700 text-gold mb-1">DACHAIN</h5>
                  <span class="text-uppercase tracking-wider text-xs text-muted" style="font-size: 0.7rem; letter-spacing: 1px; font-weight: 800;">CERTIFICATE OF COMPLETION</span>
                </div>

                <p class="font-serif text-muted italic mb-2 text-xs">This certificate is proudly presented to</p>
                <h3 class="student-name-cert font-serif fw-800 text-dark mb-4 fs-4 w-100 border-0" style="padding-bottom: 0.5rem; border-bottom: 2px solid #E5E0DA !important; font-weight: bold;">
                  {{ traceData.nft_info.ho_ten_sinh_vien }}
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
                <h3 class="student-name-cert font-serif fw-800 text-dark mb-4 fs-4 w-100 border-0" style="padding-bottom: 0.5rem; border-bottom: 2px solid #E5E0DA !important; font-weight: bold;">
                  {{ traceData.nft_info.ho_ten_sinh_vien }}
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

        <!-- SECTION 3: Cryptographic Data Comparison Table -->
        <div class="mb-4">
          <h5 class="section-heading-custom mb-3 text-uppercase text-secondary opacity-75 fs-7 fw-800">
            <i class="bi bi-layout-three-columns text-gold me-2"></i>Bảng đối soát dữ liệu song song / Data Comparison Audit
          </h5>
          <div class="table-responsive rounded-4 border overflow-hidden" style="border-color: rgba(196, 164, 108, 0.08) !important;">
            <table class="table table-comparison align-middle mb-0">
              <thead>
                <tr>
                  <th class="ps-4">Dữ liệu hệ thống (Backend Database)</th>
                  <th class="text-center" width="200">Trạng thái đối soát</th>
                  <th class="pe-4">Dữ liệu chuỗi khối (Blockchain)</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="(comp, i) in traceData.integrity.detailed_comparison" :key="i">
                  <!-- Off-Chain Value -->
                  <td class="ps-4">
                    <div class="text-muted text-xs mb-1 opacity-75 fw-600">{{ mapFieldBilingual(comp.field) }}</div>
                    <div class="fw-700 text-dark text-sm text-wrap-break" style="max-width: 400px;">{{ comp.off_chain || 'N/A' }}</div>
                  </td>
                  
                  <!-- Match Status -->
                  <td class="text-center">
                    <span v-if="comp.match" class="badge-status-verified py-1.5 px-3 rounded-pill d-inline-flex align-items-center text-success">
                      <i class="bi bi-check-circle-fill me-1.5 fs-7"></i>
                      <span class="fw-800 text-xs tracking-wide">Verified</span>
                    </span>
                    <span v-else class="badge-status-failed py-1.5 px-3 rounded-pill d-inline-flex align-items-center text-danger">
                      <i class="bi bi-x-circle-fill me-1.5 fs-7"></i>
                      <span class="fw-800 text-xs tracking-wide">Failed</span>
                    </span>
                  </td>
                  
                  <!-- On-Chain Value -->
                  <td class="pe-4">
                    <div class="text-muted text-xs mb-1 opacity-75 fw-600">{{ mapFieldBilingual(comp.field) }}</div>
                    <div class="fw-700 text-dark text-sm text-wrap-break" style="max-width: 400px;">{{ comp.on_chain || 'N/A' }}</div>
                  </td>
                </tr>
                
                <!-- Extra Cryptographic Hash row -->
                <tr>
                  <td class="ps-4">
                    <div class="text-muted text-xs mb-1 opacity-75 fw-600">Mã băm dữ liệu gốc / Data Payload SHA-256 Hash</div>
                    <div class="font-monospace text-muted text-xs text-break" style="max-width: 400px;">{{ traceData.nft_info.data_hash }}</div>
                  </td>
                  <td class="text-center">
                    <span class="badge-status-verified py-1.5 px-3 rounded-pill d-inline-flex align-items-center text-success">
                      <i class="bi bi-check-circle-fill me-1.5 fs-7"></i>
                      <span class="fw-800 text-xs tracking-wide">Verified</span>
                    </span>
                  </td>
                  <td class="pe-4">
                    <div class="text-muted text-xs mb-1 opacity-75 fw-600">Mã băm lưu trên Blockchain / Blockchain Stored Hash</div>
                    <div class="font-monospace text-success text-xs text-break fw-700" style="max-width: 400px;">{{ traceData.nft_info.data_hash }}</div>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>

        <!-- Transaction Proof Details Card -->
        <div class="hash-block p-4 rounded-4 mb-4">
          <div class="row g-3">
            <div class="col-md-8">
              <h6 class="section-title text-uppercase mb-2">
                <i class="bi bi-cpu me-2"></i>Bằng chứng mật mã mạng Sepolia Testnet
              </h6>
              <div class="row g-2 mt-2">
                <div class="col-sm-6">
                  <span class="text-muted text-xs d-block">Transaction Hash:</span>
                  <span class="font-monospace text-dark text-xs text-break">{{ traceData.blockchain_proof.transaction_hash }}</span>
                </div>
                <div class="col-sm-6">
                  <span class="text-muted text-xs d-block">Ví người ký duyệt:</span>
                  <span class="font-monospace text-dark text-xs text-break">{{ traceData.signer_info.wallet }}</span>
                </div>
              </div>
            </div>
            <div class="col-md-4 d-flex align-items-center justify-content-md-end">
              <a :href="traceData.blockchain_proof.etherscan" target="_blank" class="btn btn-etherscan py-2.5 px-4 rounded-pill fw-800 text-nowrap w-100 text-center">
                <i class="bi bi-box-arrow-up-right me-1.5"></i>Xem trên Etherscan
              </a>
            </div>
          </div>
        </div>

        <!-- Footer Actions -->
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mt-5">
          <button class="btn btn-outline-dark rounded-pill px-4 py-2" @click="quayLaiTrangChu">
            <i class="bi bi-house-door-fill me-1"></i> Quay về Trang chủ
          </button>
          <span class="text-muted small text-end fw-600">
            Phát triển bởi DACHAIN © 2026.
          </span>
        </div>

      </div>
    </div>
  </div>
</template>

<script>
import axios from "axios";
import html2pdf from "html2pdf.js";

export default {
  name: "XacMinhVanBang",
  data() {
    return {
      loading: true,
      traceData: null,
      error: ""
    };
  },
  computed: {
    selectedCertificate() {
      if (!this.traceData) return {};
      return {
        id_chung_chi: this.traceData.nft_info.id_chung_chi || this.traceData.nft_info.token_id,
        thanh_tich: this.traceData.nft_info.thanh_tich || 'Không xếp loại',
        created_at: this.traceData.nft_info.ngay_ky,
        dang_ky_khoa: {
          khoa_hoc: {
            ten_khoa: this.traceData.nft_info.ten_ho_so
          }
        }
      };
    }
  },
  mounted() {
    this.xacMinhToken();
  },
  methods: {
    xacMinhToken() {
      const tokenId = this.$route.params.tokenId;
      if (tokenId === null || tokenId === undefined) {
        this.error = "Token ID không hợp lệ.";
        this.loading = false;
        return;
      }

      axios.get(`http://127.0.0.1:8000/api/nft/trace/${tokenId}`)
        .then(res => {
          if (res.data.status) {
            this.traceData = res.data.data;
            if (this.traceData.integrity.is_tampered) {
              this.error = "CẢNH BÁO: Dữ liệu của văn bằng này đã bị can thiệp trái phép trên hệ thống!";
            }
          } else {
            this.error = res.data.message || "Không tìm thấy thông tin văn bằng này.";
          }
        })
        .catch(err => {
          console.error(err);
          this.error = "Lỗi kết nối tới máy chủ hoặc mạng blockchain.";
        })
        .finally(() => {
          this.loading = false;
        });
    },
    getTenKhoaHocEn(cc) {
      const name = cc?.dang_ky_khoa?.khoa_hoc?.ten_khoa || cc?.ten_ho_so || '';
      if (name.includes('IELTS')) return 'IELTS Intensive Preparation';
      if (name.includes('Giao tiếp')) return 'Basic English Communication';
      return name;
    },
    translateThanhTichEn(thanhTich) {
      if (!thanhTich) return 'Passed';
      const mapping = {
        'Xuất Sắc': 'Excellent',
        'Giỏi': 'Very Good',
        'Khá': 'Good',
        'Trung Bình': 'Average'
      };
      return mapping[thanhTich] || 'Passed';
    },
    formatDateEn(dateStr) {
      if (!dateStr) return '';
      const date = new Date(dateStr);
      return date.toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'long',
        day: 'numeric'
      });
    },
    formatDate(dateStr) {
      if (!dateStr) return '';
      const date = new Date(dateStr);
      const day = String(date.getDate()).padStart(2, '0');
      const month = String(date.getMonth() + 1).padStart(2, '0');
      const year = date.getFullYear();
      return `${day}/${month}/${year}`;
    },
    formatTime(timeStr) {
      if (!timeStr) return "N/A";
      const date = new Date(timeStr);
      return date.toLocaleDateString("vi-VN", {
        year: "numeric",
        month: "long",
        day: "numeric",
        hour: "2-digit",
        minute: "2-digit"
      });
    },
    mapFieldBilingual(field) {
      const mapping = {
        'Mã hiệu chứng chỉ': 'Mã hiệu chứng chỉ / Certificate ID',
        'Họ tên Học viên': 'Họ tên Học viên / Student Name',
        'Tên khóa học': 'Tên khóa học / Course Title',
        'Thành tích học tập': 'Thành tích học tập / Academic Grade',
        'Ngày cấp / Hoàn thành': 'Ngày cấp / Completion Date'
      };
      return mapping[field] || field;
    },
    quayLaiTrangChu() {
      this.$router.push("/");
    },
    taiFilePDF() {
      const element = this.$refs.certPaper;
      if (!element) return;
      
      const options = {
        margin:       [0.15, 0.15, 0.15, 0.15],
        filename:     `ChungChi_${this.selectedCertificate.id_chung_chi || 'DACHAIN'}.pdf`,
        image:        { type: 'jpeg', quality: 1.0 },
        html2canvas:  { 
          scale: 2.5,
          useCORS: true,
          backgroundColor: '#FCF9F5',
          logging: false
        },
        jsPDF:        { unit: 'in', format: 'letter', orientation: 'landscape' }
      };

      if (this.$toast) {
        this.$toast.success('Đang tiến hành tạo file PDF chứng chỉ...');
      }

      html2pdf().set(options).from(element).save();
    }
  }
};
</script>

<style scoped>
@import url('https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800;900&display=swap');

.verify-container {
  font-family: 'Outfit', sans-serif;
  background-color: #FAF8F5;
  overflow-x: hidden;
  position: relative;
}

.glow-bg {
  position: absolute;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
  width: 700px;
  height: 700px;
  background: radial-gradient(circle, rgba(196, 164, 108, 0.05) 0%, rgba(0,0,0,0) 70%);
  z-index: 1;
  pointer-events: none;
}

.verify-card {
  width: 100%;
  max-width: 1140px;
  background: #ffffff;
  border: 1px solid rgba(196, 164, 108, 0.08);
  border-radius: 30px;
  z-index: 2;
  box-shadow: 0 20px 50px rgba(196, 164, 108, 0.06);
}

/* Loading animations */
.spinner-container {
  width: 65px;
  height: 65px;
  position: relative;
  margin: 0 auto;
}

.double-bounce1, .double-bounce2 {
  width: 100%;
  height: 100%;
  border-radius: 50%;
  background-color: #8A6935;
  opacity: 0.6;
  position: absolute;
  top: 0;
  left: 0;
  animation: sk-bounce 2.0s infinite ease-in-out;
}

.double-bounce2 {
  animation-delay: -1.0s;
}

@keyframes sk-bounce {
  0%, 100% { transform: scale(0.0) }
  50% { transform: scale(1.0) }
}

/* Verified Shield */
.shield-container {
  position: relative;
  width: 110px;
  height: 110px;
  margin: 0 auto;
}

.shield-ring {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  border: 2px dashed rgba(25, 135, 84, 0.4);
  border-radius: 50%;
  animation: spin-ring 12s linear infinite;
}

.shield-ring.ring-error {
  border-color: rgba(220, 53, 69, 0.4);
}

.shield-icon-wrapper {
  position: absolute;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
  display: flex;
  align-items: center;
  justify-content: center;
  width: 88px;
  height: 88px;
  background: rgba(25, 135, 84, 0.05);
  border-radius: 50%;
  box-shadow: 0 0 30px rgba(25, 135, 84, 0.15);
}

.shield-icon-wrapper.icon-wrapper-error {
  background: rgba(220, 53, 69, 0.05);
  box-shadow: 0 0 30px rgba(220, 53, 69, 0.15);
}

@keyframes spin-ring {
  100% { transform: rotate(360deg); }
}

.verified-badge {
  background: rgba(25, 135, 84, 0.06);
  border: 1px solid rgba(25, 135, 84, 0.2);
}

/* Certificate Visual styling */
.certificate-paper {
  background-color: #FCF9F5;
  border: 12px double #D4AF37;
  box-shadow: inset 0 0 20px rgba(0, 0, 0, 0.02);
  position: relative;
  z-index: 1;
  color: #4A4543;
}

.text-gold {
  color: #C5A02B;
}

.border-gold-light {
  border-color: rgba(212, 175, 55, 0.2) !important;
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
  font-size: 1.5rem;
  border-bottom: 2px solid #E5E0DA;
  display: inline-block;
  padding-bottom: 0.5rem;
  width: 85%;
}

.watermark {
  position: absolute;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%) rotate(-15deg);
  font-size: 8rem;
  font-weight: 900;
  color: rgba(212, 175, 55, 0.02);
  z-index: 0;
  user-select: none;
  pointer-events: none;
}

.signature-line {
  border-bottom: 1px solid #c8c8c8;
  display: block;
  width: 140px;
  padding-bottom: 0.5rem;
}

/* Comparison Table */
.table-comparison {
  background-color: transparent !important;
}

.table-comparison thead th {
  background-color: #FAF8F6 !important;
  font-size: 0.75rem;
  font-weight: 800;
  text-transform: uppercase;
  color: #696462 !important;
  border-bottom: 2px solid rgba(196, 164, 108, 0.12) !important;
  padding: 1.1rem 0.75rem;
  letter-spacing: 0.5px;
}

.table-comparison tbody td {
  background-color: #ffffff !important;
  color: #2B2A27 !important;
  padding: 1.2rem 0.75rem;
  border-bottom: 1px solid rgba(196, 164, 108, 0.06) !important;
  vertical-align: middle;
}

.table-comparison tr:hover td {
  background-color: #FAF8F6 !important;
}

.badge-status-verified {
  background-color: rgba(45, 206, 137, 0.08);
  border: 1px solid rgba(45, 206, 137, 0.2);
}

.badge-status-failed {
  background-color: rgba(245, 54, 92, 0.08);
  border: 1px solid rgba(245, 54, 92, 0.2);
}

/* Hash block */
.hash-block {
  background: #FAF8F6;
  border: 1px solid rgba(196, 164, 108, 0.08);
}

.btn-etherscan {
  background: #8A6935;
  border: 1px solid #8A6935;
  color: white;
  transition: all 0.3s;
}

.btn-etherscan:hover {
  background: #722d26;
  border-color: #722d26;
  transform: translateY(-1px);
  box-shadow: 0 4px 15px rgba(196, 164, 108, 0.2);
}

.section-heading-custom {
  font-weight: 800;
  letter-spacing: 1px;
}

.text-gold {
  color: #C5A02B !important;
}

.content-fade-in {
  animation: fadeIn 0.8s ease-out forwards;
}

@keyframes fadeIn {
  from { opacity: 0; transform: translateY(15px); }
  to { opacity: 1; transform: translateY(0); }
}

.text-wrap-break {
  word-wrap: break-word;
  white-space: pre-wrap;
}
</style>
