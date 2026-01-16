// Admin Template JavaScript
$(document).ready(function () {
  // Sidebar Toggle
  $("#sidebarToggle").on("click", function () {
    $(".sidebar").toggleClass("show");
  });

  // Auto dismiss alerts after 5 seconds
  $(".alert:not(.alert-permanent)").delay(5000).fadeOut(400);

  // Confirm delete actions
  $(document).on("click", "[data-confirm]", function (e) {
    if (!confirm($(this).data("confirm"))) {
      e.preventDefault();
      e.stopPropagation();
      return false;
    }
  });

  // Form validation
  $("form[data-validate]").on("submit", function (e) {
    var form = $(this);
    var valid = true;

    form.find("[required]").each(function () {
      if ($(this).val() === "") {
        $(this).addClass("is-invalid");
        valid = false;
      } else {
        $(this).removeClass("is-invalid");
      }
    });

    if (!valid) {
      e.preventDefault();
      showToast("error", "กรุณากรอกข้อมูลให้ครบถ้วน");
    }
  });

  // Remove invalid class on input
  $("input, select, textarea").on("input change", function () {
    $(this).removeClass("is-invalid");
  });

  // Initialize tooltips
  var tooltipTriggerList = [].slice.call(
    document.querySelectorAll('[data-bs-toggle="tooltip"]')
  );
  var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
    return new bootstrap.Tooltip(tooltipTriggerEl);
  });

  // Initialize popovers
  var popoverTriggerList = [].slice.call(
    document.querySelectorAll('[data-bs-toggle="popover"]')
  );
  var popoverList = popoverTriggerList.map(function (popoverTriggerEl) {
    return new bootstrap.Popover(popoverTriggerEl);
  });

  // Initialize Select2
  $(".select2").select2({
    theme: "bootstrap-5",
    width: "100%",
  });

  // Close sidebar when clicking outside on mobile
  $(document).on("click", function (e) {
    if ($(window).width() < 768) {
      if (
        !$(e.target).closest(".sidebar").length &&
        !$(e.target).closest("#sidebarToggle").length
      ) {
        $(".sidebar").removeClass("show");
      }
    }
  });

  // Initialize DataTables
  // Initialize DataTables
  $(".datatable").DataTable({
    language: {
      url: 'https://cdn.datatables.net/plug-ins/1.13.6/i18n/th.json'
    },
    pageLength: 10,
    responsive: true,
    order: [[0, "desc"]],
    // เพิ่มการตรวจสอบหน้า dashboard
    initComplete: function (settings, json) {
      // ถ้าเป็นตารางใน dashboard (อาจมี class พิเศษ)
      if ($(this).closest(".dashboard-table").length) {
        // ปรับแต่งเฉพาะหน้า dashboard
        this.api().page.len(5).draw();
      }
    },
  });

  // Active menu highlight
  var currentPath = window.location.pathname;
  $(".nav-link").each(function () {
    var linkPath = $(this).attr("href");
    if (currentPath === linkPath || currentPath.startsWith(linkPath + "/")) {
      $(this).addClass("active");
    }
  });
});

// Toast notification function
function showToast(type, message, title = "") {
  var bgColor = "";
  var icon = "";

  switch (type) {
    case "success":
      bgColor = "bg-success";
      icon = "bi-check-circle";
      break;
    case "error":
      bgColor = "bg-danger";
      icon = "bi-x-circle";
      break;
    case "warning":
      bgColor = "bg-warning";
      icon = "bi-exclamation-triangle";
      break;
    case "info":
      bgColor = "bg-info";
      icon = "bi-info-circle";
      break;
  }

  var toastId = "toast-" + Date.now();
  var toastHtml = `
        <div id="${toastId}" class="toast fade-in" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="toast-header ${bgColor} text-white">
                <i class="bi ${icon} me-2"></i>
                <strong class="me-auto">${
                  title || type.charAt(0).toUpperCase() + type.slice(1)
                }</strong>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast"></button>
            </div>
            <div class="toast-body">
                ${message}
            </div>
        </div>
    `;

  $(".toast-container").append(toastHtml);

  var toastEl = document.getElementById(toastId);
  var toast = new bootstrap.Toast(toastEl, {
    autohide: true,
    delay: 5000,
  });
  toast.show();

  toastEl.addEventListener("hidden.bs.toast", function () {
    $(this).remove();
  });
}

// Confirm modal
function confirmModal(options) {
  var modalHtml = `
        <div class="modal fade" id="confirmModal" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">${
                          options.title || "ยืนยันการดำเนินการ"
                        }</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        ${options.message}
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">ยกเลิก</button>
                        <button type="button" class="btn ${
                          options.confirmBtnClass || "btn-danger"
                        }" id="confirmBtn">${
    options.confirmText || "ยืนยัน"
  }</button>
                    </div>
                </div>
            </div>
        </div>
    `;

  $("body").append(modalHtml);

  var modal = new bootstrap.Modal(document.getElementById("confirmModal"));
  modal.show();

  $("#confirmBtn").on("click", function () {
    modal.hide();
    if (options.onConfirm) {
      options.onConfirm();
    }
  });

  $("#confirmModal").on("hidden.bs.modal", function () {
    $(this).remove();
  });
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
    tips: tips,
    score: Math.min(4, strength), // 0-4 score
  };
}

// Format date to Thai
function formatDateThai(dateString) {
  var date = new Date(dateString);
  var thaiMonths = [
    "ม.ค.",
    "ก.พ.",
    "มี.ค.",
    "เม.ย.",
    "พ.ค.",
    "มิ.ย.",
    "ก.ค.",
    "ส.ค.",
    "ก.ย.",
    "ต.ค.",
    "พ.ย.",
    "ธ.ค.",
  ];

  var day = date.getDate();
  var month = thaiMonths[date.getMonth()];
  var year = date.getFullYear() + 543;
  var hours = date.getHours().toString().padStart(2, "0");
  var minutes = date.getMinutes().toString().padStart(2, "0");

  return day + " " + month + " " + year + " " + hours + ":" + minutes;
}

// Debounce function for search
function debounce(func, wait) {
  var timeout;
  return function executedFunction() {
    var context = this;
    var args = arguments;
    var later = function () {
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
    reader.onload = function (e) {
      $("#" + previewId).attr("src", e.target.result);
      $("#" + previewId).show();
    };
    reader.readAsDataURL(input.files[0]);
  }
}

// Copy to clipboard
function copyToClipboard(text) {
  navigator.clipboard.writeText(text).then(
    function () {
      showToast("success", "คัดลอกไปยังคลิปบอร์ดแล้ว");
    },
    function (err) {
      showToast("error", "ไม่สามารถคัดลอกได้: " + err);
    }
  );
}
