// DATA PRODUK
const products = [ 
    {
        id: 1,
        name: "Clutch",
        category: "clutch",
        desc: "Dompet dengan desain minimalis untuk aktivitas sehari-hari",
        image: "img/clutch.jpg"
    },
    {
        id: 2,
        name: "Shoulder Bag",
        category: "selempang",
        desc: "Shoulder Bag dari kulit sintetis dengan finishing premium",
        image: "img/shoulderbag.jpg"
    },
    {
        id: 3,
        name: "Totebag",
        category: "totebag",
        desc: "Tas untuk perjalanan akhir pekan yang praktis",
        image: "img/totebag.jpg"
    }
];

// NAVIGASI HALAMAN 
function navigateTo(event, page) {
    event.preventDefault(); 
    document.querySelectorAll('.page').forEach(p => p.classList.remove('active')); 
    document.getElementById(page).classList.add('active'); 
    window.scrollTo(0, 0);
}

// FILTER PRODUK
function filterProducts(event, filter) {
    document.querySelectorAll('.filter-btn').forEach(btn => btn.classList.remove('active')); 
    event.target.classList.add('active');  
    renderProducts(filter); 
}

// RENDER PRODUK
function renderProducts(filter = 'semua') { 
    const grid = document.getElementById('productsGrid');
    grid.innerHTML = '';  
    const filtered = filter === 'semua' ? products : products.filter(p => p.category === filter);
console.log(filtered);
    filtered.forEach(product => {
        const card = document.createElement('div');
        card.className = 'product-card';
        card.innerHTML = ` 
            <div class="product-image">
                <img src="${product.image}" alt="${product.name}">
            </div>

            <div class="product-info">
                <div class="product-category">${product.category}</div>
                <div class="product-name">${product.name}</div>
                <div class="product-desc">${product.desc}</div>
                <button class="btn" onclick="viewDetails('${product.name}')">Lihat Detail</button>
            </div>
        `;  
        grid.appendChild(card); 
    });
}

// LIHAT DETAIL
function viewDetails(productName) { 
    alert(`Detail produk: ${productName}\n\nHubungi kami untuk informasi lengkap.`);
}

// INISIALISASI
document.addEventListener('DOMContentLoaded', function() { 
    renderProducts(); 
});

// ===== NAVBAR SCROLL EFFECT =====
window.addEventListener('scroll', function() { 
  const nav = document.querySelector('nav');
  if (window.scrollY > 50) {
    nav.classList.add('scrolled'); 
  } else {
    nav.classList.remove('scrolled'); 
  }
});  
