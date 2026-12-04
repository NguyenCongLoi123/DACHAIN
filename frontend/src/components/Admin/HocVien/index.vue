<template>
  <div class="student-management-container p-4">
    <!-- Header Page Actions -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
      <div>
        <h4 class="fw-800 text-dark mb-1" style="font-weight: bold;">Quản Lý Học Viên</h4>
        <p class="text-muted text-sm mb-0">Xem danh sách, chỉnh sửa thông tin hồ sơ và trạng thái hoạt động của học viên.</p>
      </div>
      <button v-if="$hasPermission(7)" class="btn-primary-theme px-4 py-2-5 rounded-4 d-flex align-items-center gap-2" @click="openAddModal">
        <i class="bi bi-person-plus-fill"></i>
        Thêm Học Viên Mới
      </button>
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
              placeholder="Tìm theo tên hoặc email..." 
            />
            <button v-if="searchQuery" class="clear-btn border-0 bg-transparent text-muted p-0 lh-1" @click="searchQuery = ''">
              <i class="bi bi-x-circle-fill"></i>
            </button>
          </div>
        </div>

        <!-- Filters -->
        <div class="col-md-6 col-lg-4 d-flex gap-2 justify-content-md-end">
          <select v-model="filterStatus" class="form-select rounded-pill text-sm px-3 select-custom">
            <option value="all">Tất cả trạng thái</option>
            <option value="1">Hoạt động</option>
            <option value="0">Tạm khóa</option>
          </select>
        </div>
      </div>
    </div>

    <!-- Main Data Table -->
    <div class="content-card">
      <div class="table-responsive scrollbar-thin">
        <table class="table table-custom align-middle mb-0">
          <thead>
            <tr>
              <th class="ps-4">Học viên</th>
              <th>Mã học viên</th>
              <th>Email</th>
              <th>Số điện thoại</th>
              <th>Địa chỉ</th>
              <th>Ví Blockchain</th>
              <th>Trạng thái</th>
              <th class="text-end pe-4">Thao tác</th>
            </tr>
          </thead>
          <tbody>
            <tr v-if="loading">
              <td colspan="8" class="text-center py-5">
                <div class="spinner-border text-terracotta" role="status"></div>
                <p class="text-muted text-xs mt-2 mb-0">Đang tải dữ liệu học viên...</p>
              </td>
            </tr>
            <tr v-else-if="filteredStudents.length === 0">
              <td colspan="8" class="text-center py-5">
                <i class="bi bi-people text-muted fs-1 d-block mb-2"></i>
                <p class="text-muted text-sm fw-600 mb-0">Không tìm thấy học viên nào phù hợp.</p>
              </td>
            </tr>
            <tr v-else v-for="student in filteredStudents" :key="student.id" class="table-row-hover">
              <td class="ps-4">
                <div class="d-flex align-items-center gap-3">
                  <div class="student-avatar">
                    <img :src="student.hinh_anh || 'https://res.cloudinary.com/ddfdxbq6l/image/upload/v1781291768/z7928591892339_1c1be54077b44c93b926d177369acefb_einavs.jpg'" alt="Avatar">
                  </div>
                  <div>
                    <h6 class="mb-0 text-sm fw-700 text-dark">{{ student.ho_va_ten }}</h6>
                  </div>
                </div>
              </td>
              <td>
                <span class="badge-code text-xs fw-700">{{ student.id_hoc_vien }}</span>
              </td>
              <td class="text-sm text-muted">{{ student.email }}</td>
              <td class="text-sm text-muted">{{ student.sdt }}</td>
              <td class="text-sm text-muted text-truncate" style="max-width: 180px;">{{ student.dia_chi }}</td>
              <td class="text-sm">
                <span v-if="student.vi_hoc_vien" class="badge-wallet text-truncate text-xs cursor-pointer d-inline-block" style="max-width: 120px;" :title="student.vi_hoc_vien.dia_chi_vi">
                  <i class="bi bi-wallet2 me-1"></i> {{ student.vi_hoc_vien.dia_chi_vi }}
                </span>
                <span v-else class="text-xs text-muted">Chưa thiết lập</span>
              </td>
              <td>
                <span :class="getStatusBadgeClass(student.trang_thai)" class="badge rounded-pill text-xs px-2-5 py-1 fw-600">
                  {{ getStatusText(student.trang_thai) }}
                </span>
              </td>
              <td class="text-end pe-4">
                <div class="d-flex gap-2 justify-content-end">
                  <button v-if="$hasPermission(7)" class="action-btn text-info" title="Chỉnh sửa" @click="openEditModal(student)">
                    <i class="bi bi-pencil-square"></i>
                  </button>
                  <button v-if="$hasPermission(7)" class="action-btn text-danger" title="Xóa" @click="confirmDelete(student)">
                    <i class="bi bi-trash3-fill"></i>
                  </button>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Modal Form (Add & Edit) -->
    <Teleport to="body">
    <div class="modal-backdrop-custom" :class="{ show: showFormModal }" @click="closeFormModal">
      <div class="modal-dialog-custom" @click.stop>
        <div class="modal-header-custom mb-3">
          <h5 class="fw-800 text-dark mb-0" style="font-weight: bold;">{{ isEditMode ? 'Cập nhật Học viên' : 'Thêm Học viên mới' }}</h5>
          <button class="border-0 bg-transparent text-muted fs-4 lh-1 p-0 cursor-pointer" @click="closeFormModal">
            <i class="bi bi-x"></i>
          </button>
        </div>
        <form @submit.prevent="saveStudent">
          <div class="row g-3 mb-4 modal-form-body">
            <div class="col-md-12">
              <label class="form-label text-xs fw-700 text-muted text-uppercase mb-1">Họ và tên học viên</label>
              <input 
                v-model="formModel.ho_va_ten" 
                type="text" 
                class="form-control rounded-3 text-sm input-custom" 
                placeholder="Nguyễn Văn A..." 
              />
            </div>
            <div class="col-md-6">
              <label class="form-label text-xs fw-700 text-muted text-uppercase mb-1">Email đăng nhập</label>
              <input 
                v-model="formModel.email" 
                type="email" 
                class="form-control rounded-3 text-sm input-custom" 
                placeholder="nguyenvana@gmail.com..." 
              />
            </div>
            <div class="col-md-6">
              <label class="form-label text-xs fw-700 text-muted text-uppercase mb-1">Số điện thoại</label>
              <input 
                v-model="formModel.sdt" 
                type="text" 
                class="form-control rounded-3 text-sm input-custom" 
                placeholder="09xxxxxxxx..." 
              />
            </div>
            <div class="col-md-12">
              <label class="form-label text-xs fw-700 text-muted text-uppercase mb-1">Trạng thái</label>
              <select v-model.number="formModel.trang_thai" class="form-select rounded-3 text-sm input-custom">
                <option :value="1">Hoạt động</option>
                <option :value="0">Tạm khóa</option>
              </select>
            </div>
            <div class="col-12">
              <label class="form-label text-xs fw-700 text-muted text-uppercase mb-1">Địa chỉ thường trú</label>
              <input 
                v-model="formModel.dia_chi" 
                type="text" 
                class="form-control rounded-3 text-sm input-custom" 
                placeholder="Số nhà, Tên đường, Quận/Huyện..." 
              />
            </div>
            <div class="col-12">
              <label class="form-label text-xs fw-700 text-muted text-uppercase mb-1">Ảnh đại diện</label>
              <div class="d-flex align-items-center gap-3">
                <div class="avatar-preview-box rounded-3 border d-flex align-items-center justify-content-center overflow-hidden" style="width: 80px; height: 80px; background-color: #FAF8F6; border: 1px solid rgba(196, 164, 108, 0.08) !important;">
                  <img v-if="avatarPreviewUrl" :src="avatarPreviewUrl" class="w-100 h-100 object-fit-cover" />
                  <i v-else class="bi bi-image text-muted fs-3"></i>
                </div>
                <div class="flex-grow-1">
                  <input 
                    type="file" 
                    accept="image/*" 
                    class="form-control rounded-3 text-sm input-custom" 
                    @change="handleAvatarChange"
                  />
                  <span class="text-xs text-muted mt-1 d-block">Định dạng hỗ trợ: JPEG, PNG, JPG, GIF, SVG. Dung lượng tối đa 2MB.</span>
                </div>
              </div>
            </div>
          </div>

          <div class="d-flex justify-content-end gap-2 border-top pt-3">
            <button type="button" class="btn-cancel px-4 py-2 rounded-3 text-sm" @click="closeFormModal">Hủy bỏ</button>
            <button type="submit" class="btn-primary-theme px-4 py-2 rounded-3 text-sm" :disabled="loading">
              <span v-if="loading" class="spinner-border spinner-border-sm me-2"></span>
              {{ isEditMode ? 'Cập Nhật' : 'Lưu Lại' }}
            </button>
          </div>
        </form>
      </div>
    </div>

    <!-- Confirm Delete Modal (Hard Delete) -->
    <div class="modal-backdrop-custom" :class="{ show: showDeleteModal }" @click="showDeleteModal = false">
      <div class="modal-dialog-custom modal-confirm" @click.stop>
        <div class="text-center p-3">
          <div class="icon-warning-circle mb-3 d-inline-flex align-items-center justify-content-center">
            <i class="bi bi-exclamation-triangle-fill text-danger fs-3"></i>
          </div>
          <h5 class="fw-800 text-dark mb-2">Xác nhận xóa học viên?</h5>
          <p class="text-muted text-sm mb-4">
            Bạn có chắc chắn muốn xóa học viên <strong class="text-dark">{{ selectedStudent?.ho_va_ten }}</strong>? Hành động này sẽ thực hiện <strong>xóa cứng (xóa vĩnh viễn)</strong> và không thể hoàn tác!
          </p>
          <div class="d-flex justify-content-center gap-2">
            <button class="btn-cancel px-4 py-2 rounded-3 text-sm" @click="showDeleteModal = false">Bỏ qua</button>
            <button class="btn-danger-theme px-4 py-2 rounded-3 text-sm" @click="deleteStudentConfirmed">Xác nhận xóa</button>
          </div>
        </div>
      </div>
    </div>
    </Teleport>
  </div>
