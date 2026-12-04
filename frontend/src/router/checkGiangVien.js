export default function (to, from, next) {
    const token = localStorage.getItem("giang_vien_token");
    if (token) {
        next();
    } else {
        next("/giang-vien/login");
    }
}
