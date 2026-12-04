<template>
  <div class="thong-ke-management container-fluid py-4">
    <!-- Header -->
    <div class="page-header d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom">
      <div>
        <h3 class="page-title fw-800 text-primary-color mb-1">Phê duyệt cấp chứng chỉ NFT</h3>
        <p class="page-subtitle text-muted mb-0">Quản lý, ký số và tiến hành đúc NFT cho các chứng chỉ đủ điều kiện của học viên.</p>
      </div>
      <div class="d-flex gap-2">
        <button class="btn btn-light border rounded-pill px-3 fw-600" @click="lay_du_lieu" :disabled="dang_tai" title="Làm mới">
          <i v-if="dang_tai" class="spinner-border spinner-border-sm me-1"></i>
          <i v-else class="bi bi-arrow-clockwise me-1"></i> Tải lại
        </button>
      </div>
    </div>

    <!-- Tab Navigation -->
    <div class="d-flex mb-4 gap-2">
      <button class="btn tab-btn px-4 py-2 rounded-pill fw-700" :class="{ active: tab_hien_tai === 1 }" @click="tab_hien_tai = 1">
        <i class="bi bi-award me-2"></i> Yêu cầu cấp NFT
      </button>
      <button class="btn tab-btn px-4 py-2 rounded-pill fw-700" :class="{ active: tab_hien_tai === 3 }" @click="tab_hien_tai = 3">
        <i class="bi bi-lightning-charge-fill me-2 text-warning"></i> Chờ đúc NFT
      </button>
    </div>

    <!-- Main Content -->
    <div class="data-card shadow-sm border bg-white overflow-hidden" style="border-radius: 20px;">
      <div class="table-responsive">
        <table class="flux-table table align-middle mb-0 text-nowrap table-hover">
          <thead>
            <tr class="bg-light">
              <th width="70" class="text-center ps-3">STT</th>
              <th>Học viên</th>
              <th>Thông tin chứng chỉ</th>
              <th>Điểm chuyên cần</th>
              <th class="text-center">Ngày yêu cầu</th>
              <th class="text-end pe-4" width="200">Hành động</th>
            </tr>
          </thead>
          <tbody>
            <tr v-if="dang_tai">
              <td colspan="6" class="text-center py-5">
                <div class="spinner-border text-rose" role="status"></div>
                <div class="mt-2 text-muted fw-600">Đang tải danh sách yêu cầu...</div>
              </td>
            </tr>
            <tr v-else-if="danh_sach.length === 0">
              <td colspan="6" class="text-center py-5">
                <div class="empty-state py-4">
                  <i class="bi bi-inbox-fill d-block mb-3 text-muted opacity-25" style="font-size: 3.5rem"></i>
                  <span class="text-muted fw-600">Không có yêu cầu nào đang chờ xử lý ở tab này.</span>
                </div>
              </td>
            </tr>
            <tr v-else v-for="(item, index) in danh_sach" :key="item.id">
              <td class="text-center fw-700 text-muted ps-3">#{{ index + 1 }}</td>
              <td>
                <div class="d-flex align-items-center">
                  <div class="avatar-sm me-3 bg-rose-subtle text-rose-dark fw-bold rounded-circle d-flex align-items-center justify-content-center overflow-hidden" style="width: 40px; height: 40px; flex-shrink: 0;">
                    <img v-if="item.sinh_vien?.hinh_anh" :src="item.sinh_vien.hinh_anh" alt="avatar" style="width: 100%; height: 100%; object-fit: cover;">
                    <span v-else>{{ lay_ky_tu_dau(item.sinh_vien?.ho_ten) }}</span>
                  </div>
                  <div>
                    <div class="fw-700 text-dark">{{ item.sinh_vien?.ho_ten }}</div>
                    <div class="small text-muted">{{ item.sinh_vien?.ma_sinh_vien }}</div>
                  </div>
                </div>
              </td>
              <td>
                <div class="fw-700 text-dark">
                  {{ item.ten_ho_so }}
                  <button class="btn btn-link btn-sm p-0 ms-1 text-rose" @click="mo_modal_chi_tiet(item)">
                    <i class="bi bi-info-circle"></i>
                  </button>
                </div>
                <div class="small text-muted font-monospace">{{ item.id_chung_chi }}</div>
              </td>
              <td class="fw-700 text-dark">
                <span class="badge bg-success-subtle text-success border border-success border-opacity-25 rounded-pill px-3 py-1">
                  {{ item.thanh_tich }}
                </span>
              </td>
              <td class="text-center small text-muted">{{ formatTime(item.created_at || item.updated_at) }}</td>
              <td class="text-end pe-4">
                <!-- Tab Chờ Đúc -->
                <div v-if="tab_hien_tai === 3" class="d-flex justify-content-end gap-2">
                  <button v-if="item.trang_thai === 3 || dang_duc_nft === item.id" class="btn btn-sm btn-secondary fw-700 px-3 rounded-pill" disabled>
                    <i class="spinner-border spinner-border-sm me-1"></i> Đang đúc...
                  </button>
                  <button v-else-if="$hasPermission(19)" class="btn btn-sm btn-dark fw-700 px-3 rounded-pill" @click="thuc_hien_duc_nft(item)">
                    <i class="bi bi-lightning-charge-fill text-warning me-1"></i> Đúc NFT
                  </button>
                </div>
                <!-- Tab Yêu Cầu Cấp (Duyệt & Ký) -->
                <div v-else class="d-flex justify-content-end gap-2">
                  <button v-if="$hasPermission(19)" class="btn btn-sm btn-duyet fw-700 px-3 rounded-pill" @click="xu_ly_phe_duyet(item)">
                    <i class="bi bi-check-circle me-1"></i> Duyệt & Ký
                  </button>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Modal Chi tiết -->
    <div class="modal fade" id="modalChiTiet" tabindex="-1" aria-hidden="true" ref="modal_chi_tiet_ele">
      <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
          <div class="modal-header border-0 bg-rose-v2 text-white p-4" style="border-radius: 20px 20px 0 0;">
            <h5 class="modal-title fw-800">Chi tiết chứng chỉ học viên</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body p-4" v-if="chi_tiet">
            <div class="row g-4">
              <!-- Left Column: Student -->
              <div class="col-md-5 border-end text-center">
                <div class="avatar-lg mx-auto bg-rose-subtle text-rose-dark rounded-circle d-flex align-items-center justify-content-center overflow-hidden mb-3" style="width: 90px; height: 90px; font-size: 2.2rem; font-weight: 800;">
                  <img v-if="chi_tiet.sinh_vien?.hinh_anh" :src="chi_tiet.sinh_vien.hinh_anh" alt="avatar" style="width: 100%; height: 100%; object-fit: cover;">
                  <span v-else>{{ lay_ky_tu_dau(chi_tiet.sinh_vien?.ho_ten) }}</span>
                </div>
                <h5 class="fw-800 mb-1">{{ chi_tiet.sinh_vien?.ho_ten }}</h5>
                <p class="text-muted small mb-3">Mã học viên: {{ chi_tiet.sinh_vien?.ma_sinh_vien }}</p>
                
                <div class="p-3 bg-light rounded-4 text-start">
                  <label class="small text-muted text-uppercase fw-700 d-block mb-1">Loại hồ sơ</label>
                  <div class="fw-700 text-rose mb-2"><i class="bi bi-patch-check-fill me-1"></i> Chứng chỉ hoàn thành</div>
                  <label class="small text-muted text-uppercase fw-700 d-block mb-1">Ngày hoàn thành</label>
                  <div class="small fw-600 text-dark">{{ formatTime(chi_tiet.created_at) }}</div>
                </div>
              </div>

              <!-- Right Column: Certificate info -->
              <div class="col-md-7">
                <h6 class="fw-800 text-uppercase small text-muted mb-3 border-bottom pb-2">Thông tin khóa học & chứng chỉ</h6>
                
                <div class="mb-4">
                  <label class="small text-muted fw-700 text-uppercase d-block mb-1">Mã hiệu chứng chỉ</label>
                  <div class="fw-800 text-dark font-monospace fs-5">{{ chi_tiet.id_chung_chi }}</div>
                </div>

                <div class="mb-4">
                  <label class="small text-muted fw-700 text-uppercase d-block mb-1">Khóa học hoàn thành</label>
                  <div class="fw-800 text-dark fs-5">{{ chi_tiet.ten_ho_so }}</div>
                </div>

                <div class="row g-3">
                  <div class="col-12">
                    <div class="p-3 bg-success-subtle rounded-4 text-center border border-success border-opacity-10">
                      <label class="small text-muted fw-700 d-block mb-1">Kết quả chuyên cần (Thành tích)</label>
                      <div class="h3 fw-800 text-success mb-0">{{ chi_tiet.thanh_tich }}</div>
                      <div class="small fw-700 text-success opacity-75">Đạt yêu cầu cấp chứng nhận</div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="modal-footer border-0 p-4 pt-0">
            <button class="btn btn-light border px-4 rounded-pill fw-600" data-bs-dismiss="modal">Đóng</button>
            <button v-if="tab_hien_tai === 1" class="btn btn-dark px-4 rounded-pill fw-700 shadow-sm" @click="xu_ly_phe_duyet(chi_tiet)" data-bs-dismiss="modal">Duyệt & Ký số ngay</button>
          </div>
        </div>
      </div>
    </div>


    
    <!-- Modal Ký số Blockchain -->
    <div class="modal fade" id="modalKySo" tabindex="-1" aria-hidden="true" ref="modal_ky_so_ele">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
          <div class="modal-header border-0 bg-dark text-white p-4" style="border-radius: 20px 20px 0 0;">
            <div class="d-flex align-items-center">
              <i class="bi bi-patch-check-fill text-warning me-2 fs-4"></i>
              <h5 class="modal-title fw-800 m-0">Xác thực Ký số NFT</h5>
            </div>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body p-4 text-center">
            <div v-if="item_dang_ky_so">
              <div class="p-3 bg-light rounded-4 mb-3 text-start border">
                <label class="small text-muted fw-700 text-uppercase d-block mb-1">Chứng chỉ đúc NFT</label>
                <div class="fw-800 text-dark">{{ item_dang_ky_so.ten_ho_so }}</div>
                <div class="small text-rose-dark fw-700 mt-1"><i class="bi bi-person-fill"></i> Học viên: {{ item_dang_ky_so.sinh_vien?.ho_ten }}</div>
              </div>

              <div class="wallet-status p-3 border rounded-4 mb-4" :class="lay_lop_trang_thai_vi()">
                <div v-if="!dia_chi_dang_ket_noi">
                  <i class="bi bi-wallet2 fs-1 text-warning mb-2 d-block"></i>
                  <div class="fw-700">Chưa kết nối ví MetaMask</div>
                  <button class="btn btn-warning btn-sm mt-2 fw-700 px-4 rounded-pill shadow-sm" @click="ket_noi_vi">
                    <i class="bi bi-plug-fill me-1"></i> Kết nối ví
                  </button>
                </div>
                <div v-else>
                  <i class="bi bi-patch-check-fill fs-1 text-success mb-2 d-block"></i>
                  <div class="fw-700 text-success">Ví đã kết nối thành công</div>
                  <div class="small text-muted font-monospace text-truncate px-3">{{ dia_chi_dang_ket_noi }}</div>
                  
                  <div class="mt-2 small text-warning fw-600 px-2 border-top pt-2">
                    <i class="bi bi-info-circle me-1"></i> Hãy đảm bảo ví kết nối trùng với ví Master: <strong>0xdcBf52...</strong>
                  </div>
                </div>
              </div>

              <div class="hash-box p-3 bg-dark text-white-50 rounded-4 mb-4 small text-start border">
                <div class="fw-bold text-white mb-1"><i class="bi bi-fingerprint"></i> Mã băm dữ liệu (Hash SHA-256)</div>
                <div class="font-monospace text-wrap text-break opacity-75">{{ item_dang_ky_so.hash }}</div>
              </div>

              <div class="d-flex gap-2">
                <button class="btn btn-light border flex-fill fw-600 rounded-pill py-2" data-bs-dismiss="modal">Để sau</button>
                <button class="btn btn-dark flex-fill fw-800 rounded-pill py-2 shadow" 
                  @click="bat_dau_ky_so" 
                  :disabled="!dia_chi_dang_ket_noi || dang_ky_so">
                  <i v-if="dang_ky_so" class="spinner-border spinner-border-sm me-2"></i>
                  <i v-else class="bi bi-pen-fill me-2 text-warning"></i> Ký số ngay
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import baseRequestAdmin from "../../../core/baseRequestAdmin";
import web3Service from "../../../core/web3Service";

