<template>
  <div class="course-management-container">
    <!-- Header Welcome Area -->
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
      <div>
        <h4 class="fw-800 text-dark mb-1" style="font-weight: bold;">Quản lý Khóa học</h4>
        <p class="text-muted text-sm mb-0">Quản lý và cập nhật toàn bộ các trường dữ liệu của khóa học từ cơ sở dữ liệu hệ thống DACHAIN.</p>
      </div>
      <div>
        <button v-if="$hasPermission(8)" class="btn btn-primary btn-sm rounded-pill shadow-sm px-4 py-2" @click="openAddModal">
          <i class="bi bi-plus-lg"></i> Thêm khóa học mới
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
              placeholder="Tìm kiếm mã hoặc tên khóa học..."
            />
            <button v-if="searchQuery" class="clear-btn border-0 bg-transparent text-muted p-0 lh-1" @click="searchQuery = ''">
              <i class="bi bi-x-circle-fill"></i>
            </button>
          </div>
        </div>
        
        <!-- Status Dropdown & Actions -->
        <div class="col-md-6 col-lg-4 d-flex align-items-center gap-2 justify-content-md-end">
          <select v-model="filterStatus" class="form-select rounded-pill text-sm px-3 select-custom">
            <option value="all">Tất cả trạng thái</option>
            <option value="1">Hoạt động</option>
            <option value="2">Sắp bắt đầu</option>
            <option value="3">Hoàn thành</option>
            <option value="0">Tạm dừng</option>
          </select>
          
          <button class="refresh-btn d-flex align-items-center justify-content-center" title="Tải lại danh sách" @click="fetchCourses">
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
        <p class="text-muted text-sm mt-2">Đang kết nối API và tải dữ liệu...</p>
      </div>
      
      <div v-else class="table-container-outer">
        <div class="table-responsive scrollbar-thin">
          <table class="table table-custom align-middle mb-0">
            <thead>
              <tr>
                <th width="60">STT</th>
                <th>Ảnh</th>
                <th>Mã Khóa</th>
                <th>Tên Khóa học</th>
                <th>Danh mục</th>
                <th>Giảng viên</th>
                <th>Thời lượng</th>
                <th>Số buổi</th>
                <th class="text-center">Chỗ (Thực/Tối đa)</th>
                <th>Giá gốc</th>
                <th>Ưu đãi</th>
                <th>Bắt đầu</th>
                <th>Kết thúc</th>
                <th>Mô tả tóm tắt</th>
                <th class="text-center">Trạng thái</th>
                <th class="text-end px-4">Hành động</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="(course, index) in filteredCourses" :key="course.id">
                <td>
                  <span class="text-secondary text-sm fw-600">{{ index + 1 }}</span>
                </td>
                <td>
                  <div class="course-thumbnail rounded border overflow-hidden">
                    <img :src="course.hinh_anh || 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?q=80&w=2070&auto=format&fit=crop'" alt="course image">
                  </div>
                </td>
                <td>
                  <span class="badge-code font-monospace">
                    {{ course.id_khoa }}
                  </span>
                </td>
                <td>
                  <span class="course-name-full text-sm fw-700 text-dark d-block" :title="course.ten_khoa">{{ course.ten_khoa }}</span>
                </td>
                <td>
                  <span class="text-xs text-secondary fw-700">{{ getCategoryName(course.id_danh_muc) }}</span>
                </td>
                <td>
                  <div class="d-flex align-items-center gap-2">
                    <div class="instructor-avatar" v-if="course.giang_vien?.hinh_anh">
                      <img :src="course.giang_vien.hinh_anh" alt="instructor" class="rounded-circle">
                    </div>
                    <span class="text-xs fw-600 text-dark">{{ course.giang_vien?.ho_va_ten || 'Chưa phân công' }}</span>
                  </div>
                </td>
                <td class="text-sm fw-600 text-dark">
                  {{ course.thoi_luong }} tháng
                </td>
                <td class="text-sm fw-600 text-dark">
                  {{ course.so_buoi }} buổi
                </td>
                <td class="text-center">
                  <span class="text-sm fw-700 text-dark">{{ course.so_cho_thuc_te }}</span>
                  <span class="text-muted text-xs">/{{ course.so_cho_toi_da }}</span>
                </td>
                <td class="fw-700 text-dark text-sm">
                  {{ formatPrice(course.gia_goc) }}
                </td>
                <td class="text-sm fw-700 text-success">
                  {{ course.phan_tram_uu_dai }}%
                </td>
                <td class="text-xs text-secondary fw-600">
                  {{ formatDate(course.ngay_bat_dau) }}
                </td>
                <td class="text-xs text-secondary fw-600">
                  {{ formatDate(course.ngay_ket_thuc) }}
                </td>
                <td>
                  <div class="description-preview text-xs text-muted" :title="course.mo_ta">
                    {{ course.mo_ta || 'Không có mô tả' }}
                  </div>
                </td>
                <td class="text-center">
                  <span :class="['custom-badge', getStatusBadgeClass(course.trang_thai)]">
                    {{ getStatusText(course.trang_thai) }}
                  </span>
                </td>
                <td class="text-end px-4">
                  <div class="d-flex justify-content-end gap-2">
                    <button class="action-btn text-warning" title="Xem chi tiết" @click="openDetailModal(course)">
                      <i class="bi bi-eye-fill"></i>
                    </button>
                    <button class="action-btn text-primary" title="Học viên đăng ký" @click="openStudentsModal(course)">
                      <i class="bi bi-people-fill"></i>
                    </button>
                    <button v-if="$hasPermission(8)" class="action-btn text-info" title="Sửa khóa học" @click="openEditModal(course)">
                      <i class="bi bi-pencil-square"></i>
                    </button>
                    <button v-if="$hasPermission(8)" class="action-btn text-danger" title="Xóa khóa học" @click="confirmDelete(course)">
                      <i class="bi bi-trash3-fill"></i>
                    </button>
                  </div>
                </td>
              </tr>
              <tr v-if="filteredCourses.length === 0">
                <td colspan="16" class="text-center py-5">
                  <div class="empty-state py-4">
                    <i class="bi bi-folder-x text-muted mb-2 fs-1 d-block"></i>
                    <span class="text-muted text-sm d-block mb-1">Không tìm thấy khóa học nào phù hợp.</span>
                    <small class="text-xs text-muted">Vui lòng thử lại bằng cách bấm nút tải lại danh sách.</small>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- View Detail Modal -->
    <Teleport to="body">
      <div class="modal-backdrop-custom" :class="{ show: showDetailModal }" @click="showDetailModal = false">
      <div class="modal-dialog-custom modal-lg-custom" @click.stop>
        <div class="modal-header-custom mb-3">
          <h5 class="fw-800 text-dark mb-0" style="font-weight: bold;">Chi tiết Khóa học</h5>
          <button class="border-0 bg-transparent text-muted fs-4 lh-1 p-0 cursor-pointer" @click="showDetailModal = false">
            <i class="bi bi-x"></i>
          </button>
        </div>
        <div class="modal-form-body text-start" v-if="selectedCourse">
          <!-- Image Header -->
          <div class="detail-header-img mb-3 rounded border overflow-hidden position-relative">
            <img :src="selectedCourse.hinh_anh || 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?q=80&w=2070&auto=format&fit=crop'" alt="course header">
            <span class="detail-badge-status custom-badge" :class="getStatusBadgeClass(selectedCourse.trang_thai)">
              {{ getStatusText(selectedCourse.trang_thai) }}
            </span>
          </div>

          <!-- Course Info Grid -->
          <div class="row g-3">
            <div class="col-md-12">
              <span class="text-xs text-muted fw-700 text-uppercase d-block mb-1">Tên khóa học</span>
              <h5 class="fw-800 text-dark mb-0" style="font-weight: bold;">{{ selectedCourse.ten_khoa }}</h5>
            </div>

            <div class="col-md-6">
              <span class="text-xs text-muted fw-700 text-uppercase d-block mb-1">Mã khóa học</span>
              <span class="badge bg-neutral-light text-terracotta border border-light font-monospace py-2 px-3 fw-700 fs-7">
                {{ selectedCourse.id_khoa }}
              </span>
            </div>
            
            <div class="col-md-6">
              <span class="text-xs text-muted fw-700 text-uppercase d-block mb-1">Danh mục</span>
              <span class="text-sm fw-700 text-dark d-block mt-1">{{ getCategoryName(selectedCourse.id_danh_muc) }}</span>
            </div>

            <div class="col-md-6">
              <span class="text-xs text-muted fw-700 text-uppercase d-block mb-1">Giảng viên</span>
              <span class="text-sm fw-700 text-dark d-block mt-1">{{ selectedCourse.giang_vien?.ho_va_ten || 'Chưa phân công' }}</span>
            </div>

            <div class="col-md-6">
              <span class="text-xs text-muted fw-700 text-uppercase d-block mb-1">Thời lượng & Số buổi</span>
              <span class="text-sm fw-700 text-dark d-block mt-1">{{ selectedCourse.thoi_luong }} tháng ({{ selectedCourse.so_buoi }} buổi)</span>
            </div>

            <div class="col-md-6">
              <span class="text-xs text-muted fw-700 text-uppercase d-block mb-1">Học viên (Đăng ký / Tối đa)</span>
              <span class="text-sm fw-700 text-dark d-block mt-1">{{ selectedCourse.so_cho_thuc_te }} / {{ selectedCourse.so_cho_toi_da }} học viên</span>
            </div>

            <div class="col-md-6">
              <span class="text-xs text-muted fw-700 text-uppercase d-block mb-1">Học phí & Ưu đãi</span>
              <span class="text-sm fw-700 text-dark d-block mt-1">
                {{ formatPrice(selectedCourse.gia_goc) }} 
                <span class="text-success text-xs ms-1">(-{{ selectedCourse.phan_tram_uu_dai }}%)</span>
              </span>
            </div>

            <div class="col-md-6">
              <span class="text-xs text-muted fw-700 text-uppercase d-block mb-1">Ngày bắt đầu</span>
              <span class="text-sm fw-700 text-dark d-block mt-1">{{ formatDate(selectedCourse.ngay_bat_dau) }}</span>
            </div>

            <div class="col-md-6">
              <span class="text-xs text-muted fw-700 text-uppercase d-block mb-1">Ngày kết thúc</span>
              <span class="text-sm fw-700 text-dark d-block mt-1">{{ formatDate(selectedCourse.ngay_ket_thuc) }}</span>
            </div>

            <div class="col-md-12">
              <span class="text-xs text-muted fw-700 text-uppercase d-block mb-1">Mô tả khóa học</span>
              <p class="text-sm text-secondary mb-0 p-3 bg-neutral-light rounded border border-light">{{ selectedCourse.mo_ta || 'Không có mô tả' }}</p>
            </div>

            <div class="col-md-12" v-if="selectedCourse.gioi_thieu_khoa_hoc">
              <span class="text-xs text-muted fw-700 text-uppercase d-block mb-1">Giới thiệu chi tiết</span>
              <div class="text-sm text-secondary p-3 bg-neutral-light rounded border border-light text-wrap-break" v-html="selectedCourse.gioi_thieu_khoa_hoc"></div>
            </div>

            <!-- Roadmap Section inside Detail Modal -->
            <div class="col-md-12 mt-3">
              <span class="text-xs text-muted fw-700 text-uppercase d-block mb-2">Lộ trình học tập (Roadmap)</span>
              <div v-if="selectedCourseRoadmap.length === 0" class="text-muted text-sm p-3 bg-neutral-light rounded border border-light">
                Chưa có lộ trình học cho khóa học này.
              </div>
              <div v-else class="roadmap-detail-list d-flex flex-column gap-3 p-3 bg-neutral-light rounded border border-light">
                <div v-for="step in selectedCourseRoadmap" :key="step.id" class="d-flex align-items-start gap-3">
                  <div class="step-badge-mini d-flex align-items-center justify-content-center fw-800 text-white rounded-circle">
                    {{ step.so_thu_tu_lo_trinh }}
                  </div>
                  <div>
                    <h6 class="fw-700 text-dark mb-1">{{ step.ten_lo_trinh }}</h6>
                    <p class="text-muted text-xs mb-0">{{ step.mo_ta }}</p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="d-flex justify-content-end gap-2 border-top pt-3 mt-3">
          <button type="button" class="btn btn-secondary btn-sm px-4" @click="showDetailModal = false">Đóng</button>
        </div>
      </div>
    </div>
    </Teleport>

    <!-- Modal Form (Add & Edit) -->
    <Teleport to="body">
      <div class="modal-backdrop-custom" :class="{ show: showFormModal }" @click="closeFormModal">
      <div class="modal-dialog-custom" @click.stop>
        <div class="modal-header-custom mb-3">
          <h5 class="fw-800 text-dark mb-0" style="font-weight: bold;">{{ isEditMode ? 'Cập nhật Khóa học' : 'Thêm Khóa học mới' }}</h5>
          <button class="border-0 bg-transparent text-muted fs-4 lh-1 p-0 cursor-pointer" @click="closeFormModal">
            <i class="bi bi-x"></i>
          </button>
        </div>
        <form @submit.prevent="saveCourse">
          <div class="row g-3 mb-4 modal-form-body">
            <div class="col-md-12">
              <label class="form-label text-xs fw-700 text-muted text-uppercase mb-1">Danh mục đào tạo</label>
              <select v-model="formModel.id_danh_muc" class="form-select rounded-3 text-sm input-custom">
                <option value="" disabled>Chọn danh mục</option>
                <option v-for="cat in categories" :key="cat.id" :value="cat.id_danh_muc">
                  {{ cat.ten_danh_muc }}
                </option>
              </select>
            </div>
            <div class="col-12">
              <label class="form-label text-xs fw-700 text-muted text-uppercase mb-1">Tên khóa học</label>
              <input 
                v-model="formModel.ten_khoa" 
                type="text" 
                class="form-control rounded-3 text-sm input-custom" 
                placeholder="Tên khóa học đào tạo..." 
              />
            </div>
            <div class="col-md-6">
              <label class="form-label text-xs fw-700 text-muted text-uppercase mb-1">Giảng viên phụ trách</label>
              <select v-model.number="formModel.id_giang_vien" class="form-select rounded-3 text-sm input-custom">
                <option value="" disabled>Chọn giảng viên</option>
                <option v-for="inst in instructors" :key="inst.id" :value="inst.id">
                  {{ inst.ho_va_ten }}
                </option>
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-label text-xs fw-700 text-muted text-uppercase mb-1">Trạng thái</label>
              <select v-model.number="formModel.trang_thai" class="form-select rounded-3 text-sm input-custom">
                <option :value="1">Hoạt động</option>
                <option :value="2">Sắp bắt đầu</option>
                <option :value="3">Hoàn thành</option>
                <option :value="0">Tạm dừng</option>
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-label text-xs fw-700 text-muted text-uppercase mb-1">Thời lượng (tháng)</label>
              <input 
                v-model.number="formModel.thoi_luong" 
                type="number" 
                class="form-control rounded-3 text-sm input-custom" 
              />
            </div>
            <div class="col-md-6">
              <label class="form-label text-xs fw-700 text-muted text-uppercase mb-1">Tổng số buổi</label>
              <input 
                v-model.number="formModel.so_buoi" 
                type="number" 
                class="form-control rounded-3 text-sm input-custom" 
              />
            </div>
            <div class="col-md-6">
              <label class="form-label text-xs fw-700 text-muted text-uppercase mb-1">Số chỗ tối đa</label>
              <input 
                v-model.number="formModel.so_cho_toi_da" 
                type="number" 
                class="form-control rounded-3 text-sm input-custom" 
              />
            </div>
            <div class="col-md-6">
              <label class="form-label text-xs fw-700 text-muted text-uppercase mb-1">Giá gốc (VND)</label>
              <input 
                v-model.number="formModel.gia_goc" 
                type="number" 
                class="form-control rounded-3 text-sm input-custom" 
              />
            </div>
            <div class="col-md-6">
              <label class="form-label text-xs fw-700 text-muted text-uppercase mb-1">Phần trăm ưu đãi (%)</label>
              <input 
                v-model.number="formModel.phan_tram_uu_dai" 
                type="number" 
                step="0.01" 
                class="form-control rounded-3 text-sm input-custom" 
              />
            </div>
            <div class="col-md-6">
              <label class="form-label text-xs fw-700 text-muted text-uppercase mb-1">Ngày bắt đầu</label>
              <input 
                v-model="formModel.ngay_bat_dau" 
                type="date" 
                class="form-control rounded-3 text-sm input-custom" 
              />
            </div>
            <div class="col-md-6">
              <label class="form-label text-xs fw-700 text-muted text-uppercase mb-1">Giờ học (Bắt đầu - Kết thúc)</label>
              <div class="d-flex gap-2">
                <input 
                  v-model="formModel.gio_bat_dau" 
                  type="time" 
                  class="form-control rounded-3 text-sm input-custom w-50" 
                />
                <span class="align-self-center text-muted">-</span>
                <input 
                  v-model="formModel.gio_ket_thuc" 
                  type="time" 
                  class="form-control rounded-3 text-sm input-custom w-50" 
                />
              </div>
            </div>
            <div class="col-12">
              <label class="form-label text-xs fw-700 text-muted text-uppercase mb-1">Lịch học trong tuần</label>
              <div class="d-flex flex-wrap gap-3 p-3 bg-light rounded-3 border">
                <div v-for="day in [2, 3, 4, 5, 6, 7, 8]" :key="day" class="form-check form-check-inline m-0 d-flex align-items-center gap-1.5">
                  <input 
                    :id="'day_' + day"
                    v-model="formModel.thu_trong_tuan" 
                    type="checkbox" 
                    :value="day" 
                    class="form-check-input cursor-pointer" 
                  />
                  <label :for="'day_' + day" class="form-check-label text-sm fw-600 cursor-pointer user-select-none">
                    {{ day === 8 ? 'Chủ Nhật' : 'Thứ ' + day }}
                  </label>
                </div>
              </div>
            </div>
            <div class="col-12">
              <label class="form-label text-xs fw-700 text-muted text-uppercase mb-1">Ảnh đại diện khóa học</label>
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
            <div class="col-12">
              <label class="form-label text-xs fw-700 text-muted text-uppercase mb-1">Mô tả tóm tắt</label>
              <textarea 
                v-model="formModel.mo_ta" 
                class="form-control rounded-3 text-sm input-custom" 
                rows="2" 
                placeholder="Mô tả ngắn..."
              ></textarea>
            </div>
            
            <!-- Rich Text Editor for detailed introduction (gioi_thieu_khoa_hoc) -->
            <div class="col-12 mt-2">
              <label class="form-label text-xs fw-700 text-muted text-uppercase mb-1">Giới thiệu chi tiết (HTML)</label>
              <div class="rich-editor-container rounded-3 border">
                <!-- Toolbar -->
                <div class="editor-toolbar d-flex gap-1 p-2 border-bottom bg-light">
                  <button type="button" class="toolbar-btn" title="Bôi đậm" @click="execEditorCommand('bold')">
                    <i class="bi bi-type-bold"></i>
                  </button>
                  <button type="button" class="toolbar-btn" title="In nghiêng" @click="execEditorCommand('italic')">
                    <i class="bi bi-type-italic"></i>
                  </button>
                  <button type="button" class="toolbar-btn" title="Gạch chân" @click="execEditorCommand('underline')">
                    <i class="bi bi-type-underline"></i>
                  </button>
                  <div class="toolbar-divider mx-1"></div>
                  <button type="button" class="toolbar-btn" title="Danh sách không thứ tự" @click="execEditorCommand('insertUnorderedList')">
                    <i class="bi bi-list-ul"></i>
                  </button>
                  <button type="button" class="toolbar-btn" title="Danh sách có thứ tự" @click="execEditorCommand('insertOrderedList')">
                    <i class="bi bi-list-ol"></i>
                  </button>
                  <button type="button" class="toolbar-btn" title="Xóa định dạng" @click="execEditorCommand('removeFormat')">
                    <i class="bi bi-eraser-fill"></i>
                  </button>
                </div>
                <!-- Editable Area -->
                <div 
                  ref="editorRef"
                  contenteditable="true" 
                  class="editor-content p-3 text-sm"
                  placeholder="Nhập giới thiệu chi tiết khóa học..."
                  @input="updateEditorContent"
                ></div>
              </div>
            </div>
            
            <!-- Roadmap Management Area inside Add/Edit Modal -->
            <div class="col-12 mt-4 border-top pt-3 text-start">
              <h6 class="fw-800 text-dark mb-3">Quản lý Lộ trình học (Roadmap)</h6>
              
              <!-- List of currently added roadmap steps -->
              <div v-if="!formModel.lo_trinh_hocs || formModel.lo_trinh_hocs.length === 0" class="text-muted text-xs p-3 bg-light rounded-3 text-center mb-3">
                Chưa có lộ trình nào được thêm. Vui lòng nhập thông tin bên dưới để thêm lộ trình.
              </div>
              <div v-else class="roadmap-manage-list d-flex flex-column gap-2 mb-3">
                <div v-for="(step, idx) in formModel.lo_trinh_hocs" :key="idx" class="roadmap-manage-item p-3 rounded-3 border d-flex justify-content-between align-items-start gap-2 bg-light">
                  <div class="d-flex align-items-start gap-3">
                    <span class="badge bg-primary-theme text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 22px; height: 22px; min-width: 22px; font-size: 0.75rem;">
                      {{ step.so_thu_tu_lo_trinh }}
                    </span>
                    <div>
                      <span class="text-sm fw-700 text-dark d-block">{{ step.ten_lo_trinh }}</span>
                      <small class="text-xs text-muted">{{ step.mo_ta }}</small>
                    </div>
                  </div>
                  <button type="button" class="btn btn-link text-danger p-0 border-0 lh-1" title="Xóa lộ trình" @click="removeRoadmapStep(idx)">
                    <i class="bi bi-trash-fill text-sm"></i>
                  </button>
                </div>
              </div>

              <!-- Add new roadmap step form -->
              <div class="add-roadmap-form-box p-3 border rounded-3 bg-light">
                <span class="text-xs fw-800 text-terracotta d-block mb-2">THÊM GIAI ĐOẠN LỘ TRÌNH MỚI</span>
                <div class="row g-2">
                  <div class="col-md-3">
                    <label class="text-xs fw-700 text-muted mb-1">Thứ tự</label>
                    <input 
                      v-model.number="newRoadmap.so_thu_tu_lo_trinh" 
                      type="number" 
                      class="form-control form-control-sm rounded-3 input-custom text-xs" 
                    />
                  </div>
                  <div class="col-md-9">
                    <label class="text-xs fw-700 text-muted mb-1">Tên giai đoạn lộ trình</label>
                    <input 
                      v-model="newRoadmap.ten_lo_trinh" 
                      type="text" 
                      class="form-control form-control-sm rounded-3 input-custom text-xs" 
                      placeholder="Ví dụ: Giai đoạn 1: Nền tảng cốt lõi..."
                    />
                  </div>
                  <div class="col-12">
                    <label class="text-xs fw-700 text-muted mb-1">Mô tả chi tiết</label>
                    <textarea 
                      v-model="newRoadmap.mo_ta" 
                      class="form-control form-control-sm rounded-3 input-custom text-xs" 
                      rows="2" 
                      placeholder="Mô tả nội dung học tập..."
                    ></textarea>
                  </div>
                  <div class="col-12 text-end">
                    <button type="button" class="btn btn-primary btn-sm px-3 rounded-pill" style="font-size: 0.75rem;" @click="addRoadmapStep">
                      <i class="bi bi-plus-lg"></i> Thêm vào lộ trình
                    </button>
                  </div>
                </div>
              </div>
            </div>

          </div>
          <div class="d-flex justify-content-end gap-2 border-top pt-3">
            <button type="button" class="btn btn-secondary btn-sm px-3" @click="closeFormModal">Hủy bỏ</button>
            <button type="submit" class="btn btn-primary btn-sm px-4">Lưu lại</button>
          </div>
        </form>
      </div>
    </div>
    </Teleport>

    <!-- Confirm Delete Modal -->
    <Teleport to="body">
      <div class="modal-backdrop-custom" :class="{ show: showDeleteModal }" @click="showDeleteModal = false">
      <div class="modal-dialog-custom modal-sm-custom" @click.stop>
        <div class="text-center p-3">
          <div class="delete-icon-box bg-danger-light text-danger mx-auto mb-3">
            <i class="bi bi-exclamation-triangle-fill fs-3"></i>
          </div>
          <h5 class="fw-800 text-dark mb-2">Xác nhận xóa khóa học</h5>
          <p class="text-muted text-sm mb-4">
            Bạn có thực sự muốn xóa khóa học <strong class="text-dark">{{ selectedCourse?.ten_khoa }}</strong> không? Hành động này không thể hoàn tác.
          </p>
          <div class="d-flex justify-content-center gap-2">
            <button class="btn btn-secondary btn-sm px-3" @click="showDeleteModal = false">Không xóa</button>
            <button class="btn btn-danger btn-sm px-3" @click="deleteCourseConfirmed">Đồng ý xóa</button>
          </div>
        </div>
      </div>
    </div>
    </Teleport>

    <!-- Registered Students Modal -->
    <Teleport to="body">
      <div class="modal-backdrop-custom" :class="{ show: showStudentsModal }" @click="showStudentsModal = false">
      <div class="modal-dialog-custom" style="max-width: 850px;" @click.stop>
        <div class="modal-header-custom mb-3">
          <div>
            <h5 class="fw-800 text-dark mb-0" style="font-weight: bold;">Học Viên Đăng Ký Khóa Học</h5>
            <p class="text-muted text-xs mb-0 mt-1">Khóa học: <strong class="text-terracotta">{{ selectedCourseName }}</strong></p>
          </div>
          <button class="border-0 bg-transparent text-muted fs-4 lh-1 p-0 cursor-pointer" @click="showStudentsModal = false">
            <i class="bi bi-x"></i>
          </button>
        </div>
        <div class="modal-form-body p-1">
          <div v-if="loadingStudents" class="text-center py-5">
            <div class="spinner-border text-primary-theme" role="status"></div>
            <p class="text-muted text-xs mt-2 mb-0">Đang tải danh sách học viên...</p>
          </div>
          <div v-else>
            <div class="table-responsive scrollbar-thin">
              <table class="table table-custom align-middle mb-0">
                <thead>
                  <tr>
                    <th width="60" class="ps-3">STT</th>
                    <th>Mã Học Viên</th>
                    <th>Họ và Tên</th>
                    <th>Email</th>
                    <th>Số điện thoại</th>
                    <th>Ngày đăng ký</th>
                    <th class="text-center">Trạng thái</th>
                  </tr>
                </thead>
                <tbody>
                  <tr v-if="studentsInCourse.length === 0">
                    <td colspan="7" class="text-center py-5 text-muted fw-600">
                      <i class="bi bi-people text-muted fs-3 d-block mb-2 opacity-50"></i>
                      Chưa có học viên nào đăng ký khóa học này.
                    </td>
                  </tr>
                  <tr v-for="(student, idx) in studentsInCourse" :key="student.id">
                    <td class="ps-3">
                      <span class="text-secondary text-sm fw-600">{{ idx + 1 }}</span>
                    </td>
                    <td>
                      <span class="badge-code text-xs fw-700">{{ student.id_hoc_vien }}</span>
                    </td>
                    <td>
                      <span class="text-sm fw-700 text-dark">{{ student.ho_va_ten }}</span>
                    </td>
                    <td class="text-sm text-muted">{{ student.email }}</td>
                    <td class="text-sm text-muted">{{ student.sdt }}</td>
                    <td class="text-xs text-secondary fw-600">
                      {{ formatDate(student.ngay_dang_ky) }}
                    </td>
                    <td class="text-center">
                      <span :class="student.trang_thai_dang_ky === 1 ? 'badge-active' : 'badge-closed'" class="custom-badge text-xs px-2-5 py-1">
                        {{ student.trang_thai_dang_ky === 1 ? 'Đang học' : 'Hủy học' }}
                      </span>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>
        <div class="d-flex justify-content-end mt-4 pt-3 border-top">
          <button class="btn btn-light border rounded-pill px-4 py-2 text-xs fw-800" @click="showStudentsModal = false">
            Đóng
          </button>
        </div>
      </div>
    </div>
    </Teleport>
  </div>
