// Container để chứa content
const contentContainer = document.getElementById('admin-content-container');

// Module navigation: load content via AJAX
function loadModule(target, route) {
    // Set active link
    document.querySelectorAll(".nav-link").forEach((link) => {
        link.classList.toggle("active", link.getAttribute("data-target") === target);
    });

    // Show loading indicator
    if (contentContainer) {
        contentContainer.innerHTML = '<div class="text-center py-5"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></div>';
    }

    // Load content via AJAX
    fetch(route, {
        method: 'GET',
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'text/html',
        }
    })
    .then(response => {
        // Xử lý lỗi 403 (Forbidden) - không có quyền truy cập
        if (response.status === 403) {
            if (contentContainer) {
                contentContainer.innerHTML = `
                    <div class="alert alert-warning">
                        <h5><i class="bi bi-exclamation-triangle me-2"></i>Không có quyền truy cập</h5>
                        <p>Bạn không có quyền truy cập trang này. Vui lòng liên hệ quản trị viên.</p>
                        <a href="${window.location.origin}/admin/products" class="btn btn-primary">
                            <i class="bi bi-arrow-left me-2"></i>Quay lại danh sách sản phẩm
                        </a>
                    </div>
                `;
            }
            return;
        }
        
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        return response.text();
    })
    .then(html => {
        if (!html) return; // Nếu đã xử lý lỗi 403 ở trên thì không làm gì thêm
        
        if (contentContainer) {
            contentContainer.innerHTML = html;
            
            // Execute any scripts in the loaded HTML
            const scripts = contentContainer.querySelectorAll('script');
            scripts.forEach(oldScript => {
                const newScript = document.createElement('script');
                Array.from(oldScript.attributes).forEach(attr => {
                    newScript.setAttribute(attr.name, attr.value);
                });
                newScript.appendChild(document.createTextNode(oldScript.innerHTML));
                oldScript.parentNode.replaceChild(newScript, oldScript);
            });
            
            // Re-initialize any scripts or event listeners
            initializeModuleEvents();
            
            // Initialize dashboard chart if on dashboard
            if (target === 'dashboard') {
                initializeDashboardChart();
            }
            
            // Update URL without reload
            const url = new URL(route, window.location.origin);
            window.history.pushState({ target: target, route: route }, '', url.pathname);
        }
    })
    .catch(error => {
        console.error('Error loading module:', error);
        if (contentContainer) {
            contentContainer.innerHTML = `
                <div class="alert alert-danger">
                    <h5><i class="bi bi-x-circle me-2"></i>Có lỗi xảy ra</h5>
                    <p>Có lỗi xảy ra khi tải nội dung. Vui lòng thử lại hoặc làm mới trang.</p>
                    <button onclick="window.location.reload()" class="btn btn-primary">
                        <i class="bi bi-arrow-clockwise me-2"></i>Làm mới trang
                    </button>
                </div>
            `;
        }
    });
}

// Initialize dashboard chart
function initializeDashboardChart() {
    // Script trong partial view sẽ tự động chạy khi được inject vào DOM
    // Chỉ cần đợi một chút để đảm bảo script đã được parse
    setTimeout(function() {
        const ctx = document.getElementById('monthlyStatsChart');
        if (ctx && !ctx.chartInstance && typeof Chart !== 'undefined') {
            // Nếu script chưa chạy, trigger lại DOMContentLoaded
            const event = new Event('DOMContentLoaded', { bubbles: true });
            document.dispatchEvent(event);
        }
    }, 100);
}

// Initialize event listeners for loaded content
function initializeModuleEvents() {
    // Handle pagination links
    document.querySelectorAll('.pagination a').forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            let href = this.getAttribute('href');
            if (href && href !== '#') {
                // Convert relative URL to absolute if needed
                if (href.startsWith('/')) {
                    href = window.location.origin + href;
                } else if (!href.startsWith('http')) {
                    href = window.location.origin + '/' + href;
                }
                loadModuleFromUrl(href);
            }
        });
    });

    // Handle search form
    const searchForm = document.getElementById('searchForm');
    if (searchForm) {
        searchForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            const params = new URLSearchParams(formData);
            const route = this.getAttribute('action') + '?' + params.toString();
            loadModuleFromUrl(route);
        });
    }
}

