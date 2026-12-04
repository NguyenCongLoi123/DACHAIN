import axios from "axios";
import { authStoreHocVien } from "./authStoreHocVien";

const baseRequestHocVien = axios.create({
    baseURL: "http://127.0.0.1:8000/api/",
    timeout: 30000,
});

baseRequestHocVien.interceptors.request.use(
    function (config) {
        const token = localStorage.getItem("hoc_vien_token");
        if (token) {
            config.headers.Authorization = `Bearer ${token}`;
        }
        return config;
    },
    function (error) {
        return Promise.reject(error);
    }
);

baseRequestHocVien.interceptors.response.use(
    (response) => {
        // Tự động đồng bộ Store nếu response có chứa data user
        if (response.data && response.data.status && response.data.data && (response.data.data.id_hoc_vien || response.data.data.email)) {
            authStoreHocVien.updateUser(response.data.data);
        }
        return response;
    },
    (error) => {
        return Promise.reject(error);
    }
);

export default baseRequestHocVien;
