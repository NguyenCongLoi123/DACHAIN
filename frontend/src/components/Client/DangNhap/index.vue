<template>
  <div class="auth-page">
    <div class="auth-container animate-fade">
      <div class="auth-card">
        <!-- Logo/Brand Section -->
        <div class="auth-header">
          <div class="brand-logo">
            <span class="logo-text">DACHAIN</span>
          </div>
          <h2 class="auth-title">Đăng Nhập</h2>
          <p class="auth-subtitle">Chào mừng bạn quay trở lại với DACHAIN</p>
        </div>

        <!-- Login Form -->
        <form @submit.prevent="handleLogin" class="auth-form">
          <!-- Email -->
          <div class="form-group">
            <label for="email">Địa chỉ Email</label>
            <div class="input-wrapper">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="input-icon">
                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                <polyline points="22,6 12,13 2,6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
              </svg>
              <input 
                id="email" 
                type="email" 
                placeholder="email@example.com" 
                v-model="form.email" 
                required 
              />
            </div>
          </div>

          <!-- Password -->
          <div class="form-group">
            <div class="label-row">
              <label for="password">Mật khẩu</label>
              <router-link to="/reset-password" class="forgot-link">Quên mật khẩu?</router-link>
            </div>
            <div class="input-wrapper">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="input-icon">
                <rect x="3" y="11" width="18" height="11" rx="2" ry="2" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M7 11V7a5 5 0 0 1 10 0v4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
              </svg>
              <input 
                id="password" 
                type="password" 
                placeholder="Nhập mật khẩu" 
                v-model="form.password" 
                required 
              />
            </div>
          </div>

          <!-- Submit Button -->
          <button type="submit" class="btn btn-primary btn-auth">
            Đăng nhập
          </button>
        </form>

        <!-- Footer Link -->
        <div class="auth-footer">
          <span>Chưa có tài khoản?</span>
          <router-link to="/register" class="auth-link">Đăng ký ngay</router-link>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="vi">
import { ref, getCurrentInstance } from 'vue';
import { useRouter } from 'vue-router';
import axios from 'axios';
import { authStoreHocVien } from '../../../core/authStoreHocVien';

const router = useRouter();
const { proxy } = getCurrentInstance();

const form = ref({
  email: '',
  password: ''
});

const handleLogin = async () => {
  try {
    const response = await axios.post('http://127.0.0.1:8000/api/login/hoc-vien', {
      email: form.value.email,
      mat_khau: form.value.password
    });

    if (response.data) {
      if (response.data.status) {
        proxy.$toast.success(response.data.message || 'Đăng nhập thành công!');
        // Lưu token và user info
        localStorage.setItem('hoc_vien_token', response.data.data.token);
        localStorage.setItem('user', JSON.stringify(response.data.data.user));
        localStorage.setItem('role', response.data.data.role);
        
        // Cập nhật store trung tâm phản ứng thời gian thực
        authStoreHocVien.updateUser(response.data.data.user);
        
        router.push('/');
      } else if (response.data.is_active === false) {
        // Tài khoản chưa kích hoạt
        proxy.$toast.warning(response.data.message || 'Tài khoản chưa được kích hoạt.');
        router.push({
          path: '/kich-hoat-tai-khoan',
          query: { email: response.data.email }
        });
      } else {
        proxy.$toast.error(response.data.message || 'Email hoặc mật khẩu không chính xác.');
      }
    }
  } catch (error) {
    const errMsg = error.response?.data?.message || 'Đăng nhập thất bại. Vui lòng kiểm tra lại thông tin.';
    proxy.$toast.error(errMsg);
  }
};
</script>

<style scoped>
.auth-page {
  min-height: 100vh;
  padding: 4rem 1rem;
  background-color: var(--secondary-color);
  display: flex;
  align-items: center;
  justify-content: center;
}

.auth-container {
  width: 100%;
  max-width: 480px;
}

.auth-card {
  background-color: var(--white);
  border-radius: 28px;
  padding: 3.5rem 2.5rem;
  box-shadow: 0 15px 35px rgba(74, 69, 67, 0.04);
  border: 1px solid rgba(196, 164, 108, 0.02);
}

.auth-header {
  text-align: center;
  margin-bottom: 2.5rem;
}

.brand-logo {
  width: 55px;
  height: 55px;
  border-radius: 16px;
  background-color: var(--primary-color);
  color: var(--white);
  display: inline-flex;
  align-items: center;
  justify-content: center;
  margin-bottom: 1.2rem;
  box-shadow: 0 8px 16px rgba(196, 164, 108, 0.15);
}

.logo-text {
  font-family: var(--font-heading);
  font-weight: 800;
  font-size: 1.35rem;
  letter-spacing: -1px;
}

.auth-title {
  font-family: var(--font-heading);
  font-size: 1.8rem;
  font-weight: 800;
  color: var(--neutral-dark);
  margin-bottom: 0.5rem;
}

.auth-subtitle {
  font-size: 0.92rem;
  color: var(--neutral-dark);
  opacity: 0.6;
}

.auth-form {
  display: flex;
  flex-direction: column;
  gap: 1.5rem;
}

.form-group {
  display: flex;
  flex-direction: column;
  gap: 0.5rem;
}

.label-row {
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.forgot-link {
  font-size: 0.8rem;
  font-weight: 600;
  color: var(--primary-color);
}

.forgot-link:hover {
  text-decoration: underline;
}

.form-group label {
  font-family: var(--font-heading);
  font-size: 0.85rem;
  font-weight: 700;
  color: var(--neutral-dark);
  opacity: 0.85;
}

.input-wrapper {
  position: relative;
  display: flex;
  align-items: center;
}

.input-icon {
  position: absolute;
  left: 1.2rem;
  color: var(--neutral-dark);
  opacity: 0.4;
  pointer-events: none;
}

.input-wrapper input {
  width: 100%;
  padding: 0.85rem 1rem 0.85rem 3rem;
  border-radius: 16px;
  border: 1px solid rgba(74, 69, 67, 0.15);
  background-color: var(--secondary-color);
  font-family: var(--font-body);
  font-size: 0.95rem;
  color: var(--neutral-dark);
  outline: none;
  transition: all 0.3s ease;
}

.input-wrapper input:focus {
  border-color: var(--primary-color);
  background-color: var(--white);
  box-shadow: 0 4px 15px rgba(196, 164, 108, 0.05);
}

.btn-auth {
  width: 100%;
  padding: 1rem;
  border-radius: 16px;
  font-size: 1rem;
  margin-top: 1rem;
}

.auth-footer {
  margin-top: 2rem;
  text-align: center;
  font-size: 0.92rem;
  color: var(--neutral-dark);
  opacity: 0.8;
}

.auth-link {
  font-weight: 700;
  color: var(--primary-color);
  margin-left: 0.3rem;
}

.auth-link:hover {
  text-decoration: underline;
}

/* responsive */
@media (max-width: 576px) {
  .auth-card {
    padding: 2.5rem 1.5rem;
  }
}
</style>