</template>

<script setup lang="vi">
import { ref, computed, onMounted, getCurrentInstance } from 'vue';
import baseRequestAdmin from '../../../core/baseRequestAdmin';

const { proxy } = getCurrentInstance();

const students = ref([]);
const loading = ref(false);
const searchQuery = ref('');
const filterStatus = ref('all');

// Form state
const showFormModal = ref(false);
const showDeleteModal = ref(false);
const isEditMode = ref(false);
const selectedStudent = ref(null);

const formModel = ref({
  ho_va_ten: '',
  email: '',
  mat_khau: 'hocvien123456',
  sdt: '',
  dia_chi: '',
  hinh_anh: null,
  trang_thai: 1
});

const avatarFile = ref(null);
const avatarPreviewUrl = ref('');

const handleAvatarChange = (event) => {
  const file = event.target.files[0];
  if (file) {
    avatarFile.value = file;
    avatarPreviewUrl.value = URL.createObjectURL(file);
  } else {
    avatarFile.value = null;
    avatarPreviewUrl.value = '';
  }
};

// Lấy danh sách học viên từ máy chủ
const fetchStudents = async () => {
  loading.value = true;
  try {
    const res = await baseRequestAdmin.get('hoc-vien/get-data');
    if (res.data && res.data.success) {
      students.value = res.data.data || [];
    }
  } catch (error) {
    console.error('Lỗi khi lấy dữ liệu học viên:', error);
    proxy.$toast.error('Không thể lấy danh sách học viên từ máy chủ.');
  } finally {
    loading.value = false;
  }
};