</template>

<script setup lang="vi">
import { ref, computed, onMounted, nextTick, getCurrentInstance } from 'vue';
import baseRequestAdmin from '../../../core/baseRequestAdmin';

const { proxy } = getCurrentInstance();

const courses = ref([]);
const categories = ref([]);
const loading = ref(false);
const searchQuery = ref('');
const filterStatus = ref('all');

// Form States
const showFormModal = ref(false);
const showDeleteModal = ref(false);
const showDetailModal = ref(false);
const isEditMode = ref(false);
const selectedCourse = ref(null);

const showStudentsModal = ref(false);
const studentsInCourse = ref([]);
const loadingStudents = ref(false);
const selectedCourseName = ref('');

const editorRef = ref(null);

const formModel = ref({
  id_khoa: '',
  id_danh_muc: '',
  ten_khoa: '',
  id_giang_vien: '',
  ngay_bat_dau: '',
  ngay_ket_thuc: '',
  thoi_luong: 0,
  so_buoi: 0,
  so_cho_toi_da: 0,
  so_cho_thuc_te: 0,
  gia_goc: 0,
  phan_tram_uu_dai: 0,
  mo_ta: '',
  gioi_thieu_khoa_hoc: '',
  hinh_anh: '',
  trang_thai: 2,
  thu_trong_tuan: [],
  gio_bat_dau: '',
  gio_ket_thuc: '',
  lo_trinh_hocs: []
});

