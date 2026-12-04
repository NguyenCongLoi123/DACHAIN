import axios from "axios";
import { authStore } from "./authStore";
import { createToaster } from "@meforma/vue-toaster";

const toaster = createToaster({ position: "top-right" });

const baseRequestAdmin = axios.create({
    baseURL: "http://127.0.0.1:8000/api/admin/",
    timeout: 30000,
});

baseRequestAdmin.interceptors.request.use(
    function (config) {
        const token = localStorage.getItem("nhan_vien_token");
        if (token) {
            config.headers.Authorization = `Bearer ${token}`;
        }
        return config;
    },
    function (error) {
        return Promise.reject(error);
    }
);

baseRequestAdmin.interceptors.response.use(
    (response) => {
        // Tự động đồng bộ Store nếu response có chứa data user
        if (response.data && response.data.status && response.data.data && (response.data.data.id_nhan_vien || response.data.data.email)) {
            authStore.updateUser(response.data.data);
        }
        return response;
    },
    (error) => {
        if (error.response && error.response.status === 403) {
            // Hiển thị toast lỗi thông qua thư viện toaster của hệ thống
            const errMsg = error.response.data?.message || "Tài khoản hoặc Chức vụ của bạn đã bị tạm ngừng.";
            
            toaster.error(errMsg);

            // Xóa thông tin phiên làm việc
            authStore.clearUser();

            // Quay về trang login
            setTimeout(() => {
                window.location.href = "/admin/login";
            }, 1000);
        }
        return Promise.reject(error);
    }
);

export default baseRequestAdmin;
