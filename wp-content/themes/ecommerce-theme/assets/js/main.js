/**
 * E-Commerce Theme Storefront Client-Side Engine
 *
 * Handles standard interactions such as cart quick additions,
 * interactive product previews, and dynamic search filter adjustments.
 */

document.addEventListener('DOMContentLoaded', () => {
    // 1. Interactive Shopping Cart Preview Additions
    const cartButtons = document.querySelectorAll('.btn-add-to-cart');
    const cartPreviewText = document.querySelector('.cart-preview p');
    const cartBadge = document.querySelector('.cart-count-badge');
    let cartCount = 0;

    cartButtons.forEach(button => {
        button.addEventListener('click', (e) => {
            e.preventDefault();
            cartCount++;
            
            // Trigger animation on button
            button.innerHTML = '<i class="fa-solid fa-circle-check"></i> Added';
            button.style.background = '#10b981';
            
            setTimeout(() => {
                button.innerHTML = '<i class="fa-solid fa-bag-shopping"></i> Add to Cart';
                button.style.background = '';
            }, 1200);

            // Update widget text if present
            if (cartPreviewText) {
                cartPreviewText.innerHTML = `You have <strong>${cartCount}</strong> premium item(s) in your basket.`;
                cartPreviewText.classList.add('text-success');
            }

            // Update badge if present
            if (cartBadge) {
                cartBadge.textContent = cartCount;
                cartBadge.style.display = 'inline-block';
            }
        });
    });

    // 2. Dynamic Search Input filter hooks
    const searchForm = document.querySelector('.search-form');
    if (searchForm) {
        const searchInput = searchForm.querySelector('input[type="search"]');
        searchInput.addEventListener('input', (e) => {
            const query = e.target.value.toLowerCase().trim();
            const productCards = document.querySelectorAll('.product-card-item');

            productCards.forEach(card => {
                const title = card.querySelector('h5').textContent.toLowerCase();
                const category = card.querySelector('.text-gradient-primary').textContent.toLowerCase();
                
                if (title.includes(query) || category.includes(query)) {
                    card.style.display = 'block';
                    card.style.opacity = '1';
                } else {
                    card.style.opacity = '0';
                    setTimeout(() => {
                        if (card.style.opacity === '0') card.style.display = 'none';
                    }, 300);
                }
            });
        });
    }
});