onMounted(async () => {
  await fetchStudents();
});

// Tự động lọc danh sách học viên theo bộ lọc tìm kiếm và trạng thái
const filteredStudents = computed(() => {
  return students.value.filter(std => {
    const query = searchQuery.value.toLowerCase();
    const matchesSearch = 
      (std.ho_va_ten && std.ho_va_ten.toLowerCase().includes(query)) ||
      (std.email && std.email.toLowerCase().includes(query)) ||
      (std.id_hoc_vien && std.id_hoc_vien.toLowerCase().includes(query));

    const matchesStatus = 
      filterStatus.value === 'all' || 
      (std.trang_thai !== undefined && std.trang_thai !== null && std.trang_thai.toString() === filterStatus.value.toString());

    return matchesSearch && matchesStatus;
  });
});

// Các hàm bổ trợ cho nhãn trạng thái (Badge)
const getStatusBadgeClass = (status) => {
  return Number(status) === 1 ? 'badge-active' : 'badge-closed';
};

const getStatusText = (status) => {
  return Number(status) === 1 ? 'Hoạt động' : 'Tạm khóa';
};

// Các hàm quản lý đóng/mở Modal form
const openAddModal = () => {
  isEditMode.value = false;
  formModel.value = {
    ho_va_ten: '',
    email: '',
    mat_khau: 'hocvien123456',
    sdt: '',
    dia_chi: '',
    hinh_anh: null,
    trang_thai: 1
  };
  avatarFile.value = null;
  avatarPreviewUrl.value = '';
  showFormModal.value = true;
};

