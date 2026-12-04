<template>
  <div class="nft-management container-fluid py-4">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
      <div>
        <h4 class="fw-800 text-dark mb-1" style="font-weight: bold;">Quản lý Blockchain & NFT</h4>
        <p class="text-muted text-sm mb-0">Giám sát toàn bộ chứng chỉ đã được đúc và thực hiện truy vết đối soát tính toàn vẹn on-chain.</p>
      </div>
    </div>

    <!-- Filter & Search Panel -->
    <div class="filter-panel mb-4 p-3 bg-white rounded-4 shadow-sm border border-light">
      <div class="row align-items-center justify-content-between g-3">
        <!-- Search Input -->
        <div class="col-md-6 col-lg-4">
          <div class="search-box-pill px-3 py-1-5 d-flex align-items-center">
            <i class="bi bi-search text-muted me-2"></i>
            <input 
              v-model="searchQuery" 
              type="text" 
              class="search-input border-0 bg-transparent text-sm w-100 outline-none" 
              placeholder="Tìm kiếm theo tên học viên hoặc mã..."
            />
            <button v-if="searchQuery" class="clear-btn border-0 bg-transparent text-muted p-0 lh-1" @click="searchQuery = ''">
              <i class="bi bi-x-circle-fill"></i>
            </button>
          </div>
        </div>
        
        <!-- Status Dropdown & Sorting & Actions -->
        <div class="col-md-6 col-lg-6 d-flex align-items-center gap-2 justify-content-md-end flex-wrap">
          <select v-model="loc.trang_thai" @change="layDanhSach" class="form-select rounded-pill text-sm px-3 select-custom" style="width: auto; min-width: 200px;">
            <option value="">Tất cả trạng thái</option>
            <option value="1">Đúc thành công (Active)</option>
            <option value="3">Đang chờ xác nhận</option>
            <option value="2">Giao dịch thất bại</option>
            <option value="4">Đã thu hồi (Burned)</option>
          </select>
          
          <select v-model="kieuSapXep" class="form-select rounded-pill text-sm px-3 select-custom" style="width: auto; min-width: 120px;">
            <option value="newest">Mới nhất</option>
            <option value="oldest">Cũ nhất</option>
          </select>
          
          <button class="refresh-btn d-flex align-items-center justify-content-center" title="Tải lại danh sách" @click="layDanhSach">
            <i class="bi bi-arrow-clockwise"></i>
          </button>
        </div>
      </div>
    </div>

    <!-- Data Table Card -->
    <div class="content-card">
      <div v-if="dangTai" class="text-center py-5">
        <div class="spinner-border text-rose" role="status">
          <span class="visually-hidden">Đang tải...</span>
        </div>
        <p class="text-muted text-sm mt-2">Đang tải dữ liệu Blockchain...</p>
      </div>
      
      <div v-else class="table-container-outer">
        <div class="table-responsive scrollbar-thin">
          <table class="table table-custom align-middle mb-0">
            <thead>
              <tr>
                <th width="60">STT</th>
                <th>Token ID</th>
                <th>Học viên</th>
                <th>Mã hồ sơ / Khóa học</th>
                <th>Data Hash</th>
                <th class="text-center">Tình trạng</th>
                <th>Cập nhật gần nhất</th>
                <th class="text-end px-4">Hành động</th>
              </tr>
            </thead>
            <tbody>
              <tr v-if="filteredDanhSach.length === 0">
                <td colspan="8" class="text-center py-5">
                  <div class="empty-state py-4">
                    <i class="bi bi-patch-exclamation d-block mb-3 text-muted opacity-25" style="font-size: 3.5rem"></i>
                    <span class="text-muted fw-600">Không tìm thấy dữ liệu chứng chỉ NFT nào phù hợp.</span>
                  </div>
                </td>
              </tr>
              <tr v-else v-for="(item, index) in filteredDanhSach" :key="item.id">
                <td>
                  <span class="text-secondary text-sm fw-600">{{ (page - 1) * 10 + index + 1 }}</span>
                </td>
                <td>
                  <span v-if="item.token_id !== null" class="badge-code font-monospace">#{{ item.token_id }}</span>
                  <span v-else class="text-muted italic small">Đang chờ đúc...</span>
                </td>
                <td>
                  <div class="d-flex align-items-center gap-2">
                    <div class="avatar-thumbnail rounded-circle overflow-hidden border" style="width: 32px; height: 32px; flex-shrink: 0;" v-if="item.nftable?.sinh_vien?.hinh_anh">
                      <img :src="item.nftable.sinh_vien.hinh_anh" alt="avatar" style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                    <div class="avatar-thumbnail rounded-circle d-flex align-items-center justify-content-center bg-rose-subtle text-rose fw-800 text-xs" style="width: 32px; height: 32px; flex-shrink: 0;" v-else>
                      {{ lay_ky_tu_dau(item.nftable?.sinh_vien?.ho_ten) }}
                    </div>
                    <div>
                      <span class="text-sm fw-700 text-dark d-block">{{ item.nftable?.sinh_vien?.ho_ten || 'N/A' }}</span>
                      <span class="text-xs text-muted d-block">{{ item.nftable?.sinh_vien?.ma_sinh_vien || 'N/A' }}</span>
                    </div>
                  </div>
                </td>
                <td>
                  <div class="fw-700 text-dark text-sm">{{ item.chung_chi?.dang_ky_khoa?.khoa_hoc?.ten_khoa || 'N/A' }}</div>
                  <div class="small text-muted font-monospace text-xs">{{ item.chung_chi?.id_chung_chi || 'N/A' }}</div>
                </td>
                <td>
                  <span class="badge-code font-monospace">
                    {{ item.hash_du_lieu ? item.hash_du_lieu.substring(0, 12) + '...' : 'N/A' }}
                  </span>
                </td>
                <td class="text-center">
                  <span :class="['custom-badge', layTrangThaiClass(item.trang_thai)]">
                    {{ layTenTrangThai(item.trang_thai) }}
                  </span>
                </td>
                <td class="text-xs text-secondary fw-600">
                  {{ formatTime(item.updated_at) }}
                </td>
                <td class="text-end px-4">
                  <div class="d-flex justify-content-end gap-2">
                    <button class="action-btn text-primary" title="Lịch sử giao dịch" @click="moModalHistory(item)">
                      <i class="bi bi-clock-history"></i>
                    </button>
                    <button class="action-btn" style="color: #8A6935 !important;" title="Truy vết đối soát" @click="moModalTrace(item)">
                      <i class="bi bi-patch-check-fill"></i>
                    </button>
                    <a v-if="item.tx_hash_thanh_cong"
                       :href="'https://sepolia.etherscan.io/tx/' + item.tx_hash_thanh_cong" target="_blank"
                       class="action-btn text-dark" title="Xem trên Etherscan">
                      <i class="bi bi-box-arrow-up-right"></i>
                    </a>
                    <button v-if="item.trang_thai === 1" class="action-btn text-info" title="Xem mã QR"
                      @click="moModalQR(item)">
                      <i class="bi bi-qr-code"></i>
                    </button>
                    <button v-if="item.trang_thai === 1" class="action-btn text-danger" title="Thu hồi văn bằng"
                      @click="moModalThuHoi(item)">
                      <i class="bi bi-arrow-counterclockwise"></i>
                    </button>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- Pagination Footer -->
      <div class="table-footer d-flex flex-column flex-md-row justify-content-between align-items-center p-3 border-top"
        v-if="total > 0">
        <span class="small text-muted fw-600">Hiển thị {{ filteredDanhSach.length }} / {{ total }} bản ghi</span>
        <nav>
          <ul class="pagination pagination-sm m-0 gap-1">
            <li class="page-item" :class="{ disabled: page === 1 }">
              <a class="page-link border-0 rounded-circle" href="#" @click.prevent="page--; layDanhSach()">
                <i class="bi bi-chevron-left"></i>
              </a>
            </li>
            <li class="page-item" :class="{ disabled: !hasMore }">
              <a class="page-link border-0 rounded-circle" href="#" @click.prevent="page++; layDanhSach()">
                <i class="bi bi-chevron-right"></i>
              </a>
            </li>
          </ul>
        </nav>
      </div>
    </div>

    <!-- Modals -->
    <ModalQR ref="modalQR" :item="selectedItem" />

    <!-- Traceability Modal -->
    <div class="modal fade" id="modalTrace" tabindex="-1" ref="modalTraceEle">
      <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg overflow-hidden" style="border-radius: 20px;">
          <div class="modal-header border-0 text-white p-4" style="background-color: #8A6935 !important;">
            <h5 class="modal-title fw-800">Đối soát & Truy vết NFT</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body p-4">
            <div v-if="dangTaiTrace" class="text-center py-5">
              <div class="spinner-border" style="color: #8A6935 !important;" role="status"></div>
              <p class="mt-3 text-muted fw-600">Đang truy vết dữ liệu Blockchain...</p>
            </div>
            <div v-else-if="traceData" class="row g-4">
              <!-- Left Signer -->
              <div class="col-md-5">
                <h6 class="fw-800 small text-uppercase mb-3" style="color: #8A6935 !important;">Người ký duyệt</h6>
                <div class="p-3 border rounded-4 text-center bg-light-subtle mb-3">
                  <div class="avatar-holder mx-auto mb-3">
                    <i class="bi bi-person-badge display-4" style="color: #8A6935 !important;"></i>
                  </div>
                  <h5 class="fw-800 text-dark mb-1">{{ traceData.signer_info.name }}</h5>
                  <div class="badge px-3 rounded-pill mb-2" style="background-color: rgba(196, 164, 108, 0.08) !important; color: #8A6935 !important;">{{ traceData.signer_info.position }}</div>
                </div>
                <div class="mb-3">
                  <label class="small text-muted fw-700 text-uppercase d-block mb-1">Địa chỉ ví người ký</label>
                  <div class="text-truncate px-2 py-1 bg-dark text-white-50 rounded-2 small font-monospace">{{ traceData.signer_info.wallet }}</div>
                </div>
              </div>

              <!-- Right Proof -->
              <div class="col-md-7">
                <h6 class="text-primary fw-800 small text-uppercase mb-3">Bằng chứng Blockchain</h6>
                <div class="p-3 border rounded-4 bg-white mb-3">
                  <div class="d-flex justify-content-between mb-2 border-bottom pb-2">
                    <span class="text-muted fw-600">Loại hồ sơ</span>
                    <span class="fw-800 text-dark">Chứng chỉ</span>
                  </div>
                  <div class="d-flex justify-content-between mb-2 border-bottom pb-2">
                    <span class="text-muted fw-600">Token ID</span>
                    <span class="badge-token">#{{ traceData.nft_info.token_id }}</span>
                  </div>
                  <div class="d-flex justify-content-between mb-2 border-bottom pb-2">
                    <span class="text-muted fw-600">Học viên</span>
                    <span class="fw-800 text-dark">{{ traceData.nft_info.ho_ten_sinh_vien }}</span>
                  </div>
                  <div class="d-flex justify-content-between mb-2 border-bottom pb-2">
                    <span class="text-muted fw-600">Khóa học</span>
                    <span class="fw-800 text-dark text-truncate ms-2" style="max-width: 200px;">{{ traceData.nft_info.ten_ho_so }}</span>
                  </div>
                  <div class="d-flex justify-content-between border-bottom pb-2 mb-2">
                    <span class="text-muted fw-600">Mạng lưới</span>
                    <span class="fw-800 text-success">{{ traceData.blockchain_proof.network }}</span>
                  </div>
                </div>
                
                <!-- Integrity Alert -->
                <div v-if="traceData.integrity.is_tampered" class="alert alert-danger border-0 rounded-4 py-3 small shadow-sm">
                  <div class="d-flex align-items-center">
                    <i class="bi bi-exclamation-octagon-fill me-2 fs-4 text-danger"></i>
                    <div>
                      <strong class="d-block">PHÁT HIỆN SAI LỆCH DỮ LIỆU!</strong>
                      Dữ liệu trên máy chủ đã bị thay đổi và không khớp với dấu vân tay mã băm được lưu trữ trên Blockchain.
                    </div>
                  </div>
                </div>
                <div v-else class="alert alert-success border-0 rounded-4 py-3 small shadow-sm">
                  <div class="d-flex align-items-center">
                    <i class="bi bi-shield-check-fill me-2 fs-4 text-success"></i>
                    <div>
                      <strong class="d-block">XÁC MINH TOÀN VẸN THÀNH CÔNG</strong>
                      Dữ liệu khớp tuyệt đối với mã băm gốc lưu trữ trên Blockchain.
                    </div>
                  </div>
                </div>

                <div class="mt-4 d-flex gap-2">
                  <a :target="_blank" :href="traceData.blockchain_proof.etherscan" class="btn btn-dark flex-fill fw-700 rounded-pill py-2">Etherscan</a>
                  <button class="btn btn-light border flex-fill fw-700 rounded-pill py-2" data-bs-dismiss="modal">Đóng</button>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- History Modal -->
    <div class="modal fade" id="modalHistory" tabindex="-1" ref="modalHistoryEle">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg overflow-hidden" style="border-radius: 20px;">
          <div class="modal-header border-0 text-white p-4" style="background-color: #8A6935 !important;">
            <h5 class="modal-title fw-800">Lịch sử giao dịch</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body p-4" v-if="selectedItem">
            <div class="timeline">
              <div v-for="(log, lIdx) in selectedItem.lich_su_giao_dichs" :key="lIdx" class="d-flex gap-3 mb-4">
                <div class="flex-shrink-0">
                  <div class="rounded-pill p-1" style="width: 10px; height: 10px; margin-top: 6px; background-color: #8A6935 !important;"></div>
                </div>
                <div>
                  <div class="fw-800 small text-uppercase" style="color: #8A6935 !important;">{{ log.hanh_dong }}</div>
                  <div class="small text-muted">{{ formatTime(log.created_at) }}</div>
                  <div class="mt-1 p-2 bg-light rounded-3 small text-break font-monospace opacity-75 border">
                    TX: {{ log.transaction_hash }}
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Revoke Modal -->
    <div class="modal fade" id="modalRevoke" tabindex="-1" ref="modalRevokeEle">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg overflow-hidden" style="border-radius: 20px;">
          <div class="modal-header border-0 text-white p-4" style="background-color: #8A6935 !important;">
            <h5 class="modal-title fw-800">Xác nhận Thu hồi chứng chỉ</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body p-4" v-if="selectedItem">
            <div class="alert alert-danger border-0 small mb-4 shadow-sm">
              <i class="bi bi-exclamation-triangle-fill me-2"></i>
              Cảnh báo: Hành động này sẽ thực hiện hủy bỏ (burn) Token NFT trên Blockchain Sepolia và mở khóa chứng chỉ ở hệ thống.
            </div>

            <div class="mb-3">
              <label class="form-label fw-700 small opacity-50">LÝ DO THU HỒI</label>
              <textarea class="form-control flux-input" v-model="reasonRevoke" rows="4"
                placeholder="Nhập lý do chi tiết (tối thiểu 5 ký tự)..."></textarea>
            </div>

            <div class="d-flex gap-2">
              <button class="btn flex-fill fw-800 rounded-pill py-2 text-white" @click="xuLyThuHoi"
                style="background-color: #8A6935 !important; border-color: #8A6935 !important; box-shadow: 0 4px 12px rgba(196, 164, 108, 0.2) !important;"
                :disabled="dangTaiRevoke || reasonRevoke.length < 5">
                <span v-if="dangTaiRevoke" class="spinner-border spinner-border-sm me-2"></span>
                XÁC NHẬN THU HỒI
              </button>
              <button class="btn btn-light border flex-fill fw-800 rounded-pill py-2" data-bs-dismiss="modal">HỦY</button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import baseRequestAdmin from "../../../core/baseRequestAdmin";
