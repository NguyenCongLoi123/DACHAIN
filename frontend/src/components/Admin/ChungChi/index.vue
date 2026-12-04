<template>
  <div class="chung-chi-management-container">
    <!-- Header Area -->
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
      <div>
        <h4 class="fw-800 text-dark mb-1" style="font-weight: bold;">Quản lý Chứng Chỉ</h4>
        <p class="text-muted text-sm mb-0">Theo dõi, cập nhật số buổi học của chứng chỉ và kiểm tra trạng thái khóa Blockchain.</p>
      </div>
      <div>
        <button class="refresh-btn d-flex align-items-center justify-content-center border" title="Tải lại danh sách" @click="fetchCertificates">
          <i class="bi bi-arrow-clockwise text-terracotta"></i>
        </button>
      </div>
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
              class="search-input border-0 bg-transparent text-sm w-100 outline-none fw-600" 
              placeholder="Tìm kiếm chứng chỉ, học viên, khóa học..."
              @keyup.enter="handleSearch"
            />
            <button v-if="searchQuery" class="clear-btn border-0 bg-transparent text-muted p-0 lh-1" @click="clearSearch">
              <i class="bi bi-x-circle-fill"></i>
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Data Table Card -->
    <div class="content-card">
      <div v-if="loading" class="text-center py-5">
        <div class="spinner-border text-primary-theme" role="status">
          <span class="visually-hidden">Đang tải...</span>
        </div>
        <p class="text-muted text-sm mt-2">Đang tải danh sách chứng chỉ...</p>
      </div>

      <div v-else class="table-container-outer">
        <div class="table-responsive scrollbar-thin">
          <table class="table table-custom align-middle mb-0">
            <thead>
              <tr>
                <th width="60">STT</th>
                <th>Mã Chứng Chỉ</th>
                <th>Học Viên</th>
                <th>Khóa Học</th>
                <th class="text-center">Thành Tích</th>
                <th class="text-center">Blockchain Lock</th>
                <th class="text-end px-4">Hành động</th>
              </tr>
            </thead>
            <tbody>
              <tr v-if="certificates.length === 0">
                <td colspan="7" class="text-center py-5 text-muted fw-600">
                  <i class="bi bi-patch-exclamation fs-3 d-block mb-2 text-terracotta opacity-50"></i>
                  Không tìm thấy chứng chỉ nào.
                </td>
              </tr>
              <tr v-for="(cc, index) in certificates" :key="cc.id" class="certificate-row">
                <td>
                  <span class="text-secondary text-sm fw-600">{{ (pagination.current_page - 1) * pagination.per_page + index + 1 }}</span>
                </td>
                <td>
                  <span class="badge-code font-monospace">
                    {{ cc.id_chung_chi }}
                  </span>
                </td>
                <td>
                  <div class="d-flex align-items-center">
                    <div>
                      <span class="text-sm fw-700 text-dark d-block">
                        {{ cc.dang_ky_khoa?.hoc_vien?.ho_va_ten || 'Chưa cập nhật' }}
                      </span>
                      <span class="text-xs text-muted font-monospace d-block">
                        {{ cc.dang_ky_khoa?.hoc_vien?.id_hoc_vien || 'N/A' }}
                      </span>
                    </div>
                  </div>
                </td>
                <td>
                  <div>
                    <span class="text-sm fw-700 text-dark d-block">
                      {{ cc.dang_ky_khoa?.khoa_hoc?.ten_khoa || 'Chưa cập nhật' }}
                    </span>
                    <span class="text-xs text-muted font-monospace d-block">
                      {{ cc.dang_ky_khoa?.khoa_hoc?.id_khoa || 'N/A' }}
                    </span>
                  </div>
                </td>
                <td class="text-center">
                  <span class="badge rounded-pill bg-light text-dark border px-3 py-1-5 fw-700 text-xs">
                    {{ cc.thanh_tich || 'Không xếp loại' }}
                  </span>
                </td>
                <td class="text-center">
                  <span v-if="cc.is_block === 1" class="badge-status-custom block-locked text-nowrap">
                    <i class="bi bi-lock-fill me-1"></i> Đã Khóa
                  </span>
                  <span v-else class="badge-status-custom block-unlocked text-nowrap">
                    <i class="bi bi-unlock-fill me-1"></i> Chưa Khóa
                  </span>
                </td>
                <td class="text-end px-4">
                  <button 
                    v-if="$hasPermission(18)"
                    class="btn btn-icon-theme me-2" 
                    title="Chỉnh sửa chứng chỉ"
                    @click="openEditModal(cc)"
                  >
                    <i class="bi bi-pencil-square"></i>
                  </button>
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- Pagination Footer -->
        <div v-if="pagination.total > pagination.per_page" class="card-footer bg-white border-0 py-3 px-4 d-flex align-items-center justify-content-between flex-wrap gap-2">
          <span class="text-xs text-muted fw-600">
            Hiển thị {{ certificates.length }} trên tổng số {{ pagination.total }} chứng chỉ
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

    <!-- Edit Modal -->
    <Teleport to="body">
    <div class="modal-backdrop-custom" :class="{ show: showEditModal }" @click="closeEditModal">
      <div class="modal-dialog-custom bg-white" @click.stop style="max-width: 500px;">
        <div class="modal-header-custom mb-3">
          <h5 class="fw-800 text-dark mb-0" style="font-weight: bold;">Cập Nhật Chứng Chỉ</h5>
          <button class="border-0 bg-transparent text-muted fs-4 lh-1 p-0 cursor-pointer" @click="closeEditModal">
            <i class="bi bi-x"></i>
          </button>
        </div>
        
        <form @submit.prevent="updateCertificate">
          <div class="row g-3 mb-4 modal-form-body">
            <div class="col-md-12">
              <label class="form-label text-xs fw-700 text-muted text-uppercase mb-1">Mã Chứng Chỉ</label>
              <input type="text" class="form-control rounded-3 text-sm input-custom bg-light border-0" :value="formModel.id_chung_chi" readonly disabled />
            </div>

            <div class="col-md-12">
              <label class="form-label text-xs fw-700 text-muted text-uppercase mb-1">Học Viên</label>
              <input type="text" class="form-control rounded-3 text-sm input-custom bg-light border-0" :value="formModel.hoc_vien_name" readonly disabled />
            </div>

            <div class="col-md-12">
              <label class="form-label text-xs fw-700 text-muted text-uppercase mb-1">Khóa Học</label>
              <input type="text" class="form-control rounded-3 text-sm input-custom bg-light border-0" :value="formModel.khoa_hoc_name" readonly disabled />
            </div>

            <div class="col-md-12">
              <label class="form-label text-xs fw-700 text-muted text-uppercase mb-1">Thành Tích Học Tập</label>
              <select 
                v-model="formModel.thanh_tich" 
                class="form-select rounded-3 text-sm input-custom"
                :disabled="formModel.is_block === 1"
              >
                <option :value="null">Không xếp loại</option>
                <option value="Xuất Sắc">Xuất Sắc</option>
                <option value="Giỏi">Giỏi</option>
                <option value="Tốt">Tốt</option>
                <option value="Khá">Khá</option>
                <option value="Trung Bình">Trung Bình</option>
              </select>
              <small class="text-muted text-xs mt-1.5 d-block text-wrap" v-if="formModel.is_block === 1">
                <i class="bi bi-info-circle-fill text-warning me-1"></i> Chứng chỉ này đã đồng bộ Blockchain nên thành tích bị khóa, không thể chỉnh sửa.
              </small>
            </div>
          </div>

          <div class="d-flex justify-content-end gap-2 border-top pt-3">
            <button type="button" class="btn-cancel px-4 py-2 rounded-3 text-sm" @click="closeEditModal">Hủy bỏ</button>
            <button 
              v-if="formModel.is_block === 0"
              type="submit" 
              class="btn-primary-theme px-4 py-2 rounded-3 text-sm text-white" 
              :disabled="saving"
            >
              <span v-if="saving" class="spinner-border spinner-border-sm me-2"></span>
              Cập Nhật
            </button>
          </div>
        </form>
      </div>
    </div>
    </Teleport>
  </div>
