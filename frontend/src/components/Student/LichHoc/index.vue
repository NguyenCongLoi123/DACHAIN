<template>
  <div class="schedule-container container py-4">
    <!-- Header & Summary Stats -->
    <div class="row mb-4 align-items-center g-4">
      <div class="col-md-5">
        <h3 class="fw-800 text-primary-color mb-1" style="font-weight: bold;">Lịch Học & Điểm Danh</h3>
        <p class="text-muted text-sm mb-0">Theo dõi chi tiết các buổi học và tình trạng điểm danh cá nhân.</p>
      </div>
      <div class="col-md-7">
        <div class="stats-glass-card d-flex justify-content-between align-items-center p-3 rounded-4 border">
          <div class="stat-item text-center">
            <span class="stat-number text-dark fw-800">{{ stats.total }}</span>
            <span class="stat-label d-block text-xxs uppercase fw-700 text-muted mt-1">Tổng buổi học</span>
          </div>
          <div class="vr mx-2 opacity-20"></div>
          <div class="stat-item text-center">
            <span class="stat-number text-success fw-800">{{ stats.present }}</span>
            <span class="stat-label d-block text-xxs uppercase fw-700 text-muted mt-1">Đi học</span>
          </div>
          <div class="vr mx-2 opacity-20"></div>
          <div class="stat-item text-center">
            <span class="stat-number text-danger fw-800">{{ stats.absent }}</span>
            <span class="stat-label d-block text-xxs uppercase fw-700 text-muted mt-1">Nghỉ học</span>
          </div>
          <div class="vr mx-2 opacity-20"></div>
          <div class="stat-item text-center">
            <span class="stat-number text-warning-color fw-800">{{ stats.upcoming }}</span>
            <span class="stat-label d-block text-xxs uppercase fw-700 text-muted mt-1">Chưa học</span>
          </div>
          <div class="vr mx-2 opacity-20"></div>
          <div class="stat-item text-center">
            <span class="stat-number text-primary-color fw-800">{{ stats.rate }}%</span>
            <span class="stat-label d-block text-xxs uppercase fw-700 text-muted mt-1">Tỉ lệ chuyên cần</span>
          </div>
        </div>
      </div>
    </div>

    <!-- Main Content -->
    <div v-if="loading" class="text-center py-5">
      <div class="spinner-border text-primary-color" role="status"></div>
      <p class="text-muted text-sm mt-3">Đang tải lịch học của bạn...</p>
    </div>

    <div v-else class="row g-4">
      <!-- Calendar Grid Panel -->
      <div class="col-lg-8">
        <div class="card-custom border bg-white p-4">
          <!-- Calendar Header controls -->
          <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="fw-800 text-primary-color mb-0">
              <i class="bi bi-calendar3 me-2"></i>{{ months[currentMonth] }} - {{ currentYear }}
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
            <div class="grid-header text-center fw-700 text-muted text-xs mb-2" v-for="dayName in weekDays" :key="dayName">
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
                <span class="cell-day-num fw-700 text-xs" :class="isToday(cell.dateString) ? 'text-primary-color fw-800' : 'text-dark'">
                  {{ cell.day }}
                </span>
                <!-- Indicator dot if there are sessions -->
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
                  :title="sess.ten_khoa + ' - Buổi ' + sess.so_buoi"
                >
                  Buổi {{ sess.so_buoi }}
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Schedule Details Panel -->
      <div class="col-lg-4">
        <div class="card-custom border bg-white p-4 height-full d-flex flex-column">
          <h5 class="fw-800 text-primary-color border-bottom pb-3 mb-4">
            <i class="bi bi-clock-history me-2"></i>Chi tiết buổi học
          </h5>

          <!-- Date Selected Info -->
          <div class="selected-date-header mb-3 p-3 bg-light rounded-4 border text-center">
            <span class="text-muted d-block text-xxs uppercase fw-700 mb-1">Ngày đã chọn</span>
            <strong class="text-dark fs-6">{{ formatSelectedDate(selectedDate) }}</strong>
          </div>

          <!-- Sessions on selected date -->
          <div class="selected-sessions flex-grow-1 overflow-auto pe-1">
            <div v-if="getSessionsForDate(selectedDate).length === 0" class="text-center py-5 text-muted">
              <i class="bi bi-calendar-x fs-2 d-block mb-3 opacity-30"></i>
              Không có buổi học nào vào ngày này.
            </div>

            <div v-else class="d-flex flex-column gap-3">
              <div 
                v-for="sess in getSessionsForDate(selectedDate)" 
                :key="sess.id"
                class="session-detail-card p-3 border rounded-4 bg-light position-relative"
              >
                <!-- Color bar status indicator -->
                <div class="status-bar" :class="getStatusColorClass(sess)"></div>

                <div class="d-flex justify-content-between align-items-start mb-2">
                  <span class="badge bg-white text-dark border text-xxs font-monospace">{{ sess.id_buoi_hoc }}</span>
                  <span class="badge text-xs px-2.5 py-1" :class="getStatusBadgeClass(sess)">
                    {{ getStatusLabel(sess) }}
                  </span>
                </div>

                <strong class="text-dark d-block text-sm mb-1">{{ sess.ten_khoa }}</strong>
                <span class="text-muted d-block text-xs mb-2">Buổi học thứ {{ sess.so_buoi }}</span>

                <div class="d-flex gap-4 mt-2 border-top pt-2 text-xs text-muted">
                  <div>
                    <i class="bi bi-clock me-1"></i>{{ formatTime(sess.gio_bat_dau) }} - {{ formatTime(sess.gio_ket_thuc) }}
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