import ModalQR from "../../Common/ModalQR.vue";
import axios from "axios";

export default {
  name: "NftManagement",
  components: {
    ModalQR
  },
  data() {
    return {
      danhSach: [],
      searchQuery: '',
      loc: {
        trang_thai: ''
      },
      page: 1,
      total: 0,
      kieuSapXep: 'newest',
      hasMore: false,
      dangTai: false,
      selectedItem: null,
      traceData: null,
      dangTaiTrace: false,
      modalTrace: null,
      modalHistory: null,
      modalRevoke: null,
      reasonRevoke: '',
      dangTaiRevoke: false
    };
  },
  computed: {
    filteredDanhSach() {
      const q = this.searchQuery.toLowerCase().trim();
      if (!q) return this.danhSach;
      return this.danhSach.filter(item => {
        const hoTen = (item.nftable?.sinh_vien?.ho_ten || '').toLowerCase();
        const maSV = (item.nftable?.sinh_vien?.ma_sinh_vien || '').toLowerCase();
        const tenKhoa = (item.chung_chi?.dang_ky_khoa?.khoa_hoc?.ten_khoa || '').toLowerCase();
        const code = (item.chung_chi?.id_chung_chi || '').toLowerCase();
        return hoTen.includes(q) || maSV.includes(q) || tenKhoa.includes(q) || code.includes(q);
      });
    }
  },
  watch: {
    kieuSapXep() {
      this.layDanhSach();
    }
  },
  mounted() {
    this.layDanhSach();
    if (window.bootstrap) {
      this.modalTrace = new window.bootstrap.Modal(this.$refs.modalTraceEle);
      this.modalHistory = new window.bootstrap.Modal(this.$refs.modalHistoryEle);
      this.modalRevoke = new window.bootstrap.Modal(this.$refs.modalRevokeEle);
    }
  },
  methods: {
    layDanhSach() {
      this.dangTai = true;
      baseRequestAdmin.get(`nft/get-data`, {
        params: {
          page: this.page,
          status: this.loc.trang_thai,
          sort_order: this.kieuSapXep,
          limit: 10
        }
      })
      .then(res => {
        let responsePayload = res.data ? res.data : res;
        if (responsePayload.status || responsePayload.data) {
          const rawData = responsePayload.data;
          if (rawData && rawData.data && Array.isArray(rawData.data)) {
            this.danhSach = rawData.data;
            this.total = rawData.total;
            this.hasMore = rawData.next_page_url ? true : false;
          } else if (Array.isArray(rawData)) {
            this.danhSach = rawData;
            this.total = rawData.length;
            this.hasMore = false;
          } else {
            this.danhSach = [];
          }
        } else {
          this.$toast.error("Không thể lấy danh sách NFT.");
        }
      })
      .catch(err => {
        console.error(err);
        this.$toast.error("Lỗi kết nối máy chủ.");
      })
      .finally(() => {
        this.dangTai = false;
      });
    },
    layTenTrangThai(st) {
      if (st === 0) return 'Chờ ký';
      if (st === 1) return 'Hoạt động (Active)';
      if (st === 2) return 'Thất bại';
      if (st === 3) return 'Đang đúc...';
      if (st === 4) return 'Đã thu hồi';
      return 'Không xác định';
    },
    layTrangThaiClass(st) {
      if (st === 1) return 'badge-status-success';
      if (st === 3) return 'badge-status-warning animation-pulse';
      if (st === 2) return 'badge-status-danger';
      if (st === 4) return 'badge-status-neutral border-warning';
      return 'badge-status-neutral';
    },
    formatTime(time) {
      if (!time) return 'N/A';
      return new Date(time).toLocaleString('vi-VN');
    },
    lay_ky_tu_dau(name) {
      if (!name) return "";
      const words = name.split(" ");
      return words[words.length - 1].charAt(0).toUpperCase();
    },
    moModalHistory(item) {
      this.selectedItem = item;
      this.modalHistory.show();
    },
    moModalQR(item) {
      this.selectedItem = item;
      this.$refs.modalQR.show();
    },
    moModalTrace(item) {
      if (item.token_id === null || item.token_id === undefined) {
        this.$toast.warning("Hồ sơ chưa được cấp Token ID.");
        return;
      }
      this.dangTaiTrace = true;
      this.traceData = null;
      this.modalTrace.show();

      axios.get(`http://127.0.0.1:8000/api/nft/trace/${item.token_id}`)
        .then(res => {
          if (res.data.status) {
            this.traceData = res.data.data;
          } else {
            this.$toast.error(res.data.message || "Không thể truy vết.");
            this.modalTrace.hide();
          }
        })
        .catch(err => {
          console.error(err);
          this.$toast.error("Lỗi khi truy vết blockchain.");
          this.modalTrace.hide();
        })
        .finally(() => {
          this.dangTaiTrace = false;
        });
    },
    moModalThuHoi(item) {
      this.selectedItem = item;
      this.reasonRevoke = '';
      this.modalRevoke.show();
    },
    xuLyThuHoi() {
      if (!this.reasonRevoke || this.reasonRevoke.length < 5) {
        this.$toast.warning("Lý do thu hồi phải có ít nhất 5 ký tự.");
        return;
      }

      this.dangTaiRevoke = true;
      baseRequestAdmin.post(`nft/revoke`, {
        nft_van_bang_id: this.selectedItem.id,
        reason: this.reasonRevoke
      })
      .then(res => {
        if (res.data.status) {
          this.$toast.success(res.data.message);
          this.modalRevoke.hide();
          this.layDanhSach();
        } else {
          this.$toast.error(res.data.message);
        }
      })
      .catch(err => {
        console.error(err);
        this.$toast.error("Lỗi khi gửi lệnh thu hồi.");
      })
      .finally(() => {
        this.dangTaiRevoke = false;
      });
    }
  }
};
</script>

