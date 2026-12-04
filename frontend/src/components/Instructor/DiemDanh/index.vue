<template>
  <div class="attendance-container container py-2 animate-fade-in">
    <!-- Header with breadcrumb navigation -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
      <div>
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb mb-1 text-xs">
            <li class="breadcrumb-item"><router-link to="/giang-vien" class="text-muted text-decoration-none">Lịch Dạy</router-link></li>
            <li class="breadcrumb-item active text-primary-color" aria-current="page">Điểm Danh</li>
          </ol>
        </nav>
        <h4 class="fw-800 text-dark mb-1" style="font-weight: bold;">Điểm Danh Buổi Học</h4>
        <p class="text-muted text-sm mb-0" v-if="buoiHoc">
          Khóa học: <strong class="text-dark">{{ buoiHoc.khoa_hoc?.ten_khoa }}</strong> | Buổi học thứ: <strong class="text-dark">{{ buoiHoc.so_buoi }}</strong>
        </p>
      </div>
      <div>
        <router-link to="/giang-vien" class="btn btn-light border rounded-pill px-4 py-2 text-xs fw-800 d-flex align-items-center gap-2 hover-bg-neutral">
          <i class="bi bi-arrow-left"></i> Quay lại Lịch dạy
        </router-link>
      </div>
    </div>

    <div v-if="loading" class="text-center py-5">
      <div class="spinner-border text-primary-color" role="status"></div>
      <p class="text-muted text-sm mt-3">Đang tải danh sách học viên...</p>
    </div>

    <div v-else-if="!buoiHoc" class="text-center py-5 text-muted">
      <i class="bi bi-exclamation-octagon fs-1 text-danger d-block mb-3"></i>
      Không tìm thấy dữ liệu buổi học này.
    </div>

    <div v-else class="row g-4">
      <!-- Session summary info card -->
      <div class="col-lg-4">
        <div class="card-custom border bg-white p-4 shadow-sm">
          <h5 class="fw-800 text-dark border-bottom pb-3 mb-4" style="font-weight: bold;">
            <i class="bi bi-info-circle-fill text-terracotta me-2"></i>Thông tin buổi dạy
          </h5>

          <div class="d-flex flex-column gap-3 mb-4 text-sm">
            <div class="d-flex justify-content-between border-bottom pb-2">
              <span class="text-muted">Mã buổi dạy</span>
              <strong class="text-dark font-monospace">{{ buoiHoc.id_buoi_hoc }}</strong>
            </div>
            <div class="d-flex justify-content-between border-bottom pb-2">
              <span class="text-muted">Ngày dạy</span>
              <strong class="text-dark">{{ formatDate(buoiHoc.ngay_hoc) }}</strong>
            </div>
            <div class="d-flex justify-content-between border-bottom pb-2">
              <span class="text-muted">Khung giờ dạy</span>
              <strong class="text-dark">{{ formatTime(buoiHoc.gio_bat_dau) }} - {{ formatTime(buoiHoc.gio_ket_thuc) }}</strong>
            </div>
          </div>

          <!-- Present/Absent Realtime Statistics -->
          <h5 class="fw-800 text-dark border-top pt-4 pb-3 mb-2" style="font-weight: bold;">
            <i class="bi bi-pie-chart-fill text-terracotta me-2"></i>Tỷ Lệ Chuyên Cần
          </h5>

          <!-- Progress Bar showing Present rate -->
          <div class="mb-4">
            <div class="d-flex justify-content-between text-xxs fw-800 text-muted mb-1.5">
              <span>TỶ LỆ CÓ MẶT TRỰC QUAN</span>
              <span class="text-success">{{ stats.presentPercentage }}%</span>
            </div>
            <div class="progress-bar-container bg-light rounded-pill overflow-hidden">
              <div class="progress-bar-active bg-success rounded-pill" :style="{ width: stats.presentPercentage + '%' }"></div>
            </div>
          </div>

          <div class="stats-glass-card p-3 rounded-4 border mb-4">
            <div class="row text-center">
              <div class="col-4">
                <span class="text-dark fs-5 fw-800">{{ listDiemDanh.length }}</span>
                <span class="d-block text-xxs uppercase fw-700 text-muted mt-1">Sỹ số lớp</span>
              </div>
              <div class="col-4 border-start">
                <span class="text-success fs-5 fw-800">{{ stats.present }}</span>
                <span class="d-block text-xxs uppercase fw-700 text-muted mt-1">Có mặt</span>
              </div>
              <div class="col-4 border-start">
                <span class="text-danger fs-5 fw-800">{{ stats.absent }}</span>
                <span class="d-block text-xxs uppercase fw-700 text-muted mt-1">Vắng mặt</span>
              </div>
            </div>
          </div>

          <!-- Form Save Action -->
          <button 
            @click="submitDiemDanh" 
            class="btn btn-primary-theme w-100 py-3 rounded-pill fw-800 text-white shadow d-flex align-items-center justify-content-center gap-2"
            :disabled="saving"
          >
            <span v-if="saving" class="spinner-border spinner-border-sm"></span>
            <i v-else class="bi bi-cloud-arrow-up-fill fs-5"></i> 
            LƯU KẾT QUẢ ĐIỂM DANH
          </button>
        </div>
      </div>

      <!-- Students Attendance Check List -->
      <div class="col-lg-8">
        <div class="card-custom border bg-white p-4 shadow-sm">
          <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
            <h5 class="fw-800 text-dark mb-0" style="font-weight: bold;">Danh sách học viên</h5>
            
            <!-- Quick batch actions -->
            <div class="d-flex gap-2">
              <button @click="markAll(0)" class="btn btn-outline-success btn-xs rounded-pill px-3 fw-700 text-nowrap">
                <i class="bi bi-check-all me-1"></i>Có mặt tất cả
              </button>
              <button @click="markAll(1)" class="btn btn-outline-danger btn-xs rounded-pill px-3 fw-700 text-nowrap">
                <i class="bi bi-x-all me-1"></i>Vắng tất cả
              </button>
            </div>
          </div>

          <!-- Attendance Table / List -->
          <div class="table-responsive">
            <table class="table align-middle text-sm">
              <thead class="bg-light text-muted fw-700">
                <tr>
                  <th scope="col" class="border-0 px-3 py-2 text-xxs tracking-wider text-uppercase text-nowrap">Học viên</th>
                  <th scope="col" class="border-0 text-center px-3 py-2 text-xxs tracking-wider text-uppercase text-nowrap">Mã số học viên</th>
                  <th scope="col" class="border-0 text-end px-3 py-2 text-xxs tracking-wider text-uppercase text-nowrap" style="width: 260px;">Trạng thái điểm danh</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="(item, idx) in listDiemDanh" :key="item.id" class="table-row-hover">
                  <!-- Student Card Column -->
                  <td class="px-3 py-3">
                    <div class="d-flex align-items-center gap-3">
                      <div class="avatar-circle bg-neutral-light text-terracotta rounded-circle d-flex align-items-center justify-content-center fw-700">
                        {{ item.hoc_vien?.ho_va_ten?.charAt(0).toUpperCase() || 'H' }}
                      </div>
                      <div>
                        <strong class="text-dark d-block text-nowrap mb-1">{{ item.hoc_vien?.ho_va_ten }}</strong>
                        <span class="text-xxs text-muted d-block text-nowrap">{{ item.hoc_vien?.email }}</span>
                      </div>
                    </div>
                  </td>

                  <!-- Student Code Column -->
                  <td class="text-center px-3 font-monospace fw-700 text-muted text-nowrap">
                    {{ item.id_hoc_vien_code }}
                  </td>

                  <!-- Check Attendance Toggle Options -->
                  <td class="text-end px-3">
                    <div class="d-flex gap-2 justify-content-end">
                      <button 
                        @click="item.vang_mat = 0" 
                        class="btn rounded-pill px-3 py-1.5 text-xs fw-800 transition-all border d-flex align-items-center gap-1.5 text-nowrap"
                        :class="item.vang_mat === 0 ? 'bg-success text-white border-success shadow-sm' : 'bg-white text-muted border-light-custom'"
                      >
                        <i class="bi bi-check-circle-fill" v-if="item.vang_mat === 0"></i>
                        Có mặt
                      </button>
                      <button 
                        @click="item.vang_mat = 1" 
                        class="btn rounded-pill px-3 py-1.5 text-xs fw-800 transition-all border d-flex align-items-center gap-1.5 text-nowrap"
                        :class="item.vang_mat === 1 ? 'bg-danger text-white border-danger shadow-sm' : 'bg-white text-muted border-light-custom'"
                      >
                        <i class="bi bi-x-circle-fill" v-if="item.vang_mat === 1"></i>
                        Vắng mặt
                      </button>
                    </div>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>

        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, getCurrentInstance } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import axios from 'axios';