<script setup lang="vi">
import { ref, computed, onMounted, getCurrentInstance } from 'vue';
import baseRequestHocVien from '../../../core/baseRequestHocVien';

const { proxy } = getCurrentInstance();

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

// 1. Tải dữ liệu lịch học
const loadLichHoc = async () => {
  loading.value = true;
  try {
    const res = await baseRequestHocVien.get('http://127.0.0.1:8000/api/client/lich-hoc');
    if (res.data && res.data.status) {
      sessions.value = res.data.data || [];
    }
  } catch (error) {
    console.error('Lỗi tải lịch học:', error);
    proxy.$toast.error('Không thể tải dữ liệu lịch học.');
  } finally {
    loading.value = false;
  }
};

// 2. Thống kê
const stats = computed(() => {
  const total = sessions.value.length;
  let present = 0;
  let absent = 0;
  let upcoming = 0;

  const today = new Date();
  today.setHours(0, 0, 0, 0);

  sessions.value.forEach(s => {
    const sessionDate = new Date(s.ngay_hoc);
    sessionDate.setHours(0, 0, 0, 0);

    if (sessionDate > today) {
      upcoming++;
    } else {
      if (s.vang_mat === 1) {
        absent++;
      } else {
        present++;
      }
    }
  });

  const divisor = present + absent;
  const rate = divisor > 0 ? Math.round((present / divisor) * 100) : 100;

  return { total, present, absent, upcoming, rate };
});

// 3. Calendar Grid Generation
function getDaysInMonth(year, month) {
  return new Date(year, month + 1, 0).getDate();
}

function getFirstDayOfMonth(year, month) {
  const day = new Date(year, month, 1).getDay();
  // Điều chỉnh để thứ 2 đứng đầu (0 = Thứ 2, 6 = Chủ nhật)
  return day === 0 ? 6 : day - 1;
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

  // Padding tháng trước
  const prevMonth = currentMonth.value === 0 ? 11 : currentMonth.value - 1;
  const prevYear = currentMonth.value === 0 ? currentYear.value - 1 : currentYear.value;
  const totalPrevDays = getDaysInMonth(prevYear, prevMonth);
  for (let i = firstDay - 1; i >= 0; i--) {
    const d = totalPrevDays - i;
    days.push({
      day: d,
      month: prevMonth,
      year: prevYear,
      isCurrentMonth: false,
      dateString: formatDateString(prevYear, prevMonth, d)
    });
  }

  // Tháng hiện tại
  for (let d = 1; d <= totalDays; d++) {
    days.push({
      day: d,
      month: currentMonth.value,
      year: currentYear.value,
      isCurrentMonth: true,
      dateString: formatDateString(currentYear.value, currentMonth.value, d)
    });
  }

  // Padding tháng sau
  const remainingCells = 42 - days.length;
  const nextMonth = currentMonth.value === 11 ? 0 : currentMonth.value + 1;
  const nextYear = currentMonth.value === 11 ? currentYear.value + 1 : currentYear.value;
  for (let d = 1; d <= remainingCells; d++) {
    days.push({
      day: d,
      month: nextMonth,
      year: nextYear,
      isCurrentMonth: false,
      dateString: formatDateString(nextYear, nextMonth, d)
    });
  }

  return days;
});

// 4. Mối quan hệ buổi học
const getSessionsForDate = (dateString) => {
  return sessions.value.filter(s => s.ngay_hoc === dateString);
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
  const sessionDate = new Date(session.ngay_hoc);
  const today = new Date();
  sessionDate.setHours(0, 0, 0, 0);
  today.setHours(0, 0, 0, 0);

  if (sessionDate > today) {
    return 'Chưa học';
  } else {
    return session.vang_mat === 1 ? 'Nghỉ học' : 'Đi học';
  }
};

const getStatusColorClass = (session) => {
  if (session.trang_thai_khoa_hoc === 3) return 'status-completed';
  const label = getStatusLabel(session);
  if (label === 'Chưa học') return 'status-upcoming';
  return label === 'Nghỉ học' ? 'status-absent' : 'status-present';
};

const getStatusBadgeClass = (session) => {
  if (session.trang_thai_khoa_hoc === 3) return 'bg-info text-white border-info';
  const label = getStatusLabel(session);
  if (label === 'Chưa học') return 'bg-warning text-dark border-warning';
  return label === 'Nghỉ học' ? 'bg-danger text-white border-danger' : 'bg-success text-white border-success';
};

onMounted(() => {
  loadLichHoc();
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
  color: #B27B00;
}
.card-custom {
  border-radius: 20px;
  box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
}
.height-full {
  height: 100%;
}
.stats-glass-card {
  background: #FCFAF8;
  border-color: #EBE2D6 !important;
}
.stat-number {
  font-size: 20px;
  line-height: 1;
}
.stat-label {
  font-size: 9px;
  letter-spacing: 0.5px;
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

/* Nhãn màu sắc buổi học */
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
</style>
