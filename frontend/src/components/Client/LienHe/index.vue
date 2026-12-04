<template>
  <div class="contact-page">
    <div class="container">
      <!-- HEADER INTRO -->
      <section class="contact-intro">
        <h1 class="intro-title text-center">Liên hệ với chúng tôi</h1>
        <p class="intro-desc text-center">
          Chúng tôi luôn sẵn lòng lắng nghe và đồng hành cùng bạn trên con đường học tập.
        </p>
      </section>

      <!-- TWO COLUMNS SECTION -->
      <section class="contact-grid-section">
        <div class="contact-grid">
          <!-- Left: Contact Info Card -->
          <div class="info-card animate-fade">
            <h2 class="card-title">Thông tin liên hệ</h2>
            
            <div class="info-list">
              <!-- Item 1: Dia Chi -->
              <div class="info-item">
                <div class="icon-box">
                  <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M12 2C8.13 2 5 5.13 5 9C5 14.25 12 22 12 22C12 22 19 14.25 19 9C19 5.13 15.87 2 12 2ZM12 11.5C10.62 11.5 9.5 10.38 9.5 9C9.5 7.62 10.62 6.5 12 6.5C13.38 6.5 14.5 7.62 14.5 9C14.5 10.38 13.38 11.5 12 11.5Z" fill="currentColor"/>
                  </svg>
                </div>
                <div class="item-text">
                  <span class="item-label">ĐỊA CHỈ</span>
                  <span class="item-value">123 Đường Hạnh Phúc, Quận 1, TP. HCM</span>
                </div>
              </div>

              <!-- Item 2: Hotline -->
              <div class="info-item">
                <div class="icon-box">
                  <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M22 16.92V19.92C22.0011 20.1985 21.9441 20.4741 21.8325 20.7294C21.721 20.9846 21.5573 21.2137 21.352 21.4018C21.1468 21.59 20.9046 21.7331 20.6407 21.8219C20.3768 21.9108 20.0974 21.9436 19.82 21.918C16.7909 21.5886 13.8821 20.551 11.34 18.89C8.96917 17.3486 6.9535 15.333 5.412 12.96C3.74411 10.4079 2.70546 7.4874 2.38 4.44C2.35448 4.1627 2.38719 3.88339 2.47603 3.61955C2.56488 3.3557 2.70802 3.11363 2.89613 2.90829C3.08424 2.70295 3.31327 2.53902 3.56828 2.42718C3.82329 2.31534 4.09882 2.25816 4.38 2.26H7.38C7.8737 2.25488 8.35123 2.44199 8.71 2.78C9.06877 3.11801 9.27712 3.58244 9.29 4.07C9.31174 4.96813 9.46777 5.85686 9.755 6.72C9.89274 7.13204 9.9056 7.57508 9.79192 7.9942C9.67824 8.41331 9.44265 8.79159 9.115 9.08L7.845 10.35C9.27838 12.8718 11.3782 14.9716 13.9 16.4L15.17 15.13C15.4584 14.8024 15.8367 14.5668 16.2558 14.4531C16.6749 14.3394 17.118 14.3523 17.53 14.49C18.3931 14.7772 19.2819 14.9333 20.18 14.955C20.6723 14.9686 21.1405 15.1812 21.4848 15.5467C21.8292 15.9122 22.022 16.3989 22 16.92Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                  </svg>
                </div>
                <div class="item-text">
                  <span class="item-label">HOTLINE</span>
                  <span class="item-value">1800 1234</span>
                </div>
              </div>

              <!-- Item 3: Email -->
              <div class="info-item">
                <div class="icon-box">
                  <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M4 4H20C21.1 4 22 4.9 22 6V18C22 19.1 21.1 20 20 20H4C2.9 20 2 19.1 2 18V6C2 4.9 2.9 4 4 4Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M22 6L12 13L2 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                  </svg>
                </div>
                <div class="item-text">
                  <span class="item-label">EMAIL</span>
                  <span class="item-value">hello@sas.edu.vn</span>
                </div>
              </div>

              <!-- Item 4: Gio Lam Viec -->
              <div class="info-item">
                <div class="icon-box">
                  <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2"/>
                    <polyline points="12 6 12 12 16 14" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                  </svg>
                </div>
                <div class="item-text">
                  <span class="item-label">GIỜ LÀM VIỆC</span>
                  <span class="item-value">8:00 - 21:00 hàng ngày</span>
                </div>
              </div>
            </div>
          </div>

          <!-- Right: Send Message Form Card -->
          <div class="form-card animate-fade">
            <h2 class="card-title">Gửi lời nhắn</h2>
            
            <form @submit.prevent="handleSubmit" class="message-form">
              <div class="form-group">
                <label class="form-label-text">Họ tên</label>
                <input 
                  type="text" 
                  placeholder="Nhập họ và tên của bạn" 
                  v-model="form.name" 
                  required 
                  class="form-input-field"
                />
              </div>

              <div class="form-row">
                <div class="form-group">
                  <label class="form-label-text">Số điện thoại</label>
                  <input 
                    type="tel" 
                    placeholder="Nhập số điện thoại" 
                    v-model="form.phone" 
                    required 
                    class="form-input-field"
                  />
                </div>
                <div class="form-group">
                  <label class="form-label-text">Email</label>
                  <input 
                    type="email" 
                    placeholder="Nhập địa chỉ email" 
                    v-model="form.email" 
                    required 
                    class="form-input-field"
                  />
                </div>
              </div>

              <div class="form-group">
                <label class="form-label-text">Nội dung tin nhắn</label>
                <textarea 
                  placeholder="Bạn muốn chúng tôi hỗ trợ điều gì?" 
                  v-model="form.message" 
                  required 
                  rows="4"
                  class="form-textarea-field"
                ></textarea>
              </div>

              <button type="submit" class="btn btn-primary btn-submit">
                Gửi tin nhắn 
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M22 2L11 13" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                  <path d="M22 2L15 22L11 13L2 9L22 2Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
              </button>
            </form>
          </div>
        </div>
      </section>

      <!-- MAP BOX SECTION -->
      <section class="map-section">
        <div class="map-container" :style="{ backgroundImage: 'url(/map.png)' }">
          <!-- Central Marker Card -->
          <div class="map-marker-card">
            <div class="marker-dot">
              <svg width="22" height="22" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M12 2C8.13 2 5 5.13 5 9C5 14.25 12 22 12 22C12 22 19 14.25 19 9C19 5.13 15.87 2 12 2Z" fill="currentColor"/>
              </svg>
            </div>
            <div class="marker-info">
              <span class="marker-name">DACHAIN Center</span>
              <span class="marker-desc">Quận 1, TP. HCM</span>
            </div>
          </div>
        </div>
      </section>
    </div>
  </div>
