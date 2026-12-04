<template>
  <div class="auth-page">
    <div class="auth-container animate-fade">
      <div class="auth-card">
        <!-- Logo/Brand Section -->
        <div class="auth-header text-center">
          <div class="brand-logo">
            <span class="logo-text">DACHAIN</span>
          </div>
          <h2 class="auth-title">
            {{ isResetMode ? 'Đặt Lại Mật Khẩu' : 'Khôi Phục Mật Khẩu' }}
          </h2>
          <p class="auth-subtitle">
            {{ isResetMode ? 'Vui lòng nhập mật khẩu mới cho tài khoản của bạn' : 'Nhập email và vai trò của bạn để nhận liên kết khôi phục' }}
          </p>
        </div>

        <!-- Mode 1: Request Reset Link (Forgot Password) -->
        <form v-if="!isResetMode" @submit.prevent="handleRequestLink" class="auth-form mt-4">
          <!-- Email -->
          <div class="form-group mb-4">
            <label for="email">Địa chỉ Email</label>
            <div class="input-wrapper">
              <i class="bi bi-envelope input-icon-bootstrap"></i>
              <input 
                id="email" 
                type="email" 
                placeholder="email@example.com" 
                v-model="forgotForm.email" 
                required 
              />
            </div>
          </div>

          <!-- Role selection -->
          <div class="form-group mb-4">
            <label>Vai trò tài khoản</label>
            <div class="role-selector mt-2">
              <label class="role-option">
                <input type="radio" value="hoc_vien" v-model="forgotForm.role" />
                <span>Học viên</span>
              </label>
              <label class="role-option">
                <input type="radio" value="giang_vien" v-model="forgotForm.role" />
                <span>Giảng viên</span>
              </label>
              <label class="role-option">
                <input type="radio" value="admin" v-model="forgotForm.role" />
                <span>Quản trị viên</span>
              </label>
            </div>
          </div>

          <!-- Submit Button -->
          <button type="submit" class="btn btn-primary btn-auth w-100" :disabled="loading">
            <span v-if="loading" class="spinner-border spinner-border-sm me-2"></span>
            Gửi liên kết khôi phục
          </button>

          <!-- Back to Login -->
          <div class="auth-footer mt-4 text-center">
            <a href="#" @click.prevent="goBackToLogin" class="auth-link">Quay lại đăng nhập</a>
          </div>
        </form>

        <!-- Mode 2: Reset Password with Token -->
        <form v-else @submit.prevent="handleResetPassword" class="auth-form mt-4">
          <!-- New Password -->
          <div class="form-group mb-4">
            <label for="password">Mật khẩu mới</label>
            <div class="input-wrapper">
              <i class="bi bi-shield-lock input-icon-bootstrap"></i>
              <input 
                id="password" 
                type="password" 
                placeholder="Nhập mật khẩu mới (tối thiểu 6 ký tự)" 
                v-model="resetForm.password" 
                required 
              />
            </div>
          </div>

          <!-- Confirm Password -->
          <div class="form-group mb-4">
            <label for="password_confirmation">Xác nhận mật khẩu mới</label>
            <div class="input-wrapper">
              <i class="bi bi-shield-check input-icon-bootstrap"></i>
              <input 
                id="password_confirmation" 
                type="password" 
                placeholder="Nhập lại mật khẩu mới" 
                v-model="resetForm.password_confirmation" 
                required 
              />
            </div>
          </div>

          <!-- Submit Button -->
          <button type="submit" class="btn btn-primary btn-auth w-100" :disabled="loading">
            <span v-if="loading" class="spinner-border spinner-border-sm me-2"></span>
            Cập nhật mật khẩu
          </button>
        </form>
      </div>
    </div>
  </div>
</template>

<script setup lang="vi">
import { ref, onMounted, computed, getCurrentInstance } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import axios from 'axios';

const route = useRoute();
const router = useRouter();
const { proxy } = getCurrentInstance();

const loading = ref(false);
const token = ref('');
const role = ref('');

const isResetMode = computed(() => !!token.value);

const forgotForm = ref({
  email: '',
  role: 'hoc_vien'
});

const resetForm = ref({
  password: '',
  password_confirmation: ''
});

// Quay lại trang đăng nhập tương ứng
const goBackToLogin = () => {
  const currentRole = forgotForm.value.role;
  if (currentRole === 'admin') {
    router.push('/admin/login');
  } else if (currentRole === 'giang_vien') {
    router.push('/giang-vien/login');
  } else {
    router.push('/login');
  }
};

// Gửi link reset
const handleRequestLink = async () => {
  loading.value = true;
  try {
    const response = await axios.post('http://127.0.0.1:8000/api/forgot-password', {
      email: forgotForm.value.email,
      role: forgotForm.value.role
    });

    if (response.data && response.data.status) {
      proxy.$toast.success(response.data.message || 'Gửi liên kết khôi phục thành công! Vui lòng kiểm tra email.');
    }
  } catch (error) {
    const errMsg = error.response?.data?.message || 'Có lỗi xảy ra khi yêu cầu khôi phục mật khẩu.';
    proxy.$toast.error(errMsg);
  } finally {
    loading.value = false;
  }
};