// Lấy danh sách danh mục từ máy chủ
const fetchCategories = async () => {
  try {
    const res = await baseRequestAdmin.get('danh-muc/get-data?per_page=-1');
    if (res.data && res.data.success) {
      categories.value = res.data.data || [];
    }
  } catch (error) {
    console.error('Lỗi khi lấy danh mục:', error);
  }
};

// Lấy danh sách khóa học từ máy chủ
const fetchCourses = async () => {
  loading.value = true;
  try {
    const res = await baseRequestAdmin.get('khoa-hoc/get-data');
    if (res.data && res.data.success) {
      courses.value = res.data.data || [];
    }
  } catch (error) {
    console.error('Lỗi khi lấy dữ liệu khóa học:', error);
  } finally {
    loading.value = false;
  }
};

const openStudentsModal = async (course) => {
  selectedCourseName.value = course.ten_khoa;
  showStudentsModal.value = true;
  loadingStudents.value = true;
  studentsInCourse.value = [];
  try {
    const res = await baseRequestAdmin.get(`khoa-hoc/hoc-vien/${course.id}`);
    if (res.data && res.data.success) {
      studentsInCourse.value = res.data.data || [];
    } else {
      proxy.$toast.error(res.data.message || 'Không thể tải danh sách học viên.');
    }
  } catch (error) {
    console.error('Lỗi khi lấy danh sách học viên:', error);
    proxy.$toast.error('Có lỗi xảy ra khi lấy danh sách học viên.');
  } finally {
    loadingStudents.value = false;
  }
};