</template>

<script setup lang="vi">
import { ref } from 'vue';

const form = ref({
  name: '',
  phone: '',
  email: '',
  message: ''
});

const handleSubmit = () => {
  // Giả lập gửi form
  alert(`Cảm ơn ${form.value.name}! Lời nhắn của bạn đã được gửi đi thành công.`);
  // Reset dữ liệu form
  form.value = {
    name: '',
    phone: '',
    email: '',
    message: ''
  };
};
</script>

<style scoped>
.contact-page {
  padding: 4rem 0 6rem 0;
  background-color: var(--secondary-color);
}

.container {
  max-width: 1200px;
  margin: 0 auto;
  padding: 0 2rem;
}

/* INTRO SECTION */
.contact-intro {
  margin-bottom: 4rem;
}

.intro-title {
  font-family: var(--font-heading);
  font-size: 3.2rem;
  font-weight: 800;
  color: var(--primary-color);
  margin-bottom: 1rem;
  letter-spacing: -1px;
}

.intro-desc {
  font-size: 1.05rem;
  color: var(--neutral-dark);
  opacity: 0.8;
  max-width: 600px;
  margin: 0 auto;
  line-height: 1.7;
}

.text-center {
  text-align: center;
}

/* GRID LAYOUT */
.contact-grid-section {
  margin-bottom: 4rem;
}

.contact-grid {
  display: grid;
  grid-template-columns: 1fr 1.3fr;
  gap: 3rem;
  align-items: stretch;
}

/* CARDS */
.info-card, .form-card {
  background-color: var(--white);
  border-radius: 24px;
  padding: 3.5rem 3rem;
  box-shadow: 0 12px 30px rgba(74, 69, 67, 0.02);
  border: 1px solid rgba(196, 164, 108, 0.02);
}

