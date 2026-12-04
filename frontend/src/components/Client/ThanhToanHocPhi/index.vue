<template>
  <div class="payment-tuition container py-5">
    <div class="page-header mb-5 text-center">
      <h3 class="fw-800 text-primary-color mb-2" style="font-weight: bold;">Thanh Toán Học Phí</h3>
      <p class="text-muted mb-0">Hệ thống hỗ trợ thanh toán trực tiếp qua ngân hàng hoặc thanh toán sau.</p>
    </div>

    <div v-if="loading" class="text-center py-5">
      <div class="spinner-border text-primary-color" role="status"></div>
      <p class="text-muted text-sm mt-3">Đang tải thông tin hóa đơn...</p>
    </div>

    <div v-else-if="!payment" class="text-center py-5 text-muted">
      <i class="bi bi-exclamation-circle fs-2 d-block mb-3"></i>
      Không tìm thấy thông tin hóa đơn thanh toán hợp lệ.
      <button class="btn btn-primary-theme btn-sm mt-3 px-4" @click="goHome">Về trang chủ</button>
    </div>

    <div v-else class="row g-4 justify-content-center">
      <!-- Cột 1: Lựa chọn thanh toán -->
      <div class="col-lg-5">
        <div class="card-custom border bg-white p-4 mb-4 height-full d-flex flex-column justify-content-between">
          <div>
            <h5 class="fw-800 text-primary-color border-bottom pb-3 mb-4">
              <i class="bi bi-cash-coin me-2"></i>Tóm tắt hóa đơn
            </h5>

            <div class="info-item-box mb-3 text-sm">
              <span class="info-label">Khóa học đăng ký</span>
              <strong class="info-val text-dark">{{ payment.ten_khoa }}</strong>
            </div>

            <div class="info-item-box mb-3 text-sm">
              <span class="info-label">Mã thanh toán hóa đơn</span>
              <strong class="info-val text-terracotta font-monospace">{{ payment.id_thanh_toan }}</strong>
            </div>

            <div class="info-item-box mb-4 text-sm bg-light">
              <span class="info-label text-muted">Tổng học phí cần nộp</span>
              <h3 class="fw-800 text-primary-color mb-0 mt-1">{{ formatPrice(payment.so_tien) }} đ</h3>
            </div>

            <div class="alert alert-warning border-0 rounded-4 p-3 mb-4 small">
              <div class="d-flex">
                <i class="bi bi-exclamation-triangle-fill me-2 fs-5 text-warning-color"></i>
                <div>
                  <strong>Chú ý:</strong> Nội dung chuyển khoản phải ghi đúng mã để hệ thống đối soát tự động:
                  <span class="d-block font-monospace fw-800 mt-1 text-base text-terracotta bg-white p-2 border rounded border-warning-subtle text-center">
                    TTHP{{ payment.id_thanh_toan.replace('_', '') }}
                  </span>
                </div>
              </div>
            </div>
          </div>

          <div class="d-flex flex-column gap-3 mt-4">
            <button class="btn btn-primary-theme py-2.5 fw-800 text-sm" :disabled="checking" @click="checkPaymentNow">
              <span v-if="checking" class="spinner-border spinner-border-sm me-2"></span>
              <i class="bi bi-arrow-repeat me-1"></i> Kiểm tra giao dịch tự động
            </button>
            
            <button class="btn btn-light border rounded-pill py-2.5 fw-800 text-sm" @click="payLater">
              <i class="bi bi-clock-history me-1"></i> Thanh toán sau
            </button>

            <button class="btn btn-outline-danger border rounded-pill py-2.5 fw-800 text-sm mt-2" data-bs-toggle="modal" data-bs-target="#cancelConfirmModal" :disabled="cancelling">
              <span v-if="cancelling" class="spinner-border spinner-border-sm me-2"></span>
              <i class="bi bi-x-circle me-1"></i> Hủy đăng ký khóa học
            </button>
          </div>
        </div>
      </div>

      <!-- Cột 2: Mã chuyển khoản QR VietQR -->
      <div class="col-lg-5">
        <div class="card-custom border bg-white p-4 text-center">
          <h5 class="fw-800 text-primary-color border-bottom pb-3 mb-4 text-start">
            <i class="bi bi-qr-code-scan me-2"></i>Quét mã QR để chuyển khoản
          </h5>

          <div class="qr-wrapper p-3 bg-light rounded-4 border border-dashed mb-3 d-inline-block mx-auto">
            <img :src="qrCodeUrl" alt="VietQR BIDV" class="qr-image shadow-sm border bg-white" />
          </div>

          <div class="text-sm text-start bg-light p-3 rounded-4 border">
            <div class="d-flex justify-content-between mb-2">
              <span class="text-muted fw-600">Ngân hàng thụ hưởng:</span>
              <strong class="text-dark">Ngân hàng Thương mại Cổ phần Á Châu</strong>
            </div>
            <div class="d-flex justify-content-between mb-2">
              <span class="text-muted fw-600">Số tài khoản:</span>
              <strong class="text-dark font-monospace">29299641</strong>
            </div>
            <div class="d-flex justify-content-between mb-2">
              <span class="text-muted fw-600">Chủ tài khoản:</span>
              <strong class="text-dark">NGUYEN CONG LOI</strong>
            </div>
            <div class="d-flex justify-content-between">
              <span class="text-muted fw-600">Số tiền:</span>
              <strong class="text-primary-color fw-800">{{ formatPrice(payment.so_tien) }} đ</strong>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Modal xác nhận hủy đăng ký -->
    <Teleport to="body">
      <div class="modal fade" id="cancelConfirmModal" tabindex="-1" aria-labelledby="cancelConfirmModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
          <div class="modal-header border-0 pb-0">
            <h5 class="modal-title fw-800 text-primary-color" id="cancelConfirmModalLabel">Xác nhận hủy đăng ký</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body py-3 text-start">
            <p class="mb-0 text-muted">Bạn có chắc chắn muốn hủy đăng ký khóa học này không? Mọi thông tin hóa đơn và đăng ký của bạn sẽ bị xóa khỏi hệ thống.</p>
          </div>
          <div class="modal-footer border-0 pt-0">
            <button type="button" class="btn btn-light rounded-pill px-3 text-sm fw-600" data-bs-dismiss="modal">Giữ lại</button>
            <button type="button" class="btn btn-danger-theme rounded-pill px-3 text-sm fw-600" :disabled="cancelling" @click="confirmCancel">
              <span v-if="cancelling" class="spinner-border spinner-border-sm me-2"></span>
              Xác nhận hủy
            </button>
          </div>
        </div>
      </div>
    </div>
    </Teleport>
  </div>
