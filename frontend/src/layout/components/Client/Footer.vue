<template>
  <footer class="main-footer" id="contact">
    <div class="footer-container">
      <div class="footer-brand">
        <span class="logo">DACHAIN</span>
      </div>

      <div class="footer-links">
        <a href="#" class="footer-link">Chính sách bảo mật</a>
        <a href="#" class="footer-link">Điều khoản sử dụng</a>
        <a href="#" class="footer-link">Tuyển sinh</a>
        <a href="#" class="footer-link">Liên hệ</a>
      </div>

      <div class="footer-copyright">
        © 2026 DACHAIN. All rights reserved.
      </div>
    </div>
  </footer>
</template>

<script setup lang="vi">
// Composition API
const componentName = 'Footer';
</script>

<style scoped>
.logo {
  font-family: var(--font-heading);
  font-size: 1.5rem;
  font-weight: 500;
  letter-spacing: -0.04em;
  color: var(--primary-color);
}

.main-footer {
  border-top: 1px solid rgba(241, 240, 236, 0.16);
  background: #10100F;
  padding: 3rem 0;
  margin-top: 0;
}

.footer-container {
  max-width: 1320px;
  margin: 0 auto;
  padding: 0 2rem;
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  justify-content: space-between;
  gap: 1.5rem;
}

.footer-links {
  display: flex;
  gap: 2rem;
}

.footer-link {
  font-size: 0.85rem;
  color: rgba(241, 240, 236, 0.62);
  opacity: 0.9;
}

.footer-link:hover {
  opacity: 1;
  color: var(--primary-color);
}

.footer-copyright {
  font-size: 0.85rem;
  color: rgba(241, 240, 236, 0.42);
}

@media (max-width: 768px) {
  .footer-container {
    flex-direction: column;
    text-align: center;
    gap: 2rem;
  }

  .footer-links {
    flex-direction: column;
    gap: 1rem;
  }
}
</style>
