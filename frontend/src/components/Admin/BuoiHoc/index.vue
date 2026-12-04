<template>
  <div class="buoi-hoc-management-container py-2 animate-fade-in">
    <!-- Header Welcome Area -->
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
      <div>
        <h4 class="fw-800 text-dark mb-1" style="font-weight: bold;">Lịch Học & Buổi Học Hệ Thống</h4>
        <p class="text-muted text-sm mb-0">Quản lý, điều chỉnh ngày giờ học và theo dõi lịch học của toàn hệ thống DACHAIN dưới dạng lịch tháng trực quan.</p>
      </div>
      <div>
        <button class="refresh-btn d-flex align-items-center justify-content-center border" title="Tải lại danh sách" @click="fetchSessions">
          <i class="bi bi-arrow-clockwise text-terracotta"></i>
        </button>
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
              class="search-input border-0 bg-transparent text-sm w-100 outline-none fw-600" 
              placeholder="Tìm kiếm theo tên khóa học..."
            />
            <button v-if="searchQuery" class="clear-btn border-0 bg-transparent text-muted p-0 lh-1" @click="searchQuery = ''">
              <i class="bi bi-x-circle-fill"></i>
            </button>
          </div>
        </div>
        
        <!-- Legend Area -->
        <div class="col-md-6 col-lg-8 d-flex justify-content-md-end gap-3 flex-wrap text-xs fw-700">
          <div class="d-flex align-items-center gap-1.5">
            <span class="legend-dot bg-success-legend"></span>
            <span class="text-muted">Đã hoàn thành</span>
          </div>
          <div class="d-flex align-items-center gap-1.5">
            <span class="legend-dot bg-warning-legend"></span>
            <span class="text-muted">Sắp diễn ra</span>
          </div>
          <div class="d-flex align-items-center gap-1.5">
            <span class="legend-dot bg-danger-legend"></span>
            <span class="text-muted">Tạm hoãn / Đã hủy</span>
          </div>
        </div>
      </div>
    </div>

    <!-- Main Content: Calendar Card -->
    <div class="content-card">
      <div v-if="loading" class="text-center py-5">
        <div class="spinner-border text-primary-theme" role="status">
          <span class="visually-hidden">Đang tải...</span>
        </div>
        <p class="text-muted text-sm mt-2">Đang kết nối API và tải lịch biểu buổi học...</p>
      </div>

      <div v-else class="calendar-container">
        <!-- Calendar Header controls -->
        <div class="d-flex justify-content-between align-items-center mb-4">
          <h5 class="fw-800 text-dark mb-0 d-flex align-items-center gap-2" style="font-weight: bold;">
            <i class="bi bi-calendar3 text-terracotta"></i>
            <span>{{ months[currentMonth] }} - {{ currentYear }}</span>
          </h5>
          <div class="d-flex gap-2">
            <button class="btn btn-light-theme btn-sm" @click="goToToday">Hôm nay</button>
            <div class="btn-group">
              <button class="btn btn-light-theme btn-sm border-end" @click="prevMonth">
                <i class="bi bi-chevron-left"></i>
              </button>
              <button class="btn btn-light-theme btn-sm" @click="nextMonth">
                <i class="bi bi-chevron-right"></i>
              </button>
            </div>
          </div>
        </div>

        <!-- Calendar Grid -->
        <div class="calendar-grid">
          <!-- Week Headers -->
          <div class="grid-header text-center fw-800 text-muted text-xxs mb-2" v-for="dayName in weekDays" :key="dayName">
            {{ dayName }}
          </div>

          <!-- Grid Cells -->
          <div 
            v-for="cell in gridDays" 
            :key="cell.dateString"
            class="grid-cell p-2 border d-flex flex-column justify-content-between"
            :class="{
              'bg-light opacity-50': !cell.isCurrentMonth,
              'border-primary-color border-2 shadow-sm': isToday(cell.dateString),
              'cell-active': cell.isCurrentMonth
            }"
          >
            <div class="d-flex justify-content-between align-items-center mb-1">
              <span class="cell-day-num fw-800 text-xs" :class="isToday(cell.dateString) ? 'text-primary-color fw-800' : 'text-dark'">
                {{ cell.day }}
              </span>
              <span v-if="getSessionsForDate(cell.dateString).length > 0" class="badge bg-light border text-xxs text-dark px-1.5 py-0.5 rounded-pill">
                {{ getSessionsForDate(cell.dateString).length }}
              </span>
            </div>

            <!-- Scrollable session list inside cell -->
            <div class="cell-sessions-scroll flex-grow-1 overflow-auto pe-1 d-flex flex-column gap-1.5" style="max-height: 90px;">
              <div 
                v-for="sess in getSessionsForDate(cell.dateString)" 
                :key="sess.id"
                class="sess-tag px-2 py-1 rounded cursor-pointer transition-all"
                :class="[getStatusColorClass(sess), { 'sess-locked': !isEditable(sess) }]"
                v-b-tooltip.hover
                :title="sess.khoa_hoc?.ten_khoa + ' - Buổi ' + sess.so_buoi + ' (' + formatTime(sess.gio_bat_dau) + ' - ' + formatTime(sess.gio_ket_thuc) + ')'"
                @click.stop="handleSessionClick(sess)"
              >
                <div class="d-flex justify-content-between align-items-center gap-1">
                  <span class="sess-name truncate fw-700 text-xxs flex-grow-1">{{ sess.khoa_hoc?.ten_khoa || 'Lớp' }}</span>
                  <i v-if="!isEditable(sess)" class="bi bi-lock-fill text-xxs opacity-60"></i>
                </div>
                <div class="sess-time text-xxs opacity-75 mt-0.5">{{ formatTime(sess.gio_bat_dau) }} - {{ formatTime(sess.gio_ket_thuc) }}</div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Edit Modal -->
    <Teleport to="body">
      <div class="modal fade" id="editSessionModal" tabindex="-1" aria-hidden="true" ref="editModalEle">
        <div class="modal-dialog modal-dialog-centered">
          <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden bg-white">
            <div class="modal-header border-0 bg-white text-dark p-4 pb-2">
              <h5 class="modal-title fw-800 text-dark" style="font-weight: bold;">Điều Chỉnh Buổi Học</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
              <form @submit.prevent="saveSession">
                <div class="mb-3">
                  <label class="form-label fw-800 small text-uppercase opacity-75 mb-1">Khóa học</label>
                  <input type="text" class="form-control bg-light rounded-3 text-sm fw-700 border-0 py-2.5 px-3" :value="formModel.ten_khoa" readonly />
                </div>
                <div class="mb-3">
                  <label class="form-label fw-800 small text-uppercase opacity-75 mb-1">Buổi thứ</label>
                  <input type="text" class="form-control bg-light rounded-3 text-sm fw-700 border-0 py-2.5 px-3" :value="'Buổi ' + formModel.so_buoi" readonly />
                </div>
                <div class="mb-3">
                  <label class="form-label fw-800 small text-uppercase opacity-75 mb-1">Ngày học <span class="text-danger">*</span></label>
                  <input type="date" class="form-control rounded-3 text-sm fw-700 input-custom" v-model="formModel.ngay_hoc" required />
                </div>
                <div class="row g-3 mb-3">
                  <div class="col-6">
                    <label class="form-label fw-800 small text-uppercase opacity-75 mb-1">Giờ bắt đầu <span class="text-danger">*</span></label>
                    <input type="time" class="form-control rounded-3 text-sm fw-700 input-custom" v-model="formModel.gio_bat_dau" required />
                  </div>
                  <div class="col-6">
                    <label class="form-label fw-800 small text-uppercase opacity-75 mb-1">Giờ kết thúc <span class="text-danger">*</span></label>
                    <input type="time" class="form-control rounded-3 text-sm fw-700 input-custom" v-model="formModel.gio_ket_thuc" required />
                  </div>
                </div>
                <div class="mb-4">
                  <label class="form-label fw-800 small text-uppercase opacity-75 mb-1">Trạng thái</label>
                  <select class="form-select rounded-3 text-sm fw-700 input-custom" v-model="formModel.trang_thai">
                    <option :value="1">Hoạt động</option>
                    <option :value="0">Tạm hoãn</option>
                  </select>
                </div>
                
                <div class="d-flex gap-3">
                  <button type="button" class="btn btn-light border px-4 py-2.5 flex-fill fw-700 rounded-3" data-bs-dismiss="modal">Hủy bỏ</button>
                  <button type="submit" class="btn btn-primary-theme px-4 py-2.5 flex-fill fw-800 shadow-sm rounded-3" :disabled="saving">
                    <span v-if="saving" class="spinner-border spinner-border-sm"></span>
                    Lưu thay đổi
                  </button>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </Teleport>
  </div>
