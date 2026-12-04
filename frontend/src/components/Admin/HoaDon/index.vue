<template>
  <div class="hoa-don-management-container p-4">
    <!-- Header Page Actions -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
      <div>
        <h4 class="fw-800 text-dark mb-1" style="font-weight: bold;">Quản Lý Hóa Đơn & Học Phí</h4>
        <p class="text-muted text-sm mb-0">Theo dõi lịch sử giao dịch, lập hóa đơn trực tiếp và kiểm soát học phí học viên.</p>
      </div>
      <div class="d-flex gap-2">
        <!-- Chỉ cho phép Quản lý tài chính (5) hoặc Super Admin (1) tạo hóa đơn -->
        <button 
          v-if="currentUserRole === 1 || currentUserRole === 5"
          class="btn btn-primary-theme rounded-pill px-4 py-2 text-xs fw-800 d-flex align-items-center gap-2" 
          @click="openCreateModal"
        >
          <i class="bi bi-plus-lg"></i> Thêm Hóa Đơn
        </button>
        <button class="refresh-btn d-flex align-items-center justify-content-center border" title="Tải lại danh sách" @click="fetchInvoices">
          <i class="bi bi-arrow-clockwise text-terracotta"></i>
        </button>
      </div>
    </div>

    <!-- Stats Banner Row -->
    <div class="row g-4 mb-4">
      <div class="col-md-3">
        <div class="dashboard-stat-card border bg-white p-3 rounded-4 d-flex align-items-center gap-3">
          <div class="icon-box bg-success-light text-success rounded-3">
            <i class="bi bi-wallet2 fs-4"></i>
          </div>
          <div>
            <span class="text-xs text-muted fw-700 uppercase d-block">Tổng thu thực tế</span>
            <strong class="text-dark fs-5 fw-800">{{ formatCurrency(invoiceStats.totalRevenue) }}</strong>
          </div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="dashboard-stat-card border bg-white p-3 rounded-4 d-flex align-items-center gap-3">
          <div class="icon-box bg-success-light text-success rounded-3">
            <i class="bi bi-check-circle-fill fs-4"></i>
          </div>
          <div>
            <span class="text-xs text-muted fw-700 uppercase d-block">Thành công</span>
            <strong class="text-dark fs-5 fw-800">{{ invoiceStats.successCount }}</strong>
          </div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="dashboard-stat-card border bg-white p-3 rounded-4 d-flex align-items-center gap-3">
          <div class="icon-box bg-warning-light text-warning rounded-3">
            <i class="bi bi-hourglass-split fs-4"></i>
          </div>
          <div>
            <span class="text-xs text-muted fw-700 uppercase d-block">Đang chờ duyệt</span>
            <strong class="text-dark fs-5 fw-800">{{ invoiceStats.pendingCount }}</strong>
          </div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="dashboard-stat-card border bg-white p-3 rounded-4 d-flex align-items-center gap-3">
          <div class="icon-box bg-danger-light text-danger rounded-3">
            <i class="bi bi-x-circle-fill fs-4"></i>
          </div>
          <div>
            <span class="text-xs text-muted fw-700 uppercase d-block">Đã hủy/Từ chối</span>
            <strong class="text-dark fs-5 fw-800">{{ invoiceStats.canceledCount }}</strong>
          </div>
        </div>
      </div>
    </div>

    <!-- Filter & Search Panel -->
    <div class="filter-panel mb-4 p-3 bg-white rounded-4 shadow-sm border border-light">
      <div class="row align-items-center justify-content-between g-3">
        <!-- Reactive Search Input -->
        <div class="col-md-6 col-lg-4">
          <div class="search-box-pill px-3 py-1-5 d-flex align-items-center">
            <i class="bi bi-search text-muted me-2"></i>
            <input 
              v-model="searchQuery" 
              type="text" 
              class="search-input border-0 bg-transparent text-sm w-100 outline-none" 
              placeholder="Tìm theo học viên, khóa học hoặc mã HD..." 
            />
            <button v-if="searchQuery" class="clear-btn border-0 bg-transparent text-muted p-0 lh-1" @click="searchQuery = ''">
              <i class="bi bi-x-circle-fill"></i>
            </button>
          </div>
        </div>

        <!-- Filters (Date & Clear filters) -->
        <div class="col-md-6 col-lg-5 d-flex align-items-center gap-2 justify-content-md-end">
          <label class="text-xs fw-700 text-muted text-uppercase mb-0 me-1">Ngày thanh toán:</label>
          <input 
            v-model="filterDate" 
            type="date" 
            class="form-control rounded-pill text-sm px-3 select-custom py-1.5" 
            style="width: 170px;"
            @change="handleDateChange"
          />
          <button v-if="searchQuery || filterDate" class="btn btn-outline-secondary rounded-pill px-3 py-1.5 text-xs fw-700 bg-white" @click="clearFilters">
            Xóa bộ lọc
          </button>
        </div>
      </div>
    </div>

    <!-- Main Data Table -->
    <div class="content-card">
      <div v-if="loading" class="text-center py-5">
        <div class="spinner-border text-primary-theme" role="status">
          <span class="visually-hidden">Đang tải...</span>
        </div>
        <p class="text-muted text-xs mt-2 mb-0">Đang tải lịch sử hóa đơn hệ thống...</p>
      </div>

      <div v-else class="table-responsive scrollbar-thin">
        <table class="table table-custom align-middle mb-0">
          <thead>
            <tr>
              <th width="60" class="ps-4">STT</th>
              <th>Mã Hóa đơn</th>
              <th>Học viên</th>
              <th>Khóa học đăng ký</th>
              <th>Số buổi mua</th>
              <th>Số tiền đóng</th>
              <th>Ngày thanh toán</th>
              <th class="text-center">Trạng thái</th>
              <th class="text-end pe-4">Thao tác</th>
            </tr>
          </thead>
          <tbody>
            <tr v-if="filteredInvoices.length === 0">
              <td colspan="9" class="text-center py-5 text-muted fw-600">
                <i class="bi bi-receipt text-muted fs-1 d-block mb-2 opacity-50"></i>
                Không tìm thấy hóa đơn giao dịch nào phù hợp.
              </td>
            </tr>
            <tr v-for="(invoice, index) in filteredInvoices" :key="invoice.id" class="table-row-hover">
              <td class="ps-4">
                <span class="text-secondary text-sm fw-600">{{ index + 1 }}</span>
              </td>
              <td>
                <span class="badge-code font-monospace">{{ invoice.id_thanh_toan }}</span>
              </td>
              <td>
                <span class="text-sm fw-700 text-dark">{{ invoice.ho_ten }}</span>
              </td>
              <td>
                <span class="text-sm text-secondary-custom fw-600">{{ invoice.ten_lop_hoc }}</span>
              </td>
              <td>
                <span class="badge rounded-pill bg-light text-dark border px-2-5 py-1 text-xs fw-700">
                  {{ invoice.so_buoi }} buổi
                </span>
              </td>
              <td>
                <span class="text-sm fw-800 text-terracotta">{{ formatCurrency(invoice.so_tien) }}</span>
              </td>
              <td class="text-sm text-muted">
                {{ formatDate(invoice.ngay_thanh_toan) }}
              </td>
              <td class="text-center">
                <span :class="getStatusBadgeClass(invoice.trang_thai)" class="custom-badge">
                  {{ getStatusText(invoice.trang_thai) }}
                </span>
              </td>
              <td class="text-end pe-4">
                <div class="d-flex gap-2 justify-content-end">
                  <button class="action-btn text-info" title="Xem chi tiết" @click="openDetailModal(invoice)">
                    <i class="bi bi-eye-fill"></i>
                  </button>
                  <!-- Nút Sửa hóa đơn: Chỉ khả dụng với vai trò tài chính/admin -->
                  <button 
                    v-if="currentUserRole === 1 || currentUserRole === 5"
                    class="action-btn text-warning" 
                    title="Chỉnh sửa hóa đơn" 
                    @click="openEditModal(invoice)"
                  >
                    <i class="bi bi-pencil-square"></i>
                  </button>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Detail & Approval Modal -->
    <Teleport to="body">
    <div class="modal-backdrop-custom" :class="{ show: showDetailModal }" @click="closeDetailModal">
      <div class="modal-dialog-custom" style="max-width: 550px; padding: 0; border: none; background: transparent;" @click.stop>
        <!-- Card Frame with Ticket styling -->
        <div class="receipt-card border rounded-5 bg-white overflow-hidden shadow-lg position-relative">
          
          <!-- Top Colored status bar -->
          <div class="status-top-bar" :class="getStatusColorClass(selectedInvoice.trang_thai)"></div>

          <!-- Header -->
          <div class="p-4 pb-3 border-bottom d-flex justify-content-between align-items-center bg-white">
            <div>
              <h5 class="fw-800 text-dark mb-0 text-uppercase tracking-wider" style="font-weight: bold; font-size: 16px;">Hóa Đơn Học Phí</h5>
              <span class="text-xs text-muted">Mã giao dịch: <strong class="text-dark">{{ selectedInvoice.id_thanh_toan }}</strong></span>
            </div>
            <button class="border-0 bg-transparent text-muted fs-4 lh-1 p-0 cursor-pointer hover-rotate" @click="closeDetailModal">
              <i class="bi bi-x-circle-fill"></i>
            </button>
          </div>

          <!-- Invoice Content Body -->
          <div class="p-4 bg-white" style="max-height: 60vh; overflow-y: auto;">
            
            <!-- Amount Display Card -->
            <div class="amount-banner text-center p-3 mb-4 rounded-4" :class="getStatusLightColorClass(selectedInvoice.trang_thai)">
              <span class="text-xxs text-uppercase fw-700 text-muted tracking-wide d-block mb-1">Số tiền đóng thực tế</span>
              <h2 class="fw-900 mb-1" :class="getStatusTextColorClass(selectedInvoice.trang_thai)" style="font-weight: 900; font-size: 28px;">
                {{ formatCurrency(selectedInvoice.so_tien) }}
              </h2>
              <span class="badge text-xxs px-2.5 py-1 rounded-pill" :class="getStatusBadgeClass(selectedInvoice.trang_thai)">
                {{ getStatusText(selectedInvoice.trang_thai) }}
              </span>
            </div>

            <!-- Receipt Grid -->
            <div class="d-flex flex-column gap-3 mb-4">
              <!-- Student -->
              <div class="d-flex justify-content-between align-items-center text-sm border-bottom pb-2">
                <span class="text-muted fw-600">Học viên thanh toán</span>
                <span class="text-dark fw-700">{{ selectedInvoice.ho_ten }}</span>
              </div>
              
              <!-- Course -->
              <div class="d-flex justify-content-between align-items-center text-sm border-bottom pb-2">
                <span class="text-muted fw-600">Khóa học đăng ký</span>
                <span class="text-dark fw-700 text-end" style="max-width: 250px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                  {{ selectedInvoice.ten_lop_hoc }}
                </span>
              </div>

              <!-- Course Start Date -->
              <div class="d-flex justify-content-between align-items-center text-sm border-bottom pb-2">
                <span class="text-muted fw-600">Ngày khai giảng</span>
                <span class="text-dark fw-700">{{ formatDate(selectedInvoice.ngay_bat_dau) }}</span>
              </div>

              <!-- Total Sessions -->
              <div class="d-flex justify-content-between align-items-center text-sm border-bottom pb-2">
                <span class="text-muted fw-600">Số lượng buổi học</span>
                <span class="text-dark fw-700">{{ selectedInvoice.so_buoi }} buổi</span>
              </div>

              <!-- Date Paid -->
              <div class="d-flex justify-content-between align-items-center text-sm border-bottom pb-2">
                <span class="text-muted fw-600">Ngày thanh toán</span>
                <span class="text-dark fw-700">{{ formatDate(selectedInvoice.ngay_thanh_toan) }}</span>
              </div>

              <!-- Note -->
              <div v-if="selectedInvoice.mo_ta_ngan" class="d-flex flex-column gap-1 bg-light p-3 rounded-3 text-xs border border-dashed">
                <span class="text-muted fw-700 text-uppercase tracking-wider">Nội dung ghi chú</span>
                <span class="text-dark fw-600">{{ selectedInvoice.mo_ta_ngan }}</span>
              </div>
            </div>

            <!-- Payment Breakdown Receipt Style -->
            <div class="receipt-slip bg-light p-3 rounded-4 border">
              <div class="d-flex justify-content-between text-xs text-muted mb-2">
                <span>Học phí khóa học (Gốc)</span>
                <span>{{ formatCurrency(selectedInvoice.gia_goc) }}</span>
              </div>
              <div class="d-flex justify-content-between text-xs text-danger mb-2">
                <span>Ưu đãi áp dụng</span>
                <span>- {{ formatCurrency(Number(selectedInvoice.gia_goc || 0) - Number(selectedInvoice.so_tien || 0)) }}</span>
              </div>
              <div class="d-flex justify-content-between text-sm text-dark fw-800 border-top pt-2 mt-1">
                <span>Tổng cộng thực nhận</span>
                <span class="text-terracotta">{{ formatCurrency(selectedInvoice.so_tien) }}</span>
              </div>
            </div>

          </div>

          <!-- Modal Footer Actions -->
          <div class="p-4 bg-light border-top d-flex gap-2 justify-content-end">
            <!-- Cho phép phê duyệt nếu đang chờ duyệt (0) -->
            <button 
              v-if="selectedInvoice.trang_thai === 0 && (currentUserRole === 1 || currentUserRole === 5)" 
              class="btn btn-outline-danger rounded-pill px-4 py-2 text-xs fw-800 transition-all" 
              @click="changeStatus(2)"
              :disabled="saving"
            >
              Từ chối / Hủy
            </button>
            <button 
              v-if="selectedInvoice.trang_thai === 0 && (currentUserRole === 1 || currentUserRole === 5)" 
              class="btn btn-primary-theme rounded-pill px-4 py-2 text-xs fw-800 transition-all" 
              @click="changeStatus(1)"
              :disabled="saving"
            >
              Phê Duyệt Đóng Học Phí
            </button>
            <button class="btn btn-secondary border bg-white rounded-pill px-4 py-2 text-xs fw-800" @click="closeDetailModal">
              Đóng
            </button>
          </div>

        </div>
      </div>
    </div>

    <!-- Create Invoice Modal -->
    <div class="modal-backdrop-custom" :class="{ show: showCreateModal }" @click="closeCreateModal">
      <div class="modal-dialog-custom" @click.stop>
        <div class="modal-header-custom mb-3">
          <h5 class="fw-800 text-dark mb-0" style="font-weight: bold;">Tạo Mới Hóa Đơn Học Phí</h5>
          <button class="border-0 bg-transparent text-muted fs-4 lh-1 p-0 cursor-pointer" @click="closeCreateModal">
            <i class="bi bi-x"></i>
          </button>
        </div>
        <div class="modal-form-body p-1">
          <form @submit.prevent="createInvoice">
            <div class="row g-3">
              <!-- Select Student -->
              <div class="col-md-12">
                <label class="form-label text-xs fw-800 text-muted text-uppercase mb-1">Học viên <span class="text-danger">*</span></label>
                <select v-model="newInvoice.id_hoc_vien" class="form-select rounded-pill text-sm px-3 select-custom py-2" required>
                  <option value="" disabled>-- Chọn học viên --</option>
                  <option v-for="student in studentsList" :key="student.id" :value="student.id">
                    {{ student.ho_va_ten }} (ID: {{ student.id_hoc_vien }})
                  </option>
                </select>
              </div>

              <!-- Select Course -->
              <div class="col-md-12">
                <label class="form-label text-xs fw-800 text-muted text-uppercase mb-1">Khóa học đăng ký <span class="text-danger">*</span></label>
                <select v-model="newInvoice.id_khoa" class="form-select rounded-pill text-sm px-3 select-custom py-2" @change="onCourseChange" required>
                  <option value="" disabled>-- Chọn khóa học --</option>
                  <option v-for="course in coursesList" :key="course.id_khoa" :value="course.id_khoa">
                    {{ course.ten_khoa }} (Khai giảng: {{ formatDate(course.ngay_bat_dau) }})
                  </option>
                </select>
              </div>

              <!-- Tuition Fee Amount -->
              <div class="col-md-6">
                <label class="form-label text-xs fw-800 text-muted text-uppercase mb-1">Số tiền thực đóng (VND) <span class="text-danger">*</span></label>
                <input v-model.number="newInvoice.so_tien" type="number" min="0" class="form-control rounded-pill text-sm px-3 py-2" required />
              </div>

              <!-- Status (Mặc định Đã thanh toán khi Nhân viên thu tiền mặt) -->
              <div class="col-md-6">
                <label class="form-label text-xs fw-800 text-muted text-uppercase mb-1">Trạng thái mặc định</label>
                <div class="d-flex align-items-center" style="height: 38px;">
                  <span class="badge bg-success-light text-success px-3 py-2 border rounded-pill text-xs fw-700">
                    <i class="bi bi-cash me-1"></i> Thành công (Đã thanh toán)
                  </span>
                </div>
              </div>

              <!-- Note Description -->
              <div class="col-md-12">
                <label class="form-label text-xs fw-800 text-muted text-uppercase mb-1">Ghi chú hóa đơn</label>
                <textarea 
                  v-model="newInvoice.mo_ta_ngan" 
                  rows="2" 
                  class="form-control rounded-4 text-sm px-3 py-2" 
                  placeholder="Học viên nộp tiền mặt trực tiếp tại quầy..."
                ></textarea>
              </div>
            </div>

            <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
              <button type="button" class="btn btn-light border rounded-pill px-4 py-2 text-xs fw-800" @click="closeCreateModal">
                Hủy
              </button>
              <button type="submit" class="btn btn-primary-theme rounded-pill px-4 py-2 text-xs fw-800" :disabled="saving">
                Tạo hóa đơn
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <!-- Edit Invoice Modal -->
    <div class="modal-backdrop-custom" :class="{ show: showEditModal }" @click="closeEditModal">
      <div class="modal-dialog-custom" @click.stop>
        <div class="modal-header-custom mb-3">
          <h5 class="fw-800 text-dark mb-0" style="font-weight: bold;">Chỉnh Sửa Hóa Đơn Học Phí</h5>
          <button class="border-0 bg-transparent text-muted fs-4 lh-1 p-0 cursor-pointer" @click="closeEditModal">
            <i class="bi bi-x"></i>
          </button>
        </div>
        <div class="modal-form-body p-1">
          <form @submit.prevent="saveEditInvoice">
            <div class="row g-3">
              <!-- Số tiền đóng -->
              <div class="col-md-12">
                <label class="form-label text-xs fw-800 text-muted text-uppercase mb-1">Số tiền thu thực tế (VND) <span class="text-danger">*</span></label>
                <input v-model.number="editInvoice.so_tien" type="number" min="0" class="form-control rounded-pill text-sm px-3 py-2" required />
              </div>

              <!-- Trạng thái -->
              <div class="col-md-12">
                <label class="form-label text-xs fw-800 text-muted text-uppercase mb-1">Trạng thái hóa đơn <span class="text-danger">*</span></label>
                <select v-model.number="editInvoice.trang_thai" class="form-select rounded-pill text-sm px-3 select-custom py-2" required>
                  <option :value="0">Đang chờ duyệt (Chưa thanh toán)</option>
                  <option :value="1">Thành công (Đã thanh toán)</option>
                  <option :value="2">Hủy hóa đơn (Không học)</option>
                </select>
                <small class="text-muted text-xxs mt-1 d-block text-warning">
                  * Lưu ý: Nếu thay đổi trạng thái hóa đơn về Hủy (2) hoặc Chưa thanh toán (0), hệ thống sẽ tự động hủy kích hoạt lớp học của học viên và trả lại 1 slot chỗ trống trong lớp.
                </small>
              </div>

              <!-- Mô tả ghi chú -->
              <div class="col-md-12">
                <label class="form-label text-xs fw-800 text-muted text-uppercase mb-1">Ghi chú điều chỉnh</label>
                <textarea 
                  v-model="editInvoice.mo_ta_ngan" 
                  rows="2" 
                  class="form-control rounded-4 text-sm px-3 py-2" 
                  placeholder="Lý do điều chỉnh thông tin đóng học phí..."
                ></textarea>
              </div>
            </div>

            <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
              <button type="button" class="btn btn-light border rounded-pill px-4 py-2 text-xs fw-800" @click="closeEditModal">
                Hủy
              </button>
              <button type="submit" class="btn btn-primary-theme rounded-pill px-4 py-2 text-xs fw-800" :disabled="saving">
                Lưu thay đổi
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
    </Teleport>
  </div>