onMounted(async () => {
  await fetchCategories();
  await fetchCourses();
});

// Computed list of instructors from courses database + seed fallback list
const instructors = computed(() => {
  const map = new Map();
  const defaultInstructors = [
    { id: 1, ho_va_ten: 'Nguyễn Văn A' },
    { id: 2, ho_va_ten: 'Trần Thị B' },
    { id: 3, ho_va_ten: 'Phạm Minh C' }
  ];
  defaultInstructors.forEach(inst => map.set(inst.id, inst));

  courses.value.forEach(course => {
    if (course.giang_vien && course.giang_vien.id) {
      map.set(course.giang_vien.id, {
        id: course.giang_vien.id,
        ho_va_ten: course.giang_vien.ho_va_ten
      });
    }
  });
  return Array.from(map.values());
});

// Category name resolver
const getCategoryName = (id_danh_muc) => {
  const cat = categories.value.find(c => c.id_danh_muc === id_danh_muc);
  return cat ? cat.ten_danh_muc : id_danh_muc;
};

// Reactively filter courses list locally as the user types
const filteredCourses = computed(() => {
  return courses.value.filter(course => {
    // Search filter
    const query = searchQuery.value.toLowerCase();
    const matchesSearch = 
      (course.ten_khoa && course.ten_khoa.toLowerCase().includes(query)) ||
      (course.id_khoa && course.id_khoa.toLowerCase().includes(query));
    
    // Status filter
    const matchesStatus = 
      filterStatus.value === 'all' || 
      (course.trang_thai !== undefined && course.trang_thai !== null && course.trang_thai.toString() === filterStatus.value.toString());
      
    return matchesSearch && matchesStatus;
  });
});

