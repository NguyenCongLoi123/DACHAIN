<template>
    <div class="modal fade" id="modalQR" tabindex="-1" ref="modalQREle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 24px;">
                <div class="modal-header border-0 text-white p-4" style="border-radius: 24px 24px 0 0; background-color: #8A6935 !important;">
                    <h5 class="modal-title fw-800"><i class="bi bi-qr-code-scan me-2"></i>Mã QR Xác thực Chứng chỉ</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-5 text-center bg-light-subtle">
                    <div v-if="item" class="qr-wrapper shadow-lg p-3 bg-white d-inline-block rounded-4 mb-4">
                        <img :src="'https://api.qrserver.com/v1/create-qr-code/?size=250x250&data=' + encodeURIComponent(getVerifyUrl(item))"
                             alt="QR Code" width="250" height="250" class="img-fluid rounded-3" />
                    </div>
                    
                    <div v-if="item" class="info-box text-start p-3 border rounded-3 bg-white mb-4">
                        <h6 class="fw-800 text-uppercase small text-muted mb-2">Thông tin chứng chỉ</h6>
                        <div class="d-flex justify-content-between mb-1">
                            <span class="text-muted">Token ID:</span>
                            <span class="fw-800 text-dark">#{{ item.token_id }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-1">
                            <span class="text-muted">Học viên:</span>
                            <span class="fw-800 text-dark text-truncate ms-2" style="max-width: 200px;">{{ getTenSinhVien(item) }}</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Khóa học:</span>
                            <span class="fw-800 text-dark text-truncate ms-2" style="max-width: 200px;">{{ getTenKhoaHoc(item) }}</span>
                        </div>
                    </div>

                    <div class="action-hint alert alert-info border-0 rounded-4 py-3 shadow-sm">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-info-circle-fill me-2 fs-4 text-info"></i>
                            <div class="text-start small">
                                <strong>Xác thực bằng cấp:</strong> Quét mã này để xem bằng chứng xác thực trực tiếp trên Blockchain Sepolia Testnet.
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 pt-0 bg-light-subtle" style="border-radius: 0 0 24px 24px">
                    <button type="button" class="btn btn-secondary flex-fill py-2 fw-700 rounded-pill" data-bs-dismiss="modal">Đóng</button>
                    <a :href="getVerifyUrl(item)" target="_blank" class="btn btn-rose flex-fill py-2 fw-700 rounded-pill shadow-sm">
                        <i class="bi bi-box-arrow-up-right me-1"></i> Kiểm tra Online
                    </a>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    name: "ModalQR",
    props: {
        item: {
            type: Object,
            default: null
        }
    },
    data() {
        return {
            instance: null
        };
    },
    mounted() {
        if (window.bootstrap) {
            this.instance = new window.bootstrap.Modal(this.$refs.modalQREle);
        }
    },
    methods: {
        show() {
            if (this.instance) this.instance.show();
        },
        hide() {
            if (this.instance) this.instance.hide();
        },
        getVerifyUrl(item) {
            if (!item || (item.token_id === null && item.token_id === undefined)) return "";
            const origin = window.location.origin;
            // Public route to view tracing details
            return `${origin}/xac-minh-van-bang/${item.token_id}`;
        },
        getTenSinhVien(item) {
            if (!item) return "N/A";
            return item.sinh_vien?.ho_ten || item.nftable?.sinh_vien?.ho_ten || "Học viên";
        },
        getTenKhoaHoc(item) {
            if (!item) return "N/A";
            return item.ten_ho_so || item.chung_chi?.dang_ky_khoa?.khoa_hoc?.ten_khoa || "N/A";
        }
    }
};
</script>

<style scoped>
.btn-rose {
    background-color: #8A6935 !important;
    border-color: #8A6935 !important;
    color: white !important;
}
.btn-rose:hover {
    background-color: #722d26 !important;
    border-color: #722d26 !important;
}
.bg-rose {
    background-color: #8A6935 !important;
}

.qr-wrapper {
    border: 1px solid #eee;
    transition: transform 0.3s;
}
.qr-wrapper:hover {
    transform: scale(1.02);
}
.fw-800 { font-weight: 800; }
.fw-700 { font-weight: 700; }
.bg-light-subtle { background-color: #f8fafc; }
.shadow-lg { box-shadow: 0 10px 25px -5px rgba(0,0,0,0.1) !important; }
</style>