</template>

<script setup lang="vi">
import { ref, computed, onMounted, getCurrentInstance, onUnmounted } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import baseRequestHocVien from '../../../core/baseRequestHocVien';

const route = useRoute();
const router = useRouter();
const { proxy } = getCurrentInstance();

const loading = ref(true);
const checking = ref(false);
const cancelling = ref(false);
const payment = ref(null);
let intervalId = null;

const formatPrice = (val) => {
  return new Intl.NumberFormat('vi-VN').format(val);
};

const qrCodeUrl = computed(() => {
  if (!payment.value) return '';
  const amount = Math.round(payment.value.so_tien);
  const addInfo = `TTHP${payment.value.id_thanh_toan.replace('_', '')}`;
  return `https://img.vietqr.io/image/acb-29299641-compact2.png?accountNumber=29299641&accountName=NGUYEN%20CONG%20LOI&amount=${amount}&addInfo=${addInfo}`;
});

const goHome = () => {
  router.push('/');
};

const loadPaymentDetails = async () => {
  loading.value = true;
  const idThanhToan = route.query.id_thanh_toan;
  if (!idThanhToan) {
    proxy.$toast.error('Thiếu mã thanh toán.');
    loading.value = false;
    return;
  }

  try {
    const res = await baseRequestHocVien.get('client/hoa-don/get-data');
    if (res.data && res.data.status) {
      const list = res.data.data || [];
      const match = list.find(item => item.id_thanh_toan === idThanhToan);
      if (match) {
        payment.value = match;
        // Nếu đã thanh toán thành công, chuyển thẳng về trang cá nhân
        if (match.trang_thai_thanh_toan === 1) {
          proxy.$toast.success('Hóa đơn này đã được thanh toán thành công.');
          router.push('/hoc-vien/setting?tab=history');
        }
      } else {
        proxy.$toast.error('Không tìm thấy thông tin hóa đơn.');
      }
    }
  } catch (error) {
    console.error('Lỗi khi tải hóa đơn:', error);
    proxy.$toast.error('Không thể lấy thông tin hóa đơn thanh toán.');
  } finally {
    loading.value = false;
  }
};