// Helper for price format
const formatPrice = (price) => {
  return new Intl.NumberFormat('vi-VN', { style: 'currency', currency: 'VND' }).format(price || 0);
};

// Date format
const formatDate = (dateStr) => {
  if (!dateStr) return '-';
  const parts = dateStr.split('T')[0].split('-');
  if (parts.length === 3) {
    return `${parts[2]}/${parts[1]}/${parts[0]}`;
  }
  return dateStr;
};

// Status badge classes
const getStatusBadgeClass = (status) => {
  const s = Number(status);
  if (s === 1) return 'badge-active';     // hoạt động
  if (s === 2) return 'badge-pending';    // sắp bắt đầu
  if (s === 3) return 'badge-completed';  // hoàn thành
  return 'badge-closed';                  // tạm dừng (0)
};

// Status text mapping
const getStatusText = (status) => {
  const s = Number(status);
  if (s === 1) return 'Hoạt động';
  if (s === 2) return 'Sắp bắt đầu';
  if (s === 3) return 'Hoàn thành';
  return 'Tạm dừng';
};

// Rich Text Editor Helpers
const execEditorCommand = (command) => {
  document.execCommand(command, false, null);
  updateEditorContent();
};

const updateEditorContent = () => {
  if (editorRef.value) {
    formModel.value.gioi_thieu_khoa_hoc = editorRef.value.innerHTML;
  }
};