</template>

<script setup>
import { ref, onMounted, getCurrentInstance } from 'vue';
import baseRequestAdmin from '../../../core/baseRequestAdmin';

const { proxy } = getCurrentInstance();

const loading = ref(false);
const saving = ref(false);
const searchQuery = ref('');
const certificates = ref([]);
const pagination = ref({
  current_page: 1,
  per_page: 10,
  total: 0,
  last_page: 1
});

const showEditModal = ref(false);
const formModel = ref({
  id: null,
  id_chung_chi: '',
  hoc_vien_name: '',
  khoa_hoc_name: '',
  thanh_tich: null,
  is_block: 0
});

const fetchCertificates = async (page = 1) => {
  loading.value = true;
  try {
    const res = await baseRequestAdmin.get(`chung-chi/get-data?page=${page}&search=${searchQuery.value}`);
    if (res.data && res.data.success) {
      certificates.value = res.data.data.data;
      pagination.value = {
        current_page: res.data.data.current_page,
        per_page: res.data.data.per_page,
        total: res.data.data.total,
        last_page: res.data.data.last_page
      };
    } else {
      proxy.$toast.error(res.data.message || 'Lấy danh sách chứng chỉ thất bại.');
    }
  } catch (err) {
    console.error(err);
    proxy.$toast.error('Có lỗi xảy ra khi tải dữ liệu.');
  } finally {
    loading.value = false;
  }
};

