<template>
  <div class="confirm-registration container py-5">
    <div class="page-header mb-5 text-center">
      <h3 class="fw-800 text-primary-color mb-2">Xác Nhận Đăng Ký Khóa Học</h3>
      <p class="text-muted mb-0">Vui lòng rà soát lại thông tin cá nhân và thông tin khóa học trước khi tiếp tục.</p>
    </div>

    <div v-if="loading" class="text-center py-5">
      <div class="spinner-border text-primary-color" role="status"></div>
      <p class="text-muted text-sm mt-3">Đang tải thông tin xác nhận...</p>
    </div>

    <div v-else-if="!course || !student" class="text-center py-5 text-muted">
      <i class="bi bi-exclamation-circle fs-2 d-block mb-3"></i>
      Không tìm thấy dữ liệu đăng ký hợp lệ.
      <button class="btn btn-primary-theme btn-sm mt-3 px-4" @click="goBack">Quay lại</button>
    </div>

    <div v-else class="row g-4">
      <!-- Cột 1: Thông tin Khóa học -->
      <div class="col-lg-7">
        <div class="card-custom border bg-white p-4 mb-4">
          <h5 class="fw-800 text-primary-color border-bottom pb-3 mb-4">
            <i class="bi bi-journal-bookmark-fill me-2"></i>Thông tin Khóa học
          </h5>
          <div class="d-flex flex-sm-row flex-column gap-4 align-items-sm-start align-items-center mb-4">
            <div class="course-img-wrapper rounded overflow-hidden shadow-sm flex-shrink-0">
              <img :src="course.hinh_anh || 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?q=80&w=2070&auto=format&fit=crop'" alt="Course Image">
            </div>
            <div class="flex-grow-1">
              <span class="badge bg-terracotta-subtle text-terracotta mb-2 font-monospace">{{ course.id_khoa }}</span>
              <h4 class="fw-800 text-dark mb-2">{{ course.ten_khoa }}</h4>
              <p class="text-xs text-muted mb-0 line-clamp-3">{{ course.mo_ta || 'Không có mô tả chi tiết.' }}</p>
            </div>
          </div>

          <div class="row g-3 text-sm">
            <div class="col-sm-6">
              <div class="info-item-box">
                <span class="info-label">Giảng viên</span>
                <strong class="info-val text-dark">{{ course.giang_vien?.ho_va_ten || 'Chưa phân công' }}</strong>
              </div>
            </div>
            <div class="col-sm-6">
              <div class="info-item-box">
                <span class="info-label">Thời lượng khóa học</span>
                <strong class="info-val text-dark">{{ course.thoi_luong }} tháng ({{ course.so_buoi }} buổi)</strong>
              </div>
            </div>
            <div class="col-sm-6">
              <div class="info-item-box">
                <span class="info-label">Lịch học trong tuần</span>
                <strong class="info-val text-dark">Thứ {{ formatThuTrongTuan(course.thu_trong_tuan) }}</strong>
              </div>
            </div>
            <div class="col-sm-6">
              <div class="info-item-box">
                <span class="info-label">Khung giờ học</span>
                <strong class="info-val text-dark">{{ course.gio_bat_dau }} - {{ course.gio_ket_thuc }}</strong>
              </div>
            </div>
            <div class="col-sm-6">
              <div class="info-item-box">
                <span class="info-label">Ngày khai giảng dự kiến</span>
                <strong class="info-val text-dark">{{ formatDate(course.ngay_bat_dau) }}</strong>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Cột 2: Thông tin Học viên & Xác nhận -->
      <div class="col-lg-5">
        <div class="card-custom border bg-white p-4 mb-4">
          <h5 class="fw-800 text-primary-color border-bottom pb-3 mb-4">
            <i class="bi bi-person-bounding-box me-2"></i>Thông tin Học viên
          </h5>
          <div class="row g-3 text-sm mb-4">
            <div class="col-12">
              <div class="info-item-box">
                <span class="info-label">Họ và tên học viên</span>
                <strong class="info-val text-dark">{{ student.ho_va_ten }}</strong>
              </div>
            </div>
            <div class="col-12">
              <div class="info-item-box">
                <span class="info-label">Mã số học viên</span>
                <strong class="info-val text-dark font-monospace">{{ student.id_hoc_vien }}</strong>
              </div>
            </div>
            <div class="col-12">
              <div class="info-item-box">
                <span class="info-label">Địa chỉ Email</span>
                <strong class="info-val text-dark">{{ student.email }}</strong>
              </div>
            </div>
            <div class="col-12">
              <div class="info-item-box">
                <span class="info-label">Số điện thoại</span>
                <strong class="info-val text-dark">{{ student.sdt }}</strong>
              </div>
            </div>
            <div class="col-12">
              <div class="info-item-box bg-light border-dashed">
                <span class="info-label d-flex justify-content-between align-items-center">
                  Địa chỉ ví nhận NFT
                  <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-0.5 rounded-pill text-xxs">
                    <i class="bi bi-patch-check-fill me-1"></i>Đã liên kết
                  </span>
                </span>
                <strong class="info-val text-terracotta font-monospace text-xs mt-1 d-block text-truncate">
                  {{ student.vi_hoc_vien?.dia_chi_vi }}
                </strong>
              </div>
            </div>
          </div>

          <div class="mb-4">
            <label class="form-label fw-700 text-xs text-uppercase opacity-75">Lý do/Mục tiêu tham gia khóa học (Tùy chọn)</label>
            <textarea class="form-control flux-input text-sm" v-model="ly_do_di_hoc" rows="3" placeholder="Ví dụ: Nâng cao kỹ năng giao tiếp tiếng Anh công sở..."></textarea>
          </div>

          <!-- Card Học phí tổng kết -->
          <div class="tuition-summary-box p-3 rounded-4 mb-4">
            <div class="d-flex justify-content-between align-items-center mb-2">
              <span class="text-xs text-muted fw-600">Giá gốc khóa học:</span>
              <span class="text-sm text-decoration-line-through text-muted fw-700">{{ formatPrice(course.gia_goc) }} đ</span>
            </div>
            <div class="d-flex justify-content-between align-items-center mb-3">
              <span class="text-xs text-muted fw-600">Ưu đãi khóa học:</span>
              <span class="badge bg-danger text-white rounded-pill text-xs fw-800">-{{ course.phan_tram_uu_dai }}%</span>
            </div>
            <div class="d-flex justify-content-between align-items-center pt-2 border-top">
              <span class="text-sm fw-800 text-dark">Học phí cần đóng:</span>
              <h3 class="fw-800 text-primary-color mb-0">{{ formatPrice(discountedPrice) }} đ</h3>
            </div>
          </div>

          <div class="d-flex gap-3">
            <button class="btn btn-light border rounded-pill px-4 flex-fill text-sm fw-800 py-2.5" @click="goBack">
              Quay lại
            </button>
            <button class="btn btn-primary-theme flex-fill text-sm fw-800 py-2.5" :disabled="submitting" @click="confirmRegistration">
              <span v-if="submitting" class="spinner-border spinner-border-sm me-2"></span>
              Xác nhận đăng ký
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="vi">
import { ref, computed, onMounted, getCurrentInstance } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import baseRequestHocVien from '../../../core/baseRequestHocVien';
import axios from 'axios';