</template>

<script>
import baseRequestAdmin from "../../../core/baseRequestAdmin";

export default {
  name: "AdminBuoiHoc",
  data() {
    return {
      sessions: [],
      searchQuery: "",
      loading: false,
      saving: false,
      editModal: null,
      currentYear: new Date().getFullYear(),
      currentMonth: new Date().getMonth(),
      months: [
        'Tháng 1', 'Tháng 2', 'Tháng 3', 'Tháng 4', 'Tháng 5', 'Tháng 6',
        'Tháng 7', 'Tháng 8', 'Tháng 9', 'Tháng 10', 'Tháng 11', 'Tháng 12'
      ],
      weekDays: ['Thứ 2', 'Thứ 3', 'Thứ 4', 'Thứ 5', 'Thứ 6', 'Thứ 7', 'Chủ nhật'],
      formModel: {
        id: null,
        ten_khoa: "",
        so_buoi: 0,
        ngay_hoc: "",
        gio_bat_dau: "",
        gio_ket_thuc: "",
        trang_thai: 1
      }
    };
  },
  computed: {
    filteredSessions() {
      return this.sessions.filter(s => {
        const matchesSearch = s.khoa_hoc?.ten_khoa?.toLowerCase().includes(this.searchQuery.toLowerCase());
        return matchesSearch;
      });
    },
    gridDays() {
      const days = [];
      const totalDays = this.getDaysInMonth(this.currentYear, this.currentMonth);
      const firstDay = this.getFirstDayOfMonth(this.currentYear, this.currentMonth);

      const prevMonthVal = this.currentMonth === 0 ? 11 : this.currentMonth - 1;
      const prevYearVal = this.currentMonth === 0 ? this.currentYear - 1 : this.currentYear;
      const totalPrevDays = this.getDaysInMonth(prevYearVal, prevMonthVal);
      for (let i = firstDay - 1; i >= 0; i--) {
        const d = totalPrevDays - i;
        days.push({
          day: d,
          month: prevMonthVal,
          year: prevYearVal,
          isCurrentMonth: false,
          dateString: this.formatDateString(prevYearVal, prevMonthVal, d)
        });
      }

      for (let d = 1; d <= totalDays; d++) {
        days.push({
          day: d,
          month: this.currentMonth,
          year: this.currentYear,
          isCurrentMonth: true,
          dateString: this.formatDateString(this.currentYear, this.currentMonth, d)
        });
      }

      const remainingCells = 42 - days.length;
      const nextMonthVal = this.currentMonth === 11 ? 0 : this.currentMonth + 1;
      const nextYearVal = this.currentMonth === 11 ? this.currentYear + 1 : this.currentYear;
      for (let d = 1; d <= remainingCells; d++) {
        days.push({
          day: d,
          month: nextMonthVal,
          year: nextYearVal,
          isCurrentMonth: false,
          dateString: this.formatDateString(nextYearVal, nextMonthVal, d)
        });
      }

      return days;
    }
  },
  mounted() {
    this.fetchSessions();
    if (window.bootstrap) {
      this.editModal = new window.bootstrap.Modal(this.$refs.editModalEle);
    }
  },
  methods: {
    fetchSessions() {
      this.loading = true;
      baseRequestAdmin.get("buoi-hoc/get-data")
        .then(res => {
          if (res.data && res.data.success) {
            this.sessions = res.data.data || [];
          } else {
            this.$toast.error(res.data.message || "Không thể tải danh sách buổi học.");
          }
        })
        .catch(err => {
          console.error(err);
          this.$toast.error("Lỗi khi kết nối đến hệ thống.");
        })
        .finally(() => {
          this.loading = false;
        });
    },
    getDaysInMonth(year, month) {
      return new Date(year, month + 1, 0).getDate();
    },
    getFirstDayOfMonth(year, month) {
      const day = new Date(year, month, 1).getDay();
      return day === 0 ? 6 : day - 1; // 0 = Thứ 2, 6 = Chủ nhật
    },
    formatDateString(year, month, day) {
      const m = String(month + 1).padStart(2, '0');
      const d = String(day).padStart(2, '0');
      return `${year}-${m}-${d}`;
    },
    getSessionsForDate(dateString) {
      return this.filteredSessions.filter(s => {
        const sDate = s.ngay_hoc ? s.ngay_hoc.split('T')[0] : '';
        return sDate === dateString;
      });
    },
    isToday(dateString) {
      const todayStr = this.formatDateString(new Date().getFullYear(), new Date().getMonth(), new Date().getDate());
      return dateString === todayStr;
    },
    isEditable(sess) {
      if (!sess.ngay_hoc || !sess.gio_bat_dau) return false;
      const dateStr = sess.ngay_hoc.split('T')[0];
      const sessionDateTime = new Date(`${dateStr}T${sess.gio_bat_dau}`);
      const now = new Date();
      return sessionDateTime > now;
    },
    getStatusColorClass(sess) {
      if (sess.trang_thai === 0) {
        return 'status-absent';
      }
      return this.isEditable(sess) ? 'status-upcoming' : 'status-present';
    },
    handleSessionClick(sess) {
      if (!this.$hasPermission(10)) {
        this.$toast.info("Bạn chỉ có quyền xem thông tin buổi học, không có quyền chỉnh sửa.");
        return;
      }
      if (this.isEditable(sess)) {
        this.openEditModal(sess);
      } else {
        this.$toast.warning("Buổi học này đã diễn ra hoặc đã quá thời gian bắt đầu, không thể chỉnh sửa!");
      }
    },
    openEditModal(session) {
      this.formModel = {
        id: session.id,
        ten_khoa: session.khoa_hoc?.ten_khoa || "N/A",
        so_buoi: session.so_buoi,
        ngay_hoc: session.ngay_hoc ? session.ngay_hoc.split('T')[0] : "",
        gio_bat_dau: this.formatTime(session.gio_bat_dau),
        gio_ket_thuc: this.formatTime(session.gio_ket_thuc),
        trang_thai: session.trang_thai
      };
      this.editModal.show();
    },
    saveSession() {
      this.saving = true;
      baseRequestAdmin.put(`buoi-hoc/update/${this.formModel.id}`, {
        ngay_hoc: this.formModel.ngay_hoc,
        gio_bat_dau: this.formModel.gio_bat_dau,
        gio_ket_thuc: this.formModel.gio_ket_thuc,
        trang_thai: this.formModel.trang_thai
      })
        .then(res => {
          if (res.data && res.data.success) {
            this.$toast.success(res.data.message || "Cập nhật buổi học thành công!");
            this.editModal.hide();
            this.fetchSessions();
          } else {
            this.$toast.error(res.data.message || "Cập nhật buổi học thất bại.");
          }
        })
        .catch(err => {
          console.error(err);
          const errorMsg = err.response?.data?.message || "Có lỗi xảy ra khi lưu buổi học.";
          this.$toast.error(errorMsg);
        })
        .finally(() => {
          this.saving = false;
        });
    },
    goToToday() {
      this.currentYear = new Date().getFullYear();
      this.currentMonth = new Date().getMonth();
    },
    prevMonth() {
      if (this.currentMonth === 0) {
        this.currentMonth = 11;
        this.currentYear--;
      } else {
        this.currentMonth--;
      }
    },
    nextMonth() {
      if (this.currentMonth === 11) {
        this.currentMonth = 0;
        this.currentYear++;
      } else {
        this.currentMonth++;
      }
    },
    formatTime(timeStr) {
      if (!timeStr) return "";
      return timeStr.substring(0, 5);
    }
  }
};
</script>

