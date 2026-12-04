<template>
  <div class="schedule-container py-2 animate-fade-in">
    <!-- Header Page Actions -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
      <div>
        <h4 class="fw-800 text-dark mb-1" style="font-weight: bold;">Lịch Giảng Dạy & Lớp Phụ Trách</h4>
        <p class="text-muted text-sm mb-0">Theo dõi lịch trình, sỹ số lớp và thực hiện điểm danh học viên nhanh chóng.</p>
      </div>
      <div>
        <button class="btn btn-light border rounded-pill px-4 py-2 text-xs fw-800 d-flex align-items-center gap-2 hover-bg-neutral" @click="loadLichDay">
          <i class="bi bi-arrow-clockwise"></i> Tải lại lịch dạy
        </button>
      </div>
    </div>

    <!-- Stats row -->
    <div class="row g-4 mb-4">
      <div class="col-md-3">
        <div class="dashboard-stat-card border bg-white p-3 rounded-4 d-flex align-items-center gap-3">
          <div class="icon-box bg-primary-light text-primary-color rounded-3">
            <i class="bi bi-calendar-check fs-4"></i>
          </div>
          <div>
            <span class="text-xs text-muted fw-700 uppercase d-block">Tổng số buổi dạy</span>
            <strong class="text-dark fs-5 fw-800">{{ stats.total }}</strong>
          </div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="dashboard-stat-card border bg-white p-3 rounded-4 d-flex align-items-center gap-3">
          <div class="icon-box bg-success-light text-success rounded-3">
            <i class="bi bi-patch-check-fill fs-4"></i>
          </div>
          <div>
            <span class="text-xs text-muted fw-700 uppercase d-block">Đã hoàn thành</span>
            <strong class="text-dark fs-5 fw-800">{{ stats.completed }}</strong>
          </div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="dashboard-stat-card border bg-white p-3 rounded-4 d-flex align-items-center gap-3">
          <div class="icon-box bg-warning-light text-warning rounded-3">
            <i class="bi bi-hourglass-split fs-4"></i>
          </div>
          <div>
            <span class="text-xs text-muted fw-700 uppercase d-block">Sắp diễn ra</span>
            <strong class="text-dark fs-5 fw-800">{{ stats.upcoming }}</strong>
          </div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="dashboard-stat-card border bg-white p-3 rounded-4 d-flex align-items-center gap-3">
          <div class="icon-box bg-danger-light text-danger rounded-3">
            <i class="bi bi-x-circle-fill fs-4"></i>
          </div>
          <div>
            <span class="text-xs text-muted fw-700 uppercase d-block">Lớp đã hủy</span>
            <strong class="text-dark fs-5 fw-800">{{ stats.canceled }}</strong>
          </div>
        </div>
      </div>
    </div>

    <!-- Main Content -->
    <div v-if="loading" class="text-center py-5">
      <div class="spinner-border text-primary-color" role="status"></div>
      <p class="text-muted text-sm mt-3">Đang tải lịch giảng dạy của quý thầy cô...</p>
    </div>

    <div v-else class="row g-4">
      <!-- Calendar Grid Panel -->
      <div class="col-lg-8">
        <div class="card-custom border bg-white p-4">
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
                'cell-active': cell.isCurrentMonth,
                'cell-selected': selectedDate === cell.dateString
              }"
              @click="selectDate(cell.dateString)"
            >
              <div class="d-flex justify-content-between align-items-center">
                <span class="cell-day-num fw-800 text-xs" :class="isToday(cell.dateString) ? 'text-primary-color fw-800' : 'text-dark'">
                  {{ cell.day }}
                </span>
                <!-- Indicator dot if there are teaching sessions -->
                <span v-if="getSessionsForDate(cell.dateString).length > 0" class="dot-indicator"></span>
              </div>

              <!-- Miniature session list inside grid cell -->
              <div class="cell-sessions-list mt-1 flex-grow-1 d-flex flex-column gap-1 overflow-hidden">
                <div 
                  v-for="sess in getSessionsForDate(cell.dateString)" 
                  :key="sess.id"
                  class="cell-sess-tag text-xxs px-1.5 py-0.5 rounded truncate"
                  :class="getStatusColorClass(sess)"
                  v-b-tooltip.hover
                  :title="sess.khoa_hoc?.ten_khoa + ' - Buổi ' + sess.so_buoi"
                >
                  {{ sess.khoa_hoc?.ten_khoa || 'Lớp học' }}
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Schedule Details Panel -->
      <div class="col-lg-4">
        <div class="card-custom border bg-white p-4 height-full d-flex flex-column" style="min-height: 480px;">
          <h5 class="fw-800 text-dark border-bottom pb-3 mb-4" style="font-weight: bold;">
            <i class="bi bi-clock-history text-terracotta me-2"></i>Lịch Trình Chi Tiết
          </h5>

          <!-- Date Selected Info -->
          <div class="selected-date-header mb-4 p-3 bg-light rounded-4 border text-center">
            <span class="text-muted d-block text-xxs uppercase fw-700 mb-1">Ngày đã chọn</span>
            <strong class="text-dark fs-6">{{ formatSelectedDate(selectedDate) }}</strong>
          </div>

          <!-- Sessions on selected date -->
          <div class="selected-sessions flex-grow-1 overflow-auto pe-1">
            <div v-if="getSessionsForDate(selectedDate).length === 0" class="text-center py-5 text-muted">
              <i class="bi bi-calendar-x fs-2 d-block mb-3 opacity-30"></i>
              Không có lịch dạy vào ngày này.
            </div>

            <!-- Modern Timeline list -->
            <div v-else class="timeline-list d-flex flex-column gap-4 position-relative ps-3">
              <div class="timeline-line"></div>

              <div 
                v-for="sess in getSessionsForDate(selectedDate)" 
                :key="sess.id"
                class="timeline-item position-relative"
              >
                <!-- Timeline Bullet representing state -->
                <div class="timeline-bullet" :class="getStatusBulletClass(sess)"></div>

                <div class="session-detail-card p-3 border rounded-4 bg-light shadow-sm">
                  <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="badge bg-white text-muted border text-xxs font-monospace">{{ sess.id_buoi_hoc }}</span>
                    <span class="badge text-xxs px-2 py-0.5 rounded-pill font-weight-bold" :class="getStatusBadgeClass(sess)">
                      {{ getStatusLabel(sess) }}
                    </span>
                  </div>

                  <strong class="text-dark d-block text-sm mb-1 leading-1-3">{{ sess.khoa_hoc?.ten_khoa || 'Lớp học' }}</strong>
                  <span class="text-xs text-muted d-block mb-2">Bài giảng buổi thứ {{ sess.so_buoi }}</span>

                  <div class="d-flex justify-content-between align-items-center mt-3 border-top pt-2">
                    <span class="text-xs text-secondary-custom fw-600">
                      <i class="bi bi-clock me-1"></i>{{ formatTime(sess.gio_bat_dau) }} - {{ formatTime(sess.gio_ket_thuc) }}
                    </span>
                    
                    <button 
                      v-if="sess.trang_thai === 1"
                      @click="goToDiemDanh(sess)"
                      class="btn btn-primary-theme btn-xs rounded-pill px-3 py-1-5 text-xxs text-white d-flex align-items-center gap-1"
                    >
                      <i class="bi bi-person-check"></i> Điểm danh
                    </button>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, getCurrentInstance } from 'vue';