// Add & Edit Actions
// Roadmap logic inside modal
const newRoadmap = ref({
  so_thu_tu_lo_trinh: 1,
  ten_lo_trinh: '',
  mo_ta: ''
});

const addRoadmapStep = () => {
  if (!newRoadmap.value.ten_lo_trinh.trim()) {
    alert('Vui lòng nhập tên giai đoạn lộ trình.');
    return;
  }
  if (!formModel.value.lo_trinh_hocs) {
    formModel.value.lo_trinh_hocs = [];
  }
  formModel.value.lo_trinh_hocs.push({
    so_thu_tu_lo_trinh: newRoadmap.value.so_thu_tu_lo_trinh || (formModel.value.lo_trinh_hocs.length + 1),
    ten_lo_trinh: newRoadmap.value.ten_lo_trinh,
    mo_ta: newRoadmap.value.mo_ta
  });
  
  formModel.value.lo_trinh_hocs.sort((a, b) => a.so_thu_tu_lo_trinh - b.so_thu_tu_lo_trinh);

  newRoadmap.value = {
    so_thu_tu_lo_trinh: formModel.value.lo_trinh_hocs.length + 1,
    ten_lo_trinh: '',
    mo_ta: ''
  };
};

const removeRoadmapStep = (index) => {
  formModel.value.lo_trinh_hocs.splice(index, 1);
  newRoadmap.value.so_thu_tu_lo_trinh = formModel.value.lo_trinh_hocs.length + 1;
};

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

const openAddModal = () => {
  isEditMode.value = false;
  formModel.value = {
    id_khoa: '',
    id_danh_muc: '',
    ten_khoa: '',
    id_giang_vien: '',
    ngay_bat_dau: '',
    ngay_ket_thuc: '',
    thoi_luong: 0,
    so_buoi: 0,
    so_cho_toi_da: 0,
    so_cho_thuc_te: 0,
    gia_goc: 0,
    phan_tram_uu_dai: 0,
    mo_ta: '',
    gioi_thieu_khoa_hoc: '',
    hinh_anh: null,
    trang_thai: 2,
    thu_trong_tuan: [],
    gio_bat_dau: '',
    gio_ket_thuc: '',
    lo_trinh_hocs: []
  };
  newRoadmap.value = {
    so_thu_tu_lo_trinh: 1,
    ten_lo_trinh: '',
    mo_ta: ''
  };
  avatarFile.value = null;
  avatarPreviewUrl.value = '';
  showFormModal.value = true;
  nextTick(() => {
    if (editorRef.value) {
      editorRef.value.innerHTML = '';
    }
  });
};

