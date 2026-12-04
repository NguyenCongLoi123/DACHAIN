import { createRouter, createWebHistory } from "vue-router";
import checkNhanVien from "./checkNhanVien";
import checkHocVien from "./checkHocVien";
import checkGiangVien from "./checkGiangVien";

const HomePage = () => import('../components/Client/HomePage/index.vue');
const XacMinhVanBang = () => import('../components/Client/XacMinhVanBang/index.vue');
const KhoaHoc = () => import('../components/Client/KhoaHoc/index.vue');
const LienHe = () => import('../components/Client/LienHe/index.vue');
const ChiTietKhoaHoc = () => import('../components/Client/ChiTietKhoaHoc/index.vue');
const DangKy = () => import('../components/Client/DangKy/index.vue');
const DangNhap = () => import('../components/Client/DangNhap/index.vue');
const KichHoatTaiKhoan = () => import('../components/Client/KichHoatTaiKhoan/index.vue');
const ResetPassword = () => import('../components/Client/ResetPassword/index.vue');
const HocVienSetting = () => import('../components/Student/ThongTinCaNhan/index.vue');
const StudentLichHoc = () => import('../components/Student/LichHoc/index.vue');
const ConfirmRegistration = () => import('../components/Client/ConfirmRegistration/index.vue');
const ThanhToanHocPhi = () => import('../components/Client/ThanhToanHocPhi/index.vue');
const AdminHomePage = () => import('../components/Admin/HomePage/index.vue');
const AdminKhoaHoc = () => import('../components/Admin/KhoaHoc/index.vue');
const AdminHocVien = () => import('../components/Admin/HocVien/index.vue');
const AdminGiangVien = () => import('../components/Admin/GiangVien/index.vue');
const AdminNhanVien = () => import('../components/Admin/NhanVien/index.vue');
const AdminPhanQuyen = () => import('../components/Admin/PhanQuyen/index.vue');
const AdminBuoiHoc = () => import('../components/Admin/BuoiHoc/index.vue');
const AdminDangNhap = () => import('../components/Admin/DangNhap/index.vue');
const AdminHoaDon = () => import('../components/Admin/HoaDon/index.vue');
const AdminChungChi = () => import('../components/Admin/ChungChi/index.vue');
const AdminDanhMuc = () => import('../components/Admin/DanhMuc/index.vue');
const AdminSetting = () => import('../components/Admin/Setting/index.vue');
const AdminPheDuyet = () => import('../components/Admin/PheDuyet/index.vue');
const AdminNft = () => import('../components/Admin/Nft/index.vue');
const StudentChungChi = () => import('../components/Student/ChungChi/index.vue');

const GiangVienLogin = () => import('../components/Instructor/Login/index.vue');
const GiangVienLichDay = () => import('../components/Instructor/LichDay/index.vue');
const GiangVienDiemDanh = () => import('../components/Instructor/DiemDanh/index.vue');
const GiangVienChungChi = () => import('../components/Instructor/ChungChi/index.vue');
const GiangVienSetting = () => import('../components/Instructor/Setting/index.vue');

