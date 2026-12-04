import { reactive } from 'vue';

// Khởi tạo store từ localStorage của học viên
const userInitial = JSON.parse(localStorage.getItem("user_hoc_vien") || "{}");

export const authStoreHocVien = reactive({
    user: userInitial,
    
    // Hàm cập nhật dữ liệu user học viên
    updateUser(userData) {
        this.user = userData;
        localStorage.setItem("user_hoc_vien", JSON.stringify(userData));
    },
    
    // Hàm xóa dữ liệu khi logout
    clearUser() {
        this.user = {};
        localStorage.removeItem("user_hoc_vien");
        localStorage.removeItem("hoc_vien_token");
    }
});
