import './bootstrap';
import 'bootstrap/dist/js/bootstrap.bundle.min.js';
import 'bootstrap/dist/css/bootstrap.min.css';

// 强制手动初始化
document.addEventListener('DOMContentLoaded', function () {
    const collapseElementList = document.querySelectorAll('.collapse');
    collapseElementList.forEach(collapseEl => {
        new bootstrap.Collapse(collapseEl, {
            toggle: false
        });
    });
});
