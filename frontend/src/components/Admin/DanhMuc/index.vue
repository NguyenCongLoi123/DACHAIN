<template>
  <div class="danh-muc-management-container">
    <!-- Header Welcome Area -->
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
      <div>
        <h4 class="fw-800 text-dark mb-1" style="font-weight: bold;">Quản lý Danh mục</h4>
        <p class="text-muted text-sm mb-0">Quản lý và cập nhật toàn bộ các danh mục đào tạo của hệ thống DACHAIN.</p>
      </div>
      <div>
        <button 
          v-if="$hasPermission(8)" 
          class="btn btn-primary btn-sm rounded-pill shadow-sm px-4 py-2"
          @click="openAddModal"
        >
          <i class="bi bi-plus-lg"></i> Thêm danh mục mới
        </button>
      </div>
    </div>

    <!-- Filter & Search Panel -->
    <div class="filter-panel mb-4 p-3 bg-white rounded-4 shadow-sm border border-light">
      <div class="row align-items-center justify-content-between g-3">
        <!-- Reactive Search Input (No button) -->
        <div class="col-md-6 col-lg-4">
          <div class="search-box-pill px-3 py-1-5 d-flex align-items-center">
            <i class="bi bi-search text-muted me-2"></i>
            <input 
              v-model="searchQuery" 
              type="text" 
              class="search-input border-0 bg-transparent text-sm w-100 outline-none" 
              placeholder="Tìm kiếm mã hoặc tên danh mục..."
            />
            <button v-if="searchQuery" class="clear-btn border-0 bg-transparent text-muted p-0 lh-1" @click="searchQuery = ''">
              <i class="bi bi-x-circle-fill"></i>
            </button>
          </div>
        </div>
        
        <!-- Refresh Button -->
        <div class="col-md-6 col-lg-4 d-flex align-items-center gap-2 justify-content-md-end">
          <button class="refresh-btn d-flex align-items-center justify-content-center" title="Tải lại danh sách" @click="fetchDanhMuc(1)">
            <i class="bi bi-arrow-clockwise"></i>
          </button>
        </div>
      </div>
    </div>

    <!-- Data Table Card -->
    <div class="content-card">
      <div v-if="loading" class="text-center py-5">
        <div class="spinner-border text-primary-theme" role="status">
          <span class="visually-hidden">Đang tải...</span>
        </div>
        <p class="text-muted text-sm mt-2 mb-0">Đang kết nối API và tải dữ liệu...</p>
      </div>

      <div v-else class="table-container-outer">
        <div class="table-responsive scrollbar-thin">
          <table class="table table-custom align-middle mb-0">
            <thead>
              <tr>
                <th width="60">STT</th>
                <th>Mã Danh Mục</th>
                <th>Tên Danh Mục</th>
                <th class="text-center" width="150">Trạng Thái</th>
                <th class="text-end px-4" width="150">Hành động</th>
              </tr>
            </thead>
            <tbody>
              <tr v-if="danhMucs.length === 0">
                <td colspan="5" class="text-center py-5 text-muted fw-600">
                  <i class="bi bi-patch-exclamation fs-3 d-block mb-2 text-terracotta opacity-50"></i>
                  Không tìm thấy danh mục nào.
                </td>
              </tr>
              <tr v-for="(dm, index) in danhMucs" :key="dm.id" class="danh-muc-row">
                <td>
                  <span class="text-secondary text-sm fw-600">{{ (pagination.current_page - 1) * pagination.per_page + index + 1 }}</span>
                </td>
                <td>
                  <span class="badge-code font-monospace">
                    {{ dm.id_danh_muc }}
                  </span>
                </td>
                <td>
                  <span class="text-sm fw-700 text-dark">{{ dm.ten_danh_muc }}</span>
                </td>
                <td class="text-center">
                  <span v-if="dm.trang_thai === 1" class="badge-status-custom bg-success-light text-success text-nowrap">
                    <i class="bi bi-check-circle-fill me-1"></i> Hiển thị
                  </span>
                  <span v-else class="badge-status-custom bg-danger-light text-danger text-nowrap">
                    <i class="bi bi-x-circle-fill me-1"></i> Ẩn
                  </span>
                </td>
                <td class="text-end px-4">
                  <div class="d-flex justify-content-end gap-2">
                    <button 
                      v-if="$hasPermission(8)"
                      class="action-btn text-info" 
                      title="Chỉnh sửa danh mục"
                      @click="openEditModal(dm)"
                    >
                      <i class="bi bi-pencil-square"></i>
                    </button>
                    <button 
                      v-if="$hasPermission(8)"
                      class="action-btn text-danger" 
                      title="Xóa danh mục"
                      @click="deleteDanhMuc(dm)"
                    >
                      <i class="bi bi-trash3-fill"></i>
                    </button>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- Pagination Footer -->
        <div v-if="pagination.total > pagination.per_page" class="card-footer bg-white border-0 py-3 px-0 d-flex align-items-center justify-content-between flex-wrap gap-2">
          <span class="text-xs text-muted fw-600">
            Hiển thị {{ danhMucs.length }} trên tổng số {{ pagination.total }} danh mục
          </span>
          <nav>
            <ul class="pagination pagination-custom mb-0 gap-1">
              <li class="page-item" :class="{ disabled: pagination.current_page === 1 }">
                <a class="page-link rounded-circle" href="#" @click.prevent="changePage(pagination.current_page - 1)">
                  <i class="bi bi-chevron-left"></i>
                </a>
              </li>
              <li 
                v-for="page in pagination.last_page" 
                :key="page" 
                class="page-item" 
                :class="{ active: pagination.current_page === page }"
              >
                <a class="page-link rounded-circle" href="#" @click.prevent="changePage(page)">
                  {{ page }}
                </a>
              </li>
              <li class="page-item" :class="{ disabled: pagination.current_page === pagination.last_page }">
                <a class="page-link rounded-circle" href="#" @click.prevent="changePage(pagination.current_page + 1)">
                  <i class="bi bi-chevron-right"></i>
                </a>
              </li>
            </ul>
          </nav>
        </div>
      </div>
    </div>

    <!-- Modal Form (Add/Edit) -->
    <div v-if="showModal" class="modal-overlay d-flex align-items-center justify-content-center" @click.self="closeModal">
      <div class="modal-dialog-custom bg-white rounded-4 shadow border p-4" style="width: 100%; max-width: 500px;">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <h5 class="fw-800 text-dark mb-0">{{ isEditMode ? 'Cập Nhật Danh Mục' : 'Thêm Danh Mục Mới' }}</h5>
          <button class="btn-close border-0 bg-transparent" @click="closeModal">
            <i class="bi bi-x-lg"></i>
          </button>
        </div>
        
        <form @submit.prevent="submitForm">
          <div v-if="isEditMode" class="mb-3">
            <label class="form-label text-xs fw-700 text-muted text-uppercase">Mã Danh Mục</label>
            <input type="text" class="form-control rounded-3 bg-light" :value="formModel.id_danh_muc" readonly disabled />
          </div>

          <div class="mb-3">
            <label class="form-label text-xs fw-700 text-muted text-uppercase">Tên Danh Mục</label>
            <input 
              v-model="formModel.ten_danh_muc" 
              type="text" 
              class="form-control rounded-3" 
              placeholder="Nhập tên danh mục đào tạo..."
              required
            />
          </div>

          <div class="mb-3">
            <label class="form-label text-xs fw-700 text-muted text-uppercase">Trạng Thái</label>
            <select v-model="formModel.trang_thai" class="form-select rounded-3">
              <option :value="1">Hiển thị (Hoạt động)</option>
              <option :value="0">Ẩn (Không hoạt động)</option>
            </select>
          </div>

          <div class="d-flex justify-content-end gap-2 mt-4">
            <button type="button" class="btn btn-light btn-sm rounded-pill px-4" @click="closeModal">Hủy</button>
            <button 
              type="submit" 
              class="btn btn-primary btn-sm rounded-pill px-4" 
              :disabled="saving"
            >
              {{ saving ? 'Đang lưu...' : 'Lưu lại' }}
            </button>
          </div>
        </form>
      </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div v-if="showDeleteModal" class="modal-overlay d-flex align-items-center justify-content-center" @click.self="closeDeleteModal">
      <div class="modal-dialog-custom bg-white rounded-4 shadow border p-4" style="width: 100%; max-width: 450px;">
        <div class="text-center py-3">
          <div class="delete-icon-wrapper bg-danger-light text-danger rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
            <i class="bi bi-exclamation-triangle-fill fs-3"></i>
          </div>
          <h5 class="fw-800 text-dark mb-2">Xác Nhận Xóa</h5>
          <p class="text-muted text-sm mb-4">
            Bạn có chắc chắn muốn xóa danh mục <strong class="text-dark">"{{ selectedDeleteDanhMuc?.ten_danh_muc }}"</strong> không? Hành động này không thể hoàn tác.
          </p>
          <div class="d-flex justify-content-center gap-2">
            <button type="button" class="btn btn-light rounded-pill px-4 text-sm" @click="closeDeleteModal">Hủy bỏ</button>
            <button 
              type="button" 
              class="btn btn-danger rounded-pill px-4 text-white text-sm animate-pulse" 
              :disabled="deleting"
              @click="confirmDelete"
            >
              {{ deleting ? 'Đang xóa...' : 'Đồng ý xóa' }}
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, getCurrentInstance, watch } from 'vue';
import baseRequestAdmin from '../../../core/baseRequestAdmin';