// Load module from URL
function loadModuleFromUrl(url) {
    const urlObj = new URL(url, window.location.origin);
    const path = urlObj.pathname;
    
    // Determine target from path
    let target = 'dashboard';
    let route = url;
    
    if (path.includes('products')) {
        target = 'products';
        route = url;
    } else if (path.includes('posts')) {
        target = 'posts';
        route = url;
    } else if (path.includes('users')) {
        target = 'users';
        route = url;
    } else if (path.includes('dashboard') || path === '/admin') {
        target = 'dashboard';
        route = url.includes('?') ? url : url.split('?')[0];
    }
    
    loadModule(target, route);
}

// Handle sidebar navigation
document.querySelectorAll("[data-target]").forEach((link) => {
    link.addEventListener("click", function (e) {
        e.preventDefault();
        const target = this.getAttribute("data-target");
        const route = this.getAttribute("data-route");
        
        if (target && route) {
            loadModule(target, route);
        }

        // if mobile, hide sidebar after click
        const mobileSb = document.getElementById("mobileSidebar");
        if (mobileSb && mobileSb.classList.contains("show")) {
            toggleMobileSidebar(false);
        }
    });
});

// Handle browser back/forward buttons
window.addEventListener('popstate', function(e) {
    if (e.state && e.state.route) {
        loadModuleFromUrl(e.state.route);
    } else {
        // Fallback: reload current page
        window.location.reload();
    }
});

// Mobile sidebar toggle
const btnToggle = document.getElementById("btn-toggle-sidebar");
const mobileSidebar = document.getElementById("mobileSidebar");
const overlayPlaceholder = document.getElementById("overlayPlaceholder");

function toggleMobileSidebar(show) {
    if (!mobileSidebar) return;
    if (show === undefined) show = !mobileSidebar.classList.contains("show");
    mobileSidebar.classList.toggle("show", show);
    mobileSidebar.setAttribute("aria-hidden", String(!show));

    // overlay
    if (overlayPlaceholder) {
        if (show) {
            const ov = document.createElement("div");
            ov.className = "overlay d-lg-none";
            ov.id = "mobileOverlay";
            ov.addEventListener("click", () => toggleMobileSidebar(false));
            overlayPlaceholder.appendChild(ov);
        } else {
            const existing = document.getElementById("mobileOverlay");
            if (existing) existing.remove();
        }
    }
}

if (btnToggle)
    btnToggle.addEventListener("click", () => toggleMobileSidebar(true));

// simple logout handler (demo)
const logoutBtn = document.getElementById("logoutBtn");
if (logoutBtn) {
    logoutBtn.addEventListener("click", function () {
        const logoutForm = document.getElementById("logoutForm");
        if (logoutForm) {
            logoutForm.submit();
        }
    });
}

// Initialize on page load
document.addEventListener("DOMContentLoaded", function() {
    // If content container exists, we're in SPA mode
    if (contentContainer) {
        // Initialize events for current content
        initializeModuleEvents();
        
        // Set initial active link based on current URL
        const currentPath = window.location.pathname;
        document.querySelectorAll(".nav-link").forEach((link) => {
            const route = link.getAttribute("data-route");
            if (route && currentPath.includes(new URL(route).pathname)) {
                link.classList.add("active");
            }
        });
    } else {
        // Fallback: old behavior for non-SPA pages
        const moduleContents = document.querySelectorAll(".module-content");
        
        if (moduleContents.length === 1) {
            const el = moduleContents[0];
            const id = el.getAttribute("id");
            if (id && id.startsWith("content-")) {
                const moduleName = id.replace("content-", "");
                el.classList.remove("d-none");
                document.querySelectorAll(".nav-link").forEach((link) => {
                    const href = link.getAttribute("href");
                    if (href && (
                        (moduleName === "dashboard" && href.includes("dashboard")) ||
                        (moduleName === "products" && href.includes("products"))
                    )) {
                        link.classList.add("active");
                    } else {
                        link.classList.remove("active");
                    }
                });
            }
        }
    }
});
