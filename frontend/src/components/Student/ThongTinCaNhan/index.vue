<template>
    <div class="sinhvien-setting container py-5">
        <div class="page-header mb-4 pb-2 border-bottom">
            <h3 class="page-title fw-800 text-primary-color mb-1">Cài đặt tài khoản Học viên</h3>
            <p class="page-subtitle text-muted mb-0">Quản lý hồ sơ cá nhân, ví lưu trữ NFT và bảo mật tài khoản.</p>
        </div>

        <div class="row g-4">
            <!-- Sidebar Navigation -->
            <div class="col-lg-3">
                <div class="setting-sidebar bg-white shadow-sm border p-3" style="border-radius: 20px;">
                    <div class="nav flex-column nav-pills" id="v-pills-tab" role="tablist">
                        <button class="nav-link active mb-2" id="profile-tab-btn" data-bs-toggle="tab" data-bs-target="#tab-profile" type="button" role="tab" aria-controls="tab-profile" aria-selected="true">
                            <i class="bi bi-person-badge me-2"></i> Thông tin cá nhân
                        </button>
                        <button class="nav-link mb-2" id="wallet-tab-btn" data-bs-toggle="tab" data-bs-target="#tab-wallet" type="button" role="tab" aria-controls="tab-wallet" aria-selected="false">
                            <i class="bi bi-safe2 me-2"></i> Ví Blockchain (NFT)
                        </button>
                        <button class="nav-link mb-2" id="history-tab-btn" data-bs-toggle="tab" data-bs-target="#tab-history" type="button" role="tab" aria-controls="tab-history" aria-selected="false">
                            <i class="bi bi-card-checklist me-2"></i> Lịch sử & Học phí
                        </button>
                        <button class="nav-link mb-2" id="password-tab-btn" data-bs-toggle="tab" data-bs-target="#tab-password" type="button" role="tab" aria-controls="tab-password" aria-selected="false">
                            <i class="bi bi-key me-2"></i> Đổi mật khẩu
                        </button>
                        <hr class="my-3 opacity-10">
                        <button class="nav-link text-danger border-0 bg-transparent text-start" @click="dang_xuat_tat_ca" type="button">
                            <i class="bi bi-box-arrow-right me-2"></i> Đăng xuất tất cả
                        </button>
                    </div>
                </div>
            </div>

            <!-- Content Area -->
            <div class="col-lg-9">
                <div class="tab-content bg-white shadow-sm border p-4" style="border-radius: 20px; min-height: 450px;">
                    <!-- 1. Profile Tab -->
                    <div class="tab-pane fade show active" id="tab-profile" role="tabpanel" aria-labelledby="profile-tab-btn">
                        <h5 class="fw-800 mb-4 text-primary-color">Hồ sơ học viên</h5>
                        <form @submit.prevent="cap_nhat_ho_so">
                            <div class="row g-4">
                                <!-- Avatar Upload -->
                                <div class="col-12 mb-2">
                                    <div class="d-flex align-items-center gap-4">
                                        <div class="avatar-wrapper position-relative">
                                            <img :src="ho_so.hinh_anh || 'https://via.placeholder.com/150'" 
                                                class="avatar-preview-lg rounded-circle border shadow-sm" 
                                                alt="Avatar">
                                            <label for="avatarInput" class="avatar-edit-btn shadow-sm">
                                                <i class="bi bi-camera-fill"></i>
                                            </label>
                                            <input type="file" id="avatarInput" hidden accept="image/*" @change="chon_tep">
                                        </div>
                                        <div>
                                            <h6 class="fw-800 mb-1 text-primary-color">Ảnh đại diện</h6>
                                            <p class="small text-muted mb-0">Tải lên ảnh chân dung để hiển thị trên hồ sơ NFT.</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-700 small text-uppercase opacity-75">Họ và tên</label>
                                    <input type="text" class="form-control bg-light flux-input" v-model="ho_so.ho_va_ten" readonly>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-700 small text-uppercase opacity-75">Mã học viên</label>
                                    <input type="text" class="form-control flux-input bg-light text-muted" v-model="ho_so.id_hoc_vien" readonly>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-700 small text-uppercase opacity-75">Email học viên</label>
                                    <input type="email" class="form-control flux-input bg-light text-muted" v-model="ho_so.email" readonly>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-700 small text-uppercase opacity-75">Số điện thoại</label>
                                    <input type="text" class="form-control flux-input" v-model="ho_so.sdt">
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-700 small text-uppercase opacity-75">Địa chỉ liên hệ</label>
                                    <textarea class="form-control flux-input" v-model="ho_so.dia_chi" rows="2"></textarea>
                                </div>
                                <div class="col-12 mt-4 text-end">
                                    <div v-if="ho_so.trang_thai == 0" class="text-danger small mb-2 fw-600">
                                        <i class="bi bi-lock-fill me-1"></i> Tài khoản đã khóa chức năng cập nhật thông tin.
                                    </div>
                                    <button type="submit" class="btn btn-primary-theme px-4 py-2 fw-700" 
                                        :disabled="dang_tai.ho_so || ho_so.trang_thai == 0"
                                        :title="ho_so.trang_thai == 0 ? 'Tài khoản của bạn đã bị khóa, không thể sửa đổi thông tin' : 'Cập nhật hồ sơ'">
                                        <span v-if="dang_tai.ho_so" class="spinner-border spinner-border-sm me-2"></span>
                                        <i class="bi bi-save2 me-1"></i> Cập nhật hồ sơ
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>

                    <!-- 2. Wallet Tab -->
                    <div class="tab-pane fade" id="tab-wallet" role="tabpanel" aria-labelledby="wallet-tab-btn">
                        <h5 class="fw-800 mb-4 text-primary-color">Ví lưu trữ NFT cá nhân</h5>
                        
                        <div class="alert alert-theme-subtle border-0 rounded-4 p-3 mb-4">
                            <div class="d-flex align-items-start">
                                <i class="bi bi-info-circle-fill fs-4 text-primary-color me-3"></i>
                                <div>
                                    <h6 class="fw-800 text-primary-color">LƯU Ý VỀ VÍ BLOCKCHAIN</h6>
                                    <p class="small mb-0 opacity-75">Địa chỉ ví này dùng để nhận các NFT học thuật (Bảng điểm, Chứng chỉ). Bạn **không được làm mất** Private Key của ví này. Một khi đã liên kết, hệ thống sẽ **KHÔNG cho phép thay đổi** để bảo vệ quyền sở hữu NFT của bạn.</p>
                                </div>
                            </div>
                        </div>

                        <div v-if="ho_so.vi_hoc_vien" class="p-4 border rounded-4 bg-light shadow-inner">
                            <label class="small fw-700 text-uppercase text-muted d-block mb-2">Địa chỉ Ví nhận NFT</label>
                            <div class="d-flex align-items-center gap-3">
                                <div class="wallet-address p-3 bg-white border flex-fill rounded-3 font-monospace fw-600 overflow-hidden text-truncate">
                                    {{ ho_so.vi_hoc_vien.dia_chi_vi }}
                                </div>
                                <div class="badge bg-success-subtle text-success px-3 py-2 rounded-pill border border-success flex-shrink-0">
                                    <i class="bi bi-patch-check-fill me-1"></i> Đã liên kết
                                </div>
                            </div>
                            <p class="small text-muted mt-3 mb-0 italic">Tất cả NFT bạn yêu cầu sẽ được chuyển về địa chỉ này.</p>
                        </div>
                        
                        <div v-else>
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <label class="form-label fw-800 text-primary-color mb-0">Nhập địa chỉ Ví Ethereum của bạn</label>
                                <button type="button" @click="ket_noi_vi" class="btn btn-sm btn-outline-theme">
                                    <i class="bi bi-wallet2 me-1"></i> Lấy từ MetaMask
                                </button>
                            </div>
                            <div class="input-group mb-3">
                                <span class="input-group-text bg-white border-end-0"><i class="bi bi-link-45deg text-primary-color"></i></span>
                                <input type="text" class="form-control flux-input border-start-0" 
                                    v-model="form_vi.dia_chi_vi" placeholder="0x..." required style="border-radius: 0 12px 12px 0;">
                            </div>
                            <div class="form-check mb-4 small">
                                <input class="form-check-input" type="checkbox" id="checkWallet" v-model="xac_nhan_vi">
                                <label class="form-check-label text-muted" for="checkWallet">
                                    Tôi xác nhận địa chỉ ví trên là chính xác để nhận NFT.
                                </label>
                            </div>
                            <button @click="cap_nhat_vi" class="btn btn-primary-theme w-100 py-2 fw-800" 
                                :disabled="!xac_nhan_vi || dang_tai.vi">
                                <span v-if="dang_tai.vi" class="spinner-border spinner-border-sm me-2"></span>
                                Xác nhận địa chỉ ví (Chỉ 1 lần duy nhất)
                            </button>
                        </div>
                    </div>

                    <!-- 3. Password Tab -->
                    <div class="tab-pane fade" id="tab-password" role="tabpanel" aria-labelledby="password-tab-btn">
                        <h5 class="fw-800 mb-4 text-primary-color">Đổi mật khẩu tài khoản</h5>
                        <form @submit.prevent="doi_mat_khau" class="row g-3" style="max-width: 500px">
                            <div class="col-12">
                                <label class="form-label fw-700 small text-uppercase opacity-75">Mật khẩu hiện tại</label>
                                <input type="password" class="form-control flux-input" v-model="form_mat_khau.old_password" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-700 small text-uppercase opacity-75">Mật khẩu mới</label>
                                <input type="password" class="form-control flux-input" v-model="form_mat_khau.new_password" required placeholder="Tối thiểu 6 ký tự">
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-700 small text-uppercase opacity-75">Xác nhận mật khẩu mới</label>
                                <input type="password" class="form-control flux-input" v-model="form_mat_khau.new_password_confirmation" required>
                            </div>
                            <div class="col-12 mt-4">
                                <button type="submit" class="btn btn-primary-theme px-4 py-2 fw-700" :disabled="dang_tai.mat_khau">
                                    <span v-if="dang_tai.mat_khau" class="spinner-border spinner-border-sm me-2"></span>
                                    Cập nhật mật khẩu
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- 4. History Tab -->
                    <div class="tab-pane fade" id="tab-history" role="tabpanel" aria-labelledby="history-tab-btn">
                        <h5 class="fw-800 mb-4 text-primary-color">Lịch sử đăng ký & Học phí</h5>
                        
                        <div v-if="dang_tai_history" class="text-center py-5">
                            <div class="spinner-border text-primary-color" role="status"></div>
                            <p class="text-muted text-sm mt-3">Đang tải lịch sử đăng ký...</p>
                        </div>

                        <div v-else-if="lich_su_thanh_toan.length === 0" class="text-center py-5 text-muted">
                            <i class="bi bi-card-checklist fs-2 d-block mb-3 opacity-50"></i>
                            Bạn chưa đăng ký khóa học nào.
                            <div class="mt-3">
                                <router-link to="/khoa-hoc" class="btn btn-primary-theme btn-sm px-4">
                                    Khám phá khóa học ngay
                                </router-link>
                            </div>
                        </div>

                        <div v-else class="table-responsive">
                            <table class="table table-custom align-middle">
                                <thead>
                                    <tr>
                                        <th>Khóa học</th>
                                        <th>Ngày đăng ký</th>
                                        <th>Học phí</th>
                                        <th class="text-center" style="width: 160px; white-space: nowrap;">Trạng thái</th>
                                        <th class="text-end pe-3">Thao tác</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="item in lich_su_thanh_toan" :key="item.id_thanh_toan">
                                        <td>
                                            <div class="d-flex align-items-center gap-3">
                                                <div class="course-thumbnail rounded border overflow-hidden" style="width: 60px; height: 45px">
                                                    <img :src="item.hinh_anh || 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?q=80&w=2070&auto=format&fit=crop'" alt="Course Thumbnail" style="width: 100%; height: 100%; object-fit: cover;">
                                                </div>
                                                <div>
                                                    <strong class="text-dark d-block text-sm">{{ item.ten_khoa }}</strong>
                                                    <span class="badge bg-light text-muted border text-xxs font-monospace">{{ item.id_khoa }}</span>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-xs fw-600 text-secondary">{{ formatDateString(item.ngay_dang_ky) }}</td>
                                        <td class="fw-700 text-dark text-sm">{{ formatPrice(item.so_tien) }} đ</td>
                                        <td class="text-center" style="white-space: nowrap;">
                                            <span :class="getStatusBadgeClass(item.trang_thai_thanh_toan)" class="custom-badge text-xs px-3 py-1.5 d-inline-block text-center" style="min-width: 130px; white-space: nowrap;">
                                                {{ getStatusText(item.trang_thai_thanh_toan) }}
                                            </span>
                                        </td>
                                        <td class="text-end pe-3" style="white-space: nowrap;">
                                            <button v-if="item.trang_thai_thanh_toan === 0" class="btn btn-primary-theme btn-sm px-3 text-xs py-1.5" style="white-space: nowrap;" @click="thanhToanNgay(item.id_thanh_toan)">
                                                Thanh toán ngay
                                            </button>
                                            <span v-else class="text-xs text-muted fw-600">—</span>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import baseRequestHocVien from '../../../core/baseRequestHocVien';