const { proxy } = getCurrentInstance();

const loading = ref(false);
const saving = ref(false);
const deleting = ref(false);
const searchQuery = ref('');
const danhMucs = ref([]);
const pagination = ref({
  current_page: 1,
  per_page: 10,
  total: 0,
  last_page: 1
});

const showModal = ref(false);
const showDeleteModal = ref(false);
const isEditMode = ref(false);
const selectedDeleteDanhMuc = ref(null);
const formModel = ref({
  id: null,
  id_danh_muc: '',
  ten_danh_muc: '',
  trang_thai: 1
});

const fetchDanhMuc = async (page = 1) => {
  loading.value = true;
  try {
    const res = await baseRequestAdmin.get(`danh-muc/get-data?page=${page}&search=${searchQuery.value}`);
    if (res.data && res.data.success) {
      danhMucs.value = res.data.data.data;
      pagination.value = {
        current_page: res.data.data.current_page,
        per_page: res.data.data.per_page,
        total: res.data.data.total,
        last_page: res.data.data.last_page
      };
    } else {
      proxy.$toast.error(res.data.message || 'Lấy danh sách danh mục thất bại.');
    }
  } catch (err) {
    console.error(err);
    proxy.$toast.error('Có lỗi xảy ra khi tải dữ liệu.');
  } finally {
    loading.value = false;
  }
};

