<template>
  <div class="auth-page">
    <div class="auth-container animate-fade">
      <div class="auth-card">
        <!-- Header -->
        <div class="auth-header">
          <div class="brand-logo">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" style="color: var(--white);">
              <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
              <polyline points="22,6 12,13 2,6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
          </div>
          <h2 class="auth-title">{{ isVerifying ? 'Đang Kích Hoạt...' : 'Xác Thực Tài Khoản' }}</h2>
          
          <div v-if="isVerifying" class="text-center my-5">
            <div class="spinner-border text-primary-color" role="status"></div>
            <p class="text-muted text-sm mt-3">Đang kết nối hệ thống để kích hoạt tài khoản của bạn. Vui lòng đợi...</p>
          </div>
          
          <div v-else>
            <p class="auth-subtitle">
              Chúng tôi đã gửi đường dẫn kích hoạt tài khoản tới email:<br />
              <strong class="text-primary-color">{{ email }}</strong>
            </p>
            
            <div class="email-info-box mt-4 p-4 rounded-4 text-center">
              <i class="bi bi-envelope-check-fill fs-1 text-primary-color d-block mb-2"></i>
              <p class="text-sm text-dark mb-0">Vui lòng mở hộp thư của bạn (hoặc hòm thư Spam/Thư rác) và nhấn vào nút <strong>"Kích hoạt tài khoản"</strong> để hoàn tất.</p>
            </div>
            
            <!-- Resend Code -->
            <div class="auth-footer mt-5">
              <span>Không nhận được email?</span>
              <button 
                class="btn-resend" 
                :disabled="countdown > 0" 
                @click="handleResend"
              >
                {{ countdown > 0 ? `Gửi lại email sau (${countdown}s)` : 'Gửi lại email kích hoạt' }}
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="vi">
import { ref, onMounted, onBeforeUnmount, getCurrentInstance } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import axios from 'axios';

const route = useRoute();
const router = useRouter();
const { proxy } = getCurrentInstance();

const email = ref('');
const isVerifying = ref(false);
const countdown = ref(0);
let timer = null;

// Bắt đầu đếm ngược
const startCountdown = (seconds = 60) => {
  countdown.value = seconds;
  if (timer) clearInterval(timer);
  timer = setInterval(() => {
    if (countdown.value > 0) {
      countdown.value--;
    } else {
      clearInterval(timer);
    }
  }, 1000);
};

// Gọi kích hoạt tài khoản khi click link chứa token
const activateWithToken = async (token) => {
  isVerifying.value = true;
  try {
    const response = await axios.post('http://127.0.0.1:8000/api/activate/hoc-vien', {
      token: token
    });

    if (response.data && response.data.status) {
      proxy.$toast.success(response.data.message || 'Kích hoạt tài khoản thành công!');
      router.push('/login');
    }
  } catch (error) {
    const errMsg = error.response?.data?.message || 'Đường dẫn kích hoạt không hợp lệ hoặc đã hết hạn.';
    proxy.$toast.error(errMsg);
    router.push('/login');
  } finally {
    isVerifying.value = false;
  }
};

// Gọi gửi lại email
const handleResend = async () => {
  if (countdown.value > 0) return;
  try {
    const response = await axios.post('http://127.0.0.1:8000/api/resend-activation/hoc-vien', {
      email: email.value
    });
    if (response.data && response.data.status) {
      proxy.$toast.success('Liên kết kích hoạt mới đã được gửi tới email của bạn!');
      startCountdown(60); // Đếm ngược 60s
    }
  } catch (error) {
    const errMsg = error.response?.data?.message || 'Có lỗi xảy ra khi gửi lại email.';
    proxy.$toast.error(errMsg);
  }
};

onMounted(() => {
  const token = route.query.token;
  if (token) {
    // Trường hợp click từ link email -> kích hoạt ngay lập tức
    activateWithToken(token);
  } else {
    // Trường hợp vừa đăng ký xong -> hiển thị thông tin nhắc kiểm tra hòm thư
    email.value = route.query.email || '';
    if (!email.value) {
      proxy.$toast.warning('Vui lòng đăng ký hoặc đăng nhập tài khoản.');
      router.push('/login');
      return;
    }
    startCountdown(60);
  }
});

onBeforeUnmount(() => {
  if (timer) clearInterval(timer);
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

.text-primary-color {
  color: #8A6935 !important;
}

.email-info-box {
  background-color: #FAF8F6;
  border: 1px dashed rgba(196, 164, 108, 0.15);
  margin-top: 1.5rem;
  text-align: center;
}

.spinner-border {
  width: 3rem;
  height: 3rem;
  border-width: 0.25em;
  color: #8A6935;
  animation: spinner-border .75s linear infinite;
  display: inline-block;
}

@keyframes spinner-border {
  to { transform: rotate(360deg); }
}

.auth-footer {
  margin-top: 2rem;
  text-align: center;
  font-size: 0.92rem;
  color: var(--neutral-dark);
  opacity: 0.8;
  display: flex;
  justify-content: center;
  align-items: center;
  gap: 0.5rem;
}

.btn-resend {
  background: none;
  border: none;
  padding: 0;
  font-family: var(--font-body);
  font-size: 0.92rem;
  font-weight: 700;
  color: var(--primary-color);
  cursor: pointer;
  text-decoration: underline;
}

.btn-resend:disabled {
  color: var(--neutral-dark);
  opacity: 0.5;
  cursor: not-allowed;
  text-decoration: none;
}

/* responsive */
@media (max-width: 576px) {
  .auth-card {
    padding: 2.5rem 1.5rem;
  }
}
</style>