const openEditModal = async (course) => {
  isEditMode.value = true;
  selectedCourse.value = course;
  
  // Format date inputs to YYYY-MM-DD
  const formatInputDate = (dateStr) => {
    if (!dateStr) return '';
    return dateStr.split('T')[0];
  };

  let parsedThu = [];
  if (Array.isArray(course.thu_trong_tuan)) {
    parsedThu = course.thu_trong_tuan.map(Number);
  } else if (typeof course.thu_trong_tuan === 'string') {
    try {
      parsedThu = JSON.parse(course.thu_trong_tuan).map(Number);
    } catch (e) {
      parsedThu = [];
    }
  }

  const formatTime = (timeStr) => {
    if (!timeStr) return '';
    return timeStr.substring(0, 5);
  };

  formModel.value = { 
    ...course,
    ngay_bat_dau: formatInputDate(course.ngay_bat_dau),
    ngay_ket_thuc: formatInputDate(course.ngay_ket_thuc),
    thu_trong_tuan: parsedThu,
    gio_bat_dau: formatTime(course.gio_bat_dau),
    gio_ket_thuc: formatTime(course.gio_ket_thuc),
    lo_trinh_hocs: []
  };
  newRoadmap.value = {
    so_thu_tu_lo_trinh: 1,
    ten_lo_trinh: '',
    mo_ta: ''
  };
  avatarFile.value = null;
  avatarPreviewUrl.value = course.hinh_anh || '';
  showFormModal.value = true;
  nextTick(() => {
    if (editorRef.value) {
      editorRef.value.innerHTML = course.gioi_thieu_khoa_hoc || '';
    }
  });

  try {
    const res = await baseRequestAdmin.get(`khoa-hoc/lo-trinh/${course.id_khoa}`);
    if (res.data && res.data.success) {
      formModel.value.lo_trinh_hocs = res.data.data || [];
      newRoadmap.value.so_thu_tu_lo_trinh = formModel.value.lo_trinh_hocs.length + 1;
    }
  } catch (error) {
    console.error('Lỗi khi lấy lộ trình khóa học:', error);
  }
};

const closeFormModal = () => {
  showFormModal.value = false;
};