const routes = [
    // CÁC ĐỊNH TUYẾN MÀN HÌNH CLIENT (HỌC VIÊN & KHÁCH HÀNG)
    {
        path : '/',
        name: 'home',
        component: HomePage
    },
    {
        path : '/khoa-hoc',
        name: 'courses',
        component: KhoaHoc
    },
    {
        path : '/lien-he',
        name: 'contact',
        component: LienHe
    },
    {
        path : '/chi-tiet-khoa-hoc/:id_khoa',
        name: 'course-detail',
        component: ChiTietKhoaHoc
    },
    {
        path : '/kich-hoat-tai-khoan',
        name: 'activate-account',
        component: KichHoatTaiKhoan
    },
    {
        path : '/reset-password',
        name: 'reset-password',
        component: ResetPassword
    },
    {
        path : '/register',
        name: 'register',
        component: DangKy
    },
    {
        path : '/login',
        name: 'login',
        component: DangNhap
    },
    {
        path : '/xac-nhan-dang-ky',
        name: 'confirm-registration',
        component: ConfirmRegistration,
        beforeEnter: checkHocVien
    },
    {
        path : '/thanh-toan-hoc-phi',
        name: 'payment-tuition',
        component: ThanhToanHocPhi,
        beforeEnter: checkHocVien
    },
    {
        path: '/xac-minh-van-bang/:tokenId',
        name: 'xac-minh-van-bang',
        component: XacMinhVanBang,
        meta: {
            layout: 'blank',
            title: 'Xác minh văn bằng NFT'
        }
    },

    // CÁC ĐỊNH TUYẾN MÀN HÌNH HỌC VIÊN ĐÃ ĐĂNG NHẬP
    {
        path : '/hoc-vien/setting',
        name: 'student-setting',
        component: HocVienSetting,
        beforeEnter: checkHocVien
    },
    {
        path : '/hoc-vien/lich-hoc',
        name: 'student-lich-hoc',
        component: StudentLichHoc,
        beforeEnter: checkHocVien
    },
    {
        path : '/hoc-vien/chung-chi',
        name: 'student-chung-chi',
        component: StudentChungChi,
        beforeEnter: checkHocVien
    },

    // CÁC ĐỊNH TUYẾN MÀN HÌNH ADMIN / NHÂN VIÊN
    {
        path: '/admin/login',
        name: 'admin-login',
        component: AdminDangNhap,
        meta: {
            layout: 'blank',
            title: 'Đăng nhập Admin'
        }
    },
    {
        path: '/admin',
        name: 'admin-homepage',
        component: AdminHomePage,
        beforeEnter: checkNhanVien,
        meta: {
            layout: 'admin',
            title: 'Trang Chủ'
        }
    },
    {
        path: '/admin/khoa-hoc',
        name: 'admin-khoa-hoc',
        component: AdminKhoaHoc,
        beforeEnter: checkNhanVien,
        meta: {
            layout: 'admin',
            title: 'Quản lý Khóa học'
        }
    },
    {
        path: '/admin/hoc-vien',
        name: 'admin-hoc-vien',
        component: AdminHocVien,
        beforeEnter: checkNhanVien,
        meta: {
            layout: 'admin',
            title: 'Quản lý Học viên'
        }
    },
    {
        path: '/admin/giang-vien',
        name: 'admin-giang-vien',
        component: AdminGiangVien,
        beforeEnter: checkNhanVien,
        meta: {
            layout: 'admin',
            title: 'Quản lý Giảng viên'
        }
    },
    {
        path: '/admin/nhan-vien',
        name: 'admin-nhan-vien',
        component: AdminNhanVien,
        beforeEnter: checkNhanVien,
        meta: {
            layout: 'admin',
            title: 'Quản lý Nhân viên'
        }
    },
    {
        path: '/admin/phan-quyen',
        name: 'admin-phan-quyen',
        component: AdminPhanQuyen,
        beforeEnter: checkNhanVien,
        meta: {
            layout: 'admin',
            title: 'Quản lý Phân quyền'
        }
    },
    {
        path: '/admin/buoi-hoc',
        name: 'admin-buoi-hoc',
        component: AdminBuoiHoc,
        beforeEnter: checkNhanVien,
        meta: {
            layout: 'admin',
            title: 'Quản lý Buổi học'
        }
    },
    {
        path: '/admin/hoa-don',
        name: 'admin-hoa-don',
        component: AdminHoaDon,
        beforeEnter: checkNhanVien,
        meta: {
            layout: 'admin',
            title: 'Quản lý Hóa đơn'
        }
    },
    {
        path: '/admin/chung-chi',
        name: 'admin-chung-chi',
        component: AdminChungChi,
        beforeEnter: checkNhanVien,
        meta: {
            layout: 'admin',
            title: 'Quản lý Chứng chỉ'
        }
    },
    {
        path: '/admin/danh-muc',
        name: 'admin-danh-muc',
        component: AdminDanhMuc,
        beforeEnter: checkNhanVien,
        meta: {
            layout: 'admin',
            title: 'Quản lý Danh mục'
        }
    },
    {
        path: '/admin/setting',
        name: 'admin-setting',
        component: AdminSetting,
        beforeEnter: checkNhanVien,
        meta: {
            layout: 'admin',
            title: 'Cài đặt tài khoản'
        }
    },
    {
        path: '/admin/phe-duyet',
        name: 'admin-phe-duyet',
        component: AdminPheDuyet,
        beforeEnter: checkNhanVien,
        meta: {
            layout: 'admin',
            title: 'Phê duyệt NFT'
        }
    },
    {
        path: '/admin/nft',
        name: 'admin-nft',
        component: AdminNft,
        beforeEnter: checkNhanVien,
        meta: {
            layout: 'admin',
            title: 'Quản lý NFT'
        }
    },
    
    // CÁC ĐỊNH TUYẾN MÀN HÌNH GIẢNG VIÊN
    {
        path: '/giang-vien/login',
        name: 'giang-vien-login',
        component: GiangVienLogin,
        meta: {
            layout: 'blank',
            title: 'Đăng nhập Giảng viên'
        }
    },
    {
        path: '/giang-vien',
        name: 'giang-vien-lich-day',
        component: GiangVienLichDay,
        beforeEnter: checkGiangVien,
        meta: {
            layout: 'instructor',
            title: 'Lịch dạy giảng viên'
        }
    },
    {
        path: '/giang-vien/diem-danh/:id_buoi_hoc',
        name: 'giang-vien-diem-danh',
        component: GiangVienDiemDanh,
        beforeEnter: checkGiangVien,
        meta: {
            layout: 'instructor',
            title: 'Điểm danh học viên'
        }
    },
    {
        path: '/giang-vien/chung-chi',
        name: 'giang-vien-chung-chi',
        component: GiangVienChungChi,
        beforeEnter: checkGiangVien,
        meta: {
            layout: 'instructor',
            title: 'Xem chứng chỉ học viên'
        }
    },
    {
        path: '/giang-vien/setting',
        name: 'giang-vien-setting',
        component: GiangVienSetting,
        beforeEnter: checkGiangVien,
        meta: {
            layout: 'instructor',
            title: 'Cài đặt tài khoản'
        }
    },
    {
        path: '/:pathMatch(.*)*',
        name: 'not-found',
        redirect: (to) => {
            const path = to.path;
            if (path.startsWith('/admin/')) {
                const token = localStorage.getItem("nhan_vien_token");
                return token ? '/admin' : '/admin/login';
            } else if (path.startsWith('/giang-vien/')) {
                const token = localStorage.getItem("giang_vien_token");
                return token ? '/giang-vien' : '/giang-vien/login';
            } else {
                const token = localStorage.getItem("hoc_vien_token");
                return token ? '/' : '/login';
            }
        }
    }
]

const router = createRouter({
    history: createWebHistory(),
    routes: routes
})

router.beforeEach((to, from, next) => {
    const path = to.path;

    if (path === '/admin/login') {
        const token = localStorage.getItem("nhan_vien_token");
        if (token) {
            next('/admin');
            return;
        }
    } else if (path === '/giang-vien/login') {
        const token = localStorage.getItem("giang_vien_token");
        if (token) {
            next('/giang-vien');
            return;
        }
    } else if (path === '/login' || path === '/register') {
        const token = localStorage.getItem("hoc_vien_token");
        if (token) {
            next('/');
            return;
        }
    }

    next();
});

export default router;