// Auto-search watch with 300ms debounce
let searchTimeout = null;
watch(searchQuery, () => {
  if (searchTimeout) clearTimeout(searchTimeout);
  searchTimeout = setTimeout(() => {
    fetchDanhMuc(1);
  }, 300);
});

const changePage = (page) => {
  if (page >= 1 && page <= pagination.value.last_page) {
    fetchDanhMuc(page);
  }
};

const openAddModal = () => {
  isEditMode.value = false;
  formModel.value = {
    id: null,
    id_danh_muc: '',
    ten_danh_muc: '',
    trang_thai: 1
  };
  showModal.value = true;
};

const openEditModal = (dm) => {
  isEditMode.value = true;
  formModel.value = {
    id: dm.id,
    id_danh_muc: dm.id_danh_muc,
    ten_danh_muc: dm.ten_danh_muc,
    trang_thai: dm.trang_thai
  };
  showModal.value = true;
};

const closeModal = () => {
  showModal.value = false;
};

const submitForm = async () => {
  saving.value = true;
  try {
    let res;
    if (isEditMode.value) {
      res = await baseRequestAdmin.put(`danh-muc/update/${formModel.value.id}`, {
        ten_danh_muc: formModel.value.ten_danh_muc,
        trang_thai: formModel.value.trang_thai
      });
    } else {
      res = await baseRequestAdmin.post('danh-muc/create', {
        ten_danh_muc: formModel.value.ten_danh_muc,
        trang_thai: formModel.value.trang_thai
      });
    }

    if (res.data && res.data.success) {
      proxy.$toast.success(res.data.message || 'Lưu danh mục thành công!');
      closeModal();
      fetchDanhMuc(isEditMode.value ? pagination.value.current_page : 1);
    } else {
      proxy.$toast.error(res.data.message || 'Lưu thất bại.');
    }
  } catch (err) {
    console.error(err);
    proxy.$toast.error(err.response?.data?.message || 'Có lỗi xảy ra khi lưu.');
  } finally {
    saving.value = false;
  }
};

const deleteDanhMuc = (dm) => {
  selectedDeleteDanhMuc.value = dm;
  showDeleteModal.value = true;
};

const closeDeleteModal = () => {
  showDeleteModal.value = false;
  selectedDeleteDanhMuc.value = null;
};

