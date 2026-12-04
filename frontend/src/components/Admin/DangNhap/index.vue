<template>
  <div class="admin-login-wrapper">
    <div class="login-card-container animate-fade-in">
      <div class="login-brand">
        <div class="brand-logo">DACHAIN</div>
        <h3 class="brand-title">DACHAIN Administration</h3>
        <p class="brand-subtitle">Chào mừng bạn trở lại! Vui lòng đăng nhập tài khoản quản trị hệ thống.</p>
      </div>

      <form @submit.prevent="handleLogin" class="login-form">
        <div class="mb-4">
          <label class="form-label">EMAIL ĐĂNG NHẬP</label>
          <div class="input-group-custom">
            <i class="bi bi-envelope"></i>
            <input 
              v-model="form.email" 
              type="email" 
              class="form-input" 
              placeholder="nhanvien@sas.edu.vn" 
              required 
            />
          </div>
        </div>

        <div class="mb-4">
          <div class="d-flex justify-content-between align-items-center mb-1">
            <label class="form-label mb-0">MẬT KHẨU</label>
            <router-link to="/reset-password" class="forgot-link">Quên mật khẩu?</router-link>
          </div>
          <div class="input-group-custom">
            <i class="bi bi-shield-lock"></i>
            <input 
              v-model="form.mat_khau" 
              type="password" 
              class="form-input" 
              placeholder="••••••••" 
              required 
            />
          </div>
        </div>

        <button 
          type="submit" 
          class="btn-login-submit" 
          :disabled="loading"
        >
          <span v-if="loading" class="spinner-border spinner-border-sm me-2"></span>
          ĐĂNG NHẬP HỆ THỐNG
        </button>
      </form>
    </div>
  </div>
</template>

<script setup lang="vi">
import { ref, getCurrentInstance } from 'vue';
import { useRouter } from 'vue-router';
import axios from 'axios';
import { authStore } from '../../../core/authStore';

const router = useRouter();
const { proxy } = getCurrentInstance();
const loading = ref(false);

const form = ref({
  email: '',
  mat_khau: ''
});

const handleLogin = async () => {
  loading.value = true;
  try {
    const response = await axios.post('http://127.0.0.1:8000/api/login/nhan-vien', {
      email: form.value.email,
      mat_khau: form.value.mat_khau
    });

    if (response.data && response.data.status) {
      const data = response.data.data;
      
      proxy.$toast.success(response.data.message || 'Đăng nhập Admin thành công!');

      // Lưu token và thông tin user nhân viên vào localStorage
      localStorage.setItem('nhan_vien_token', data.token);
      localStorage.setItem('nhan_vien_user', JSON.stringify(data.user));
      
      // Đồng bộ vào authStore
      authStore.updateUser(data.user);

      // Chuyển hướng tới trang chủ Admin
      router.push('/admin');
    } else {
      proxy.$toast.error(response.data.message || 'Email hoặc mật khẩu không chính xác.');
    }
  } catch (error) {
    console.error('Lỗi đăng nhập admin:', error);
    const errMsg = error.response?.data?.message || 'Đã xảy ra lỗi kết nối với máy chủ. Vui lòng thử lại sau.';
    proxy.$toast.error(errMsg);
  } finally {
    loading.value = false;
  }
};
</script>

<style scoped>
.admin-login-wrapper {
  min-height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
  background-color: #FAF8F6;
  font-family: 'Outfit', sans-serif;
  padding: 2rem;
  background-image: radial-gradient(circle at 10% 20%, rgba(196, 164, 108, 0.03) 0%, transparent 40%),
                    radial-gradient(circle at 90% 80%, rgba(196, 164, 108, 0.03) 0%, transparent 40%);
}

.login-card-container {
  width: 100%;
  max-width: 450px;
  background: #ffffff;
  border-radius: 24px;
  padding: 3rem 2.5rem;
  box-shadow: 0 20px 60px rgba(196, 164, 108, 0.05);
  border: 1px solid rgba(196, 164, 108, 0.05);
}

.login-brand {
  text-align: center;
  margin-bottom: 2.5rem;
}

.brand-logo {
  font-size: 2.2rem;
  font-weight: 900;
  color: #8A6935;
  letter-spacing: -1px;
  margin-bottom: 0.5rem;
  display: inline-block;
  background: linear-gradient(135deg, #8A6935, #80612F);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
}

.brand-title {
  font-size: 1.4rem;
  font-weight: 800;
  color: #4A4543;
  margin-bottom: 0.5rem;
}

.brand-subtitle {
  font-size: 0.85rem;
  color: #8F8A88;
  line-height: 1.5;
}

.forgot-link {
  font-size: 0.75rem;
  font-weight: 700;
  color: #80612F;
  text-decoration: underline;
}

.forgot-link:hover {
  color: #8A6935;
}

.form-label {
  font-size: 0.75rem;
  font-weight: 700;
  color: #8A6935;
  letter-spacing: 1px;
  margin-bottom: 0.5rem;
  display: block;
}

.input-group-custom {
  position: relative;
  display: flex;
  align-items: center;
}

.input-group-custom i {
  position: absolute;
  left: 1rem;
  color: #80612F;
  font-size: 1.1rem;
  pointer-events: none;
}

.form-input {
  width: 100%;
  padding: 0.85rem 1rem 0.85rem 2.8rem;
  background-color: #FAF8F6;
  border: 1px solid rgba(196, 164, 108, 0.08);
  border-radius: 12px;
  font-size: 0.9rem;
  color: #4A4543;
  transition: all 0.3s ease;
  outline: none;
}

.form-input:focus {
  background-color: #ffffff;
  border-color: #8A6935;
  box-shadow: 0 0 0 4px rgba(196, 164, 108, 0.06);
}

.alert-custom {
  background-color: #FFF2F0;
  border: 1px solid rgba(220, 53, 69, 0.2);
  color: #DC3545;
  padding: 0.85rem 1rem;
  border-radius: 12px;
  font-size: 0.82rem;
  font-weight: 600;
  display: flex;
  align-items: center;
  gap: 0.5rem;
}

.btn-login-submit {
  width: 100%;
  padding: 1rem;
  background: linear-gradient(135deg, #8A6935, #80612F);
  border: none;
  border-radius: 12px;
  color: #ffffff;
  font-size: 0.85rem;
  font-weight: 800;
  letter-spacing: 1px;
  cursor: pointer;
  transition: all 0.3s ease;
  box-shadow: 0 8px 20px rgba(196, 164, 108, 0.15);
}

.btn-login-submit:hover:not(:disabled) {
  transform: translateY(-2px);
  box-shadow: 0 12px 25px rgba(196, 164, 108, 0.25);
}

.btn-login-submit:active:not(:disabled) {
  transform: translateY(0);
}

.btn-login-submit:disabled {
  opacity: 0.7;
  cursor: not-allowed;
}

/* Animations */
.animate-fade-in {
  animation: fadeIn 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards;
}

.animate-shake {
  animation: shake 0.4s ease-in-out;
}

@keyframes fadeIn {
  from {
    opacity: 0;
    transform: translateY(20px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

@keyframes shake {
  0%, 100% { transform: translateX(0); }
  25% { transform: translateX(-6px); }
  75% { transform: translateX(6px); }
}
</style>
