<?php
// Check if user is logged in via cookie
if (!isset($_COOKIE['admin_auth']) || $_COOKIE['admin_auth'] !== 'true') {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - BioData Templates</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- FontAwesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { 
            background-color: #f3f4f6; 
            font-family: 'Inter', sans-serif;
            color: #1f2937;
        }
        .sidebar { 
            min-height: 100vh; 
            background: linear-gradient(180deg, #1e1b4b 0%, #312e81 100%);
            color: #fff; 
            padding-top: 30px; 
            box-shadow: 4px 0 10px rgba(0,0,0,0.1);
            position: fixed;
            width: 260px;
            z-index: 1000;
        }
        .sidebar .brand {
            font-size: 24px;
            font-weight: 700;
            text-align: center;
            margin-bottom: 40px;
            letter-spacing: 1px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }
        .sidebar a { 
            color: #a5b4fc; 
            text-decoration: none; 
            padding: 15px 25px; 
            display: block; 
            font-weight: 500;
            transition: all 0.3s ease;
            border-left: 4px solid transparent;
        }
        .sidebar a:hover, .sidebar a.active { 
            background-color: rgba(255,255,255,0.1); 
            color: #ffffff; 
            border-left: 4px solid #818cf8;
        }
        .sidebar i { width: 25px; text-align: center; }
        
        .main-wrapper {
            margin-left: 260px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .top-navbar {
            background-color: #ffffff;
            height: 70px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 30px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        }
        .content { 
            padding: 30px; 
            flex-grow: 1;
        }
        .page-title {
            font-weight: 700;
            font-size: 1.5rem;
            color: #111827;
        }
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        }
        .card-header {
            background-color: #ffffff;
            border-bottom: 1px solid #f3f4f6;
            padding: 20px 25px;
            border-radius: 12px 12px 0 0 !important;
        }
        .table-responsive {
            padding: 0 10px;
        }
        .table {
            margin-bottom: 0;
        }
        .table th {
            text-transform: uppercase;
            font-size: 12px;
            font-weight: 600;
            color: #6b7280;
            border-bottom: 2px solid #e5e7eb;
            padding: 15px;
        }
        .table td {
            vertical-align: middle;
            color: #374151;
            padding: 15px;
            border-bottom: 1px solid #f3f4f6;
        }
        .table-hover tbody tr:hover {
            background-color: #f9fafb;
        }
        .template-img { 
            max-width: 100px; 
            height: 120px; /* Allow a slightly taller height for biodatas */
            width: auto;
            object-fit: contain; /* Prevent cropping, keep full template visible */
            border-radius: 4px; 
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            transition: transform 0.2s ease;
        }
        .template-img:hover {
            transform: scale(1.05);
        }
        .btn-primary {
            background-color: #4f46e5;
            border-color: #4f46e5;
            padding: 8px 20px;
            border-radius: 6px;
            font-weight: 500;
        }
        .btn-primary:hover {
            background-color: #4338ca;
            border-color: #4338ca;
        }
        .btn-danger {
            background-color: #ef4444;
            border-color: #ef4444;
            padding: 6px 12px;
            border-radius: 6px;
        }
        .btn-danger:hover {
            background-color: #dc2626;
            border-color: #dc2626;
        }
        .badge {
            padding: 6px 10px;
            font-weight: 500;
            border-radius: 6px;
        }
        .badge-success { background-color: #d1fae5; color: #065f46; }
        .badge-secondary { background-color: #f3f4f6; color: #4b5563; }
        
        .modal-content { border-radius: 12px; border: none; }
        .modal-header { border-bottom: 1px solid #f3f4f6; padding: 20px 25px; }
        .modal-body { padding: 25px; }
        .modal-footer { border-top: 1px solid #f3f4f6; padding: 15px 25px; }
        .form-control { border-radius: 6px; padding: 10px 15px; border: 1px solid #d1d5db; }
        .form-control:focus { border-color: #818cf8; box-shadow: 0 0 0 3px rgba(129, 140, 248, 0.2); }
        
        /* Mobile Responsiveness */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s ease-in-out;
            }
            .sidebar.show {
                transform: translateX(0);
            }
            .main-wrapper {
                margin-left: 0;
            }
            .sidebar-overlay {
                display: none;
                position: fixed;
                top: 0; left: 0; right: 0; bottom: 0;
                background: rgba(0,0,0,0.5);
                z-index: 999;
            }
            .sidebar-overlay.show {
                display: block;
            }
            .content {
                padding: 15px;
            }
            .top-navbar {
                padding: 0 15px;
            }
            .template-img {
                max-width: 60px;
                height: 80px;
            }
            .table th, .table td {
                padding: 10px;
                font-size: 13px;
            }
            .page-title {
                font-size: 1.25rem;
                margin-bottom: 10px;
            }
            .header-actions {
                flex-direction: column;
                align-items: flex-start !important;
            }
        }
    </style>
</head>
<body>

<!-- Mobile Sidebar Overlay -->
<div class="sidebar-overlay"></div>

<!-- Sidebar -->
<div class="sidebar">
    <div class="brand">
        <i class="fas fa-layer-group"></i> BioData
    </div>
    <a href="index.php" class="active"><i class="fas fa-home"></i> Dashboard</a>
    <!-- Add more links here if needed -->
</div>

<!-- Main Wrapper -->
<div class="main-wrapper">
    <!-- Top Navbar -->
    <div class="top-navbar">
        <div class="d-flex align-items-center">
            <button class="btn btn-light d-md-none me-2 border-0 shadow-sm" id="sidebarToggleBtn">
                <i class="fas fa-bars"></i>
            </button>
            <span class="text-muted d-none d-md-inline"><i class="fas fa-clock me-2"></i> <?php echo date('l, F j, Y'); ?></span>
        </div>
        <div>
            <a href="#" id="logoutBtn" class="btn btn-outline-secondary btn-sm" style="border-radius: 20px; padding: 5px 15px;">
                <i class="fas fa-sign-out-alt me-1"></i> Logout
            </a>
        </div>
    </div>

    <!-- Content -->
    <div class="content">
        <div class="d-flex justify-content-between align-items-center mb-4 header-actions">
            <h2 class="page-title">Templates Management</h2>
            <button class="btn btn-primary shadow-sm mt-2 mt-md-0" id="openAddModalBtn">
                <i class="fas fa-plus me-1"></i> Add Template
            </button>
        </div>

        <!-- Alert messages -->
        <div id="alertBox" class="alert d-none shadow-sm" style="border-radius: 8px;" role="alert"></div>

        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-semibold text-gray-800">All Templates</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover" id="templatesTable">
                        <thead>
                            <tr>
                                <th width="10%">ID</th>
                                <th width="15%">Image</th>
                                <th>Title</th>
                                <th>Link</th>
                                <th>Status</th>
                                <th width="15%" class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Data will be loaded via AJAX -->
                            <tr><td colspan="6" class="text-center py-4 text-muted"><i class="fas fa-spinner fa-spin me-2"></i> Loading templates...</td></tr>
                        </tbody>
                    </table>
                </div>
                
                <!-- Pagination Controls -->
                <div class="d-flex justify-content-between align-items-center px-4 py-3 border-top">
                    <div class="text-muted" style="font-size: 14px;" id="paginationInfo">Showing 0 to 0 of 0 entries</div>
                    <ul class="pagination pagination-sm mb-0" id="paginationControls">
                        <!-- Pagination buttons injected via JS -->
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Template Modal -->
<div class="modal fade" id="templateModal" tabindex="-1" aria-labelledby="templateModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content shadow-lg">
      <form id="templateForm" enctype="multipart/form-data">
          <div class="modal-header">
            <h5 class="modal-title fw-bold" id="templateModalLabel">Add New Template</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
              <input type="hidden" id="template_id" name="id">
              <div class="mb-3">
                  <label for="title" class="form-label text-muted fw-semibold" style="font-size:13px">TEMPLATE TITLE</label>
                  <input type="text" class="form-control" id="title" name="title" placeholder="e.g. Modern Pink BioData" required>
              </div>
              <div class="mb-3">
                  <label for="link" class="form-label text-muted fw-semibold" style="font-size:13px">TEMPLATE LINK (URL)</label>
                  <input type="url" class="form-control" id="link" name="link" placeholder="https://..." required>
              </div>
              <div class="mb-3">
                  <label for="status" class="form-label text-muted fw-semibold" style="font-size:13px">STATUS</label>
                  <select class="form-select border-light-subtle shadow-none" id="status" name="status" style="border-radius:6px; padding:10px 15px; border: 1px solid #d1d5db;">
                      <option value="Active">Active</option>
                      <option value="Inactive">Inactive</option>
                  </select>
              </div>
              <div class="mb-3">
                  <label for="image" class="form-label text-muted fw-semibold" style="font-size:13px">PREVIEW IMAGE <small id="imageHelp" class="text-primary"></small></label>
                  <input type="file" class="form-control" id="image" name="image" accept="image/*" required>
              </div>
          </div>
          <div class="modal-footer bg-light">
            <button type="button" class="btn btn-secondary bg-white text-dark border" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-primary" id="saveBtn">Save Template</button>
          </div>
      </form>
    </div>
  </div>
</div>

<!-- Image Preview Modal (Clean Bootstrap) -->
<div class="modal fade" id="imagePreviewModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-centered">
    <div class="modal-content bg-transparent border-0">
        <div class="modal-header border-0 pb-0">
            <button type="button" class="btn-close btn-close-white ms-auto" data-bs-dismiss="modal" aria-label="Close" style="filter: invert(1) grayscale(100%) brightness(200%);"></button>
        </div>
        <div class="modal-body text-center pt-0">
            <img src="" id="previewFullImage" class="img-fluid rounded shadow" style="max-height: 85vh; object-fit: contain;">
            <h5 id="previewCaption" class="text-white mt-3 fw-medium" style="text-shadow: 0 2px 4px rgba(0,0,0,0.8);"></h5>
        </div>
    </div>
  </div>
</div>

<!-- jQuery and Bootstrap JS -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
$(document).ready(function() {
    
    // Mobile Sidebar Toggle
    $('#sidebarToggleBtn, .sidebar-overlay').on('click', function() {
        $('.sidebar').toggleClass('show');
        $('.sidebar-overlay').toggleClass('show');
    });

    // Pagination Variables
    let allTemplates = [];
    let currentPage = 1;
    let itemsPerPage = 8; // Number of items per page

    // Load Templates
    function loadTemplates() {
        $.ajax({
            url: 'https://upsoftech.com/biodata/api/templates.php?all=true',
            type: 'GET',
            success: function(response) {
                if (response.status === 'success' && response.data && response.data.length > 0) {
                    allTemplates = response.data; // API is already returning them ORDER BY id DESC
                    renderTable(1); // render first page
                } else {
                    allTemplates = [];
                    renderTable(1);
                }
            },
            error: function(xhr) {
                if(xhr.status === 404){
                    allTemplates = [];
                    renderTable(1);
                } else {
                    showAlert('danger', 'Failed to load templates');
                }
            }
        });
    }

    // Render Paginated Table
    function renderTable(page) {
        currentPage = page;
        let tbody = $('#templatesTable tbody');
        tbody.empty();

        if (allTemplates.length === 0) {
            tbody.html('<tr><td colspan="6" class="text-center py-5 text-muted"><i class="fas fa-folder-open mb-3 fs-1 d-block text-light"></i> No templates found. Add your first template!</td></tr>');
            $('#paginationControls').empty();
            $('#paginationInfo').text('Showing 0 to 0 of 0 entries');
            return;
        }

        let totalPages = Math.ceil(allTemplates.length / itemsPerPage);
        if (currentPage > totalPages) currentPage = totalPages;
        if (currentPage < 1) currentPage = 1;

        let start = (currentPage - 1) * itemsPerPage;
        let end = start + itemsPerPage;
        let paginatedItems = allTemplates.slice(start, end);

        paginatedItems.forEach(function(template) {
            let imgPath = template.image.replace('../', '');
            
            // Format status safely just in case it is saved in lowercase in DB
            let rawStatus = template.status ? template.status.trim() : 'Active';
            let displayStatus = rawStatus.charAt(0).toUpperCase() + rawStatus.slice(1).toLowerCase();
            let statusClass = (displayStatus === 'Active') ? 'badge-success' : 'badge-secondary';

            let tr = `
                <tr>
                    <td class="fw-semibold text-muted">#${template.id}</td>
                    <td>
                        <a href="https://upsoftech.com/biodata/${imgPath}" class="view-image-link" data-caption="${template.title}" title="Click to view full image">
                            <img src="https://upsoftech.com/biodata/${imgPath}" alt="${template.title}" class="template-img">
                        </a>
                    </td>
                    <td class="fw-semibold">${template.title}</td>
                    <td><a href="${template.link}" target="_blank" class="text-indigo-600 text-decoration-none"><i class="fas fa-external-link-alt me-1"></i> Open Link</a></td>
                    <td><span class="badge ${statusClass}">${displayStatus}</span></td>
                    <td class="text-end">
                        <button class="btn btn-sm btn-info edit-btn text-white me-1" data-id="${template.id}" data-title="${template.title}" data-link="${template.link}" data-status="${displayStatus}" title="Edit">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="btn btn-sm btn-danger delete-btn" data-id="${template.id}" title="Delete">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>
            `;
            tbody.append(tr);
        });

        renderPagination(totalPages);
    }

    function renderPagination(totalPages) {
        let pagHtml = '';
        let startItem = (currentPage - 1) * itemsPerPage + 1;
        let endItem = Math.min(currentPage * itemsPerPage, allTemplates.length);
        
        $('#paginationInfo').text(`Showing ${startItem} to ${endItem} of ${allTemplates.length} entries`);

        // Previous Button
        pagHtml += `<li class="page-item ${currentPage === 1 ? 'disabled' : ''}">
                        <a class="page-link" href="#" data-page="${currentPage - 1}">Previous</a>
                    </li>`;

        // Page Numbers
        for (let i = 1; i <= totalPages; i++) {
            pagHtml += `<li class="page-item ${currentPage === i ? 'active' : ''}">
                            <a class="page-link" href="#" data-page="${i}">${i}</a>
                        </li>`;
        }

        // Next Button
        pagHtml += `<li class="page-item ${currentPage === totalPages ? 'disabled' : ''}">
                        <a class="page-link" href="#" data-page="${currentPage + 1}">Next</a>
                    </li>`;

        $('#paginationControls').html(pagHtml);
    }

    // Pagination Click Event
    $(document).on('click', '.page-link', function(e) {
        e.preventDefault();
        if ($(this).parent().hasClass('disabled')) return;
        
        let page = $(this).data('page');
        if (page) {
            renderTable(page);
        }
    });

    // Image Preview Click Event
    $(document).on('click', '.view-image-link', function(e) {
        e.preventDefault();
        let src = $(this).attr('href');
        let caption = $(this).data('caption');
        $('#previewFullImage').attr('src', src);
        $('#previewCaption').text(caption);
        $('#imagePreviewModal').modal('show');
    });

    loadTemplates();

    // Open Add Modal
    $('#openAddModalBtn').on('click', function() {
        $('#templateForm')[0].reset();
        $('#template_id').val('');
        $('#templateModalLabel').text('Add New Template');
        $('#image').prop('required', true);
        $('#imageHelp').text('');
        $('#templateModal').modal('show');
    });

    // Open Edit Modal
    $(document).on('click', '.edit-btn', function() {
        let id = $(this).data('id');
        let title = $(this).data('title');
        let link = $(this).data('link');
        let status = $(this).data('status') || 'Active';

        $('#templateForm')[0].reset();
        $('#template_id').val(id);
        $('#title').val(title);
        $('#link').val(link);
        $('#status').val(status);
        $('#templateModalLabel').text('Edit Template #' + id);
        
        // Image is optional on update
        $('#image').prop('required', false);
        $('#imageHelp').text('(Leave blank to keep current image)');
        
        $('#templateModal').modal('show');
    });

    // Add / Edit Template Form Submit
    $('#templateForm').on('submit', function(e) {
        e.preventDefault();
        
        let saveBtn = $('#saveBtn');
        let originalText = saveBtn.html();
        saveBtn.html('<i class="fas fa-spinner fa-spin"></i> Saving...');
        saveBtn.prop('disabled', true);
        
        let fd = new FormData(this);
        let id = $('#template_id').val();
        let apiUrl = id ? 'https://upsoftech.com/biodata/api/update_template.php' : 'https://upsoftech.com/biodata/api/templates.php';
        
        $.ajax({
            url: apiUrl,
            type: 'POST',
            data: fd,
            processData: false,
            contentType: false,
            success: function(response) {
                saveBtn.html(originalText).prop('disabled', false);
                if (response.status === 'success') {
                    $('#templateModal').modal('hide');
                    $('#templateForm')[0].reset();
                    let msg = id ? 'Template updated successfully' : 'Template added successfully';
                    showAlert('success', '<i class="fas fa-check-circle me-2"></i> ' + msg);
                    loadTemplates();
                } else {
                    showAlert('danger', '<i class="fas fa-exclamation-circle me-2"></i> ' + (response.message || 'Failed to save template'));
                }
            },
            error: function() {
                saveBtn.html(originalText).prop('disabled', false);
                showAlert('danger', '<i class="fas fa-exclamation-triangle me-2"></i> An error occurred while saving template');
            }
        });
    });

    // Delete Template
    $(document).on('click', '.delete-btn', function() {
        if (confirm('Are you certain you want to delete this template? This action cannot be undone.')) {
            let id = $(this).data('id');
            let btn = $(this);
            btn.html('<i class="fas fa-spinner fa-spin"></i>');
            
            $.ajax({
                url: 'https://upsoftech.com/biodata/api/templates.php?id=' + id,
                type: 'DELETE',
                success: function(response) {
                    if (response.status === 'success') {
                        showAlert('success', '<i class="fas fa-check-circle me-2"></i> Template deleted successfully');
                        loadTemplates();
                    } else {
                        btn.html('<i class="fas fa-trash"></i>');
                        showAlert('danger', '<i class="fas fa-exclamation-circle me-2"></i> ' + (response.message || 'Failed to delete template'));
                    }
                },
                error: function() {
                    btn.html('<i class="fas fa-trash"></i>');
                    showAlert('danger', '<i class="fas fa-exclamation-triangle me-2"></i> An error occurred while deleting template');
                }
            });
        }
    });

    // Logout
    $('#logoutBtn').on('click', function(e) {
        e.preventDefault();
        $(this).html('<i class="fas fa-spinner fa-spin me-1"></i> Logging out...');
        $.ajax({
            url: 'https://upsoftech.com/biodata/api/auth/logout.php',
            type: 'POST',
            success: function() {
                document.cookie = "admin_auth=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/;";
                window.location.href = 'login.php';
            }
        });
    });

    // Helper to show alerts
    function showAlert(type, message) {
        let alertObj = $('#alertBox');
        alertObj.removeClass('d-none alert-success alert-danger alert-info alert-warning')
                .addClass(`alert-${type}`)
                .html(message);
        // Add animation class
        alertObj.hide().removeClass('d-none').slideDown(300);
        setTimeout(() => alertObj.slideUp(300, function() { $(this).addClass('d-none'); }), 4000);
    }
});
</script>
</body>
</html>
