<template>
  <div class="phan-quyen-management-container p-4">
    <!-- Header Welcome Area -->
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
      <div>
        <h4 class="fw-800 text-dark mb-1" style="font-weight: bold;">Quản lý Chức Vụ & Phân Quyền</h4>
        <p class="text-muted text-sm mb-0">Thiết lập chức vụ của nhân sự và điều phối phân quyền các chức năng hệ thống DACHAIN.</p>
      </div>
      <div>
        <button v-if="$hasPermission(3)" class="btn btn-primary-theme btn-sm rounded-pill shadow-sm px-4 py-2-5 d-flex align-items-center gap-2" @click="moModalThemChucVu">
          <i class="bi bi-shield-plus-fill fs-5"></i> Thêm chức vụ mới
        </button>
      </div>
    </div>

    <div class="row g-4">
      <!-- CỘT 1: Danh sách chức vụ -->
      <div class="col-lg-4 col-md-5">
        <div class="content-card h-100 border border-light shadow-sm p-0 d-flex flex-column bg-white">
          <div class="card-header-custom py-3-5 px-4 d-flex justify-content-between align-items-center bg-white border-bottom">
            <div class="d-flex align-items-center">
              <span class="step-badge-mini rounded-circle text-white d-flex align-items-center justify-content-center fw-700 me-3">1</span>
              <h6 class="mb-0 fw-800 text-uppercase tracking-wider text-secondary-custom small">Chọn Chức Vụ</h6>
            </div>
          </div>
          <div class="card-body-scroll scrollbar-thin p-3 bg-light-soft flex-grow-1">
            <div 
              v-for="chucVu in danhSachChucVu" 
              :key="chucVu.id" 
              class="role-card p-3 mb-3 bg-white rounded-4 border border-light transition-all cursor-pointer d-flex flex-column gap-2"
              :class="{ 'active-role-card shadow': idChucVuDaChon === chucVu.id }" 
              @click="chonChucVu(chucVu.id)"
            >
              <div class="d-flex justify-content-between align-items-start">
                <div class="fw-800 text-base text-dark role-name-text">
                  {{ chucVu.ten_chuc_vu }}
                </div>
                
                <div class="d-flex gap-1.5 align-items-center role-actions-wrap">
                  <button v-if="$hasPermission(3)" class="action-btn-small text-info" @click.stop="moModalSuaChucVu(chucVu)"
                    :disabled="chucVu.ten_chuc_vu === 'Super Admin'" title="Sửa">
                    <i class="bi bi-pencil-square"></i>
                  </button>
                  <button v-if="$hasPermission(3)" class="action-btn-small text-danger" @click.stop="xacNhanXoaChucVu(chucVu)"
                    :disabled="chucVu.ten_chuc_vu === 'Super Admin'" title="Xóa">
                    <i class="bi bi-trash3-fill"></i>
                  </button>
                </div>
              </div>

              <div class="d-flex justify-content-between align-items-center mt-1">
                <span 
                  class="badge-custom-status shadow-none"
                  :class="[
                      chucVu.trang_thai === 1 
                        ? (idChucVuDaChon === chucVu.id ? 'badge-active-custom bg-white border border-success-subtle' : 'badge-active-custom') 
                        : 'badge-inactive-custom'
                  ]"
                  @click.stop="$hasPermission(3) && chucVu.ten_chuc_vu !== 'Super Admin' ? doiTrangThai(chucVu) : null"
                >
                  <span class="status-dot me-1" :class="chucVu.trang_thai === 1 ? 'bg-success' : 'bg-danger'"></span>
                  {{ chucVu.trang_thai === 1 ? 'Đang hoạt động' : 'Tạm ngừng' }}
                </span>
                
                <div v-if="chucVu.ten_chuc_vu === 'Super Admin'" class="small opacity-50 text-uppercase fw-800 font-monospace text-terracotta" style="font-size: 9px; letter-spacing: 0.5px;">
                  Hệ thống
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- CỘT 2: Quyền đã gán -->
      <div class="col-lg-4 col-md-7">
        <div class="content-card h-100 border border-light shadow-sm p-0 d-flex flex-column bg-white">
          <div class="card-header-custom py-3-5 px-4 d-flex align-items-center bg-white border-bottom">
            <div class="d-flex align-items-center">
              <span class="step-badge-mini rounded-circle text-white d-flex align-items-center justify-content-center fw-700 me-3">2</span>
              <h6 class="mb-0 fw-800 text-uppercase tracking-wider text-secondary-custom small">Quyền của "{{ tenChucVuHienTai }}"</h6>
            </div>
          </div>
          <div class="card-body-scroll scrollbar-thin p-3 bg-light-soft flex-grow-1">
            <div v-if="!idChucVuDaChon"
              class="h-100 d-flex flex-column align-items-center justify-content-center text-muted p-5 text-center">
              <i class="bi bi-shield-lock-fill mb-3 text-terracotta opacity-20" style="font-size: 4rem;"></i>
              <p class="fw-850 mb-1 text-dark text-base">Chưa chọn chức vụ</p>
              <p class="small text-secondary mb-0">Vui lòng chọn một chức vụ ở cột 1 bên trái.</p>
            </div>
            <div v-else-if="danhSachPhanQuyen.length === 0"
              class="h-100 d-flex flex-column align-items-center justify-content-center text-muted p-5 text-center">
              <i class="bi bi-shield-slash-fill mb-3 text-terracotta opacity-20" style="font-size: 4rem;"></i>
              <p class="fw-850 mb-1 text-dark text-base">Chưa có phân quyền</p>
              <p class="small text-secondary mb-0">Cấp thêm quyền hạn bằng cách nhấn nút ở cột 3.</p>
            </div>
            
            <div v-else class="d-flex flex-column gap-3">
              <div v-for="phanQuyen in danhSachPhanQuyen" :key="phanQuyen.id"
                class="permission-card p-3 rounded-4 shadow-sm border border-light bg-white d-flex justify-content-between align-items-center scale-hover transition-all">
                <div class="d-flex align-items-center min-w-0 flex-grow-1">
                  <div class="icon-wrap-status bg-success-light text-success rounded-circle me-3 flex-shrink-0"
                    style="width: 32px; height: 32px; font-size: 0.95rem;">
                    <i class="bi bi-check-circle-fill"></i>
                  </div>
                  <div class="flex-grow-1 pe-2 min-w-0">
                    <div class="fw-800 text-dark mb-0 text-sm text-truncate" :title="layTenChucNang(phanQuyen.chuc_nang_id)">
                      {{ layTenChucNang(phanQuyen.chuc_nang_id) }}
                    </div>
                    <div class="small-code font-monospace mt-0.5">Ref ID: <span class="text-terracotta fw-700">#{{ phanQuyen.id }}</span></div>
                  </div>
                </div>
                <button v-if="$hasPermission(3)" class="action-btn text-danger ms-2 flex-shrink-0" @click="xacNhanXoaQuyen(phanQuyen)"
                  :disabled="dangXuLy === phanQuyen.id || tenChucVuHienTai === 'Super Admin' || trangThaiChucVuDaChon === 1" 
                  :title="trangThaiChucVuDaChon === 1 ? 'Vui lòng tạm ngừng chức vụ trước khi gỡ quyền' : 'Gỡ bỏ phân quyền này'">
                  <span v-if="dangXuLy === phanQuyen.id" class="spinner-border spinner-border-sm mx-1"></span>
                  <i v-else class="bi bi-trash3-fill"></i>
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- CỘT 3: Kho Chức Năng Hệ Thống -->
      <div class="col-lg-4 col-md-12">
        <div class="content-card h-100 border border-light shadow-sm p-0 d-flex flex-column bg-white">
          <div class="card-header-custom py-3-5 px-4 d-flex align-items-center bg-white border-bottom">
            <div class="d-flex align-items-center">
              <span class="step-badge-mini rounded-circle text-white d-flex align-items-center justify-content-center fw-700 me-3">3</span>
              <h6 class="mb-0 fw-800 text-uppercase tracking-wider text-secondary-custom small">Kho Chức năng Hệ thống</h6>
            </div>
          </div>
          <!-- Search Pill -->
          <div class="p-3 bg-white border-bottom">
            <div class="search-box-pill px-3 py-1-5 d-flex align-items-center">
              <i class="bi bi-search text-muted me-2"></i>
              <input 
                type="text" 
                class="search-input border-0 bg-transparent text-sm w-100 outline-none fw-600"
                v-model="tuKhoaTimKiemChucNang" 
                placeholder="Tra cứu tìm phân quyền..." 
              />
              <button v-if="tuKhoaTimKiemChucNang" class="clear-btn border-0 bg-transparent text-muted p-0 lh-1" @click="tuKhoaTimKiemChucNang = ''">
                <i class="bi bi-x-circle-fill text-muted"></i>
              </button>
            </div>
          </div>
          <div class="card-body-scroll scrollbar-thin p-3 bg-light-soft flex-grow-1">
            <div class="d-flex flex-column gap-3">
              <div v-for="chucNang in danhSachChucNangLoc" :key="chucNang.id"
                class="role-item-card p-3 rounded-4 border transition-all"
                :class="daPhanQuyen(chucNang.id) ? 'bg-light-success border-success-subtle shadow-sm' : 'border-light bg-white'"
              >
                <div class="mb-2.5 d-flex align-items-center gap-2">
                  <i class="bi fs-5 flex-shrink-0"
                    :class="daPhanQuyen(chucNang.id) ? 'bi-shield-fill-check text-success' : 'bi-shield-fill text-muted opacity-25'"></i>
                  <span class="fw-800 text-sm" :class="daPhanQuyen(chucNang.id) ? 'text-success' : 'text-dark'">{{
                    chucNang.ten_chuc_nang }}</span>
                </div>
                <div class="d-flex justify-content-between align-items-center mt-2.5">
                  <span class="badge-code font-monospace">ID FN: {{ chucNang.id }}</span>

                  <button v-if="daPhanQuyen(chucNang.id)"
                    class="btn btn-sm btn-outline-success fw-800 rounded-pill px-3 py-1-5 text-xs d-flex align-items-center gap-1 bg-white border-success-subtle shadow-sm"
                     @click="$hasPermission(3) ? xuLyGoPhanQuyenTheoChucNang(chucNang.id) : null"
                     :disabled="trangThaiChucVuDaChon === 1 || !$hasPermission(3) || tenChucVuHienTai === 'Super Admin'"
                     :title="trangThaiChucVuDaChon === 1 ? 'Vui lòng tạm ngừng chức vụ để gỡ quyền' : ($hasPermission(3) ? 'Click để gỡ quyền' : 'Bạn không có quyền này')">
                    <i class="bi bi-check2-all"></i> Đã cấp quyền
                  </button>

                  <button v-else
                    class="btn btn-sm btn-primary-theme fw-800 rounded-pill px-3 py-1-5 text-xs d-flex align-items-center gap-1 transition-scale"
                    :disabled="!idChucVuDaChon || dangXuLy === 'add_' + chucNang.id || trangThaiChucVuDaChon === 1 || !$hasPermission(3) || tenChucVuHienTai === 'Super Admin'" 
                    @click="$hasPermission(3) ? xuLyPhanQuyen(chucNang.id) : null"
                    :class="{ 'opacity-25 grayscale': !idChucVuDaChon || trangThaiChucVuDaChon === 1 || !$hasPermission(3) || tenChucVuHienTai === 'Super Admin' }"
                    :title="!idChucVuDaChon ? 'Vui lòng chọn chức vụ ở cột 1 trước' : (trangThaiChucVuDaChon === 1 ? 'Vui lòng tạm ngừng chức vụ để cấp quyền' : ($hasPermission(3) ? 'Click để cấp quyền này cho chức vụ' : 'Bạn không có quyền thao tác'))">
                    <span v-if="dangXuLy === 'add_' + chucNang.id" class="spinner-border spinner-border-sm"></span>
                    <i v-else class="bi bi-plus-lg"></i> Cấp ngay
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Modals (Thêm/Sửa) -->
    <div class="modal fade" id="modalChucVu" tabindex="-1" aria-hidden="true" ref="modalChucVuEle">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden bg-white">
          <div class="modal-header border-0 bg-white text-dark p-4 pb-2">
            <h5 class="modal-title fw-800 text-dark" style="font-weight: bold;">{{ laChinhSuaChucVu ? 'Cập nhật Chức vụ' : 'Thêm Chức vụ mới' }}</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body p-4">
            <form @submit.prevent="luuChucVu">
              <div class="mb-4">
                <label class="form-label fw-800 small text-uppercase opacity-75 mb-2 text-secondary-custom">Tên Chức Vụ <span
                    class="text-danger">*</span></label>
                <input type="text" class="form-control input-custom rounded-3 fw-700" v-model="duLieuChucVu.ten_chuc_vu" 
                  placeholder="Ví dụ: Giám đốc, Trưởng phòng..." :readonly="dangLuuChucVu">
              </div>
              <div class="d-flex gap-3 mt-4">
                <button type="button" class="btn btn-light border px-4 py-2.5 flex-fill fw-700 rounded-3 text-secondary" data-bs-dismiss="modal">Hủy
                  bỏ</button>
                <button type="submit" class="btn btn-primary-theme px-4 py-2.5 flex-fill fw-800 shadow-sm rounded-3" :disabled="dangLuuChucVu">
                  <span v-if="dangLuuChucVu" class="spinner-border spinner-border-sm me-1 text-white"></span>
                  <i v-else class="bi bi-save me-1"></i> {{ laChinhSuaChucVu ? 'Cập nhật' : 'Tạo chức vụ' }}
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="modalXoa" tabindex="-1" aria-hidden="true" ref="modalXoaEle">
      <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden bg-white">
          <div class="modal-header bg-danger text-white border-0 py-3">
            <h5 class="modal-title fw-800 mb-0 d-flex align-items-center text-white" style="font-weight: bold;">
              <i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i>
              Xác nhận xóa
            </h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body p-4 text-center">
            <p class="mb-0 fw-600 text-dark">{{ thongBaoXoa }}</p>
            <p class="text-muted small mt-2 mb-0">Hành động này không thể hoàn tác!</p>
          </div>
          <div class="modal-footer border-0 p-4 pt-0 d-flex gap-2 justify-content-center">
            <button type="button" class="btn btn-light border px-4 py-2 fw-700 flex-fill rounded-3 text-secondary"
              data-bs-dismiss="modal">Hủy</button>
            <button type="button" class="btn btn-danger px-4 py-2 fw-800 flex-fill shadow-sm rounded-3 text-white" @click="thucHienXoa"
              :disabled="dangThucHienXoa">
              <span v-if="dangThucHienXoa" class="spinner-border spinner-border-sm me-1 text-white"></span>
              Xóa ngay
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import baseRequestAdmin from "../../../core/baseRequestAdmin";