const openEditModal = (student) => {
  isEditMode.value = true;
  selectedStudent.value = student;
  formModel.value = {
    ...student,
    mat_khau: '' // Xóa trống trường mật khẩu để đảm bảo an toàn bảo mật
  };
  avatarFile.value = null;
  avatarPreviewUrl.value = student.hinh_anh || '';
  showFormModal.value = true;
};

const closeFormModal = () => {
  showFormModal.value = false;
};

// Lưu thông tin học viên (Thêm mới hoặc Cập nhật)
const saveStudent = async () => {
  try {
    loading.value = true;
    
    const formData = new FormData();
    formData.append('ho_va_ten', formModel.value.ho_va_ten || '');
    formData.append('email', formModel.value.email || '');
    formData.append('sdt', formModel.value.sdt || '');
    formData.append('dia_chi', formModel.value.dia_chi || '');
    formData.append('trang_thai', formModel.value.trang_thai !== undefined ? formModel.value.trang_thai : 1);
    
    if (formModel.value.mat_khau) {
      formData.append('mat_khau', formModel.value.mat_khau);
    }
    
    if (avatarFile.value) {
      formData.append('hinh_anh', avatarFile.value);
    }

    let res;
    if (isEditMode.value) {
      formData.append('_method', 'PUT');
      res = await baseRequestAdmin.post(`hoc-vien/update/${selectedStudent.value.id}`, formData, {
        headers: { 'Content-Type': 'multipart/form-data' }
      });
    } else {
      res = await baseRequestAdmin.post('hoc-vien/create', formData, {
        headers: { 'Content-Type': 'multipart/form-data' }
      });
    }

    if (res.data && res.data.success) {
      proxy.$toast.success(res.data.message || 'Lưu thông tin học viên thành công!');
      await fetchStudents();
      closeFormModal();
    } else {
      proxy.$toast.error(res.data.message || 'Lưu thất bại.');
    }
  } catch (error) {
    console.error('Lỗi khi lưu học viên:', error);
    if (error.response?.status === 422 && error.response?.data?.errors) {
      const validationErrors = error.response.data.errors;
      Object.keys(validationErrors).forEach(key => {
        validationErrors[key].forEach(msg => {
          proxy.$toast.error(msg);
        });
      });
    } else {
      const errMsg = error.response?.data?.message || 'Đã xảy ra lỗi kết nối với máy chủ.';
      proxy.$toast.error(errMsg);
    }
  } finally {
    loading.value = false;
  }
};

// Confirm delete
const confirmDelete = (student) => {
  selectedStudent.value = student;
  showDeleteModal.value = true;
};

