// Toggle mobile menu
function toggleMenu() {
    const menu = document.getElementById('mobileMenu');
    menu.classList.toggle('active');
}

// Smooth scroll for in-page links only
document.querySelectorAll('a.smooth-scroll').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
    });
});

// Galeri filter
const filterButtons = document.querySelectorAll('.filter-tab-button');
const achievementCards = document.querySelectorAll('.achievement-card-wrapper');

if (filterButtons.length > 0) {
    filterButtons.forEach(button => {
        button.addEventListener('click', () => {
            // Remove active class from all buttons
            filterButtons.forEach(btn => btn.classList.remove('active-tab'));
            // Add active class to clicked button
            button.classList.add('active-tab');

            const filter = button.getAttribute('data-filter');

            // Filter cards
            achievementCards.forEach(card => {
                if (filter === 'all' || card.getAttribute('data-category') === filter) {
                    card.style.display = 'block';
                    setTimeout(() => {
                        card.style.opacity = '1';
                        card.style.transform = 'scale(1)';
                    }, 10);
                } else {
                    card.style.opacity = '0';
                    card.style.transform = 'scale(0.8)';
                    setTimeout(() => {
                        card.style.display = 'none';
                    }, 300);
                }
            });
        });
    });
}

// Smooth scroll animation on page load
window.addEventListener('load', () => {
    const elements = document.querySelectorAll('.achievement-card-wrapper, .recent-achievement-item, .gallery-photo-item, .contact-info-item');
    elements.forEach((el, index) => {
        setTimeout(() => {
            el.style.opacity = '1';
            el.style.transform = 'translateY(0)';
        }, index * 50);
    });
});

// CTA Button Click
const ctaButton = document.querySelector('.cta-action-button');
if (ctaButton) {
    ctaButton.addEventListener('click', () => {
        alert('Terima kasih atas minat Anda! Halaman pendaftaran akan segera tersedia.');
    });
}

// Pencarian lokal di halaman saat ini
document.addEventListener('DOMContentLoaded', function() {
    const searchInputs = document.querySelectorAll('.search-box input, .mobile-search input');
    
    searchInputs.forEach(input => {
        input.addEventListener('keyup', function(e) {
            if (e.key === 'Enter') {
                const query = this.value.trim().toLowerCase();
                if (query === '') return;
                
                // Hapus highlight sebelumnya
                removeHighlights();
                
                // Cari dan highlight di konten halaman
                searchAndHighlight(query);
                
                // Scroll ke hasil pertama jika ada
                const firstHighlight = document.querySelector('.search-highlight');
                if (firstHighlight) {
                    firstHighlight.scrollIntoView({ behavior: 'smooth', block: 'center' });
                } else {
                    alert('Tidak ditemukan hasil untuk: ' + query);
                }
            }
        });
    });

    function searchAndHighlight(query) {
        const content = document.querySelector('.content-wrapper');
        if (!content) return;
        
        // Traverse semua teks node
        const walker = document.createTreeWalker(content, NodeFilter.SHOW_TEXT);
        let node;
        
        while (node = walker.nextNode()) {
            const parent = node.parentNode;
            if (parent.tagName === 'SCRIPT' || parent.tagName === 'STYLE') continue;
            
            const text = node.nodeValue.toLowerCase();
            const index = text.indexOf(query);
            
            if (index >= 0) {
                // Split dan highlight
                const before = node.nodeValue.substring(0, index);
                const match = node.nodeValue.substring(index, index + query.length);
                const after = node.nodeValue.substring(index + query.length);
                
                const span = document.createElement('span');
                span.className = 'search-highlight';
                span.textContent = match;
                
                const afterNode = document.createTextNode(after);
                
                parent.insertBefore(document.createTextNode(before), node);
                parent.insertBefore(span, node);
                parent.insertBefore(afterNode, node);
                parent.removeChild(node);
                
                // Reset walker ke node baru
                walker.currentNode = afterNode;
            }
        }
    }

    function removeHighlights() {
        const highlights = document.querySelectorAll('.search-highlight');
        highlights.forEach(highlight => {
            const parent = highlight.parentNode;
            parent.replaceChild(document.createTextNode(highlight.textContent), highlight);
            parent.normalize();
        });
    }
});