export default {
  name: "AdminPhanQuyen",
  data() {
    return {
      danhSachChucVu: [],
      danhSachChucNang: [],
      danhSachPhanQuyen: [],
      idChucVuDaChon: null,
      tuKhoaTimKiemChucNang: "",
      dangXuLy: null,

      // Trạng thái Modal Chức vụ
      duLieuChucVu: { id: null, ten_chuc_vu: "" },
      laChinhSuaChucVu: false,
      dangLuuChucVu: false,
      modalChucVu: null,

      // Trạng thái Modal Xóa
      modalXoa: null,
      loaiXoa: "", // "role" or "permission"
      doiTuongXoa: null,
      thongBaoXoa: "",
      dangThucHienXoa: false
    };
  },
  computed: {
    tenChucVuHienTai() {
      const chucVu = this.danhSachChucVu.find(r => r.id === this.idChucVuDaChon);
      return chucVu ? chucVu.ten_chuc_vu : "Chưa chọn";
    },
    trangThaiChucVuDaChon() {
      const chucVu = this.danhSachChucVu.find(r => r.id === this.idChucVuDaChon);
      return chucVu ? chucVu.trang_thai : null;
    },
    danhSachChucNangLoc() {
      if (!this.tuKhoaTimKiemChucNang) return this.danhSachChucNang;
      return this.danhSachChucNang.filter(fn =>
        fn.ten_chuc_nang.toLowerCase().includes(this.tuKhoaTimKiemChucNang.toLowerCase())
      );
    }
  },
  mounted() {
    this.layTatCaDuLieu();
    if (window.bootstrap) {
      this.modalChucVu = new window.bootstrap.Modal(this.$refs.modalChucVuEle);
      this.modalXoa = new window.bootstrap.Modal(this.$refs.modalXoaEle);
    }
  },
  methods: {
    layTatCaDuLieu() {
      baseRequestAdmin.get("chuc-vus/get-data")
        .then(resChucVu => {
          this.danhSachChucVu = resChucVu.data.data || resChucVu.data.list || [];
          return baseRequestAdmin.get("chuc-nang/get-data");
        })
        .then(resChucNang => {
          this.danhSachChucNang = resChucNang.data.data || resChucNang.data.list || [];
        })
        .catch(err => {
          console.error("Lỗi lấy dữ liệu:", err);
        });
    },
    chonChucVu(idChucVu) {
      this.idChucVuDaChon = idChucVu;
      baseRequestAdmin.get("phan-quyen/get-data")
        .then(res => {
          const tatCaDuLieu = res.data.data || res.data.list || [];
          this.danhSachPhanQuyen = tatCaDuLieu.filter(p => p.chuc_vu_id === idChucVu);
        })
        .catch(err => {
          console.error(err);
        });
    },
    daPhanQuyen(idChucNang) {
      return this.danhSachPhanQuyen.some(pq => pq.chuc_nang_id === idChucNang);
    },
    layTenChucNang(idChucNang) {
      const fn = this.danhSachChucNang.find(f => f.id === idChucNang);
      return fn ? fn.ten_chuc_nang : `Quyền #${idChucNang}`;
    },
    xuLyPhanQuyen(idChucNang) {
      if (!this.idChucVuDaChon || this.trangThaiChucVuDaChon === 1) return;
      this.dangXuLy = "add_" + idChucNang;
      baseRequestAdmin.post("phan-quyen/create", {
        chuc_vu_id: this.idChucVuDaChon,
        chuc_nang_id: idChucNang
      })
        .then((res) => {
          if (res.data.status) {
            this.$toast.success(res.data.message);
            this.chonChucVu(this.idChucVuDaChon);
          } else {
            this.$toast.error(res.data.message);
          }
        })
        .catch((err) => {
          const listErr = err.response?.data?.errors;
          if (listErr) {
            Object.values(listErr).forEach((error) => {
              this.$toast.error(error[0]);
            });
          } else {
            this.$toast.error(err.response?.data?.message || 'Có lỗi xảy ra.');
          }
        })
        .finally(() => {
          this.dangXuLy = null;
        });
    },
    xuLyGoPhanQuyenTheoChucNang(idChucNang) {
      const pq = this.danhSachPhanQuyen.find(p => p.chuc_nang_id === idChucNang);
      if (pq) {
        this.xacNhanXoaQuyen(pq);
      }
    },
    doiTrangThai(chucVu) {
      if (chucVu.ten_chuc_vu === 'Super Admin') return;

      const trangThaiMoi = chucVu.trang_thai === 1 ? 0 : 1;
      baseRequestAdmin.post("chuc-vus/change-status", {
        id: chucVu.id,
        trang_thai: trangThaiMoi
      })
        .then(res => {
          if (res.data.status) {
            this.$toast.success(res.data.message);
            chucVu.trang_thai = trangThaiMoi;
          } else {
            this.$toast.error(res.data.message);
          }
        })
        .catch((err) => {
          const listErr = err.response?.data?.errors;
          if (listErr) {
            Object.values(listErr).forEach((error) => {
              this.$toast.error(error[0]);
            });
          } else {
            this.$toast.error(err.response?.data?.message || 'Có lỗi xảy ra.');
          }
        });
    },

    // Các phương thức CRUD Chức vụ
    moModalThemChucVu() {
      this.laChinhSuaChucVu = false;
      this.duLieuChucVu = { id: null, ten_chuc_vu: "" };
      this.modalChucVu.show();
    },
    moModalSuaChucVu(chucVu) {
      this.laChinhSuaChucVu = true;
      this.duLieuChucVu = { ...chucVu };
      this.modalChucVu.show();
    },
    luuChucVu() {
      this.dangLuuChucVu = true;
      const yeuCau = this.laChinhSuaChucVu 
        ? baseRequestAdmin.put(`chuc-vus/update/${this.duLieuChucVu.id}`, this.duLieuChucVu)
        : baseRequestAdmin.post("chuc-vus/create", this.duLieuChucVu);

      yeuCau
        .then((res) => {
          if (res.data.status) {
            this.$toast.success(res.data.message);
            this.modalChucVu.hide();
            this.layTatCaDuLieu();
          } else {
            this.$toast.error(res.data.message);
          }
        })
        .catch((err) => {
          const listErr = err.response?.data?.errors;
          if (listErr) {
            Object.values(listErr).forEach((error) => {
              this.$toast.error(error[0]);
            });
          } else {
            this.$toast.error(err.response?.data?.message || 'Có lỗi xảy ra.');
          }
        })
        .finally(() => {
          this.dangLuuChucVu = false;
        });
    },

    // Xử lý Xóa tập trung
    xacNhanXoaQuyen(pq) {
      if (this.trangThaiChucVuDaChon === 1) return;
      this.loaiXoa = "permission";
      this.doiTuongXoa = pq;
      this.thongBaoXoa = `Xác nhận gỡ bỏ quyền "${this.layTenChucNang(pq.chuc_nang_id)}"?`;
      this.modalXoa.show();
    },
    xacNhanXoaChucVu(chucVu) {
      this.loaiXoa = "role";
      this.doiTuongXoa = chucVu;
      this.thongBaoXoa = `Xóa vĩnh viễn chức vụ "${chucVu.ten_chuc_vu}"?`;
      this.modalXoa.show();
    },
    thucHienXoa() {
      if (!this.doiTuongXoa) return;
      this.dangThucHienXoa = true;
      const yeuCau = this.loaiXoa === "permission"
        ? baseRequestAdmin.post(`phan-quyen/delete`, { id: this.doiTuongXoa.id })
        : baseRequestAdmin.delete(`chuc-vus/delete/${this.doiTuongXoa.id}`);

      yeuCau
        .then((res) => {
          if (res.data.status) {
            this.$toast.success(res.data.message);
            if (this.loaiXoa === "permission") {
              this.chonChucVu(this.idChucVuDaChon);
            } else if (this.loaiXoa === "role") {
              this.layTatCaDuLieu();
              if (this.idChucVuDaChon === this.doiTuongXoa.id) {
                this.idChucVuDaChon = null;
                this.danhSachPhanQuyen = [];
              }
            }
            this.modalXoa.hide();
          } else {
            this.$toast.error(res.data.message);
          }
        })
        .catch((err) => {
          const listErr = err.response?.data?.errors;
          if (listErr) {
            Object.values(listErr).forEach((error) => {
              this.$toast.error(error[0]);
            });
          } else {
            this.$toast.error(err.response?.data?.message || 'Có lỗi xảy ra.');
          }
        })
        .finally(() => {
          this.dangThucHienXoa = false;
          this.doiTuongXoa = null;
        });
    }
  }
};
</script>