import { useRouter } from 'vue-router';
import axios from 'axios';

const router = useRouter();
const { proxy } = getCurrentInstance();

const goToDiemDanh = (sess) => {
  if (sess.khoa_hoc?.trang_thai === 3) {
    proxy.$toast.error('Khóa học này đã hoàn thành. Bạn không được phép quản lý điểm danh nữa.');
    return;
  }

  const sessionDate = new Date(sess.ngay_hoc);
  const timeParts = sess.gio_bat_dau.split(':');
  sessionDate.setHours(parseInt(timeParts[0], 10), parseInt(timeParts[1], 10), 0, 0);

  const now = new Date();
  if (now < sessionDate) {
    const dateFormatted = new Date(sess.ngay_hoc).toLocaleDateString('vi-VN', {
      day: '2-digit',
      month: '2-digit',
      year: 'numeric'
    });
    const timeFormatted = sess.gio_bat_dau.substring(0, 5);
    proxy.$toast.error(`Buổi học chưa bắt đầu. Không thể điểm danh trước thời gian diễn ra: ${dateFormatted} lúc ${timeFormatted}.`);
    return;
  }

  router.push(`/giang-vien/diem-danh/${sess.id}`);
};

const loading = ref(true);
const sessions = ref([]);
const selectedDate = ref(formatDateString(new Date().getFullYear(), new Date().getMonth(), new Date().getDate()));

