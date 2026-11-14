/**
 * YCBN Donor Management System - Custom JavaScript
 */

$(document).ready(function() {
    // ============================================
    // SIDEBAR TOGGLE
    // ============================================
    $('#sidebarToggle').on('click', function() {
        $('#sidebar').toggleClass('collapsed');
        $('.main-content').toggleClass('sidebar-collapsed');
        localStorage.setItem('sidebarCollapsed', $('#sidebar').hasClass('collapsed'));
    });
    
    // Restore sidebar state
    if (localStorage.getItem('sidebarCollapsed') === 'true') {
        $('#sidebar').addClass('collapsed');
    }
    
    // Mobile sidebar
    $('#sidebarClose').on('click', function() {
        $('#sidebar').removeClass('show');
        $('#sidebarBackdrop').removeClass('show');
    });
    
    $('#sidebarToggle').on('click', function(e) {
        if ($(window).width() < 992) {
            e.preventDefault();
            $('#sidebar').toggleClass('show');
            $('#sidebarBackdrop').toggleClass('show');
        }
    });
    
    $('#sidebarBackdrop').on('click', function() {
        $('#sidebar').removeClass('show');
        $(this).removeClass('show');
    });
    
    // ============================================
    // INITIALIZE COMPONENTS
    // ============================================
    
    // Select2
    $('.select2').select2({
        theme: 'bootstrap-5',
        width: '100%'
    });
    
    // Flatpickr
    $('.datepicker').flatpickr({
        dateFormat: 'Y-m-d',
        allowInput: true
    });
    
    $('.datetimepicker').flatpickr({
        enableTime: true,
        dateFormat: 'Y-m-d H:i',
        allowInput: true
    });
    
    // Summernote
    $('.summernote').summernote({
        height: 200,
        toolbar: [
            ['style', ['bold', 'italic', 'underline', 'clear']],
            ['font', ['strikethrough']],
            ['para', ['ul', 'ol', 'paragraph']],
            ['insert', ['link']],
            ['view', ['fullscreen', 'codeview']]
        ],
        callbacks: {
            onFocus: function() {
                $(this).next('.note-editor').css('border-color', 'rgba(197,160,89,0.5)');
            },
            onBlur: function() {
                $(this).next('.note-editor').css('border-color', 'rgba(255,255,255,0.08)');
            }
        }
    });
    
    // ============================================
    // DATA TABLES
    // ============================================
    initDataTables();
    
    // ============================================
    // FORM VALIDATION
    // ============================================
    $('form.needs-validation').on('submit', function(e) {
        if (!this.checkValidity()) {
            e.preventDefault();
            e.stopPropagation();
        }
        $(this).addClass('was-validated');
    });
    
    // ============================================
    // DELETE CONFIRMATION
    // ============================================
    $(document).on('click', '.btn-delete', function(e) {
        e.preventDefault();
        const url = $(this).data('url') || $(this).attr('href');
        const message = $(this).data('message') || 'Are you sure you want to delete this item? This action cannot be undone.';
        
        if (confirm(message)) {
            $.post(url, { csrf_token: CSRF_TOKEN }, function(response) {
                if (response.success) {
                    showToast('success', response.message || 'Item deleted successfully');
                    setTimeout(() => location.reload(), 1000);
                } else {
                    showToast('error', response.error || 'Failed to delete item');
                }
            }, 'json').fail(function() {
                showToast('error', 'An error occurred');
            });
        }
    });
    
    // ============================================
    // PASSWORD TOGGLE
    // ============================================
    $(document).on('click', '.toggle-password', function() {
        const input = $($(this).data('target'));
        const icon = $(this).find('i');
        
        if (input.attr('type') === 'password') {
            input.attr('type', 'text');
            icon.removeClass('bi-eye').addClass('bi-eye-slash');
        } else {
            input.attr('type', 'password');
            icon.removeClass('bi-eye-slash').addClass('bi-eye');
        }
    });
    
    // ============================================
    // PASSWORD STRENGTH METER
    // ============================================
    $(document).on('input', '.password-strength-input', function() {
        const password = $(this).val();
        const meter = $(this).closest('.form-group').find('.password-strength');
        const label = $(this).closest('.form-group').find('.password-strength-label');
        
        if (!password) {
            meter.find('.strength-segment').removeClass('active');
            label.text('');
            return;
        }
        
        let score = 0;
        if (password.length >= 8) score++;
        if (password.length >= 12) score++;
        if (/[A-Z]/.test(password) && /[a-z]/.test(password)) score++;
        if (/[0-9]/.test(password)) score++;
        if (/[^A-Za-z0-9]/.test(password)) score++;
        
        const strength = Math.min(4, Math.floor(score / 1.25));
        const colors = ['', 'bg-danger', 'bg-warning', 'bg-info', 'bg-success'];
        const labels = ['', 'Weak', 'Fair', 'Good', 'Strong'];
        
        meter.find('.strength-segment').each(function(i) {
            $(this).toggleClass('active', i < strength);
            $(this).attr('class', 'strength-segment' + (i < strength ? ' active ' + colors[strength] : ''));
        });
        
        label.text(labels[strength] || '').attr('class', 'password-strength-label small mt-1 ' + (colors[strength] ? 'text-' + colors[strength].replace('bg-', '') : ''));
    });
    
    // ============================================
    // GLOBAL SEARCH
    // ============================================
    let searchTimeout;
    $('#globalSearch').on('input', function() {
        clearTimeout(searchTimeout);
        const query = $(this).val().trim();
        
        if (query.length < 2) {
            $('#searchResults').hide();
            return;
        }
        
        searchTimeout = setTimeout(() => {
            $.get('api/search.php', { q: query, csrf_token: CSRF_TOKEN }, function(response) {
                if (response.results && response.results.length > 0) {
                    let html = '';
                    response.results.forEach(r => {
                        html += `<a href="${r.url}" class="search-result-item">${r.icon}<span>${r.text}</span><small class="ms-auto text-muted">${r.type}</small></a>`;
                    });
                    $('#searchResults').html(html).show();
                } else {
                    $('#searchResults').html('<div class="p-3 text-muted text-center">No results found</div>').show();
                }
            }, 'json');
        }, 300);
    });
    
    $(document).on('click', function(e) {
        if (!$(e.target).closest('.search-box').length) {
            $('#searchResults').hide();
        }
    });
    
    // ============================================
    // CHART DEFAULTS
    // ============================================
    Chart.defaults.color = '#888888';
    Chart.defaults.borderColor = 'rgba(255,255,255,0.04)';
    Chart.defaults.font.family = "'Inter', system-ui, sans-serif";
    
    // ============================================
    // TOOLTIP INIT
    // ============================================
    const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]');
    tooltipTriggerList.forEach(el => new bootstrap.Tooltip(el));
});