import web3Service from '../../../core/web3Service';
import { authStoreHocVien } from '../../../core/authStoreHocVien';

export default {
    name: 'SinhVienSetting',
    data() {
        return {
            ho_so: {
                ho_va_ten: '',
                id_hoc_vien: '',
                email: '',
                sdt: '',
                dia_chi: '',
                hinh_anh: '',
                trang_thai: 1,
                vi_hoc_vien: null
            },
            tep_da_chon: null,
            form_vi: {
                dia_chi_vi: ''
            },
            xac_nhan_vi: false,
            form_mat_khau: {
                old_password: '',
                new_password: '',
                new_password_confirmation: ''
            },
            dang_tai: {
                ho_so: false,
                vi: false,
                mat_khau: false
            },
            dang_tai_history: false,
            lich_su_thanh_toan: []
        };
    },
    mounted() {
        this.lay_thong_tin_ca_nhan();
        this.lay_lich_su_dang_ky();

        // Đồng bộ tab từ URL query hoặc hash
        this.$nextTick(() => {
            const urlParams = new URLSearchParams(window.location.search);
            const tab = urlParams.get('tab') || window.location.hash.substring(1);
            if (tab === 'wallet') {
                const walletBtn = document.getElementById('wallet-tab-btn');
                if (walletBtn) walletBtn.click();
            } else if (tab === 'history') {
                const historyBtn = document.getElementById('history-tab-btn');
                if (historyBtn) historyBtn.click();
            }
        });
    },
    methods: {
        lay_thong_tin_ca_nhan() {
            baseRequestHocVien.get('profile')
                .then(res => {
                    if (res.data.status) {
                        this.ho_so = res.data.data;
                    }
                })
                .catch(err => {
                    console.error("Lỗi lấy thông tin cá nhân:", err);
                });
        },
        chon_tep(event) {
            this.tep_da_chon = event.target.files[0];
            if (this.tep_da_chon) {
                const reader = new FileReader();
                reader.onload = (e) => {
                    this.ho_so.hinh_anh = e.target.result;
                };
                reader.readAsDataURL(this.tep_da_chon);
            }
        },
        cap_nhat_ho_so() {
            this.dang_tai.ho_so = true;
            const formData = new FormData();
            formData.append('ho_va_ten', this.ho_so.ho_va_ten || '');
            formData.append('sdt', this.ho_so.sdt || '');
            formData.append('dia_chi', this.ho_so.dia_chi || '');
            if (this.tep_da_chon) {
                formData.append('hinh_anh', this.tep_da_chon);
            }

            baseRequestHocVien.post('update-profile', formData, {
                headers: { 'Content-Type': 'multipart/form-data' }
            })
                .then(res => {
                    if (res.data.status) {
                        this.$toast.success(res.data.message);
                        this.tep_da_chon = null;
                        
                        // Cập nhật store trung tâm
                        authStoreHocVien.updateUser(res.data.data);
                        this.lay_thong_tin_ca_nhan();
                    } else {
                        this.$toast.error(res.data.message);
                    }
                })
                .catch(err => {
                    const errors = err.response?.data?.errors;
                    if (errors) {
                        Object.values(errors).forEach(e => this.$toast.error(e[0]));
                    } else {
                        this.$toast.error(err.response?.data?.message || "Lỗi cập nhật hồ sơ");
                    }
                })
                .finally(() => this.dang_tai.ho_so = false);
        },
        ket_noi_vi() {
            web3Service.lay_tai_khoan_ket_noi()
                .then(tai_khoan => {
                    if (tai_khoan) {
                        this.form_vi.dia_chi_vi = tai_khoan;
                        this.$toast.success("Đã lấy địa chỉ ví thành công từ MetaMask!");
                    }
                })
                .catch(err => {
                    const errCode = err.code || err.info?.error?.code;
                    const errMsg = err.message || "";
                    if (errCode === 4001 || errMsg.includes('rejected')) {
                        this.$toast.warning("Bạn đã hủy kết nối MetaMask.");
                    } else if (errCode === -32002 || errMsg.includes('already pending')) {
                        this.$toast.warning("Yêu cầu kết nối MetaMask đang chờ xử lý. Vui lòng mở ví MetaMask để xác nhận.");
                    } else {
                        this.$toast.error(errMsg || "Không thể kết nối MetaMask!");
                    }
                });
        },
        cap_nhat_vi() {
            if (!this.form_vi.dia_chi_vi) {
                this.$toast.error("Vui lòng nhập địa chỉ ví Ethereum của bạn!");
                return;
            }
            if (!this.xac_nhan_vi) {
                this.$toast.error("Vui lòng tích xác nhận thông tin!");
                return;
            }
            this.dang_tai.vi = true;

            web3Service.lay_tai_khoan_ket_noi()
                .then(tai_khoan => {
                    if (!tai_khoan) {
                        this.$toast.error("Không thể kết nối ví MetaMask!");
                        return Promise.reject("MISSING_ACCOUNT");
                    }
                    
                    if (this.form_vi.dia_chi_vi.toLowerCase() !== tai_khoan.toLowerCase()) {
                        this.$toast.error("Địa chỉ ví MetaMask đang kết nối không khớp với địa chỉ bạn đã nhập!");
                        return Promise.reject("MISMATCH_ACCOUNT");
                    }

                    return baseRequestHocVien.post('update-wallet', this.form_vi);
                })
                .then(res => {
                    if (res && res.data.status) {
                        this.$toast.success("Liên kết ví thành công và đã lưu vào hệ thống!");
                        this.lay_thong_tin_ca_nhan();
                    } else if (res) {
                        this.$toast.error(res.data.message);
                    }
                })
                .catch(err => {
                    if (err === "MISSING_ACCOUNT" || err === "MISMATCH_ACCOUNT") return;
                    console.error("Lỗi liên kết ví:", err);
                    const errCode = err.code || err.info?.error?.code;
                    const errMsg = err.message || "";
                    if (errCode === 4001 || errMsg.includes('rejected')) {
                        this.$toast.warning("Bạn đã hủy yêu cầu liên kết ví!");
                    } else if (errCode === -32002 || errMsg.includes('already pending')) {
                        this.$toast.warning("Đang có yêu cầu MetaMask chờ xác nhận. Vui lòng mở ví để đồng ý.");
                    } else {
                        this.$toast.error("Lỗi kết nối ví: " + (errMsg || "Không xác định"));
                    }
                })
                .finally(() => {
                    this.dang_tai.vi = false;
                });
        },
        doi_mat_khau() {
            this.dang_tai.mat_khau = true;
            baseRequestHocVien.post('change-password', this.form_mat_khau)
                .then(res => {
                    if (res.data.status) {
                        this.$toast.success(res.data.message);
                        this.form_mat_khau = { old_password: '', new_password: '', new_password_confirmation: '' };
                    } else {
                        this.$toast.error(res.data.message);
                    }
                })
                .catch(err => {
                    const errors = err.response?.data?.errors;
                    if (errors) {
                        Object.values(errors).forEach(e => this.$toast.error(e[0]));
                    } else {
                        this.$toast.error(err.response?.data?.message || "Lỗi khi đổi mật khẩu.");
                    }
                })
                .finally(() => this.dang_tai.mat_khau = false);
        },
        dang_xuat_tat_ca() {
            baseRequestHocVien.post('logout-all')
                .then(res => {
                    if (res.data.status) {
                        this.$toast.success(res.data.message);
                        authStoreHocVien.clearUser();
                        window.location.href = '/';
                    } else {
                        this.$toast.error(res.data.message);
                    }
                })
                .catch(err => {
                    console.error("Lỗi đăng xuất tất cả:", err);
                    authStoreHocVien.clearUser();
                    window.location.href = '/';
                });
        },
        lay_lich_su_dang_ky() {
            this.dang_tai_history = true;
            baseRequestHocVien.get('client/hoa-don/get-data')
                .then(res => {
                    if (res.data.status) {
                        this.lich_su_thanh_toan = res.data.data || [];
                    }
                })
                .catch(err => {
                    console.error("Lỗi lấy lịch sử học phí:", err);
                })
                .finally(() => {
                    this.dang_tai_history = false;
                });
        },
        formatPrice(val) {
            return new Intl.NumberFormat('vi-VN').format(val);
        },
        formatDateString(dateStr) {
            if (!dateStr) return '';
            const date = new Date(dateStr);
            const day = String(date.getDate()).padStart(2, '0');
            const month = String(date.getMonth() + 1).padStart(2, '0');
            const year = date.getFullYear();
            return `${day}/${month}/${year}`;
        },
        getStatusBadgeClass(status) {
            if (status === 1) return 'badge-active'; // Thành công
            if (status === 0) return 'badge-warning-custom'; // Chờ thanh toán
            return 'badge-closed'; // Thất bại / Hủy
        },
        getStatusText(status) {
            if (status === 1) return 'Thành công';
            if (status === 0) return 'Chờ thanh toán';
            return 'Đã hủy/thất bại';
        },
        thanhToanNgay(id_thanh_toan) {
            this.$router.push({
                name: 'payment-tuition',
                query: { id_thanh_toan }
            });
        }
    }
}
</script>