const saveCourse = async () => {
  try {
    loading.value = true;
    
    const formData = new FormData();
    formData.append('id_danh_muc', formModel.value.id_danh_muc || '');
    formData.append('ten_khoa', formModel.value.ten_khoa || '');
    formData.append('id_giang_vien', formModel.value.id_giang_vien || '');
    formData.append('ngay_bat_dau', formModel.value.ngay_bat_dau || '');
    formData.append('ngay_ket_thuc', formModel.value.ngay_ket_thuc || '');
    if (formModel.value.thu_trong_tuan && formModel.value.thu_trong_tuan.length > 0) {
      formModel.value.thu_trong_tuan.forEach(day => {
        formData.append('thu_trong_tuan[]', day);
      });
    }
    formData.append('gio_bat_dau', formModel.value.gio_bat_dau || '');
    formData.append('gio_ket_thuc', formModel.value.gio_ket_thuc || '');
    formData.append('thoi_luong', formModel.value.thoi_luong || 0);
    formData.append('so_buoi', formModel.value.so_buoi || 0);
    formData.append('so_cho_toi_da', formModel.value.so_cho_toi_da || 0);
    formData.append('gia_goc', formModel.value.gia_goc || 0);
    formData.append('phan_tram_uu_dai', formModel.value.phan_tram_uu_dai || 0);
    formData.append('mo_ta', formModel.value.mo_ta || '');
    formData.append('gioi_thieu_khoa_hoc', formModel.value.gioi_thieu_khoa_hoc || '');
    formData.append('trang_thai', formModel.value.trang_thai !== undefined ? formModel.value.trang_thai : 2);
    
    if (avatarFile.value) {
      formData.append('hinh_anh', avatarFile.value);
    }

    if (formModel.value.lo_trinh_hocs && formModel.value.lo_trinh_hocs.length > 0) {
      formModel.value.lo_trinh_hocs.forEach((item, index) => {
        formData.append(`lo_trinh_hocs[${index}][ten_lo_trinh]`, item.ten_lo_trinh);
        formData.append(`lo_trinh_hocs[${index}][so_thu_tu_lo_trinh]`, item.so_thu_tu_lo_trinh);
        formData.append(`lo_trinh_hocs[${index}][mo_ta]`, item.mo_ta || '');
      });
    }

    let res;
    if (isEditMode.value) {
      formData.append('_method', 'PUT');
      res = await baseRequestAdmin.post(`khoa-hoc/update/${selectedCourse.value.id}`, formData, {
        headers: { 'Content-Type': 'multipart/form-data' }
      });
    } else {
      res = await baseRequestAdmin.post('khoa-hoc/create', formData, {
        headers: { 'Content-Type': 'multipart/form-data' }
      });
    }

    if (res.data && res.data.success) {
      proxy.$toast.success(res.data.message || 'Lưu khóa học thành công!');
      await fetchCourses();
      closeFormModal();
    } else {
      proxy.$toast.error(res.data.message || 'Lưu khóa học thất bại.');
    }
  } catch (error) {
    console.error('Lỗi khi lưu khóa học:', error);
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

// Detail Actions
const selectedCourseRoadmap = ref([]);

const openDetailModal = async (course) => {
  selectedCourse.value = course;
  selectedCourseRoadmap.value = [];
  showDetailModal.value = true;
  try {
    const res = await baseRequestAdmin.get(`khoa-hoc/lo-trinh/${course.id_khoa}`);
    if (res.data && res.data.success) {
      selectedCourseRoadmap.value = res.data.data || [];
    }
  } catch (error) {
    console.error('Lỗi khi lấy lộ trình khóa học:', error);
  }
};

// Các xử lý hành động Xóa khóa học
const confirmDelete = (course) => {
  selectedCourse.value = course;
  showDeleteModal.value = true;
};

const deleteCourseConfirmed = async () => {
  try {
    loading.value = true;
    const res = await baseRequestAdmin.delete(`khoa-hoc/delete/${selectedCourse.value.id}`);
    if (res.data && res.data.success) {
      proxy.$toast.success(res.data.message || 'Xóa khóa học thành công!');
      await fetchCourses();
      showDeleteModal.value = false;
    } else {
      proxy.$toast.error(res.data.message || 'Xóa khóa học thất bại.');
    }
  } catch (error) {
    console.error('Lỗi khi xóa khóa học:', error);
    const errMsg = error.response?.data?.message || 'Đã xảy ra lỗi kết nối với máy chủ.';
    proxy.$toast.error(errMsg);
  } finally {
    loading.value = false;
  }
};
</script>

<style scoped>
.course-management-container {
  font-family: var(--font-body);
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

/* Simplified Search Box Pill (No button inside/outside) */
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

.select-custom {
  background-color: #FAF8F6;
  border-color: rgba(196, 164, 108, 0.08) !important;
  color: var(--neutral-dark, #4A4543);
  font-weight: 600;
  transition: all 0.2s ease;
  height: 42px;
}

.select-custom:focus {
  background-color: #ffffff;
  border-color: var(--primary-color, #8A6935) !important;
  box-shadow: 0 0 0 3px rgba(196, 164, 108, 0.08);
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

.course-thumbnail {
  width: 48px;
  height: 32px;
}

.course-thumbnail img {
  width: 100%;
  height: 100%;
  object-fit: cover;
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

.course-name-full {
  max-width: 250px;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

.instructor-avatar {
  width: 24px;
  height: 24px;
  border-radius: 50%;
  overflow: hidden;
}

.instructor-avatar img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.description-preview {
  max-width: 200px;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

/* Custom Scrollbar */
.scrollbar-thin::-webkit-scrollbar {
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

/* Action button icons */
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
}

.action-btn:hover {
  transform: translateY(-2px);
  filter: brightness(0.95);
  box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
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

.badge-pending {
  background-color: rgba(251, 99, 64, 0.1);
  color: #fb6340;
}

.badge-completed {
  background-color: rgba(17, 205, 239, 0.1);
  color: #11cdef;
}

.badge-closed {
  background-color: rgba(245, 54, 92, 0.1);
  color: #f5365c;
}

/* Custom Modals style */
.modal-backdrop-custom {
  position: fixed;
  inset: 0;
  width: 100vw;
  height: 100vh;
  padding: 1rem;
  background: rgba(15, 23, 42, 0.6);
  backdrop-filter: blur(6px);
  -webkit-backdrop-filter: blur(6px);
  display: flex;
  align-items: center;
  justify-content: center;
  z-index: 1060;
  opacity: 0;
  pointer-events: none;
  transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
}

.modal-backdrop-custom.show {
  opacity: 1;
  pointer-events: auto;
}

.modal-dialog-custom {
  background: #ffffff;
  border-radius: 1.25rem;
  width: 100%;
  max-width: 680px;
  max-height: 90vh;
  display: flex;
  flex-direction: column;
  padding: 1.5rem;
  box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
  transform: scale(0.95);
  transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
  overflow: hidden;
}

.modal-backdrop-custom.show .modal-dialog-custom {
  transform: scale(1);
}

.modal-sm-custom {
  max-width: 400px;
}

.modal-header-custom {
  display: flex;
  justify-content: space-between;
  align-items: center;
  border-bottom: 1px solid rgba(196, 164, 108, 0.08);
  padding-bottom: 0.75rem;
}

.modal-form-body {
  max-height: 60vh;
  overflow-y: auto;
  padding-right: 0.5rem;
}

.input-custom {
  border: 1.5px solid rgba(196, 164, 108, 0.08);
  padding: 0.6rem 0.75rem;
  transition: all 0.2s ease;
}

.input-custom:focus {
  border-color: var(--primary-color, #8A6935);
  box-shadow: 0 0 0 3px rgba(196, 164, 108, 0.08);
}

.delete-icon-box {
  width: 56px;
  height: 56px;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
}

.bg-danger-light {
  background-color: rgba(245, 54, 92, 0.1);
}

.bg-neutral-light {
  background-color: var(--neutral-light, #F8F1ED) !important;
}

.text-terracotta {
  color: var(--primary-color, #8A6935) !important;
}

.spinner-border {
  width: 2.5rem;
  height: 2.5rem;
  border-width: 0.25em;
  color: var(--primary-color, #8A6935) !important;
}

/* Rich Text Editor Styling */
.rich-editor-container {
  border: 1.5px solid rgba(196, 164, 108, 0.08) !important;
  overflow: hidden;
  background-color: #FAF8F6;
  transition: all 0.2s ease;
}

.rich-editor-container:focus-within {
  background-color: #ffffff;
  border-color: var(--primary-color, #8A6935) !important;
  box-shadow: 0 0 0 3px rgba(196, 164, 108, 0.08);
}

.editor-toolbar {
  border-bottom: 1px solid rgba(196, 164, 108, 0.08) !important;
  background-color: #ffffff !important;
}

.toolbar-btn {
  width: 32px;
  height: 32px;
  border-radius: 6px;
  border: none;
  background: transparent;
  display: flex;
  align-items: center;
  justify-content: center;
  color: #4A4543;
  transition: all 0.2s ease;
}

.toolbar-btn:hover {
  background-color: var(--neutral-light, #F8F1ED);
  color: var(--primary-color, #8A6935);
}

.toolbar-divider {
  width: 1px;
  background-color: rgba(196, 164, 108, 0.08);
}

.editor-content {
  min-height: 150px;
  max-height: 300px;
  overflow-y: auto;
  outline: none;
  background: transparent;
}

.editor-content:empty:before {
  content: attr(placeholder);
  color: #b0b4be;
}

.editor-content ul, .text-wrap-break ul {
  padding-left: 1.5rem;
  margin-bottom: 1rem;
  list-style-type: disc;
}

.editor-content ol, .text-wrap-break ol {
  padding-left: 1.5rem;
  margin-bottom: 1rem;
  list-style-type: decimal;
}

.modal-lg-custom {
  max-width: 700px;
}

.detail-header-img {
  width: 100%;
  height: 200px;
}

.detail-header-img img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.detail-badge-status {
  position: absolute;
  top: 1rem;
  right: 1rem;
  box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
}

.text-wrap-break {
  word-break: break-word;
}

.fs-7 {
  font-size: 0.8rem !important;
}

.step-badge-mini {
  width: 24px;
  height: 24px;
  min-width: 24px;
  background-color: var(--primary-color, #8A6935);
  font-size: 0.75rem;
  line-height: 1;
}

.roadmap-detail-list {
  max-height: 300px;
  overflow-y: auto;
}
</style>
