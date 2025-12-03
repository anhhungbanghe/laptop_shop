// Filter functions
function toggleFilter(name, checked) {
    const url = new URL(window.location.href);

    if (checked) {
        url.searchParams.set(name, '1');
    } else {
        url.searchParams.delete(name);
    }

    window.location.href = url.toString();
}

function filterByPrice(value) {
    const url = new URL(window.location.href);

    if (value) {
        url.searchParams.set('price', value);
    } else {
        url.searchParams.delete('price');
    }

    window.location.href = url.toString();
}

// Dropdown menu toggle
document.addEventListener('DOMContentLoaded', function () {
    const dropdowns = document.querySelectorAll('.dropdown');

    dropdowns.forEach(dropdown => {
        const button = dropdown.querySelector('.user-btn');
        const menu = dropdown.querySelector('.dropdown-menu');

        if (button && menu) {
            button.addEventListener('click', function (e) {
                e.stopPropagation();
                menu.style.display = menu.style.display === 'block' ? 'none' : 'block';
            });
        }
    });

    // Close dropdown when clicking outside
    document.addEventListener('click', function () {
        const menus = document.querySelectorAll('.dropdown-menu');
        menus.forEach(menu => {
            menu.style.display = 'none';
        });
    });
});

// Confirm delete
function confirmDelete(message) {
    return confirm(message || 'Bạn có chắc muốn xóa?');
}

// Image preview
function previewImage(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();

        reader.onload = function (e) {
            const preview = document.getElementById('image-preview');
            if (preview) {
                preview.src = e.target.result;
                preview.style.display = 'block';
            }
        }

        reader.readAsDataURL(input.files[0]);
    }
}

// Basic script for filters or interactions
document.addEventListener('DOMContentLoaded', function () {
    // Example: Checkbox change to filter (implement AJAX if needed)
    const checkboxes = document.querySelectorAll('input[type="checkbox"]');
    checkboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function () {
            // Reload with params, or AJAX load products
            console.log('Filter changed');
        });
    });
});