const currentYear = ref(new Date().getFullYear());
const currentMonth = ref(new Date().getMonth());

const months = [
  'Tháng 1', 'Tháng 2', 'Tháng 3', 'Tháng 4', 'Tháng 5', 'Tháng 6',
  'Tháng 7', 'Tháng 8', 'Tháng 9', 'Tháng 10', 'Tháng 11', 'Tháng 12'
];
const weekDays = ['Thứ 2', 'Thứ 3', 'Thứ 4', 'Thứ 5', 'Thứ 6', 'Thứ 7', 'Chủ nhật'];

// 1. Tải lịch giảng dạy
const loadLichDay = async () => {
  loading.value = true;
  const token = localStorage.getItem('giang_vien_token');
  try {
    const res = await axios.get('http://127.0.0.1:8000/api/instructor/lich-day', {
      headers: { Authorization: `Bearer ${token}` }
    });
    if (res.data && res.data.success) {
      sessions.value = res.data.data || [];
    } else {
      proxy.$toast.error(res.data.message || 'Không thể tải dữ liệu lịch dạy.');
    }
  } catch (error) {
    console.error('Lỗi tải lịch dạy:', error);
    proxy.$toast.error('Có lỗi xảy ra khi kết nối máy chủ.');
  } finally {
    loading.value = false;
  }
};

// 2. Thống kê lịch dạy
const stats = computed(() => {
  const total = sessions.value.length;
  let completed = 0;
  let upcoming = 0;
  let canceled = 0;

  const today = new Date();
  today.setHours(0, 0, 0, 0);

  sessions.value.forEach(s => {
    if (s.trang_thai === 0) {
      canceled++;
    } else {
      const sessionDate = new Date(s.ngay_hoc);
      sessionDate.setHours(0, 0, 0, 0);

      if (sessionDate > today) {
        upcoming++;
      } else {
        completed++;
      }
    }
  });

  return { total, completed, upcoming, canceled };
});

// 3. Calendar Grid Generation
function getDaysInMonth(year, month) {
  return new Date(year, month + 1, 0).getDate();
}

function getFirstDayOfMonth(year, month) {
  const day = new Date(year, month, 1).getDay();
  return day === 0 ? 6 : day - 1; // 0 = Thứ 2, 6 = Chủ nhật
}

function formatDateString(year, month, day) {
  const m = String(month + 1).padStart(2, '0');
  const d = String(day).padStart(2, '0');
  return `${year}-${m}-${d}`;
}

