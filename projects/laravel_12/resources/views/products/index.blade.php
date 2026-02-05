@extends('layouts.app')

@section('title', 'Product Management')

@push('styles')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap');

    :root {
        --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        --secondary-gradient: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        --success-gradient: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        --danger-gradient: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
        --dark-bg: #0f0f23;
        --card-bg: rgba(255, 255, 255, 0.08);
        --card-hover: rgba(255, 255, 255, 0.12);
        --text-primary: #ffffff;
        --text-secondary: #a0a0c8;
        --border-color: rgba(255, 255, 255, 0.1);
        --shadow-glow: 0 8px 32px rgba(102, 126, 234, 0.3);
    }

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: 'Outfit', sans-serif;
        background: var(--dark-bg);
        background-image:
            radial-gradient(circle at 20% 50%, rgba(102, 126, 234, 0.15) 0%, transparent 50%),
            radial-gradient(circle at 80% 80%, rgba(245, 87, 108, 0.15) 0%, transparent 50%),
            radial-gradient(circle at 40% 20%, rgba(79, 172, 254, 0.1) 0%, transparent 50%);
        min-height: 100vh;
        color: var(--text-primary);
        overflow-x: hidden;
    }

    .product-container {
        max-width: 1400px;
        margin: 0 auto;
        padding: 2rem;
        animation: fadeIn 0.6s ease-out;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(20px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .header {
        text-align: center;
        margin-bottom: 3rem;
        position: relative;
    }

    .header h1 {
        font-size: 3.5rem;
        font-weight: 800;
        background: var(--primary-gradient);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        margin-bottom: 0.5rem;
        letter-spacing: -0.02em;
        animation: slideDown 0.8s cubic-bezier(0.16, 1, 0.3, 1);
    }

    @keyframes slideDown {
        from {
            opacity: 0;
            transform: translateY(-30px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .header p {
        color: var(--text-secondary);
        font-size: 1.1rem;
        font-weight: 300;
    }

    .controls {
        display: flex;
        gap: 1rem;
        margin-bottom: 2rem;
        flex-wrap: wrap;
        align-items: center;
        animation: slideUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) 0.2s backwards;
    }

    @keyframes slideUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .search-box {
        flex: 1;
        position: relative;
        min-width: 280px;
    }

    .search-box input {
        width: 100%;
        padding: 1rem 1.5rem 1rem 3.5rem;
        background: var(--card-bg);
        backdrop-filter: blur(10px);
        border: 1px solid var(--border-color);
        border-radius: 16px;
        color: var(--text-primary);
        font-family: 'Outfit', sans-serif;
        font-size: 1rem;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .search-box input:focus {
        outline: none;
        border-color: rgba(102, 126, 234, 0.5);
        background: var(--card-hover);
        box-shadow: var(--shadow-glow);
    }

    .search-box::before {
        content: '🔍';
        position: absolute;
        left: 1.2rem;
        top: 50%;
        transform: translateY(-50%);
        font-size: 1.2rem;
    }

    .btn {
        padding: 1rem 2rem;
        border: none;
        border-radius: 16px;
        font-family: 'Outfit', sans-serif;
        font-weight: 600;
        font-size: 1rem;
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        overflow: hidden;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    .btn::before {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        width: 0;
        height: 0;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.2);
        transform: translate(-50%, -50%);
        transition: width 0.6s, height 0.6s;
    }

    .btn:hover::before {
        width: 300px;
        height: 300px;
    }

    .btn-primary {
        background: var(--primary-gradient);
        color: white;
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(102, 126, 234, 0.6);
    }

    .btn-success {
        background: var(--success-gradient);
        color: white;
    }

    .btn-danger {
        background: var(--danger-gradient);
        color: white;
    }

    .products-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
        gap: 1.5rem;
        margin-top: 2rem;
    }

    .product-card {
        background: var(--card-bg);
        backdrop-filter: blur(10px);
        border: 1px solid var(--border-color);
        border-radius: 24px;
        padding: 1.5rem;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        overflow: hidden;
        animation: scaleIn 0.5s cubic-bezier(0.16, 1, 0.3, 1) backwards;
    }

    @keyframes scaleIn {
        from {
            opacity: 0;
            transform: scale(0.9);
        }

        to {
            opacity: 1;
            transform: scale(1);
        }
    }

    .product-card:hover {
        background: var(--card-hover);
        border-color: rgba(102, 126, 234, 0.3);
        transform: translateY(-8px);
        box-shadow: var(--shadow-glow);
    }

    .product-card::after {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: var(--primary-gradient);
        transform: scaleX(0);
        transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .product-card:hover::after {
        transform: scaleX(1);
    }

    .product-image {
        width: 100%;
        height: 200px;
        background: linear-gradient(135deg, rgba(102, 126, 234, 0.2) 0%, rgba(118, 75, 162, 0.2) 100%);
        border-radius: 16px;
        margin-bottom: 1rem;
        overflow: hidden;
        position: relative;
    }

    .product-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .product-card:hover .product-image img {
        transform: scale(1.1);
    }

    .product-title {
        font-size: 1.5rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
        color: var(--text-primary);
    }

    .product-description {
        color: var(--text-secondary);
        font-size: 0.95rem;
        margin-bottom: 1rem;
        line-height: 1.6;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .product-info {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1rem;
        padding-top: 1rem;
        border-top: 1px solid var(--border-color);
    }

    .product-price {
        font-size: 1.8rem;
        font-weight: 800;
        background: var(--success-gradient);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .product-quantity {
        color: var(--text-secondary);
        font-size: 0.9rem;
    }

    .product-actions {
        display: flex;
        gap: 0.5rem;
    }

    .btn-sm {
        padding: 0.6rem 1.2rem;
        font-size: 0.9rem;
        border-radius: 12px;
    }

    /* Modal Styles */
    .modal {
        display: none;
        position: fixed;
        z-index: 1000;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.8);
        backdrop-filter: blur(8px);
        animation: fadeIn 0.3s ease-out;
    }

    .modal-content {
        background: var(--dark-bg);
        margin: 5% auto;
        padding: 0;
        border: 1px solid var(--border-color);
        border-radius: 32px;
        width: 90%;
        max-width: 600px;
        overflow: hidden;
        animation: modalSlideIn 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5);
    }

    @keyframes modalSlideIn {
        from {
            opacity: 0;
            transform: translateY(-50px) scale(0.95);
        }

        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }

    .modal-header {
        background: var(--primary-gradient);
        padding: 2rem;
        position: relative;
    }

    .modal-header h2 {
        margin: 0;
        font-size: 2rem;
        font-weight: 800;
        color: white;
    }

    .close {
        color: white;
        position: absolute;
        right: 2rem;
        top: 2rem;
        font-size: 2rem;
        font-weight: 300;
        cursor: pointer;
        transition: transform 0.3s;
    }

    .close:hover {
        transform: rotate(90deg);
    }

    .modal-body {
        padding: 2rem;
    }

    .form-group {
        margin-bottom: 1.5rem;
    }

    .form-group label {
        display: block;
        margin-bottom: 0.5rem;
        color: var(--text-primary);
        font-weight: 600;
        font-size: 0.95rem;
    }

    .form-group input,
    .form-group textarea,
    .form-group select {
        width: 100%;
        padding: 1rem;
        background: var(--card-bg);
        border: 1px solid var(--border-color);
        border-radius: 12px;
        color: var(--text-primary);
        font-family: 'Outfit', sans-serif;
        font-size: 1rem;
        transition: all 0.3s;
    }

    .form-group input:focus,
    .form-group textarea:focus,
    .form-group select:focus {
        outline: none;
        border-color: rgba(102, 126, 234, 0.5);
        background: var(--card-hover);
        box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
    }

    .form-group textarea {
        resize: vertical;
        min-height: 100px;
    }

    .status-badge {
        display: inline-block;
        padding: 0.3rem 0.8rem;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 600;
        text-transform: uppercase;
    }

    .status-active {
        background: rgba(79, 172, 254, 0.2);
        color: #4facfe;
    }

    .status-inactive {
        background: rgba(250, 112, 154, 0.2);
        color: #fa709a;
    }

    .loading {
        text-align: center;
        padding: 3rem;
        color: var(--text-secondary);
        font-size: 1.2rem;
    }

    .empty-state {
        text-align: center;
        padding: 4rem 2rem;
        animation: fadeIn 0.6s ease-out;
    }

    .empty-state h3 {
        font-size: 2rem;
        margin-bottom: 1rem;
        color: var(--text-primary);
    }

    .empty-state p {
        color: var(--text-secondary);
        font-size: 1.1rem;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .header h1 {
            font-size: 2.5rem;
        }

        .controls {
            flex-direction: column;
        }

        .search-box {
            width: 100%;
        }

        .products-grid {
            grid-template-columns: 1fr;
        }

        .modal-content {
            width: 95%;
            margin: 10% auto;
        }
    }

    /* Smooth Scrollbar */
    ::-webkit-scrollbar {
        width: 10px;
    }

    ::-webkit-scrollbar-track {
        background: var(--dark-bg);
    }

    ::-webkit-scrollbar-thumb {
        background: var(--primary-gradient);
        border-radius: 10px;
    }

    ::-webkit-scrollbar-thumb:hover {
        background: var(--secondary-gradient);
    }
</style>
@endpush

@section('content')
<div class="product-container">
    <div class="header">
        <h1>🛍️ Product Management</h1>
        <p>Manage your products with style and efficiency</p>
    </div>

    <div class="controls">
        <div class="search-box">
            <input type="text" id="searchInput" placeholder="Search products...">
        </div>
        <button class="btn btn-primary" id="createProductBtn">
            <span>➕</span>
            <span>Create Product</span>
        </button>
    </div>

    <div class="products-grid" id="productsGrid">
        <div class="loading">⏳ Loading products...</div>
    </div>
</div>

<!-- Product Modal -->
<div id="productModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2 id="modalTitle">Create Product</h2>
            <span class="close">&times;</span>
        </div>
        <div class="modal-body">
            <form id="productForm">
                <input type="hidden" id="productId">

                <div class="form-group">
                    <label for="name">Product Name *</label>
                    <input type="text" id="name" name="name" required>
                </div>

                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea id="description" name="description"></textarea>
                </div>

                <div class="form-group">
                    <label for="price">Price *</label>
                    <input type="number" id="price" name="price" step="0.01" min="0" required>
                </div>

                <div class="form-group">
                    <label for="quantity">Quantity *</label>
                    <input type="number" id="quantity" name="quantity" min="0" required>
                </div>

                <div class="form-group">
                    <label for="image_url">Image URL</label>
                    <input type="url" id="image_url" name="image_url">
                </div>

                <div class="form-group">
                    <label for="status">Status</label>
                    <select id="status" name="status">
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>

                <div class="form-group">
                    <button type="submit" class="btn btn-success" style="width: 100%;">
                        <span id="submitBtnText">💾 Save Product</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function () {
        // CSRF Token setup
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        // Load products on page load
        loadProducts();

        // Search functionality
        let searchTimeout;
        $('#searchInput').on('input', function () {
            clearTimeout(searchTimeout);
            const keyword = $(this).val();

            searchTimeout = setTimeout(function () {
                if (keyword.trim() === '') {
                    loadProducts();
                } else {
                    searchProducts(keyword);
                }
            }, 500);
        });

        // Open create modal
        $('#createProductBtn').click(function () {
            resetForm();
            $('#modalTitle').text('Create Product');
            $('#submitBtnText').text('💾 Save Product');
            $('#productModal').fadeIn(300);
        });

        // Close modal
        $('.close, .modal').click(function (e) {
            if (e.target === this) {
                $('#productModal').fadeOut(300);
            }
        });

        // Form submission
        $('#productForm').submit(function (e) {
            e.preventDefault();

            const productId = $('#productId').val();
            const formData = {
                name: $('#name').val(),
                description: $('#description').val(),
                price: $('#price').val(),
                quantity: $('#quantity').val(),
                image_url: $('#image_url').val(),
                status: $('#status').val()
            };

            if (productId) {
                updateProduct(productId, formData);
            } else {
                createProduct(formData);
            }
        });

        // Load all products
        function loadProducts() {
            $('#productsGrid').html('<div class="loading">⏳ Loading products...</div>');

            $.ajax({
                url: '{{ route("products.list") }}',
                method: 'GET',
                success: function (products) {
                    renderProducts(products);
                },
                error: function () {
                    $('#productsGrid').html('<div class="empty-state"><h3>❌ Error</h3><p>Failed to load products</p></div>');
                }
            });
        }

        // Search products
        function searchProducts(keyword) {
            $.ajax({
                url: '{{ route("products.search") }}',
                method: 'GET',
                data: { keyword: keyword },
                success: function (products) {
                    renderProducts(products);
                }
            });
        }

        // Create product
        function createProduct(data) {
            $.ajax({
                url: '{{ route("products.store") }}',
                method: 'POST',
                data: data,
                success: function (response) {
                    $('#productModal').fadeOut(300);
                    loadProducts();
                    alert('✅ Product created successfully!');
                },
                error: function (xhr) {
                    alert('❌ Error: ' + (xhr.responseJSON?.message || 'Failed to create product'));
                }
            });
        }

        // Update product
        function updateProduct(id, data) {
            $.ajax({
                url: `/products/${id}`,
                method: 'PUT',
                data: data,
                success: function (response) {
                    $('#productModal').fadeOut(300);
                    loadProducts();
                    alert('✅ Product updated successfully!');
                },
                error: function (xhr) {
                    alert('❌ Error: ' + (xhr.responseJSON?.message || 'Failed to update product'));
                }
            });
        }

        // Delete product
        window.deleteProduct = function (id) {
            if (confirm('🗑️ Are you sure you want to delete this product?')) {
                $.ajax({
                    url: `/products/${id}`,
                    method: 'DELETE',
                    success: function (response) {
                        loadProducts();
                        alert('✅ Product deleted successfully!');
                    },
                    error: function (xhr) {
                        alert('❌ Error: ' + (xhr.responseJSON?.message || 'Failed to delete product'));
                    }
                });
            }
        };

        // Edit product
        window.editProduct = function (id) {
            $.ajax({
                url: `/products/${id}`,
                method: 'GET',
                success: function (product) {
                    $('#productId').val(product.id);
                    $('#name').val(product.name);
                    $('#description').val(product.description);
                    $('#price').val(product.price);
                    $('#quantity').val(product.quantity);
                    $('#image_url').val(product.image_url);
                    $('#status').val(product.status);

                    $('#modalTitle').text('Edit Product');
                    $('#submitBtnText').text('💾 Update Product');
                    $('#productModal').fadeIn(300);
                }
            });
        };

        // Render products
        function renderProducts(products) {
            if (products.length === 0) {
                $('#productsGrid').html(`
                <div class="empty-state">
                    <h3>📦 No Products Found</h3>
                    <p>Start by creating your first product!</p>
                </div>
            `);
                return;
            }

            let html = '';
            products.forEach((product, index) => {
                const imageSrc = product.image_url || 'data:image/svg+xml,%3Csvg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 400 300"%3E%3Crect fill="%23667eea" width="400" height="300"/%3E%3Ctext x="50%25" y="50%25" dominant-baseline="middle" text-anchor="middle" font-family="sans-serif" font-size="40" fill="white"%3ENo Image%3C/text%3E%3C/svg%3E';

                html += `
                <div class="product-card" style="animation-delay: ${index * 0.1}s">
                    <div class="product-image">
                        <img src="${imageSrc}" alt="${product.name}" onerror="this.src='data:image/svg+xml,%3Csvg xmlns=\\'http://www.w3.org/2000/svg\\' viewBox=\\'0 0 400 300\\'%3E%3Crect fill=\\'%23667eea\\' width=\\'400\\' height=\\'300\\'/%3E%3Ctext x=\\'50%25\\' y=\\'50%25\\' dominant-baseline=\\'middle\\' text-anchor=\\'middle\\' font-family=\\'sans-serif\\' font-size=\\'40\\' fill=\\'white\\'%3ENo Image%3C/text%3E%3C/svg%3E'">
                    </div>
                    <h3 class="product-title">${product.name}</h3>
                    <p class="product-description">${product.description || 'No description available'}</p>
                    <div class="product-info">
                        <div class="product-price">$${parseFloat(product.price).toFixed(2)}</div>
                        <div class="product-quantity">Qty: ${product.quantity}</div>
                    </div>
                    <div class="product-info">
                        <span class="status-badge status-${product.status}">${product.status}</span>
                        <div class="product-actions">
                            <button class="btn btn-sm btn-primary" onclick="editProduct(${product.id})">✏️ Edit</button>
                            <button class="btn btn-sm btn-danger" onclick="deleteProduct(${product.id})">🗑️</button>
                        </div>
                    </div>
                </div>
            `;
            });

            $('#productsGrid').html(html);
        }

        // Reset form
        function resetForm() {
            $('#productForm')[0].reset();
            $('#productId').val('');
        }
    });
</script>
@endpush