const confirmDelete = async () => {
  if (!selectedDeleteDanhMuc.value) return;
  deleting.value = true;
  try {
    const res = await baseRequestAdmin.delete(`danh-muc/delete/${selectedDeleteDanhMuc.value.id}`);
    if (res.data && res.data.success) {
      proxy.$toast.success('Xóa danh mục thành công!');
      closeDeleteModal();
      fetchDanhMuc(pagination.value.current_page);
    } else {
      proxy.$toast.error(res.data.message || 'Xóa danh mục thất bại.');
    }
  } catch (err) {
    console.error(err);
    proxy.$toast.error(err.response?.data?.message || 'Có lỗi xảy ra khi xóa danh mục.');
  } finally {
    deleting.value = false;
  }
};

onMounted(() => {
  fetchDanhMuc();
});
</script>

<style scoped>
.danh-muc-management-container {
  font-family: var(--font-body);
  padding: 1.5rem;
}

.fw-800 {
  font-weight: 800;
}
.fw-700 {
  font-weight: 700;
}
.fw-600 {
  font-weight: 600;
}

/* Simplified Search Box Pill */
.search-box-pill {
  background-color: #FAF8F6;
  border: 1px solid rgba(196, 164, 108, 0.08);
  border-radius: 50px;
  transition: all 0.3s ease;
  height: 42px;
}

.search-box-pill:focus-within {
  background-color: #ffffff;
  border-color: var(--primary-color, #8A6935);
  box-shadow: 0 8px 25px rgba(196, 164, 108, 0.06);
}

.search-input {
  outline: none;
  font-size: 0.85rem;
  color: var(--neutral-dark, #4A4543);
}

.search-input::placeholder {
  color: #b0b4be;
}

.clear-btn {
  transition: color 0.2s ease;
}
.clear-btn:hover {
  color: var(--primary-color, #8A6935) !important;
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
  background-color: var(--neutral-light, #F8F1ED);
  color: var(--primary-color, #8A6935);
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
  background-color: var(--neutral-light, #F8F1ED);
  color: var(--primary-color, #8A6935);
  border: 1px solid rgba(196, 164, 108, 0.06);
  border-radius: 8px;
  padding: 0.25rem 0.5rem;
  font-size: 0.8rem;
  font-weight: 700;
}

.badge-status-custom {
  padding: 0.35rem 0.75rem;
  border-radius: 50px;
  font-size: 0.75rem;
  font-weight: 700;
  display: inline-flex;
  align-items: center;
}

.bg-success-light {
  background-color: #e6f4ea;
}

.bg-danger-light {
  background-color: #fce8e6;
}

.action-btn {
  background: none;
  border: none;
  padding: 4px 8px;
  cursor: pointer;
  transition: all 0.2s ease;
}

.action-btn:hover {
  transform: scale(1.15);
}

/* Modal overlay & custom styles */
@keyframes zoomIn {
  from {
    opacity: 0;
    transform: scale(0.95);
  }
  to {
    opacity: 1;
    transform: scale(1);
  }
}

@keyframes fadeInOverlay {
  from {
    background-color: rgba(0, 0, 0, 0);
    backdrop-filter: blur(0px);
  }
  to {
    background-color: rgba(0, 0, 0, 0.5);
    backdrop-filter: blur(5px);
  }
}

.modal-overlay {
  position: fixed;
  top: 0;
  left: 0;
  width: 100vw;
  height: 100vh;
  z-index: 1050;
  animation: fadeInOverlay 0.25s ease-out forwards;
}

.modal-dialog-custom {
  background-color: #ffffff;
  border: 1px solid rgba(196, 164, 108, 0.08);
  animation: zoomIn 0.3s cubic-bezier(0.34, 1.56, 0.64, 1) forwards;
}

.modal-dialog-custom h5 {
  font-weight: 800 !important;
}

.danh-muc-row {
  transition: all 0.2s ease;
}

.danh-muc-row:hover {
  background-color: #FCFAF8;
}

/* Pagination styles */
.pagination-custom .page-link {
  border: 1px solid #EBE2D6;
  color: #5A5452;
  width: 36px;
  height: 36px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-weight: 700;
  font-size: 13px;
  background-color: #ffffff;
}

.pagination-custom .page-item.active .page-link {
  background-color: var(--primary-color, #8A6935) !important;
  border-color: var(--primary-color, #8A6935) !important;
  color: #ffffff !important;
}

.pagination-custom .page-item.disabled .page-link {
  opacity: 0.5;
  background-color: #FCFAF8;
}
</style>