const gridDays = computed(() => {
  const days = [];
  const totalDays = getDaysInMonth(currentYear.value, currentMonth.value);
  const firstDay = getFirstDayOfMonth(currentYear.value, currentMonth.value);

  const prevMonthVal = currentMonth.value === 0 ? 11 : currentMonth.value - 1;
  const prevYearVal = currentMonth.value === 0 ? currentYear.value - 1 : currentYear.value;
  const totalPrevDays = getDaysInMonth(prevYearVal, prevMonthVal);
  for (let i = firstDay - 1; i >= 0; i--) {
    const d = totalPrevDays - i;
    days.push({
      day: d,
      month: prevMonthVal,
      year: prevYearVal,
      isCurrentMonth: false,
      dateString: formatDateString(prevYearVal, prevMonthVal, d)
    });
  }

  for (let d = 1; d <= totalDays; d++) {
    days.push({
      day: d,
      month: currentMonth.value,
      year: currentYear.value,
      isCurrentMonth: true,
      dateString: formatDateString(currentYear.value, currentMonth.value, d)
    });
  }

  const remainingCells = 42 - days.length;
  const nextMonthVal = currentMonth.value === 11 ? 0 : currentMonth.value + 1;
  const nextYearVal = currentMonth.value === 11 ? currentYear.value + 1 : currentYear.value;
  for (let d = 1; d <= remainingCells; d++) {
    days.push({
      day: d,
      month: nextMonthVal,
      year: nextYearVal,
      isCurrentMonth: false,
      dateString: formatDateString(nextYearVal, nextMonthVal, d)
    });
  }

  return days;
});

// 4. Lấy buổi dạy theo ngày
const getSessionsForDate = (dateString) => {
  return sessions.value.filter(s => {
    const sDate = s.ngay_hoc ? s.ngay_hoc.substring(0, 10) : '';
    return sDate === dateString;
  });
};

const isToday = (dateString) => {
  const todayStr = formatDateString(new Date().getFullYear(), new Date().getMonth(), new Date().getDate());
  return dateString === todayStr;
};

const selectDate = (dateString) => {
  selectedDate.value = dateString;
};

// 5. Điều hướng tháng
const prevMonth = () => {
  if (currentMonth.value === 0) {
    currentMonth.value = 11;
    currentYear.value--;
  } else {
    currentMonth.value--;
  }
};

const nextMonth = () => {
  if (currentMonth.value === 11) {
    currentMonth.value = 0;
    currentYear.value++;
  } else {
    currentMonth.value++;
  }
};

const goToToday = () => {
  currentYear.value = new Date().getFullYear();
  currentMonth.value = new Date().getMonth();
  selectedDate.value = formatDateString(currentYear.value, currentMonth.value, new Date().getDate());
};

// 6. Định dạng hiển thị
const formatTime = (timeStr) => {
  if (!timeStr) return '';
  return timeStr.substring(0, 5); // hh:mm
};

const formatSelectedDate = (dateStr) => {
  if (!dateStr) return '';
  const parts = dateStr.split('-');
  return `Thứ ${new Date(dateStr).getDay() === 0 ? 'Nhật' : new Date(dateStr).getDay() + 1}, Ngày ${parts[2]}/${parts[1]}/${parts[0]}`;
};

const getStatusLabel = (session) => {
  if (session.trang_thai === 0) return 'Đã hủy';
  
  const sessionDate = new Date(session.ngay_hoc);
  const today = new Date();
  sessionDate.setHours(0, 0, 0, 0);
  today.setHours(0, 0, 0, 0);

  if (sessionDate > today) return 'Chưa dạy';
  return 'Đã hoàn thành';
};

const getStatusColorClass = (session) => {
  if (session.khoa_hoc?.trang_thai === 3) return 'status-completed';
  const label = getStatusLabel(session);
  if (label === 'Đã hủy') return 'status-absent';
  if (label === 'Chưa dạy') return 'status-upcoming';
  return 'status-present';
};

const getStatusBadgeClass = (session) => {
  if (session.khoa_hoc?.trang_thai === 3) return 'bg-info-light text-info';
  const label = getStatusLabel(session);
  if (label === 'Đã hủy') return 'bg-danger-light text-danger';
  if (label === 'Chưa dạy') return 'bg-warning-light text-warning';
  return 'bg-success-light text-success';
};

const getStatusBulletClass = (session) => {
  if (session.khoa_hoc?.trang_thai === 3) return 'bullet-info';
  const label = getStatusLabel(session);
  if (label === 'Đã hủy') return 'bullet-danger';
  if (label === 'Chưa dạy') return 'bullet-warning';
  return 'bullet-success';
};