.card-title {
  font-family: var(--font-heading);
  font-size: 1.8rem;
  font-weight: 700;
  color: var(--neutral-dark);
  margin-bottom: 2.5rem;
}

/* INFO LIST */
.info-list {
  display: flex;
  flex-direction: column;
  gap: 2rem;
}

.info-item {
  display: flex;
  align-items: center;
  gap: 1.2rem;
}

.icon-box {
  background-color: var(--neutral-light);
  color: var(--primary-color);
  width: 44px;
  height: 44px;
  border-radius: 12px;
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
  transition: all 0.3s ease;
}

.info-item:hover .icon-box {
  background-color: var(--primary-color);
  color: var(--white);
  transform: scale(1.05);
}

.item-text {
  display: flex;
  flex-direction: column;
}

.item-label {
  font-family: var(--font-heading);
  font-size: 0.75rem;
  font-weight: 700;
  letter-spacing: 1px;
  color: var(--primary-color);
  margin-bottom: 0.3rem;
}

.item-value {
  font-size: 0.95rem;
  color: var(--neutral-dark);
  opacity: 0.9;
  font-weight: 500;
}

/* FORM FIELDS */
.message-form {
  display: flex;
  flex-direction: column;
  gap: 1.5rem;
}

.form-row {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 1.5rem;
}

.form-group {
  display: flex;
  flex-direction: column;
  gap: 0.5rem;
}

.form-label-text {
  font-size: 0.88rem;
  font-weight: 600;
  color: var(--neutral-dark);
  opacity: 0.8;
}

.form-input-field, .form-textarea-field {
  width: 100%;
  padding: 0.9rem 1.2rem;
  border-radius: 12px;
  border: 1px solid rgba(74, 69, 67, 0.12);
  background-color: var(--secondary-color);
  font-family: var(--font-body);
  font-size: 0.92rem;
  color: var(--neutral-dark);
  outline: none;
  transition: all 0.3s ease;
}

.form-textarea-field {
  resize: vertical;
}

.form-input-field:focus, .form-textarea-field:focus {
  border-color: var(--primary-color);
  background-color: var(--white);
  box-shadow: 0 4px 15px rgba(196, 164, 108, 0.05);
}

.btn-submit {
  align-self: flex-start;
  padding: 0.9rem 2rem;
  font-size: 0.95rem;
}

/* MAP SECTION */
.map-section {
  width: 100%;
  overflow: hidden;
  border-radius: 24px;
}

.map-container {
  height: 380px;
  width: 100%;
  background-size: cover;
  background-position: center;
  position: relative;
  display: flex;
  align-items: center;
  justify-content: center;
  box-shadow: 0 10px 30px rgba(74, 69, 67, 0.03);
}

/* Custom Marker Card Overlay */
.map-marker-card {
  background-color: var(--white);
  padding: 0.8rem 1.5rem;
  border-radius: 14px;
  box-shadow: 0 10px 25px rgba(196, 164, 108, 0.12);
  border: 1px solid rgba(196, 164, 108, 0.04);
  display: flex;
  align-items: center;
  gap: 0.8rem;
  animation: markerFloat 4s ease-in-out infinite;
  cursor: pointer;
  transition: transform 0.3s ease;
}

.map-marker-card:hover {
  transform: scale(1.05);
}

.marker-dot {
  color: var(--primary-color);
  display: flex;
  align-items: center;
}

.marker-info {
  display: flex;
  flex-direction: column;
}

.marker-name {
  font-family: var(--font-heading);
  font-weight: 700;
  font-size: 0.95rem;
  color: var(--neutral-dark);
}

.marker-desc {
  font-size: 0.8rem;
  color: var(--neutral-dark);
  opacity: 0.7;
}

@keyframes markerFloat {
  0%, 100% { transform: translateY(0); }
  50% { transform: translateY(-6px); }
}

/* RESPONSIVE */
@media (max-width: 1024px) {
  .contact-grid {
    grid-template-columns: 1fr;
    gap: 2.5rem;
  }
}

@media (max-width: 768px) {
  .intro-title {
    font-size: 2.5rem;
  }
  .form-row {
    grid-template-columns: 1fr;
    gap: 1.5rem;
  }
  .info-card, .form-card {
    padding: 2.5rem 1.8rem;
  }
  .map-container {
    height: 300px;
  }
}
</style>
