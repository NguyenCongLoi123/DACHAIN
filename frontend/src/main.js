import { createApp } from 'vue'
import App from './App.vue'
import router from './router'
import Toaster, { createToaster } from '@meforma/vue-toaster'
import Default from './layout/wrapper/Client/index.vue'
import AdminLayout from './layout/wrapper/Admin/index.vue'
import InstructorLayout from './layout/wrapper/Instructor/index.vue'
import './style.css'
import { authStore } from './core/authStore'
import { authStoreHocVien } from './core/authStoreHocVien'

const toaster = createToaster({
    position: 'top-right'
});

const app = createApp(App)

app.use(router)
app.use(Toaster, {
    position: 'top-right'
});
app.component("default-layout", Default);
app.component("admin-layout", AdminLayout);
app.component("instructor-layout", InstructorLayout);

// 1. Cung cấp Auth Store cho toàn bộ app
app.config.globalProperties.$auth = authStore;
app.config.globalProperties.$authSV = authStoreHocVien;

// 2. Global Permission Helpers - Phản ứng thời gian thực với Auth Store
app.config.globalProperties.$checkPermission = (allowedRoles) => {
    const user = authStore.user;
    if (!user || Object.keys(user).length === 0) return false;
    try {
        const roleId = user.chuc_vu_id || user.chuc_vu?.id;
        return allowedRoles.includes(Number(roleId));
    } catch (e) {
        return false;
    }
};

app.config.globalProperties.$hasPermission = (permissionId) => {
    const user = authStore.user;
    if (!user || Object.keys(user).length === 0) return false;
    try {
        const roleId = Number(user.id_chuc_vu || user.chuc_vu_id || user.chuc_vu?.id || user.chucVu?.id);
        const permId = Number(permissionId);

        if (roleId === 1) return true;

        const listQuyens = (user.list_quyens || []).map(id => Number(id));
        const chucVuObj = user.chuc_vu || user.chucVu || {};
        const permissions = (chucVuObj.chuc_nangs || chucVuObj.chucNangs || []).map(p => Number(p.id));
        
        return listQuyens.includes(permId) || permissions.includes(permId);
    } catch (e) {
        return false;
    }
};

app.mount("#app")

export { toaster };