// Cập nhật mật khẩu mới
const handleResetPassword = async () => {
  if (resetForm.value.password.length < 6) {
    proxy.$toast.warning('Mật khẩu mới phải chứa tối thiểu 6 ký tự.');
    return;
  }
  if (resetForm.value.password !== resetForm.value.password_confirmation) {
    proxy.$toast.warning('Mật khẩu nhập lại không trùng khớp.');
    return;
  }

  loading.value = true;
  try {
    const response = await axios.post('http://127.0.0.1:8000/api/reset-password', {
      token: token.value,
      role: role.value,
      mat_khau: resetForm.value.password
    });

    if (response.data && response.data.status) {
      proxy.$toast.success(response.data.message || 'Cập nhật mật khẩu thành công!');
      
      // Chuyển hướng về login theo vai trò
      if (role.value === 'admin') {
        router.push('/admin/login');
      } else if (role.value === 'giang_vien') {
        router.push('/giang-vien/login');
      } else {
        router.push('/login');
      }
    }
  } catch (error) {
    const errMsg = error.response?.data?.message || 'Đường dẫn khôi phục mật khẩu không hợp lệ hoặc đã hết hạn.';
    proxy.$toast.error(errMsg);
  } finally {
    loading.value = false;
  }
};

onMounted(() => {
  token.value = route.query.token || '';
  role.value = route.query.role || '';
});
</script>

<style scoped>
.auth-page {
  min-height: 100vh;
  padding: 4rem 1rem;
  background-color: var(--secondary-color);
  display: flex;
  align-items: center;
  justify-content: center;
  font-family: 'Outfit', sans-serif;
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

.brand-logo {
  width: 55px;
  height: 55px;
  border-radius: 16px;
  background: linear-gradient(135deg, #8A6935 0%, #80612F 100%);
  color: var(--white);
  display: inline-flex;
  align-items: center;
  justify-content: center;
  margin-bottom: 1.2rem;
  box-shadow: 0 8px 16px rgba(196, 164, 108, 0.15);
  font-weight: 900;
  font-size: 1.4rem;
  letter-spacing: -0.5px;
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
  line-height: 1.5;
}

.form-group label {
  font-size: 0.85rem;
  font-weight: 700;
  color: var(--neutral-dark);
  margin-bottom: 0.5rem;
  display: block;
}

.input-wrapper {
  position: relative;
  display: flex;
  align-items: center;
}

.input-icon-bootstrap {
  position: absolute;
  left: 1.2rem;
  color: #80612F;
  font-size: 1.1rem;
}

.input-wrapper input {
  width: 100%;
  padding: 0.85rem 1rem 0.85rem 3rem;
  background-color: #FAF8F6;
  border: 1px solid rgba(196, 164, 108, 0.08);
  border-radius: 12px;
  font-size: 0.92rem;
  color: var(--neutral-dark);
  transition: all 0.3s ease;
  outline: none;
}

.input-wrapper input:focus {
  background-color: var(--white);
  border-color: #8A6935;
  box-shadow: 0 0 0 4px rgba(196, 164, 108, 0.06);
}

.role-selector {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 0.5rem;
}

.role-option {
  position: relative;
  cursor: pointer;
  margin-bottom: 0 !important;
}

.role-option input {
  position: absolute;
  opacity: 0;
  cursor: pointer;
}

.role-option span {
  display: block;
  text-align: center;
  padding: 0.6rem 0.2rem;
  background-color: #FAF8F6;
  border: 1px solid rgba(196, 164, 108, 0.08);
  border-radius: 10px;
  font-size: 0.82rem;
  font-weight: 600;
  color: var(--neutral-dark);
  transition: all 0.2s ease;
  user-select: none;
}

.role-option input:checked + span {
  background-color: #8A6935;
  color: #ffffff;
  border-color: #8A6935;
  box-shadow: 0 4px 10px rgba(196, 164, 108, 0.15);
}

.btn-auth {
  padding: 0.85rem 1.5rem;
  background: linear-gradient(135deg, #8A6935, #80612F);
  border: none;
  border-radius: 12px;
  color: #ffffff;
  font-size: 0.92rem;
  font-weight: 700;
  cursor: pointer;
  transition: all 0.3s ease;
  box-shadow: 0 6px 15px rgba(196, 164, 108, 0.15);
}

.btn-auth:hover:not(:disabled) {
  transform: translateY(-1px);
  box-shadow: 0 8px 20px rgba(196, 164, 108, 0.25);
}

.btn-auth:disabled {
  opacity: 0.7;
  cursor: not-allowed;
}

.auth-footer {
  font-size: 0.88rem;
}

.auth-link {
  color: #8A6935;
  font-weight: 700;
  text-decoration: underline;
  transition: color 0.2s ease;
}

.auth-link:hover {
  color: #80612F;
}

.spinner-border {
  width: 1rem;
  height: 1rem;
  border-width: 0.15em;
  animation: spinner-border .75s linear infinite;
  display: inline-block;
  vertical-align: middle;
}

@keyframes spinner-border {
  to { transform: rotate(360deg); }
}

@media (max-width: 576px) {
  .auth-card {
    padding: 2.5rem 1.5rem;
  }
}
</style>