<style scoped>
@import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

.nft-management {
  font-family: 'Plus Jakarta Sans', sans-serif;
}

.fw-800 { font-weight: 800; }
.fw-700 { font-weight: 700; }
.fw-600 { font-weight: 600; }

.text-primary-color { color: #8A6935; }
.text-rose { color: #8A6935; }
.text-rose-dark { color: #71552D; }
.bg-rose { background-color: #8A6935; }
.bg-rose-subtle { background: rgba(196, 164, 108, 0.08); }

/* Search Box Pill */
.search-box-pill {
  background-color: #FAF8F6;
  border: 1px solid rgba(196, 164, 108, 0.08);
  border-radius: 50px;
  transition: all 0.3s ease;
  height: 42px;
}

.search-box-pill:focus-within {
  background-color: #ffffff;
  border-color: #8A6935;
  box-shadow: 0 8px 25px rgba(196, 164, 108, 0.06);
}

.search-input {
  outline: none;
  font-size: 0.85rem;
  color: #4A4543;
}

.search-input::placeholder {
  color: #b0b4be;
}

.clear-btn {
  transition: color 0.2s ease;
}
.clear-btn:hover {
  color: #8A6935 !important;
}

/* Custom dropdown filter */
.select-custom {
  background-color: #FAF8F6;
  border-color: rgba(196, 164, 108, 0.08) !important;
  color: #4A4543;
  font-weight: 600;
  transition: all 0.2s ease;
  height: 42px;
}

.select-custom:focus {
  background-color: #ffffff;
  border-color: #8A6935 !important;
  box-shadow: 0 0 0 3px rgba(196, 164, 108, 0.08);
}

.refresh-btn {
  width: 42px;
  height: 42px;
  border-radius: 50%;
  background-color: #FAF8F6;
  border: 1px solid rgba(196, 164, 108, 0.08);
  color: #67748e;
  cursor: pointer;
  transition: all 0.2s ease;
  padding: 0;
  font-size: 1.1rem;
  flex-shrink: 0;
}

.refresh-btn:hover {
  background-color: #F8F1ED;
  color: #8A6935;
  border-color: rgba(196, 164, 108, 0.15);
}

/* Content Card Table */
.content-card {
  background: #ffffff;
  border-radius: 1.25rem;
  padding: 1.5rem;
  box-shadow: 0 10px 30px rgba(196, 164, 108, 0.015);
  border: 1px solid rgba(196, 164, 108, 0.05);
}

.table-container-outer {
  position: relative;
}

.table-custom thead th {
  font-size: 0.75rem;
  font-weight: 800;
  text-transform: uppercase;
  color: #8c909a;
  border-bottom: 2px solid rgba(196, 164, 108, 0.06);
  padding: 1.1rem 0.75rem;
  letter-spacing: 0.5px;
  white-space: nowrap;
}

.table-custom tbody td {
  padding: 1.1rem 0.75rem;
  border-bottom: 1px solid rgba(196, 164, 108, 0.04);
  white-space: nowrap;
}

.badge-code {
  background-color: #F8F1ED;
  color: #8A6935;
  border: 1px solid rgba(196, 164, 108, 0.06);
  border-radius: 8px;
  padding: 0.25rem 0.5rem;
  font-size: 0.8rem;
  font-weight: 700;
}

/* Scrollbar thin */
.scrollbar-thin::-webkit-scrollbar {
  height: 6px;
}
.scrollbar-thin::-webkit-scrollbar-track {
  background: #FAF8F6;
  border-radius: 10px;
}
.scrollbar-thin::-webkit-scrollbar-thumb {
  background: #EBE2D6;
  border-radius: 10px;
}
.scrollbar-thin::-webkit-scrollbar-thumb:hover {
  background: #8A6935;
}

/* Action button icons */
.action-btn {
  width: 32px;
  height: 32px;
  border-radius: 8px;
  background-color: #FAF8F6;
  border: none;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  transition: all 0.2s ease;
  padding: 0;
}

.action-btn:hover {
  transform: translateY(-2px);
  filter: brightness(0.95);
  box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
}

/* Badges */
.custom-badge {
  font-size: 0.7rem;
  font-weight: 700;
  padding: 0.35rem 0.85rem;
  border-radius: 50px;
  display: inline-block;
  white-space: nowrap;
}

.badge-status-success {
  background-color: rgba(45, 206, 137, 0.1);
  color: #2dce89;
}

.badge-status-warning {
  background-color: rgba(251, 99, 64, 0.1);
  color: #fb6340;
}

.badge-status-danger {
  background-color: rgba(245, 54, 92, 0.1);
  color: #f5365c;
}

.badge-status-neutral {
  background-color: rgba(196, 164, 108, 0.08);
  color: #8A6935;
}

.bg-light-subtle { background-color: #f8fafc; }
.animation-pulse {
  animation: pulse 1.5s infinite;
}

@keyframes pulse {
  0% { opacity: 0.7; }
  50% { opacity: 1; }
  100% { opacity: 0.7; }
}
</style>