// ============================================
// DATA TABLE INITIALIZATION
// ============================================
function initDataTables() {
    $('.datatable').each(function() {
        const $table = $(this);
        const exportBtns = $table.data('export') !== false;
        const pageLength = $table.data('page-length') || 25;
        
        const config = {
            responsive: true,
            pageLength: pageLength,
            lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]],
            language: {
                search: '',
                searchPlaceholder: 'Search...',
                lengthMenu: '_MENU_ per page',
                info: 'Showing _START_ to _END_ of _TOTAL_',
                infoEmpty: 'No records found',
                paginate: {
                    previous: '<i class="bi bi-chevron-left"></i>',
                    next: '<i class="bi bi-chevron-right"></i>'
                }
            },
            dom: '<"table-header"<"row"<"col-md-6"l><"col-md-6"f>>><"table-responsive"rt><"table-footer"<"row"<"col-md-6"i><"col-md-6"p>>>',
            initComplete: function() {
                $('.dataTables_filter input').addClass('form-control form-control-sm');
                $('.dataTables_length select').addClass('form-select form-select-sm');
            }
        };
        
        if (exportBtns) {
            config.dom = '<"table-header"<"row"<"col-md-4"l><"col-md-4"B><"col-md-4"f>>><"table-responsive"rt><"table-footer"<"row"<"col-md-6"i><"col-md-6"p>>>';
            config.buttons = [
                { extend: 'copy', className: 'btn btn-sm btn-secondary', text: '<i class="bi bi-clipboard"></i>' },
                { extend: 'excel', className: 'btn btn-sm btn-secondary', text: '<i class="bi bi-file-earmark-excel"></i>' },
                { extend: 'csv', className: 'btn btn-sm btn-secondary', text: '<i class="bi bi-filetype-csv"></i>' },
                { extend: 'pdf', className: 'btn btn-sm btn-secondary', text: '<i class="bi bi-file-earmark-pdf"></i>' },
                { extend: 'print', className: 'btn btn-sm btn-secondary', text: '<i class="bi bi-printer"></i>' }
            ];
        }
        
        $table.DataTable(config);
    });
}