export default {
  name: "AdminPheDuyet",
  data() {
    return {
      tab_hien_tai: 1, 
      danh_sach: [],
      dang_tai: false,
      dang_luu: false,
      item_dang_xu_ly: null,
      chi_tiet: null,
      modal_chi_tiet: null,
      modal_ky_so: null,
      item_dang_ky_so: null,
      dia_chi_dang_ket_noi: "",
      vi_dang_ky_he_thong: "",
      dang_ky_so: false,
      dang_duc_nft: null
    };
  },
  watch: {
    tab_hien_tai() {
      this.lay_du_lieu();
    }
  },
  mounted() {
    this.lay_du_lieu();
    if (window.bootstrap) {
      this.modal_chi_tiet = new window.bootstrap.Modal(this.$refs.modal_chi_tiet_ele);
      this.modal_ky_so = new window.bootstrap.Modal(this.$refs.modal_ky_so_ele);
    }
    web3Service.lang_nghe_su_kien_vi(this.xu_ly_doi_tai_khoan);
  },
  beforeUnmount() {
    web3Service.huy_lang_nghe(this.xu_ly_doi_tai_khoan);
  },
  methods: {
    lay_ky_tu_dau(ten) {
      if (!ten) return "??";
      const parts = ten.split(" ");
      return parts[parts.length - 1][0].toUpperCase();
    },
    lay_du_lieu() {
      this.dang_tai = true;
      baseRequestAdmin.get("profile")
        .then(res => {
          if (res.data.status) {
            localStorage.setItem("nhan_vien_user", JSON.stringify(res.data.data));
          }
        });

      const endpoint = this.tab_hien_tai === 1 ? "phe-duyet/nft" : "phe-duyet/cho-duc-nft";
      baseRequestAdmin.get(endpoint)
        .then(res => {
          if (res.data.status) {
            this.danh_sach = res.data.data;
          }
        })
        .finally(() => {
          this.dang_tai = false;
        });
    },
    mo_modal_chi_tiet(item) {
      this.chi_tiet = item;
      this.modal_chi_tiet.show();
    },
    lay_vi_admin() {
      const userStr = localStorage.getItem("nhan_vien_user");
      if (userStr) {
        const user = JSON.parse(userStr);
        this.vi_dang_ky_he_thong = user?.vi_nhan_vien?.dia_chi_vi || user?.viNhanVien?.dia_chi_vi || "";
      }
    },
    xu_ly_phe_duyet(item) {
      this.dang_tai = true;
      baseRequestAdmin.post("nft/handle-request", {
        record_id: item.id,
        type: 'chung_chi',
        action: 'approve'
      })
      .then(res => {
        if (res.data.status) {
          this.$toast.success(res.data.message);
          this.item_dang_ky_so = {
            ...item,
            nft_van_bang_id: res.data.nft_van_bang_id,
            hash: res.data.hash
          };
          this.mo_modal_ky_so();
        } else {
          this.$toast.error(res.data.message);
        }
      })
      .finally(() => {
        this.dang_tai = false;
      });
    },
    ket_noi_vi() {
      web3Service.yeu_cau_quyen_chon_tai_khoan()
        .then(tai_khoan => {
          this.dia_chi_dang_ket_noi = tai_khoan;
          this.$toast.success("Đã kết nối với ví: " + this.dia_chi_dang_ket_noi.substring(0, 10) + "...");
        })
        .catch(err => {
          console.error(err);
          if (err.code === 'ACTION_REJECTED' || err.code === 4001) {
            this.$toast.warning("Bạn đã hủy yêu cầu kết nối ví trên MetaMask.");
          } else {
            this.$toast.error("Lỗi kết nối ví: " + err.message);
          }
        });
    },
    xu_ly_doi_tai_khoan(accounts) {
      if (accounts.length > 0) {
        this.dia_chi_dang_ket_noi = accounts[0];
        this.$toast.info("Đã chuyển sang ví: " + this.dia_chi_dang_ket_noi.substring(0, 10) + "...");
      } else {
        this.dia_chi_dang_ket_noi = "";
        this.$toast.warning("Đã ngắt kết nối ví MetaMask.");
      }
    },
    mo_modal_ky_so() {
      this.lay_vi_admin(); 
      this.dia_chi_dang_ket_noi = ""; 
      this.dang_ky_so = false;
      this.modal_ky_so.show();
    },
    lay_lop_trang_thai_vi() {
      if (!this.dia_chi_dang_ket_noi) return 'border-warning bg-warning-subtle';
      return 'border-success bg-success-subtle shadow-sm';
    },
    bat_dau_ky_so() {
      if (!this.item_dang_ky_so || !this.dia_chi_dang_ket_noi) return;
      
      this.dang_ky_so = true;
      web3Service.ky_so(this.item_dang_ky_so.hash.trim())
        .then(chu_ky => {
          return baseRequestAdmin.post("nft/sign", {
            nft_van_bang_id: this.item_dang_ky_so.nft_van_bang_id,
            signature: chu_ky
          });
        })
        .then(res => {
          if (res.data.status) {
            this.$toast.success("Phê duyệt và Ký số chứng chỉ hoàn tất!");
            this.modal_ky_so.hide();
            this.lay_du_lieu();
          } else {
            this.$toast.error(res.data.message);
          }
        })
        .catch(err => {
          console.error(err);
          if (err.code === 'ACTION_REJECTED' || err.code === 4001) {
            this.$toast.warning("Bạn đã hủy yêu cầu ký số trên MetaMask.");
          } else {
            this.$toast.error("Lỗi ký số hoặc ví: " + err.message);
          }
        })
        .finally(() => {
          this.dang_ky_so = false;
        });
    },
    thuc_hien_duc_nft(item) {
      const idNFT = item.nft_van_bang?.id || item.nft_van_bang_id || item.id;
      if (!idNFT) {
        this.$toast.error("Không tìm thấy thông tin hợp lệ để đúc NFT.");
        return;
      }
      
      this.dang_duc_nft = item.id;
      baseRequestAdmin.post("nft/mint", {
        nft_van_bang_id: idNFT
      })
      .then(res => {
        if (res.data.status) {
          this.$toast.success(res.data.message);
          this.lay_du_lieu();
        } else {
          this.$toast.error(res.data.message);
        }
      })
      .catch(error => {
        this.$toast.error("Lỗi gửi yêu cầu đúc NFT: " + error.message);
      })
      .finally(() => {
        this.dang_duc_nft = null;
      });
    },
    formatTime(time) {
      if (!time) return 'N/A';
      return new Date(time).toLocaleString('vi-VN');
    }
  }
};
</script>

