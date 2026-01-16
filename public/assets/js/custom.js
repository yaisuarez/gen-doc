// Custom JavaScript for BestTelecom Admin Panel

$(document).ready(function() {
    // Auto dismiss alerts after 5 seconds
    $('.alert').not('.alert-permanent').delay(5000).fadeOut(400);
    
    // Confirm delete actions
    $('[data-confirm]').on('click', function(e) {
        if (!confirm($(this).data('confirm'))) {
            e.preventDefault();
            e.stopPropagation();
            return false;
        }
    });
    
    // Form validation
    $('form[data-validate]').on('submit', function(e) {
        var form = $(this);
        var valid = true;
        
        form.find('[required]').each(function() {
            if ($(this).val() === '') {
                $(this).addClass('is-invalid');
                valid = false;
            } else {
                $(this).removeClass('is-invalid');
            }
        });
        
        if (!valid) {
            e.preventDefault();
            showToast('error', 'กรุณากรอกข้อมูลให้ครบถ้วน');
        }
    });
    
    // Remove invalid class on input
    $('input, select, textarea').on('input change', function() {
        $(this).removeClass('is-invalid');
    });
    
    // Select all checkbox
    $('.select-all').on('change', function() {
        var isChecked = $(this).prop('checked');
        $(this).closest('table').find('.select-item').prop('checked', isChecked);
    });
    
    // Initialize tooltips
    $('[data-toggle="tooltip"]').tooltip();
    
    // Initialize popovers
    $('[data-toggle="popover"]').popover();
    
    // Sidebar tree view - remember state
    $('.nav-sidebar .nav-treeview').each(function() {
        var parent = $(this).parent();
        if (parent.hasClass('menu-open')) {
            localStorage.setItem('menu_' + parent.find('> a').attr('href'), 'open');
        }
    });
    
    // Load sidebar state
    $('.nav-sidebar .nav-link').each(function() {
        var href = $(this).attr('href');
        if (localStorage.getItem('menu_' + href) === 'open') {
            $(this).parent().addClass('menu-open');
        }
    });
    
    // Save sidebar state
    $('.nav-sidebar .nav-link').on('click', function() {
        var parent = $(this).parent();
        if (parent.hasClass('menu-item')) {
            var href = $(this).attr('href');
            if (parent.hasClass('menu-open')) {
                localStorage.setItem('menu_' + href, 'open');
            } else {
                localStorage.removeItem('menu_' + href);
            }
        }
    });
    
    // Auto-hide sidebar on mobile
    if ($(window).width() < 992) {
        $('body').addClass('sidebar-collapse');
    }
    
    // Toggle sidebar on mobile
    $('[data-widget="pushmenu"]').on('click', function() {
        if ($(window).width() < 992) {
            $('body').toggleClass('sidebar-open');
        }
    });
    
    // Fullscreen toggle
    $('[data-widget="fullscreen"]').on('click', function() {
        toggleFullscreen();
    });
    
    // Table row click
    $('.table-clickable tbody tr').on('click', function() {
        window.location = $(this).data('href');
    });
});

// Toast notification function
function showToast(type, message, title = '') {
    var bgColor = '';
    var icon = '';
    
    switch (type) {
        case 'success':
            bgColor = 'bg-success';
            icon = 'fas fa-check';
            break;
        case 'error':
            bgColor = 'bg-danger';
            icon = 'fas fa-times';
            break;
        case 'warning':
            bgColor = 'bg-warning';
            icon = 'fas fa-exclamation';
            break;
        case 'info':
            bgColor = 'bg-info';
            icon = 'fas fa-info';
            break;
    }
    
    var toast = $('<div class="toast" role="alert" aria-live="assertive" aria-atomic="true" data-delay="5000">' +
        '<div class="toast-header ' + bgColor + ' text-white">' +
        '<i class="' + icon + ' mr-2"></i>' +
        '<strong class="mr-auto">' + (title || type.charAt(0).toUpperCase() + type.slice(1)) + '</strong>' +
        '<button type="button" class="ml-2 mb-1 close text-white" data-dismiss="toast" aria-label="Close">' +
        '<span aria-hidden="true">&times;</span>' +
        '</button>' +
        '</div>' +
        '<div class="toast-body">' + message + '</div>' +
        '</div>');
    
    $('.toast-container').append(toast);
    toast.toast('show');
    
    toast.on('hidden.bs.toast', function() {
        $(this).remove();
    });
}

// Fullscreen toggle function
function toggleFullscreen() {
    if (!document.fullscreenElement && !document.mozFullScreenElement &&
        !document.webkitFullscreenElement && !document.msFullscreenElement) {
        if (document.documentElement.requestFullscreen) {
            document.documentElement.requestFullscreen();
        } else if (document.documentElement.msRequestFullscreen) {
            document.documentElement.msRequestFullscreen();
        } else if (document.documentElement.mozRequestFullScreen) {
            document.documentElement.mozRequestFullScreen();
        } else if (document.documentElement.webkitRequestFullscreen) {
            document.documentElement.webkitRequestFullscreen(Element.ALLOW_KEYBOARD_INPUT);
        }
    } else {
        if (document.exitFullscreen) {
            document.exitFullscreen();
        } else if (document.msExitFullscreen) {
            document.msExitFullscreen();
        } else if (document.mozCancelFullScreen) {
            document.mozCancelFullScreen();
        } else if (document.webkitExitFullscreen) {
            document.webkitExitFullscreen();
        }
    }
}

// Password strength checker
function checkPasswordStrength(password) {
    var strength = 0;
    var tips = [];
    
    if (password.length < 8) {
        tips.push("รหัสผ่านควรมีอย่างน้อย 8 ตัวอักษร");
    } else {
        strength += 1;
    }
    
    if (password.match(/[a-z]/) && password.match(/[A-Z]/)) {
        strength += 1;
    } else {
        tips.push("รหัสผ่านควรมีทั้งตัวพิมพ์ใหญ่และตัวพิมพ์เล็ก");
    }
    
    if (password.match(/\d/)) {
        strength += 1;
    } else {
        tips.push("รหัสผ่านควรมีตัวเลข");
    }
    
    if (password.match(/[^a-zA-Z\d]/)) {
        strength += 1;
    } else {
        tips.push("รหัสผ่านควรมีอักขระพิเศษ");
    }
    
    return {
        strength: strength,
        tips: tips
    };
}

// Format date to Thai
function formatDateThai(dateString) {
    var date = new Date(dateString);
    var thaiMonths = [
        'ม.ค.', 'ก.พ.', 'มี.ค.', 'เม.ย.', 'พ.ค.', 'มิ.ย.',
        'ก.ค.', 'ส.ค.', 'ก.ย.', 'ต.ค.', 'พ.ย.', 'ธ.ค.'
    ];
    
    var day = date.getDate();
    var month = thaiMonths[date.getMonth()];
    var year = date.getFullYear() + 543;
    var hours = date.getHours().toString().padStart(2, '0');
    var minutes = date.getMinutes().toString().padStart(2, '0');
    
    return day + ' ' + month + ' ' + year + ' ' + hours + ':' + minutes;
}

// Debounce function for search
function debounce(func, wait) {
    var timeout;
    return function executedFunction() {
        var context = this;
        var args = arguments;
        var later = function() {
            timeout = null;
            func.apply(context, args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

// File upload preview
function previewImage(input, previewId) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            $('#' + previewId).attr('src', e.target.result);
            $('#' + previewId).show();
        };
        reader.readAsDataURL(input.files[0]);
    }
}