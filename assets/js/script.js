// Escape HTML characters to prevent XSS when rendering API data
function escapeHtml(text) {
    const div = document.createElement("div");
    div.textContent = text ?? "";
    return div.innerHTML;
}

// Fetch available food donations from PHP JSON API
function loadAvailableDonations() {
    const container = document.getElementById("food-list-container");
    if (!container) return;

    const searchInput = document.getElementById("search-input");
    const categorySelect = document.getElementById("category-filter");
    const baseUrl = container.getAttribute("data-base-url") || "";

    const search = searchInput ? searchInput.value.trim() : "";
    const categoryId = categorySelect ? categorySelect.value : "0";

    const apiUrl = `${baseUrl}/api/get_donations.php?search=${encodeURIComponent(search)}&category_id=${encodeURIComponent(categoryId)}`;

    container.innerHTML = `<div class="col-12 text-center py-4 text-muted">Loading available food...</div>`;

    fetch(apiUrl)
        .then(response => {
            if (!response.ok) {
                throw new Error("Network response was not ok");
            }
            return response.json();
        })
        .then(data => {
            if (data.status !== "success") {
                container.innerHTML = `<div class="col-12"><div class="alert alert-danger">${escapeHtml(data.message)}</div></div>`;
                return;
            }

            if (data.donations.length === 0) {
                container.innerHTML = `<div class="col-12"><div class="alert alert-info text-center mb-0">No available food donations found matching your filter.</div></div>`;
                return;
            }

            const fallbackImg = `${baseUrl}/assets/images/food-card.svg`;
            let html = "";
            data.donations.forEach(item => {
                const imgSrc = item.image_url ? escapeHtml(item.image_url) : fallbackImg;
                html += `
                    <div class="col-md-6 col-lg-4">
                        <div class="card h-100">
                            <img src="${imgSrc}" class="food-card-img" alt="${escapeHtml(item.food_name)}" onerror="this.onerror=null;this.src='${fallbackImg}';">
                            <div class="card-body d-flex flex-column">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="badge bg-success-subtle text-success">${escapeHtml(item.category_name)}</span>
                                    <small class="text-muted">Exp: ${escapeHtml(item.expiry_date)}</small>
                                </div>
                                <h5 class="card-title fw-bold">${escapeHtml(item.food_name)}</h5>
                                <p class="card-text small text-muted mb-1">
                                    <i class="bi bi-box me-1"></i> Quantity: ${escapeHtml(item.quantity)}
                                </p>
                                <p class="card-text small text-muted mb-1">
                                    <i class="bi bi-geo-alt me-1"></i> ${escapeHtml(item.location)}
                                </p>
                                <p class="card-text small text-muted mb-3">
                                    <i class="bi bi-person me-1"></i> Donor: ${escapeHtml(item.donor_name)}
                                </p>
                                <a href="${baseUrl}/receiver/food_details.php?id=${parseInt(item.donation_id, 10)}" class="btn btn-success btn-sm mt-auto">
                                    View Details &amp; Request
                                </a>
                            </div>
                        </div>
                    </div>
                `;
            });

            container.innerHTML = html;
        })
        .catch(() => {
            container.innerHTML = `<div class="col-12"><div class="alert alert-danger">Could not load donations. Please try again later.</div></div>`;
        });
}

document.addEventListener("DOMContentLoaded", function () {
    const container = document.getElementById("food-list-container");
    if (container) {
        loadAvailableDonations();

        const filterForm = document.getElementById("food-filter-form");
        const categorySelect = document.getElementById("category-filter");

        if (filterForm) {
            filterForm.addEventListener("submit", function (e) {
                e.preventDefault();
                loadAvailableDonations();
            });
        }

        if (categorySelect) {
            categorySelect.addEventListener("change", loadAvailableDonations);
        }
    }
});