<style scoped>
.buoi-hoc-management-container {
  font-family: 'Outfit', sans-serif;
}

.content-card {
  background: #ffffff;
  border-radius: 1.25rem;
  border: 1px solid rgba(196, 164, 108, 0.05);
  box-shadow: 0 4px 20px rgba(0, 0, 0, 0.02);
  padding: 1.25rem;
}

.text-terracotta {
  color: var(--primary-color, #8A6935) !important;
}

/* Nút bấm light theme */
.btn-light-theme {
  background: #FCFAF8;
  border: 1px solid #EBE2D6;
  color: #5A5452;
  border-radius: 20px;
  padding: 6px 16px;
  font-size: 13px;
  font-weight: 700;
  transition: all 0.2s ease;
}
.btn-light-theme:hover {
  background: #EBE2D6;
  color: #8A6935;
}

/* Grid Lịch */
.calendar-grid {
  display: grid;
  grid-template-columns: repeat(7, minmax(0, 1fr));
  gap: 8px;
}
.grid-header {
  font-size: 11px;
  text-transform: uppercase;
  color: #8B8582;
  letter-spacing: 0.5px;
}
.grid-cell {
  aspect-ratio: 1 / 1.1;
  border-radius: 12px;
  border-color: #EBE2D6 !important;
  transition: all 0.2s ease;
  position: relative;
  min-height: 125px;
}
.cell-active {
  background: #fff;
}
.cell-day-num {
  font-size: 13px;
}

/* Scroll list inside cell */
.cell-sessions-scroll::-webkit-scrollbar {
  width: 4px;
}
.cell-sessions-scroll::-webkit-scrollbar-track {
  background: transparent;
}
.cell-sessions-scroll::-webkit-scrollbar-thumb {
  background: #EBE2D6;
  border-radius: 4px;
}
.cell-sessions-scroll::-webkit-scrollbar-thumb:hover {
  background: #8A6935;
}

/* Session item tag */
.sess-tag {
  font-size: 9px;
  text-align: left;
  line-height: 1.2;
  border: 1px solid transparent;
}
.sess-tag:hover:not(.sess-locked) {
  transform: translateY(-1px);
  box-shadow: 0 4px 8px rgba(196, 164, 108, 0.1);
}
.sess-name {
  font-weight: 700;
}
.truncate {
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}
.sess-locked {
  cursor: not-allowed;
  opacity: 0.65;
  border: 1px dashed rgba(196, 164, 108, 0.15) !important;
}

/* Legend Area */
.legend-dot {
  width: 10px;
  height: 10px;
  border-radius: 50%;
  display: inline-block;
}
.bg-success-legend {
  background-color: #2dce89;
}
.bg-warning-legend {
  background-color: #fb6340;
}
.bg-danger-legend {
  background-color: #f5365c;
}

/* Trạng thái */
.status-upcoming {
  background-color: #FFF9E6 !important;
  color: #B27B00 !important;
  border: 1px solid #FFE79A !important;
}
.status-present {
  background-color: #E6F4EA !important;
  color: #137333 !important;
  border: 1px solid #C4EED0 !important;
}
.status-absent {
  background-color: #FCE8E6 !important;
  color: #C5221F !important;
  border: 1px solid #FAD2CF !important;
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

.input-custom {
  border: 1.5px solid rgba(196, 164, 108, 0.08) !important;
  padding: 0.6rem 0.75rem;
  transition: all 0.2s ease;
}

.input-custom:focus {
  border-color: var(--primary-color, #8A6935) !important;
  box-shadow: 0 0 0 3px rgba(196, 164, 108, 0.08) !important;
}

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

.refresh-btn {
  width: 36px;
  height: 36px;
  border-radius: 50%;
  background-color: #FAF8F6;
  border: 1px solid rgba(196, 164, 108, 0.08);
  transition: all 0.2s ease;
}
.refresh-btn:hover {
  transform: rotate(180deg);
  background-color: #FFF2F0;
}
.spinner-border {
  color: var(--primary-color, #8A6935) !important;
}
.animate-fade-in {
  animation: fadeIn 0.4s ease-out forwards;
}
@keyframes fadeIn {
  from {
    opacity: 0;
    transform: translateY(10px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}
</style>