<style scoped>
@import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

.thong-ke-management {
  font-family: 'Plus Jakarta Sans', sans-serif;
}

.fw-800 { font-weight: 800; }
.fw-700 { font-weight: 700; }
.fw-600 { font-weight: 600; }

.text-primary-color { color: #8A6935; }
.text-rose { color: #8A6935; }
.text-rose-dark { color: #71552D; }
.bg-rose-subtle { background: rgba(196, 164, 108, 0.08); }
.bg-rose-v2 { background: linear-gradient(135deg, #71552D, #8A6935); }

.tab-btn {
  color: #64748b;
  background: #f1f5f9;
  border: 1px solid #e2e8f0;
  transition: all 0.2s;
}

.tab-btn:hover {
  background: #e2e8f0;
  color: #334155;
}

.tab-btn.active {
  background: #8A6935;
  color: white;
  border-color: #8A6935;
  box-shadow: 0 4px 12px rgba(196, 164, 108, 0.2);
}

.flux-table th {
  font-weight: 700;
  text-transform: uppercase;
  font-size: 0.75rem;
  letter-spacing: 0.5px;
  color: #64748b;
  padding: 12px 16px;
}

.flux-table td {
  padding: 16px;
  border-bottom: 1.5px solid #f1f5f9;
}

.flux-input {
  border-radius: 12px;
  border: 1.5px solid #e2e8f0;
  padding: 10px 15px;
  font-weight: 600;
}

.flux-input:focus {
  border-color: #8A6935;
  box-shadow: 0 0 0 3px rgba(196, 164, 108, 0.1);
}

.btn-duyet {
  background: #8A6935;
  color: white;
  border: 1px solid #8A6935;
  transition: all 0.2s;
}
.btn-duyet:hover {
  background: #71552D;
  border-color: #71552D;
  color: white;
}
.btn-tu-choi {
  background: transparent;
  color: #8A6935;
  border: 1px solid #8A6935;
  transition: all 0.2s;
}
.btn-tu-choi:hover {
  background: rgba(196, 164, 108, 0.08);
  color: #71552D;
  border-color: #71552D;
}
</style>