<style scoped>
.fw-800 { font-weight: 800; }

.content-card {
  background: #ffffff;
  border-radius: 1.25rem;
  border: 1px solid rgba(196, 164, 108, 0.05);
}

.card-body-scroll {
  height: calc(100vh - 280px);
  overflow-y: auto;
}

/* Custom Scrollbar matching courses page */
.scrollbar-thin::-webkit-scrollbar {
  width: 6px;
  height: 6px;
}
.scrollbar-thin::-webkit-scrollbar-track {
  background: #FAF8F6;
  border-radius: 10px;
}
.scrollbar-thin::-webkit-scrollbar-thumb {
  background: var(--tertiary-color, #EBE2D6);
  border-radius: 10px;
}
.scrollbar-thin::-webkit-scrollbar-thumb:hover {
  background: var(--primary-color, #8A6935);
}

/* Role Card layout */
.role-card {
  border: 1.5px solid rgba(196, 164, 108, 0.05) !important;
  box-shadow: 0 2px 8px rgba(196, 164, 108, 0.02);
  transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
}

.role-card:hover {
  transform: translateY(-2px);
  border-color: rgba(196, 164, 108, 0.15) !important;
  box-shadow: 0 8px 16px rgba(196, 164, 108, 0.05);
}

.active-role-card {
  background-color: #FFF2F0 !important;
  border-color: var(--primary-color, #8A6935) !important;
  box-shadow: 0 8px 20px rgba(196, 164, 108, 0.08) !important;
}

.active-role-card .role-name-text {
  color: var(--primary-color, #8A6935) !important;
  font-weight: 850 !important;
}

.active-role-card .badge-custom-status {
  background: #fff !important;
  color: var(--primary-color, #8A6935) !important;
}

.role-actions-wrap {
  opacity: 0.8;
}
.role-card:hover .role-actions-wrap {
  opacity: 1;
}

.action-btn-small {
  width: 28px;
  height: 28px;
  border-radius: 6px;
  background-color: #FAF8F6;
  border: 1px solid rgba(196, 164, 108, 0.04);
  display: flex;
  align-items: center;
  justify-content: center;
  transition: all 0.2s ease;
  padding: 0;
}
.action-btn-small:hover:not(:disabled) {
  transform: translateY(-1px);
  filter: brightness(0.95);
  background-color: #ffffff;
}

/* Permission item styling */
.permission-card {
  border: 1.5px solid rgba(196, 164, 108, 0.05) !important;
  box-shadow: 0 2px 6px rgba(0, 0, 0, 0.02);
  transition: all 0.2s ease;
}
.permission-card:hover {
  transform: translateY(-1px);
  border-color: rgba(196, 164, 108, 0.12) !important;
}

/* Function items in Column 3 */
.role-item-card {
  border: 1.5px solid rgba(196, 164, 108, 0.05) !important;
  box-shadow: 0 2px 6px rgba(0, 0, 0, 0.02);
  transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
}

.role-item-card:hover {
  transform: translateY(-2px);
  border-color: rgba(196, 164, 108, 0.12) !important;
  box-shadow: 0 8px 16px rgba(0, 0, 0, 0.03);
}

.bg-light-success {
  background-color: rgba(45, 206, 137, 0.05) !important;
  border-color: rgba(45, 206, 137, 0.2) !important;
}

.bg-light-soft {
  background-color: #FAF8F6 !important;
}

.input-custom {
  border: 1.5px solid rgba(196, 164, 108, 0.08) !important;
  padding: 0.6rem 0.75rem;
  transition: all 0.2s ease;
}

.input-custom:focus {
  border-color: var(--primary-color, #8A6935) !important;
  box-shadow: 0 0 0 3px rgba(196, 164, 108, 0.08) !important;
}

.btn-primary-theme {
  background: linear-gradient(135deg, #8A6935, #80612F);
  color: #fff !important;
  border: none;
  font-weight: 700;
  transition: all 0.3s ease;
}

.btn-primary-theme:hover:not(:disabled) {
  transform: translateY(-2px);
  box-shadow: 0 8px 20px rgba(196, 164, 108, 0.25);
}

.text-terracotta {
  color: var(--primary-color, #8A6935) !important;
}

.step-badge-mini {
  width: 24px;
  height: 24px;
  min-width: 24px;
  background-color: var(--primary-color, #8A6935);
  font-size: 0.75rem;
  line-height: 1;
  margin-right: 12px !important;
  flex-shrink: 0;
}

/* Status Badges */
.badge-custom-status {
  font-size: 0.7rem;
  font-weight: 700;
  padding: 0.35rem 0.85rem;
  border-radius: 50px;
  display: inline-flex;
  align-items: center;
  white-space: nowrap;
}

.status-dot {
  width: 6px;
  height: 6px;
  border-radius: 50%;
  display: inline-block;
}

.badge-active-custom {
  background-color: rgba(45, 206, 137, 0.1);
  color: #2dce89;
  border: 1px solid rgba(45, 206, 137, 0.15);
}

.badge-inactive-custom {
  background-color: rgba(245, 54, 92, 0.1);
  color: #f5365c;
  border: 1px solid rgba(245, 54, 92, 0.15);
}

.text-secondary-custom {
  color: #8c909a !important;
}

.action-btn {
  width: 32px;
  height: 32px;
  border-radius: 8px;
  background-color: #FAF8F6;
  border: 1px solid rgba(196, 164, 108, 0.04);
  display: flex;
  align-items: center;
  justify-content: center;
  transition: all 0.2s ease;
  padding: 0;
}
.action-btn:hover:not(:disabled) {
  transform: translateY(-2px);
  filter: brightness(0.95);
  background-color: #ffffff;
}

.icon-wrap-status {
  width: 32px;
  height: 32px;
  display: flex;
  align-items: center;
  justify-content: center;
}

.bg-success-light {
  background-color: rgba(45, 206, 137, 0.1);
}

.small-code {
  font-size: 0.72rem;
  color: #8c909a;
}

/* search-box-pill style */
.search-box-pill {
  background-color: #FAF8F6;
  border-radius: 50px;
  border: 1.5px solid rgba(196, 164, 108, 0.08) !important;
  transition: all 0.2s ease;
}

.search-box-pill:focus-within {
  background-color: #ffffff;
  border-color: var(--primary-color, #8A6935) !important;
  box-shadow: 0 0 0 3px rgba(196, 164, 108, 0.08);
}

.card-header-custom {
  display: flex;
  justify-content: space-between;
  align-items: center;
  border-bottom: 1px solid rgba(196, 164, 108, 0.08);
}

@media (max-width: 991.98px) {
  .card-body-scroll {
    height: 400px;
  }
}
</style>
