
$(document).ready(function() {
   
    $('[data-bs-toggle="tooltip"]').tooltip();
    
 
    $('[data-bs-toggle="popover"]').popover();
 
    updateCartCount();
    
    $('.alert').delay(5000).fadeOut(300);
 
    $('a[href^="#"]').on('click', function(event) {
        var target = $(this.getAttribute('href'));
        if (target.length) {
            event.preventDefault();
            $('html, body').stop().animate({
                scrollTop: target.offset().top - 70
            }, 1000);
        }
    });
    
    $('form').on('submit', function() {
        var $submitBtn = $(this).find('button[type="submit"]');
        $submitBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-2"></i>Đang xử lý...');
    });
    
 
    if ('IntersectionObserver' in window) {
        const imageObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    img.src = img.dataset.src;
                    img.classList.remove('lazy');
                    imageObserver.unobserve(img);
                }
            });
        });
        
        document.querySelectorAll('img.lazy').forEach(img => {
            imageObserver.observe(img);
        });
    }
    
 
    $(document).on('submit', '.add-to-cart-form', function(e) {
        e.preventDefault();
        
        var $form = $(this);
        var $button = $form.find('button[type="submit"]');
        var originalText = $button.html();
        
        $button.prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-2"></i>Đang thêm...');
        
        $.ajax({
            url: $form.attr('action'),
            method: 'POST',
            data: $form.serialize(),
            success: function(response) {
                $button.html('<i class="fas fa-check me-2"></i>Đã thêm!');
                updateCartCount();
                
                setTimeout(function() {
                    $button.prop('disabled', false).html(originalText);
                }, 2000);
            },
            error: function() {
                $button.html('<i class="fas fa-times me-2"></i>Lỗi!');
                setTimeout(function() {
                    $button.prop('disabled', false).html(originalText);
                }, 2000);
            }
        });
    });
    
    var searchTimeout;
    $('input[name="q"]').on('input', function() {
        clearTimeout(searchTimeout);
        var query = $(this).val();
        
        if (query.length >= 2) {
            searchTimeout = setTimeout(function() {
                
                console.log('Search for:', query);
            }, 500);
        }
    });
    
   
    $('.price-range').on('input', function() {
        var minPrice = $('#min-price').val();
        var maxPrice = $('#max-price').val();
        $('#price-display').text(formatCurrency(minPrice) + ' - ' + formatCurrency(maxPrice));
    });
    
  
    $('.wishlist-btn').on('click', function() {
        var $btn = $(this);
        var productId = $btn.data('product-id');
        
        $.ajax({
            url: '/wishlist/toggle',
            method: 'POST',
            data: {
                product_id: productId,
                csrf_token: $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                if (response.in_wishlist) {
                    $btn.addClass('active').html('<i class="fas fa-heart"></i>');
                } else {
                    $btn.removeClass('active').html('<i class="far fa-heart"></i>');
                }
            }
        });
    });
});

function updateCartCount() {
    $.get('/cart/count', function(response) {
        $('#cart-count').text(response.count);
    });
}


function formatCurrency(amount) {
    return new Intl.NumberFormat('vi-VN', {
        style: 'currency',
        currency: 'VND'
    }).format(amount);
}

function debounce(func, wait, immediate) {
    var timeout;
    return function() {
        var context = this, args = arguments;
        var later = function() {
            timeout = null;
            if (!immediate) func.apply(context, args);
        };
        var callNow = immediate && !timeout;
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
        if (callNow) func.apply(context, args);
    };
}

function initImageZoom() {
    $('.product-image').on('click', function() {
        var src = $(this).attr('src');
        $('#imageZoomModal .modal-body img').attr('src', src);
        $('#imageZoomModal').modal('show');
    });
}


function updateStockLevel(stock) {
    if (stock >= 10) {
        return '<span class="text-success"><i class="fas fa-check-circle me-1"></i>Còn hàng</span>';
    } else if (stock > 0) {
        return '<span class="text-warning"><i class="fas fa-exclamation-triangle me-1"></i>Sắp hết hàng</span>';
    } else {
        return '<span class="text-danger"><i class="fas fa-times-circle me-1"></i>Hết hàng</span>';
    }
}


function addToRecentlyViewed(productId, productName, productImage, productPrice) {
    var recentlyViewed = JSON.parse(sessionStorage.getItem('recentlyViewed') || '[]');
    
    recentlyViewed = recentlyViewed.filter(item => item.id !== productId);
   
    recentlyViewed.unshift({
        id: productId,
        name: productName,
        image: productImage,
        price: productPrice,
        timestamp: new Date().getTime()
    });
 
    recentlyViewed = recentlyViewed.slice(0, 5);
    
    sessionStorage.setItem('recentlyViewed', JSON.stringify(recentlyViewed));
}

function loadRecentlyViewed() {
    var recentlyViewed = JSON.parse(sessionStorage.getItem('recentlyViewed') || '[]');
    
    if (recentlyViewed.length > 0) {
        var html = '';
        recentlyViewed.forEach(function(product) {
            html += `
                <div class="col-md-3 mb-3">
                    <div class="card">
                        <img src="${product.image}" class="card-img-top" alt="${product.name}">
                        <div class="card-body">
                            <h6 class="card-title">${product.name}</h6>
                            <p class="card-text text-primary">${formatCurrency(product.price)}</p>
                            <a href="/products/${product.id}" class="btn btn-sm btn-outline-primary w-100">Xem lại</a>
                        </div>
                    </div>
                </div>
            `;
        });
        
        $('#recently-viewed-products').html(html);
        $('#recently-viewed-section').show();
    }
}

$(document).ready(function() {
    loadRecentlyViewed();
    initImageZoom();
});