</template>

<script>
import baseRequestAdmin from "../../../core/baseRequestAdmin";
import { authStore } from "../../../core/authStore";

export default {
  name: "AdminHoaDon",
  data() {
    return {
      invoices: [],
      searchQuery: "",
      filterDate: "",
      loading: false,
      saving: false,
      showDetailModal: false,
      selectedInvoice: {},
      
      // Tạo mới hóa đơn
      showCreateModal: false,
      newInvoice: {
        id_hoc_vien: "",
        id_khoa: "",
        so_tien: 0,
        trang_thai: 1, // Mặc định là 1 (Đã thanh toán) khi nhân viên tạo tại quầy
        mo_ta_ngan: ""
      },
      
      // Chỉnh sửa hóa đơn
      showEditModal: false,
      editInvoice: {
        id: "",
        so_tien: 0,
        trang_thai: 1,
        mo_ta_ngan: ""
      },

      studentsList: [],
      coursesList: []
    };
  },
  computed: {
    currentUserRole() {
      return Number(authStore.user?.id_chuc_vu || authStore.user?.chuc_vu_id || authStore.user?.chuc_vu?.id || 0);
    },
    filteredInvoices() {
      return this.invoices.filter(invoice => {
        const matchesSearch = 
          (invoice.id_thanh_toan && invoice.id_thanh_toan.toLowerCase().includes(this.searchQuery.toLowerCase())) ||
          (invoice.ho_ten && invoice.ho_ten.toLowerCase().includes(this.searchQuery.toLowerCase())) ||
          (invoice.ten_lop_hoc && invoice.ten_lop_hoc.toLowerCase().includes(this.searchQuery.toLowerCase()));
        
        return matchesSearch;
      });
    },
    invoiceStats() {
      let totalRevenue = 0;
      let successCount = 0;
      let pendingCount = 0;
      let canceledCount = 0;

      this.invoices.forEach(inv => {
        const amt = Number(inv.so_tien || 0);
        if (inv.trang_thai === 1) {
          totalRevenue += amt;
          successCount++;
        } else if (inv.trang_thai === 0) {
          pendingCount++;
        } else if (inv.trang_thai === 2) {
          canceledCount++;
        }
      });

      return { totalRevenue, successCount, pendingCount, canceledCount };
    }
  },
  mounted() {
    this.fetchInvoices();
  },
  methods: {
    fetchInvoices() {
      this.loading = true;
      baseRequestAdmin.get("hoa-don/get-data")
        .then(res => {
          if (res.data && res.data.status) {
            this.invoices = res.data.data || [];
          } else {
            this.$toast.error(res.data.message || "Không thể tải danh sách hóa đơn.");
          }
        })
        .catch(err => {
          console.error(err);
          this.$toast.error("Có lỗi xảy ra khi lấy danh sách hóa đơn.");
        })
        .finally(() => {
          this.loading = false;
        });
    },
    handleDateChange() {
      if (!this.filterDate) {
        this.fetchInvoices();
        return;
      }
      this.loading = true;
      baseRequestAdmin.post("hoa-don/search", { ngay_thanh_toan: this.filterDate })
        .then(res => {
          if (res.data && res.data.status) {
            this.invoices = res.data.data || [];
          } else {
            this.$toast.error(res.data.message || "Bộ lọc thất bại.");
          }
        })
        .catch(err => {
          console.error(err);
          this.$toast.error("Có lỗi xảy ra khi lọc ngày hóa đơn.");
        })
        .finally(() => {
          this.loading = false;
        });
    },
    clearFilters() {
      this.searchQuery = "";
      this.filterDate = "";
      this.fetchInvoices();
    },
    formatDate(dateStr) {
      if (!dateStr) return "N/A";
      const date = new Date(dateStr);
      return date.toLocaleDateString("vi-VN", {
        day: "2-digit",
        month: "2-digit",
        year: "numeric"
      });
    },
    formatCurrency(value) {
      if (!value) return "0đ";
      return new Intl.NumberFormat("vi-VN", { style: "currency", currency: "VND" }).format(value);
    },
    getStatusBadgeClass(status) {
      if (status === 1) return "badge-active";
      if (status === 2) return "badge-closed";
      return "badge-warning";
    },
    getStatusText(status) {
      if (status === 1) return "Thành công";
      if (status === 2) return "Đã hủy/Từ chối";
      return "Đang chờ duyệt";
    },
    getStatusColorClass(status) {
      if (status === 1) return "bg-success";
      if (status === 2) return "bg-danger";
      return "bg-warning";
    },
    getStatusLightColorClass(status) {
      if (status === 1) return "bg-success-light";
      if (status === 2) return "bg-danger-light";
      return "bg-warning-light";
    },
    getStatusTextColorClass(status) {
      if (status === 1) return "text-success";
      if (status === 2) return "text-danger";
      return "text-warning-color";
    },
    openDetailModal(invoice) {
      this.selectedInvoice = { ...invoice };
      this.showDetailModal = true;
    },
    closeDetailModal() {
      this.showDetailModal = false;
      this.selectedInvoice = {};
    },
    changeStatus(newStatus) {
      // Khi bấm từ chối hoặc phê duyệt ở modal xem chi tiết
      // Cũng phải tuân thủ điều kiện nếu hủy hóa đơn đã thanh toán
      if (this.selectedInvoice.trang_thai === 1 && newStatus !== 1) {
        const today = new Date().toISOString().split("T")[0];
        if (this.selectedInvoice.ngay_bat_dau && this.selectedInvoice.ngay_bat_dau <= today) {
          this.$toast.error("Không thể hủy hóa đơn của khóa học đã bắt đầu diễn ra.");
          return;
        }
      }

      this.saving = true;
      baseRequestAdmin.post("hoa-don/update-status", {
        id: this.selectedInvoice.id,
        trang_thai: newStatus
      })
        .then(res => {
          if (res.data && res.data.status) {
            this.$toast.success(res.data.message || "Duyệt trạng thái thành công!");
            this.closeDetailModal();
            this.fetchInvoices();
          } else {
            this.$toast.error(res.data.message || "Duyệt trạng thái thất bại.");
          }
        })
        .catch(err => {
          console.error(err);
          this.$toast.error(err.response?.data?.message || "Có lỗi xảy ra khi phê duyệt.");
        })
        .finally(() => {
          this.saving = false;
        });
    },
    openCreateModal() {
      this.showCreateModal = true;
      this.newInvoice = {
        id_hoc_vien: "",
        id_khoa: "",
        so_tien: 0,
        trang_thai: 1, // Mặc định Đã thanh toán
        mo_ta_ngan: ""
      };
      this.fetchStudents();
      this.fetchCourses();
    },
    closeCreateModal() {
      this.showCreateModal = false;
    },
    openEditModal(invoice) {
      // RÀNG BUỘC FRONTEND: Kiểm tra xem khóa học đã diễn ra chưa
      const today = new Date().toISOString().split("T")[0];
      if (invoice.ngay_bat_dau && invoice.ngay_bat_dau <= today) {
        this.$toast.error("Khóa học liên quan đã khai giảng (" + this.formatDate(invoice.ngay_bat_dau) + "). Không thể chỉnh sửa hoặc hủy hóa đơn này!");
        return;
      }

      this.editInvoice = {
        id: invoice.id,
        so_tien: Number(invoice.so_tien),
        trang_thai: Number(invoice.trang_thai),
        mo_ta_ngan: invoice.mo_ta_ngan || ""
      };
      this.showEditModal = true;
    },
    closeEditModal() {
      this.showEditModal = false;
    },
    fetchStudents() {
      baseRequestAdmin.get("hoc-vien/get-data")
        .then(res => {
          if (res.data && res.data.success) {
            this.studentsList = res.data.data || [];
          }
        })
        .catch(err => {
          console.error("Lỗi lấy danh sách học viên:", err);
        });
    },
    fetchCourses() {
      baseRequestAdmin.get("khoa-hoc/get-data")
        .then(res => {
          if (res.data && res.data.success) {
            this.coursesList = res.data.data || [];
          }
        })
        .catch(err => {
          console.error("Lỗi lấy danh sách khóa học:", err);
        });
    },
    onCourseChange() {
      const selectedCourse = this.coursesList.find(c => c.id_khoa === this.newInvoice.id_khoa);
      if (selectedCourse) {
        const originalPrice = selectedCourse.gia_goc || 0;
        const discount = selectedCourse.phan_tram_uu_dai || 0;
        this.newInvoice.so_tien = originalPrice - (originalPrice * discount / 100);
      }
    },
    createInvoice() {
      if (!this.newInvoice.id_hoc_vien || !this.newInvoice.id_khoa) {
        this.$toast.warning("Vui lòng nhập đầy đủ thông tin.");
        return;
      }
      this.saving = true;
      baseRequestAdmin.post("hoa-don/create", this.newInvoice)
        .then(res => {
          if (res.data && res.data.status) {
            this.$toast.success(res.data.message || "Tạo hóa đơn thành công!");
            this.closeCreateModal();
            this.fetchInvoices();
          } else {
            this.$toast.error(res.data.message || "Tạo hóa đơn thất bại.");
          }
        })
        .catch(err => {
          console.error(err);
          this.$toast.error(err.response?.data?.message || "Có lỗi xảy ra khi tạo hóa đơn.");
        })
        .finally(() => {
          this.saving = false;
        });
    },
    saveEditInvoice() {
      this.saving = true;
      baseRequestAdmin.put("hoa-don/update/" + this.editInvoice.id, this.editInvoice)
        .then(res => {
          if (res.data && res.data.status) {
            this.$toast.success(res.data.message || "Cập nhật hóa đơn thành công!");
            this.closeEditModal();
            this.fetchInvoices();
          } else {
            this.$toast.error(res.data.message || "Cập nhật hóa đơn thất bại.");
          }
        })
        .catch(err => {
          console.error(err);
          this.$toast.error(err.response?.data?.message || "Có lỗi xảy ra khi cập nhật hóa đơn.");
        })
        .finally(() => {
          this.saving = false;
        });
    }
  }
};
</script>