onMounted(() => {
  loadLichDay();
});
</script>

<style scoped>
.schedule-container {
  max-width: 1200px;
}
.text-primary-color {
  color: #8A6935;
}
.text-warning-color {
  color: #fb6340;
}
.text-terracotta {
  color: #8A6935;
}
.card-custom {
  border-radius: 20px;
  box-shadow: 0 4px 20px rgba(0, 0, 0, 0.02);
  border: 1px solid #EBE2D6;
}
.height-full {
  height: 100%;
}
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
.bg-primary-light {
  background-color: rgba(196, 164, 108, 0.1) !important;
  color: #8A6935 !important;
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
  cursor: pointer;
  transition: all 0.2s ease;
  position: relative;
}
.grid-cell:hover {
  transform: translateY(-2px);
  box-shadow: 0 4px 12px rgba(196, 164, 108, 0.08);
}
.cell-active {
  background: #fff;
}
.cell-selected {
  border-color: #8A6935 !important;
  background: #FCFAF8;
  box-shadow: 0 0 0 3px rgba(196, 164, 108, 0.15);
}
.cell-day-num {
  font-size: 13px;
}
.dot-indicator {
  width: 6px;
  height: 6px;
  background-color: #8A6935;
  border-radius: 50%;
}

/* Nhãn màu sắc buổi dạy */
.cell-sessions-list {
  max-height: 50px;
}
.cell-sess-tag {
  font-size: 9px;
  font-weight: 700;
  text-align: center;
  line-height: 1.2;
}
.truncate {
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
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
.status-completed {
  background-color: #E8F0FE !important;
  color: #1A73E8 !important;
  border: 1px solid #D2E3FC !important;
}

/* Panel Chi tiết */
.selected-date-header {
  border-color: #EBE2D6 !important;
}
.selected-sessions {
  max-height: 400px;
}
.session-detail-card {
  border-color: #EBE2D6 !important;
  transition: all 0.2s ease;
  overflow: hidden;
  padding-left: 20px !important;
}
.session-detail-card:hover {
  transform: translateX(3px);
  border-color: #8A6935 !important;
  box-shadow: 0 4px 12px rgba(196, 164, 108, 0.05);
}
.status-bar {
  position: absolute;
  left: 0;
  top: 0;
  bottom: 0;
  width: 6px;
}

/* Timeline CSS */
.timeline-list {
  position: relative;
}
.timeline-line {
  position: absolute;
  left: 5px;
  top: 10px;
  bottom: 10px;
  width: 2px;
  background-color: #EBE2D6;
  z-index: 1;
}
.timeline-item {
  z-index: 2;
}
.timeline-bullet {
  position: absolute;
  left: -15px;
  top: 20px;
  width: 12px;
  height: 12px;
  border-radius: 50%;
  border: 2px solid #ffffff;
  z-index: 3;
}
.bullet-success {
  background-color: #2dce89;
  box-shadow: 0 0 0 3px rgba(45, 206, 137, 0.2);
}
.bullet-warning {
  background-color: #fb6340;
  box-shadow: 0 0 0 3px rgba(251, 99, 64, 0.2);
}
.bullet-danger {
  background-color: #f5365c;
  box-shadow: 0 0 0 3px rgba(245, 54, 92, 0.2);
}
.bullet-info {
  background-color: #11cdef;
  box-shadow: 0 0 0 3px rgba(17, 205, 239, 0.2);
}
.bg-info-light {
  background-color: #e8f0fe !important;
}
.text-info {
  color: #1a73e8 !important;
}

/* Theme button custom */
.btn-primary-theme {
  background: linear-gradient(135deg, #8A6935, #80612F);
  border: none;
  font-weight: 700;
  transition: all 0.2s ease;
}
.btn-primary-theme:hover {
  transform: translateY(-1px);
  box-shadow: 0 4px 10px rgba(196, 164, 108, 0.2);
}
.btn-xs {
  padding: 6px 14px;
  font-size: 11px;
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