const route = useRoute();
const router = useRouter();
const { proxy } = getCurrentInstance();

const loading = ref(true);
const saving = ref(false);
const buoiHoc = ref(null);
const listDiemDanh = ref([]);

// 1. Tải danh sách học viên cần điểm danh của buổi học
const loadDiemDanh = async () => {
  loading.value = true;
  const token = localStorage.getItem('giang_vien_token');
  const idBuoiHoc = route.params.id_buoi_hoc;
  try {
    const res = await axios.get(`http://127.0.0.1:8000/api/instructor/buoi-hoc/${idBuoiHoc}/diem-danh`, {
      headers: { Authorization: `Bearer ${token}` }
    });
    if (res.data && res.data.success) {
      buoiHoc.value = res.data.data.buoi_hoc;
      listDiemDanh.value = res.data.data.diem_danhs || [];

      if (buoiHoc.value.khoa_hoc?.trang_thai === 3) {
        proxy.$toast.error('Khóa học này đã hoàn thành. Bạn không được phép quản lý điểm danh nữa.');
        router.push('/giang-vien');
      }
    } else {
      proxy.$toast.error(res.data.message || 'Không thể tải thông tin điểm danh.');
    }
  } catch (error) {
    console.error('Lỗi tải thông tin điểm danh:', error);
    const msg = error.response?.data?.message || 'Có lỗi xảy ra khi kết nối máy chủ.';
    proxy.$toast.error(msg);
    buoiHoc.value = null;
  } finally {
    loading.value = false;
  }
};

