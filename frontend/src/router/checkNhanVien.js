import { authStore } from "../core/authStore";
import { createToaster } from "@meforma/vue-toaster";

const toaster = createToaster({ position: "top-right" });

export default function (to, from, next) {
    const token = localStorage.getItem("nhan_vien_token");
    const userStr = localStorage.getItem("nhan_vien_user");
    
    if (token && userStr) {
        let user;
        try {
            user = JSON.parse(userStr);
        } catch (e) {
            next("/admin/login");
            return;
        }
        
        // Đồng bộ dữ liệu người dùng vào authStore nếu chưa được đồng bộ
        if (!authStore.user || Object.keys(authStore.user).length === 0) {
            authStore.updateUser(user);
        }

        const roleId = Number(user.id_chuc_vu || user.chuc_vu_id || (user.chuc_vu ? user.chuc_vu.id : 0));
        
        // Super Admin luôn có quyền truy cập mọi route
        if (roleId === 1) {
            next();
            return;
        }

        // Định nghĩa quyền hạn tối thiểu để truy cập vào từng trang (ID chức năng tương ứng)
        const routePermissions = {
            'admin-homepage': 0,    // 0: Cho phép tất cả nhân viên truy cập trang chủ/thống kê
            'admin-nhan-vien': 5,   // Yêu cầu Xem/Quản lý nhân viên
            'admin-giang-vien': 17, // Yêu cầu Xem giảng viên
            'admin-hoc-vien': 11,   // Yêu cầu Xem học viên
            'admin-khoa-hoc': 12,   // Yêu cầu Xem lớp học (khóa học)
            'admin-danh-muc': 12,   // Yêu cầu Xem lớp học (khóa học)
            'admin-lop-hoc': 12,    // Yêu cầu Xem lớp học (khóa học)
            'admin-buoi-hoc': 13,   // Yêu cầu Xem buổi học
            'admin-phan-quyen': 3,  // Yêu cầu quyền Quản lý phân quyền
            'admin-hoa-don': 15,    // Yêu cầu quyền Xem doanh thu / Hóa đơn
            'admin-chung-chi': 19,  // Yêu cầu quyền Cấp chứng chỉ lên Blockchain
            'admin-phe-duyet': 19,  // Yêu cầu quyền Cấp chứng chỉ lên Blockchain
            'admin-nft': 19,        // Yêu cầu quyền Cấp chứng chỉ lên Blockchain
        };

        const routeName = to.name;
        const requiredPermissionId = routePermissions[routeName];

        // Nếu route không nằm trong danh sách kiểm soát hoặc là trang dùng chung (0)
        if (requiredPermissionId === undefined || requiredPermissionId === 0) {
            next();
            return;
        }

        // Kiểm tra quyền thông qua helper của authStore
        if (authStore.hasPermission(requiredPermissionId)) {
            next();
        } else {
            console.warn(`Truy cập bị từ chối vào ${routeName}. Yêu cầu ID Quyền: ${requiredPermissionId}`);
            toaster.error("Tài khoản của bạn không có quyền truy cập trang này.");
            next("/admin"); // Điều hướng về trang chủ thay vì bị chặn trang trắng
        }
    } else {
        next("/admin/login"); 
    }
}