const checkPaymentNow = async () => {
  checking.value = true;
  try {
    const res = await baseRequestHocVien.post('client/hoa-don/auto-check');
    if (res.data) {
      if (res.data.status) {
        if (res.data.updated) {
          proxy.$toast.success('Giao dịch đã được hệ thống ghi nhận thành công! Chào mừng bạn tham gia khóa học.');
          clearInterval(intervalId);
          router.push('/hoc-vien/setting?tab=history');
        } else {
          proxy.$toast.info('Hệ thống chưa tìm thấy giao dịch chuyển khoản mới của bạn. Vui lòng đợi trong giây lát hoặc kiểm tra lại thông tin chuyển khoản.');
        }
      } else {
        proxy.$toast.warning(res.data.message || 'Máy chủ đối soát ngân hàng đang bận. Vui lòng thử lại sau.');
      }
    }
  } catch (error) {
    console.error('Lỗi đối soát thanh toán:', error);
    proxy.$toast.error('Gặp lỗi khi quét giao dịch ngân hàng.');
  } finally {
    checking.value = false;
  }
};

const payLater = () => {
  proxy.$toast.warning('Bạn đã chọn thanh toán sau. LƯU Ý: Nếu không hoàn tất thanh toán học phí trong vòng 10 ngày kể từ ngày đăng ký, khóa học của bạn sẽ tự động bị hủy.');
  router.push('/hoc-vien/setting?tab=history');
};

const confirmCancel = async () => {
  cancelling.value = true;
  try {
    const res = await baseRequestHocVien.post('client/hoa-don/huy-dang-ky', {
      id_dang_ky: payment.value.id_dang_ky
    });
    if (res.data && res.data.status) {
      proxy.$toast.success('Đã hủy đăng ký khóa học thành công.');
      const closeBtn = document.querySelector('#cancelConfirmModal .btn-close');
      if (closeBtn) {
        closeBtn.click();
      }
      router.push('/khoa-hoc');
    } else {
      proxy.$toast.error('Hủy đăng ký thất bại.');
    }
  } catch (error) {
    console.error('Lỗi hủy đăng ký:', error);
    proxy.$toast.error('Không thể thực hiện hủy đăng ký vào lúc này.');
  } finally {
    cancelling.value = false;
  }
};

onMounted(() => {
  loadPaymentDetails();
  // Tự động kiểm tra giao dịch mỗi 10 giây
  intervalId = setInterval(() => {
    if (payment.value && !checking.value) {
      checkPaymentNow();
    }
  }, 20000);
});

onUnmounted(() => {
  if (intervalId) {
    clearInterval(intervalId);
  }
});
</script>

<style scoped>
.payment-tuition {
  max-width: 1000px;
}
.text-primary-color {
  color: #8A6935;
}
.text-warning-color {
  color: #a8731d;
}
.text-terracotta {
  color: #8A6935;
}
.btn-primary-theme {
  background: #8A6935;
  color: white;
  border: none;
  border-radius: 20px;
  transition: all 0.2s ease;
  box-shadow: 0 4px 12px rgba(196, 164, 108, 0.15);
}
.btn-primary-theme:hover:not(:disabled) {
  background: #752E28;
  transform: translateY(-1px);
}
.card-custom {
  border-radius: 20px;
  box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
}
.info-item-box {
  background: #FCFAF8;
  border: 1px solid #EBE2D6;
  border-radius: 12px;
  padding: 12px 16px;
}
.info-label {
  display: block;
  font-size: 11px;
  text-transform: uppercase;
  color: #8B8582;
  font-weight: 700;
  margin-bottom: 2px;
}
.info-val {
  font-size: 14px;
}
.qr-wrapper {
  background: #FAF8F6;
  border: 2px dashed #EBE2D6;
}
.qr-image {
  width: 250px;
  height: 250px;
  object-fit: contain;
  border-radius: 12px;
}
.height-full {
  height: 100%;
}
.btn-danger-theme {
  background: #dc3545;
  color: white;
  border: none;
  border-radius: 20px;
  transition: all 0.2s ease;
  box-shadow: 0 4px 12px rgba(220, 53, 69, 0.15);
}
.btn-danger-theme:hover:not(:disabled) {
  background: #bb2d3b;
  transform: translateY(-1px);
}
</style>