// ============================================
// TOAST NOTIFICATIONS
// ============================================
function showToast(type, message) {
    const icons = {
        success: 'check-circle-fill',
        error: 'x-circle-fill',
        warning: 'exclamation-triangle-fill',
        info: 'info-circle-fill'
    };
    const colors = {
        success: 'text-success',
        error: 'text-danger',
        warning: 'text-warning',
        info: 'text-info'
    };
    
    const toast = $(`
        <div class="toast" role="alert">
            <div class="toast-icon"><i class="bi ${icons[type]} ${colors[type]}"></i></div>
            <div class="toast-content">
                <div class="toast-title">${type.charAt(0).toUpperCase() + type.slice(1)}</div>
                <div class="toast-message">${message}</div>
            </div>
            <button type="button" class="toast-close"><i class="bi bi-x"></i></button>
        </div>
    `);
    
    $('.toast-container').append(toast);
    
    setTimeout(() => {
        toast.addClass('toast-hiding');
        setTimeout(() => toast.remove(), 400);
    }, 5000);
    
    toast.find('.toast-close').on('click', function() {
        toast.addClass('toast-hiding');
        setTimeout(() => toast.remove(), 400);
    });
}

// ============================================
// AJAX HELPERS
// ============================================
function apiPost(url, data, successCallback, errorCallback) {
    data = data || {};
    data.csrf_token = CSRF_TOKEN;
    
    $.ajax({
        url: url,
        type: 'POST',
        data: data,
        dataType: 'json',
        headers: { 'X-CSRF-Token': CSRF_TOKEN },
        success: function(response) {
            if (successCallback) successCallback(response);
        },
        error: function(xhr) {
            if (errorCallback) {
                errorCallback(xhr);
            } else {
                showToast('error', 'An error occurred. Please try again.');
            }
        }
    });
}

function apiGet(url, data, successCallback, errorCallback) {
    data = data || {};
    data.csrf_token = CSRF_TOKEN;
    
    $.ajax({
        url: url,
        type: 'GET',
        data: data,
        dataType: 'json',
        headers: { 'X-CSRF-Token': CSRF_TOKEN },
        success: function(response) {
            if (successCallback) successCallback(response);
        },
        error: function(xhr) {
            if (errorCallback) {
                errorCallback(xhr);
            } else {
                showToast('error', 'An error occurred. Please try again.');
            }
        }
    });
}

// ============================================
// MODAL HELPERS
// ============================================
function openModal(id) {
    const modal = new bootstrap.Modal(document.getElementById(id));
    modal.show();
}

function closeModal(id) {
    const modalEl = document.getElementById(id);
    const modal = bootstrap.Modal.getInstance(modalEl);
    if (modal) modal.hide();
}

// ============================================
// CONFIRM DIALOG
// ============================================
function confirmAction(message, callback) {
    if (confirm(message || 'Are you sure?')) {
        callback();
    }
}

// ============================================
// NUMBER ANIMATION
// ============================================
function animateNumber(element, target, duration = 1500) {
    const start = 0;
    const startTime = performance.now();
    
    function update(currentTime) {
        const elapsed = currentTime - startTime;
        const progress = Math.min(elapsed / duration, 1);
        const easeProgress = 1 - Math.pow(1 - progress, 3);
        const current = Math.floor(start + (target - start) * easeProgress);
        
        element.textContent = current.toLocaleString();
        
        if (progress < 1) {
            requestAnimationFrame(update);
        }
    }
    
    requestAnimationFrame(update);
}

// ============================================
// FILE UPLOAD PREVIEW
// ============================================
function previewFile(input, previewSelector) {
    const file = input.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            $(previewSelector).attr('src', e.target.result).show();
        };
        reader.readAsDataURL(file);
    }
}
