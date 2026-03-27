import './bootstrap';

// Select All Checkbox
document.addEventListener('DOMContentLoaded', function () {
    const selectAll = document.getElementById('select-all');
    const selectItems = document.querySelectorAll('.select-item');

    if (selectAll) {
        selectAll.addEventListener('change', function () {
            selectItems.forEach(item => {
                item.checked = selectAll.checked;
            });
        });
    }

    selectItems.forEach(item => {
        item.addEventListener('change', function () {
            if (!this.checked) {
                selectAll.checked = false;
            }
            if (document.querySelectorAll('.select-item:checked').length === selectItems.length) {
                selectAll.checked = true;
            }
        });
    });
});

// Initialize Flowbite Select for multiple select
document.querySelectorAll('select[multiple]').forEach(element => {
    new window.flowbite.Select(element, {
        placeholder: element.dataset.placeholder || 'Chọn giá trị',
        multiple: true,
    });
});