const handleSearch = () => {
  fetchCertificates(1);
};

const clearSearch = () => {
  searchQuery.value = '';
  fetchCertificates(1);
};

const changePage = (page) => {
  if (page >= 1 && page <= pagination.value.last_page) {
    fetchCertificates(page);
  }
};

const openEditModal = (cc) => {
  formModel.value = {
    id: cc.id,
    id_chung_chi: cc.id_chung_chi,
    hoc_vien_name: `${cc.dang_ky_khoa?.hoc_vien?.ho_va_ten} (${cc.dang_ky_khoa?.hoc_vien?.id_hoc_vien})`,
    khoa_hoc_name: `${cc.dang_ky_khoa?.khoa_hoc?.ten_khoa} (${cc.dang_ky_khoa?.khoa_hoc?.id_khoa})`,
    thanh_tich: cc.thanh_tich,
    is_block: cc.is_block
  };
  showEditModal.value = true;
};

const closeEditModal = () => {
  showEditModal.value = false;
};

const updateCertificate = async () => {
  if (formModel.value.is_block === 1) {
    proxy.$toast.error('Chứng chỉ đã bị khóa, không thể cập nhật.');
    return;
  }

  saving.value = true;
  try {
    const res = await baseRequestAdmin.put(`chung-chi/update/${formModel.value.id}`, {
      thanh_tich: formModel.value.thanh_tich
    });

    if (res.data && res.data.success) {
      proxy.$toast.success('Cập nhật chứng chỉ thành công!');
      closeEditModal();
      fetchCertificates(pagination.value.current_page);
    } else {
      proxy.$toast.error(res.data.message || 'Cập nhật thất bại.');
    }
  } catch (err) {
    console.error(err);
    proxy.$toast.error(err.response?.data?.message || 'Có lỗi xảy ra khi lưu.');
  } finally {
    saving.value = false;
  }
};

onMounted(() => {
  fetchCertificates();
});
</script>

<script>
export default {
  name: 'ChungChiManagement'
};
</script>

<style scoped>
.chung-chi-management-container {
  padding: 1.5rem;
  min-height: 80vh;
}