const route = useRoute();
const router = useRouter();
const { proxy } = getCurrentInstance();

const loading = ref(true);
const submitting = ref(false);
const course = ref(null);
const student = ref(null);
const ly_do_di_hoc = ref('');

const discountedPrice = computed(() => {
  if (!course.value) return 0;
  const reduction = parseFloat(course.value.gia_goc) * (parseFloat(course.value.phan_tram_uu_dai) / 100);
  return parseFloat(course.value.gia_goc) - reduction;
});

const formatPrice = (val) => {
  return new Intl.NumberFormat('vi-VN').format(val);
};

const formatDate = (dateStr) => {
  if (!dateStr) return '';
  const date = new Date(dateStr);
  const day = String(date.getDate()).padStart(2, '0');
  const month = String(date.getMonth() + 1).padStart(2, '0');
  const year = date.getFullYear();
  return `${day}/${month}/${year}`;
};

const formatThuTrongTuan = (thuArray) => {
  if (!thuArray || !Array.isArray(thuArray)) return '';
  return thuArray.map(day => day === 8 ? 'Chủ Nhật' : day).join(', ');
};

const goBack = () => {
  if (course.value) {
    router.push(`/chi-tiet-khoa-hoc/${course.value.id_khoa}`);
  } else {
    router.push('/khoa-hoc');
  }
};