// 2. Thống kê sỹ số động
const stats = computed(() => {
  let present = 0;
  let absent = 0;
  listDiemDanh.value.forEach(item => {
    if (item.vang_mat === 0) present++;
    else if (item.vang_mat === 1) absent++;
  });
  const total = listDiemDanh.value.length;
  const presentPercentage = total > 0 ? Math.round((present / total) * 100) : 0;
  return { present, absent, presentPercentage };
});

// 3. Đánh dấu nhanh tất cả học viên
const markAll = (status) => {
  listDiemDanh.value.forEach(item => {
    item.vang_mat = status;
  });
};

// 4. Lưu dữ liệu điểm danh lên Backend
const submitDiemDanh = async () => {
  saving.value = true;
  const token = localStorage.getItem('giang_vien_token');
  const idBuoiHoc = route.params.id_buoi_hoc;
  
  const payload = listDiemDanh.value.map(item => ({
    id_hoc_vien: item.id_hoc_vien,
    vang_mat: item.vang_mat
  }));

  try {
    const res = await axios.post(`http://127.0.0.1:8000/api/instructor/buoi-hoc/${idBuoiHoc}/diem-danh`,
      { diem_danhs: payload },
      { headers: { Authorization: `Bearer ${token}` } }
    );
    if (res.data && res.data.success) {
      proxy.$toast.success('Lưu kết quả điểm danh thành công!');
      router.push('/giang-vien');
    } else {
      proxy.$toast.error(res.data.message || 'Không thể lưu kết quả điểm danh.');
    }
  } catch (error) {
    console.error('Lỗi lưu điểm danh:', error);
    const msg = error.response?.data?.message || 'Có lỗi xảy ra khi cập nhật dữ liệu.';
    proxy.$toast.error(msg);
  } finally {
    saving.value = false;
  }
};

// 5. Định dạng hiển thị
const formatDate = (dateStr) => {
  if (!dateStr) return '';
  const date = new Date(dateStr);
  return date.toLocaleDateString('vi-VN', {
    weekday: 'long',
    day: '2-digit',
    month: '2-digit',
    year: 'numeric'
  });
};

const formatTime = (timeStr) => {
  if (!timeStr) return '';
  return timeStr.substring(0, 5);
};

onMounted(() => {
  loadDiemDanh();
});
</script>

<style scoped>
.attendance-container {
  max-width: 1200px;
}
.text-primary-color {
  color: #8A6935;
}
.text-terracotta {
  color: #8A6935;
}
.card-custom {
  border-radius: 20px;
  box-shadow: 0 4px 20px rgba(0, 0, 0, 0.02);
  border: 1px solid #EBE2D6;
}
.stats-glass-card {
  background: #FCFAF8;
  border-color: #EBE2D6 !important;
}
.avatar-circle {
  width: 40px;
  height: 40px;
  font-size: 16px;
}
.bg-neutral-light {
  background-color: #FFF2F0;
}
.border-light-custom {
  border-color: #EBE2D6 !important;
}
.table-row-hover:hover {
  background-color: #FCFAF8;
}

/* Progress bar styling */
.progress-bar-container {
  height: 8px;
  background-color: #EBE2D6;
  width: 100%;
}
.progress-bar-active {
  height: 100%;
  transition: width 0.4s ease-out;
}

/* Toggle buttons premium transitions */
.btn-outline-success {
  color: #2DCE89;
  border-color: #2DCE89;
}
.btn-outline-success:hover {
  background-color: #2DCE89;
  color: #fff;
}
.btn-outline-danger {
  color: #F5365C;
  border-color: #F5365C;
}
.btn-outline-danger:hover {
  background-color: #F5365C;
  color: #fff;
}

/* Theme button custom */
.btn-primary-theme {
  background: linear-gradient(135deg, #8A6935, #80612F);
  border: none;
  font-weight: 700;
  transition: all 0.2s ease;
}
.btn-primary-theme:hover:not(:disabled) {
  transform: translateY(-1px);
  box-shadow: 0 4px 12px rgba(196, 164, 108, 0.25);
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