// Execute hard delete
const deleteStudentConfirmed = async () => {
  try {
    loading.value = true;
    const res = await baseRequestAdmin.delete(`hoc-vien/delete/${selectedStudent.value.id}`);
    if (res.data && res.data.success) {
      proxy.$toast.success(res.data.message || 'Xóa học viên thành công!');
      await fetchStudents();
      showDeleteModal.value = false;
    } else {
      proxy.$toast.error(res.data.message || 'Xóa thất bại.');
    }
  } catch (error) {
    console.error('Lỗi khi xóa học viên:', error);
    const errMsg = error.response?.data?.message || 'Đã xảy ra lỗi kết nối với máy chủ.';
    proxy.$toast.error(errMsg);
  } finally {
    loading.value = false;
  }
};
</script>

<style scoped>
.student-management-container {
  font-family: 'Outfit', sans-serif;
  background-color: #FAF8F6;
  min-height: 100vh;
}

.fw-800 { font-weight: 800; }
.fw-700 { font-weight: 700; }
.fw-600 { font-weight: 600; }

.btn-primary-theme {
  background: linear-gradient(135deg, #8A6935, #80612F);
  border: none;
  color: #fff;
  font-weight: 700;
  font-size: 0.85rem;
  letter-spacing: 0.5px;
  box-shadow: 0 4px 15px rgba(196, 164, 108, 0.15);
  transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
  padding: 0.6rem 1.25rem;
}
.btn-primary-theme:hover {
  transform: translateY(-2px);
  box-shadow: 0 8px 20px rgba(196, 164, 108, 0.25);
}

.btn-danger-theme {
  background: #dc3545;
  border: none;
  color: #fff;
  font-weight: 700;
  font-size: 0.85rem;
  padding: 0.6rem 1.25rem;
  transition: all 0.2s ease;
}
.btn-danger-theme:hover {
  background: #bb2d3b;
}

.btn-cancel {
  background-color: #f1efed;
  border: none;
  color: #6c757d;
  font-weight: 700;
  transition: background-color 0.2s ease;
}
.btn-cancel:hover {
  background-color: #e2e0de;
}

/* Search Box & Filters */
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
.search-icon {
  color: #80612F;
  font-size: 0.95rem;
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

/* Table Style */
.table-header-custom {
  background-color: #F8F1ED;
  border-bottom: 2px solid rgba(196, 164, 108, 0.05);
}
.table-header-custom th {
  padding: 1rem 0.75rem;
  color: #8A6935 !important;
  letter-spacing: 0.5px;
}
.table-row-hover {
  transition: background-color 0.2s ease;
}
.table-row-hover:hover {
  background-color: rgba(196, 164, 108, 0.01);
}

.student-avatar {
  width: 40px;
  height: 40px;
  border-radius: 50%;
  border: 1.5px solid #8A6935;
  padding: 1px;
  overflow: hidden;
}
.student-avatar img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  border-radius: 50%;
}

.badge-code {
  color: #8A6935;
  background-color: #FFF2F0;
  padding: 0.35rem 0.6rem;
  border-radius: 6px;
  border: 1px solid rgba(196, 164, 108, 0.08);
}

.badge-wallet {
  color: #4B6EBF;
  background-color: #EEF3FC;
  padding: 0.35rem 0.6rem;
  border-radius: 6px;
  border: 1px solid rgba(75, 110, 191, 0.1);
  font-family: monospace;
}

.badge-active {
  background-color: #E6F4EA;
  color: #137333;
}
.badge-closed {
  background-color: #FCE8E6;
  color: #C5221F;
}

/* Search input style */
.search-input {
  outline: none;
  font-size: 0.85rem;
  color: #4A4543;
}

.clear-btn {
  transition: color 0.2s ease;
}
.clear-btn:hover {
  color: #8A6935 !important;
}

/* Action button style matching KhoaHoc */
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
  max-width: 600px;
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

.modal-dialog-custom.modal-confirm {
  max-width: 420px;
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

.input-custom {
  background-color: #FAF8F6;
  border: 1px solid rgba(196, 164, 108, 0.08);
  padding: 0.7rem 0.85rem;
  transition: all 0.2s ease;
}
.input-custom:focus {
  background-color: #ffffff;
  border-color: #8A6935;
  box-shadow: 0 0 0 4px rgba(196, 164, 108, 0.06);
}

.icon-warning-circle {
  width: 56px;
  height: 56px;
  border-radius: 50%;
  background-color: #FFF5F5;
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