<style scoped>
/* Theme colors derived from global style.css */
.text-primary-color { color: #8A6935; }
.btn-primary-theme {
    background: #8A6935;
    color: white;
    border: none;
    border-radius: 12px;
    padding: 10px 24px;
    font-weight: 700;
    transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
    box-shadow: 0 4px 12px rgba(196, 164, 108, 0.15);
}
.btn-primary-theme:hover:not(:disabled) {
    background: #752E28;
    transform: translateY(-2px);
    box-shadow: 0 6px 16px rgba(196, 164, 108, 0.25);
}
.btn-outline-theme {
    border: 1px solid #8A6935;
    color: #8A6935;
    background: transparent;
    transition: all 0.2s ease;
    border-radius: 8px;
    padding: 6px 12px;
    font-size: 0.85rem;
    font-weight: 600;
}
.btn-outline-theme:hover {
    background: #8A6935;
    color: white;
}
.alert-theme-subtle { 
    background: #FAF1ED; 
    color: #4A4543;
    border-left: 4px solid #8A6935;
}
.fw-800 { font-weight: 800; }
.fw-700 { font-weight: 700; }

.setting-sidebar .nav-link {
    border-radius: 12px;
    padding: 12px 16px;
    color: #4A4543;
    font-weight: 600;
    transition: all 0.2s ease;
    border: 1px solid transparent;
    text-align: left;
    background: transparent;
}

.setting-sidebar .nav-link:hover {
    background: #FAF1ED;
    color: #8A6935;
}

.setting-sidebar .nav-link.active {
    background: #8A6935 !important;
    color: white !important;
    box-shadow: 0 4px 12px rgba(196, 164, 108, 0.2);
}

.flux-input {
    border-radius: 12px;
    padding: 11px 15px;
    border: 1px solid #EBE2D6;
    background: #FCFAF8;
    transition: all 0.2s ease;
    color: #4A4543;
}

.flux-input:focus {
    border-color: #8A6935;
    box-shadow: 0 0 0 4px rgba(196, 164, 108, 0.08);
    background: white;
    outline: none;
}

/* Avatar Styles */
.avatar-wrapper { width: 110px; height: 110px; }
.avatar-preview-lg { width: 100%; height: 100%; object-fit: cover; background: #F8F1ED; }
.avatar-edit-btn {
    position: absolute; bottom: 0; right: 0;
    width: 32px; height: 32px; background: white;
    border-radius: 50%; display: flex; align-items: center; justify-content: center;
    cursor: pointer; border: 1px solid #EBE2D6; color: #8A6935; transition: all 0.2s ease;
    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
}
.avatar-edit-btn:hover { background: #8A6935; color: white; transform: scale(1.1); }

.wallet-address { word-break: break-all; font-size: 14px; color: #8A6935; }
.shadow-inner { box-shadow: inset 0 2px 4px 0 rgba(0, 0, 0, 0.03); }
.bg-success-subtle { background: #e6f7ed !important; }
.text-success { color: #1e7e43 !important; }
.border-success { border-color: #a3e2bb !important; }

/* Styles for registration history table */
.table-custom {
    background: white;
    border-collapse: separate;
    border-spacing: 0 10px;
}
.table-custom th {
    background: #FAF8F6;
    color: #8B8582;
    font-weight: 700;
    font-size: 11px;
    text-transform: uppercase;
    padding: 12px 16px;
    border: none;
}
.table-custom td {
    background: white;
    border-top: 1px solid #EBE2D6;
    border-bottom: 1px solid #EBE2D6;
    padding: 14px 16px;
}
.table-custom tr td:first-child {
    border-left: 1px solid #EBE2D6;
    border-radius: 12px 0 0 12px;
}
.table-custom tr td:last-child {
    border-right: 1px solid #EBE2D6;
    border-radius: 0 12px 12px 0;
}
.custom-badge {
    display: inline-block;
    font-weight: 700;
    border-radius: 9999px;
    text-align: center;
    border: 1px solid transparent;
}
.badge-active {
    background: #e6f7ed !important;
    color: #1e7e43 !important;
    border: 1px solid #a3e2bb !important;
}
.badge-warning-custom {
    background: #FFF9E6 !important;
    color: #CC9900 !important;
    border: 1px solid #FFEBB3 !important;
}
.badge-closed {
    background: #FFF0ED !important;
    color: #CC3300 !important;
    border: 1px solid #FFD3CC !important;
}
.text-xxs {
    font-size: 10px;
}
</style>