<style scoped>
.hoa-don-management-container {
  font-family: 'Outfit', sans-serif;
  background-color: #FAF8F6;
  min-height: 100vh;
}
.fw-800 { font-weight: 800; }
.fw-700 { font-weight: 700; }
.fw-600 { font-weight: 600; }

.badge-code {
  background-color: #F8F1ED;
  color: #8A6935;
  border: 1px solid rgba(196, 164, 108, 0.06);
  border-radius: 8px;
  padding: 0.25rem 0.5rem;
  font-size: 0.8rem;
  font-weight: 700;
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

.badge-active {
  background-color: rgba(45, 206, 137, 0.1);
  color: #2dce89;
}
.badge-closed {
  background-color: rgba(245, 54, 92, 0.1);
  color: #f5365c;
}
.badge-warning {
  background-color: rgba(251, 99, 64, 0.1);
  color: #fb6340;
}

/* Action button style */
.action-btn {
  width: 32px;
  height: 32px;
  border-radius: 8px;
  background-color: #FAF8F6;
  border: none;
  display: flex;
  align-items: center;
  justify-content: center;
  transition: all 0.2s ease;
  padding: 0;
  cursor: pointer;
}
.action-btn:hover {
  transform: translateY(-2px);
  filter: brightness(0.95);
  box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
}

.text-terracotta {
  color: var(--primary-color, #8A6935) !important;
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

.refresh-btn {
  width: 36px;
  height: 36px;
  border-radius: 50%;
  background-color: #FAF8F6;
  border: 1px solid rgba(196, 164, 108, 0.08);
  display: flex;
  align-items: center;
  justify-content: center;
  transition: all 0.2s ease;
}
.refresh-btn:hover {
  transform: rotate(180deg);
  background-color: #FFF2F0;
}

/* Custom Modal */
.modal-backdrop-custom {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background-color: rgba(74, 69, 67, 0.55);
  backdrop-filter: blur(4px);
  display: flex;
  align-items: center;
  justify-content: center;
  opacity: 0;
  pointer-events: none;
  transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
  z-index: 1060;
}
.modal-backdrop-custom.show {
  opacity: 1;
  pointer-events: auto;
}
.modal-dialog-custom {
  width: 100%;
  max-width: 580px;
  background: #ffffff;
  border-radius: 20px;
  padding: 2rem;
  box-shadow: 0 20px 50px rgba(74, 69, 67, 0.15);
  transform: translateY(20px);
  transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
}
.modal-backdrop-custom.show .modal-dialog-custom {
  transform: translateY(0);
}

.modal-header-custom {
  display: flex;
  justify-content: space-between;
  align-items: center;
  border-bottom: 1px solid rgba(196, 164, 108, 0.08);
  padding-bottom: 1rem;
}
.modal-form-body {
  max-height: 60vh;
  overflow-y: auto;
  padding-right: 5px;
}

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

/* Stats Dashboard widgets */
.dashboard-stat-card {
  box-shadow: 0 4px 20px rgba(0, 0, 0, 0.02);
  transition: transform 0.2s ease, box-shadow 0.2s ease;
  border-radius: 16px;
  border-color: #EBE2D6 !important;
}
.dashboard-stat-card:hover {
  transform: translateY(-2px);
  box-shadow: 0 10px 25px rgba(196, 164, 108, 0.08);
}
.icon-box {
  width: 50px;
  height: 50px;
  display: flex;
  align-items: center;
  justify-content: center;
}
.bg-success-light {
  background-color: rgba(45, 206, 137, 0.1) !important;
  color: #2dce89 !important;
}
.bg-warning-light {
  background-color: rgba(251, 99, 64, 0.1) !important;
  color: #fb6340 !important;
}
.bg-danger-light {
  background-color: rgba(245, 54, 92, 0.1) !important;
  color: #f5365c !important;
}

/* Receipt Modal Styles */
.receipt-card {
  border: 1px solid #EBE2D6;
  position: relative;
  background-color: #ffffff;
}
.status-top-bar {
  height: 6px;
  width: 100%;
}
.amount-banner {
  border: 1px solid rgba(0,0,0,0.02);
}
.receipt-slip {
  border: 1px dashed #EBE2D6 !important;
  background-color: #FCFAF8 !important;
}
.hover-rotate {
  transition: transform 0.2s ease, opacity 0.2s ease;
  opacity: 0.8;
}
.hover-rotate:hover {
  transform: rotate(90deg);
  opacity: 1;
}
.tracking-wider {
  letter-spacing: 0.5px;
}
.text-warning-color {
  color: #fb6340 !important;
}

/* Unified Admin Styles */
.content-card {
  background: #ffffff;
  border-radius: 1.25rem;
  border: 1px solid rgba(196, 164, 108, 0.05);
  box-shadow: 0 4px 20px rgba(0, 0, 0, 0.02);
  padding: 1.25rem;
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

.scrollbar-thin::-webkit-scrollbar {
  height: 6px;
  width: 6px;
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
</style>