const loadData = async () => {
  loading.value = true;
  const idKhoa = route.query.id_khoa;
  if (!idKhoa) {
    proxy.$toast.error('Thiếu mã khóa học để xác nhận.');
    loading.value = false;
    return;
  }

  try {
    // 1. Tải thông tin học viên
    const studentRes = await baseRequestHocVien.get('profile');
    if (studentRes.data && studentRes.data.status) {
      student.value = studentRes.data.data;
      if (!student.value.vi_hoc_vien || !student.value.vi_hoc_vien.dia_chi_vi) {
        proxy.$toast.warning('Vui lòng liên kết ví Blockchain trước khi tiếp tục.');
        router.push('/hoc-vien/setting?tab=wallet');
        return;
      }
    } else {
      proxy.$toast.error('Vui lòng đăng nhập lại.');
      router.push('/login');
      return;
    }

    // 2. Tải thông tin khóa học
    const courseRes = await axios.get(`http://127.0.0.1:8000/api/course/chi-tiet-khoa-hoc/${idKhoa}`);
    if (courseRes.data && courseRes.data.success) {
      course.value = courseRes.data.data;
    } else {
      proxy.$toast.error('Không tìm thấy thông tin khóa học.');
    }
  } catch (error) {
    console.error('Lỗi khi tải thông tin xác nhận:', error);
    proxy.$toast.error('Có lỗi xảy ra khi tải dữ liệu.');
  } finally {
    loading.value = false;
  }
};

const confirmRegistration = async () => {
  submitting.value = true;
  try {
    const res = await baseRequestHocVien.post('client/dang-ky-khoa', {
      id_khoa: course.value.id_khoa,
      ly_do_di_hoc: ly_do_di_hoc.value
    });

    if (res.data && res.data.status) {
      proxy.$toast.success(res.data.message || 'Đăng ký thành công!');
      // Chuyển sang trang thanh toán học phí
      router.push({
        name: 'payment-tuition',
        query: { id_thanh_toan: res.data.data.id_thanh_toan }
      });
    } else {
      proxy.$toast.error(res.data.message || 'Đăng ký thất bại.');
    }
  } catch (error) {
    console.error('Lỗi khi đăng ký khóa học:', error);
    proxy.$toast.error(error.response?.data?.message || 'Có lỗi xảy ra khi lưu đăng ký.');
  } finally {
    submitting.value = false;
  }
};

onMounted(() => {
  loadData();
});
</script>

<style scoped>
.confirm-registration {
  max-width: 1200px;
}
.text-primary-color {
  color: #8A6935;
}
.text-terracotta {
  color: #8A6935;
}
.bg-terracotta-subtle {
  background: #FAF1ED;
}
.btn-primary-theme {
  background: #8A6935;
  color: white;
  border: none;
  border-radius: 20px;
  transition: all 0.2s ease;
  box-shadow: 0 4px 12px rgba(196, 164, 108, 0.15);
}
.btn-primary-theme:hover:not(:disabled) {
  background: #752E28;
  transform: translateY(-1px);
}
.card-custom {
  border-radius: 20px;
  box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
}
.course-img-wrapper {
  width: 120px;
  height: 90px;
}
.course-img-wrapper img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}
.info-item-box {
  background: #FCFAF8;
  border: 1px solid #EBE2D6;
  border-radius: 12px;
  padding: 12px 16px;
}
.info-label {
  display: block;
  font-size: 11px;
  text-transform: uppercase;
  color: #8B8582;
  font-weight: 700;
  margin-bottom: 2px;
}
.info-val {
  font-size: 14px;
}
.border-dashed {
  border-style: dashed !important;
}
.tuition-summary-box {
  background: #FAF8F6;
  border: 1px dashed #EBE2D6;
}
.text-xxs {
  font-size: 10px;
}
.flux-input {
  border-radius: 12px;
  padding: 11px 15px;
  border: 1px solid #EBE2D6;
  background: #FCFAF8;
  transition: all 0.2s ease;
}
.flux-input:focus {
  border-color: #8A6935;
  box-shadow: 0 0 0 4px rgba(196, 164, 108, 0.08);
  outline: none;
  background: white;
}
</style>