.text-terracotta {
  color: var(--primary-color, #8A6935);
}

.text-primary-theme {
  color: var(--primary-color, #8A6935);
}

.btn-primary-theme {
  background-color: var(--primary-color, #8A6935);
  border-color: var(--primary-color, #8A6935);
  transition: all 0.2s ease;
}

.btn-primary-theme:hover {
  background-color: #71552D;
  border-color: #71552D;
}

.refresh-btn {
  width: 40px;
  height: 40px;
  background-color: #ffffff;
  border-radius: 50%;
  box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
  cursor: pointer;
  transition: all 0.2s ease;
}

.refresh-btn:hover {
  transform: rotate(30deg);
  background-color: #F8F1ED;
}

.search-box-pill {
  background-color: #F8F1ED;
  border-radius: 50px;
  border: 1px solid transparent;
  transition: all 0.2s ease;
}

.search-box-pill:focus-within {
  background-color: #ffffff;
  border-color: var(--primary-color, #8A6935);
  box-shadow: 0 4px 10px rgba(196, 164, 108, 0.08);
}

.search-input {
  font-family: inherit;
  color: #333333;
}

.content-card {
  background-color: #ffffff;
  border-radius: 1.25rem;
  box-shadow: 0 10px 30px rgba(196, 164, 108, 0.02);
  border: 1px solid rgba(196, 164, 108, 0.04);
  overflow: hidden;
}

.table-custom th {
  background-color: #F8F1ED;
  color: var(--primary-color, #8A6935);
  font-weight: 700;
  font-size: 0.75rem;
  text-uppercase: true;
  letter-spacing: 0.5px;
  padding: 1.25rem 1rem;
  border: none;
}

.table-custom td {
  padding: 1.25rem 1rem;
  border-bottom: 1px solid #FAF6F4;
}

.certificate-row:hover {
  background-color: rgba(248, 241, 237, 0.2);
}

.badge-code {
  background-color: #F8F1ED;
  color: var(--primary-color, #8A6935);
  padding: 0.35rem 0.75rem;
  border-radius: 6px;
  font-size: 0.8rem;
  font-weight: 600;
  border: 1px solid rgba(196, 164, 108, 0.1);
}

.badge-status-custom {
  display: inline-flex;
  align-items: center;
  font-size: 0.75rem;
  font-weight: 700;
  padding: 0.35rem 0.8rem;
  border-radius: 50px;
}

.block-locked {
  background-color: #ffebee;
  color: #c62828;
}

.block-unlocked {
  background-color: #e8f5e9;
  color: #2e7d32;
}

.btn-icon-theme {
  background-color: #FAF8F6;
  border: 1px solid rgba(196, 164, 108, 0.1);
  color: var(--primary-color, #8A6935);
  width: 34px;
  height: 34px;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  border-radius: 8px;
  cursor: pointer;
  transition: all 0.2s ease;
}

.btn-icon-theme:hover {
  background-color: var(--primary-color, #8A6935);
  color: #ffffff;
  border-color: var(--primary-color, #8A6935);
}

.pagination-custom .page-link {
  color: #67748e;
  border: 1px solid #FAF6F4;
  width: 36px;
  height: 36px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-weight: 600;
  font-size: 0.875rem;
  transition: all 0.2s ease;
}

.pagination-custom .page-item.active .page-link {
  background-color: var(--primary-color, #8A6935);
  border-color: var(--primary-color, #8A6935);
  color: #ffffff;
}

.pagination-custom .page-link:hover {
  background-color: #FAF6F4;
  color: var(--primary-color, #8A6935);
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

.input-custom {
  background-color: #FAF8F6;
  border: 1px solid rgba(196, 164, 108, 0.08);
  padding: 0.7rem 0.85rem;
  transition: all 0.2s ease;
  width: 100%;
}
.input-custom:focus {
  background-color: #ffffff;
  border-color: #8A6935;
  box-shadow: 0 0 0 4px rgba(196, 164, 108, 0.06);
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
.btn-primary-theme:hover:not(:disabled) {
  transform: translateY(-2px);
  box-shadow: 0 8px 20px rgba(196, 164, 108, 0.25);
  color: #fff !important;
}
</style>
