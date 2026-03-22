// Mobile Menu Toggle
const menuToggle = document.querySelector('.menu-toggle');
const navLinks = document.querySelector('.nav-links');

menuToggle.addEventListener('click', () => {
    navLinks.classList.toggle('active');
    menuToggle.classList.toggle('active');
});

// Animated Counter for Stats
function animateCounter(element, target) {
    let current = 0;
    const increment = target / 100;
    const timer = setInterval(() => {
        current += increment;
        if (current >= target) {
            current = target;
            clearInterval(timer);
        }
        element.textContent = Math.floor(current);
    }, 20);
}

// Initialize counters when in viewport
const stats = document.querySelectorAll('.stat-number');
const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            const target = parseInt(entry.target.getAttribute('data-count'));
            animateCounter(entry.target, target);
            observer.unobserve(entry.target);
        }
    });
}, { threshold: 0.5 });

stats.forEach(stat => observer.observe(stat));

// Search functionality
const searchBtn = document.querySelector('.search-btn');
const searchInput = document.querySelector('.search-box input');

const searchRoutes = [
    {
        url: 'ransomware.php',
        keywords: ['ransomware', 'malware', 'backup', 'recovery', 'extortion']
    },
    {
        url: 'phishing.php',
        keywords: ['phishing', 'email scam', 'spear phishing', 'social engineering', 'fake link']
    },
    {
        url: 'encryption.php',
        keywords: ['encryption', 'cipher', 'cryptography', 'decrypt', 'encrypted data']
    },
    {
        url: 'network.php',
        keywords: ['network', 'firewall', 'vpn', 'router', 'wi-fi', 'wifi', 'intrusion']
    },
    {
        url: 'password.php',
        keywords: ['password', 'passphrase', '2fa', 'mfa', 'authentication', 'login security']
    },
    {
        url: 'mobile-security-guide.php',
        keywords: ['mobile', 'android', 'ios', 'phone security', 'app permissions', 'device security']
    },
    {
        url: 'ai-cyber-defense.php',
        keywords: ['ai security', 'machine learning', 'threat detection', 'anomaly detection', 'ai cyber defense']
    },
    {
        url: 'quantum-analysis.php',
        keywords: ['quantum', 'post-quantum', 'quantum encryption', 'quantum cryptography']
    },
    {
        url: 'scanner.php',
        keywords: ['scanner', 'vulnerability', 'scan', 'security test', 'security assessment']
    },
    {
        url: 'quiz.php',
        keywords: ['quiz', 'test knowledge', 'cyber quiz', 'assessment']
    }
];

function findBestSearchRoute(query) {
    const normalizedQuery = query.toLowerCase().trim();
    if (!normalizedQuery) {
        return null;
    }

    let bestMatch = null;
    let bestScore = 0;

    searchRoutes.forEach(route => {
        let score = 0;

        route.keywords.forEach(keyword => {
            const normalizedKeyword = keyword.toLowerCase();
            if (normalizedQuery.includes(normalizedKeyword)) {
                score += normalizedKeyword.length;
            }
            if (normalizedKeyword.includes(normalizedQuery)) {
                score += Math.max(1, normalizedQuery.length - 1);
            }
        });

        if (score > bestScore) {
            bestScore = score;
            bestMatch = route;
        }
    });

    return bestMatch;
}

function performSearch() {
    if (!searchInput) {
        return;
    }

    const query = searchInput.value.trim();
    if (!query) {
        return;
    }

    const match = findBestSearchRoute(query);

    if (match) {
        window.location.href = `${match.url}?q=${encodeURIComponent(query)}`;
        return;
    }

    window.location.href = `content.php?search=${encodeURIComponent(query)}`;
}

if (searchBtn && searchInput) {
    searchBtn.addEventListener('click', performSearch);

    searchInput.addEventListener('keypress', (e) => {
        if (e.key === 'Enter') {
            performSearch();
        }
    });
}

// Tag click functionality
const tags = document.querySelectorAll('.tag');
tags.forEach(tag => {
    tag.addEventListener('click', () => {
        searchInput.value = tag.textContent.substring(1);
        searchBtn.click();
    });
});

// Card hover effects
const cards = document.querySelectorAll('.insight-card');
cards.forEach(card => {
    card.addEventListener('mouseenter', () => {
        card.style.transform = 'translateY(-10px)';
    });
    
    card.addEventListener('mouseleave', () => {
        card.style.transform = 'translateY(0)';
    });
});

// Follow button functionality
const followBtns = document.querySelectorAll('.follow-btn');
followBtns.forEach(btn => {
    btn.addEventListener('click', function() {
        const isFollowing = this.classList.contains('following');
        
        if (isFollowing) {
            this.classList.remove('following');
            this.innerHTML = '<i class="fas fa-plus"></i> Follow';
            this.style.background = 'rgba(0, 255, 255, 0.1)';
            this.style.color = 'var(--neon-cyan)';
            alert('Unfollowed');
        } else {
            this.classList.add('following');
            this.innerHTML = '<i class="fas fa-check"></i> Following';
            this.style.background = 'var(--neon-cyan)';
            this.style.color = 'var(--dark-black)';
            alert('Now following this expert');
        }
    });
});

// Matrix data stream animation
function createDataStream() {
    const dataStream = document.querySelector('.data-stream');
    if (!dataStream) return;
    
    setInterval(() => {
        const dataBit = document.createElement('div');
        dataBit.className = 'data-bit';
        dataBit.textContent = Math.random() > 0.5 ? '1' : '0';
        dataBit.style.animationDelay = `${Math.random() * 2}s`;
        dataBit.style.left = `${Math.random() * 100}%`;
        
        dataStream.appendChild(dataBit);
        
        // Remove after animation
        setTimeout(() => {
            dataBit.remove();
        }, 3000);
    }, 300);
}

// Glowing effect for cards
function addGlowEffect() {
    const cards = document.querySelectorAll('.insight-card');
    cards.forEach(card => {
        card.addEventListener('mousemove', (e) => {
            const rect = card.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;
            
            const glow = card.querySelector('.card-glow');
            if (glow) {
                glow.style.left = `${x}px`;
                glow.style.top = `${y}px`;
            }
        });
    });
}

// Parallax effect for matrix background
window.addEventListener('scroll', () => {
    const scrolled = window.pageYOffset;
    const matrixBg = document.querySelector('.matrix-bg');
    if (matrixBg) {
        matrixBg.style.transform = `translateY(${scrolled * 0.5}px)`;
    }
});

// Initialize animations on page load
document.addEventListener('DOMContentLoaded', () => {
    // Start data stream
    createDataStream();
    
    // Add glow effects
    addGlowEffect();
    
    // Add typing animation to search placeholder
    const searchPlaceholders = [
        "Search for ransomware protection...",
        "Search for phishing detection...",
        "Search for encryption methods...",
        "Search for network security...",
        
    ];
    
    let currentPlaceholder = 0;
    let charIndex = 0;
    let isDeleting = false;
    
    function typeSearchPlaceholder() {
        const input = searchInput;
        if (!input) return;
        
        const currentText = searchPlaceholders[currentPlaceholder];
        
        if (isDeleting) {
            input.placeholder = currentText.substring(0, charIndex - 1);
            charIndex--;
        } else {
            input.placeholder = currentText.substring(0, charIndex + 1);
            charIndex++;
        }
        
        if (!isDeleting && charIndex === currentText.length) {
            isDeleting = true;
            setTimeout(typeSearchPlaceholder, 2000);
        } else if (isDeleting && charIndex === 0) {
            isDeleting = false;
            currentPlaceholder = (currentPlaceholder + 1) % searchPlaceholders.length;
            setTimeout(typeSearchPlaceholder, 500);
        } else {
            setTimeout(typeSearchPlaceholder, isDeleting ? 50 : 100);
        }
    }
    
    // Start typing animation
    typeSearchPlaceholder();
    
    // Add cyber sound effects
    const buttons = document.querySelectorAll('button, .nav-btn, .card-link');
    buttons.forEach(btn => {
        btn.addEventListener('click', () => {
            // In a real implementation, you would play a sound effect
            console.log('Cyber click sound would play here');
        });
    });
});

// Security scan animation
function startSecurityScan() {
    const scanLine = document.createElement('div');
    scanLine.className = 'security-scan';
    scanLine.style.position = 'fixed';
    scanLine.style.top = '0';
    scanLine.style.left = '0';
    scanLine.style.width = '100%';
    scanLine.style.height = '3px';
    scanLine.style.background = 'linear-gradient(90deg, transparent, var(--neon-cyan), transparent)';
    scanLine.style.zIndex = '9999';
    scanLine.style.boxShadow = '0 0 10px var(--neon-cyan)';
    scanLine.style.animation = 'scan 3s linear';
    
    document.body.appendChild(scanLine);
    
    setTimeout(() => {
        scanLine.remove();
    }, 3000);
}

// Add scan animation to CSS
const styleSheet = document.createElement('style');
styleSheet.textContent = `
    @keyframes scan {
        0% { transform: translateY(0); opacity: 0; }
        10% { opacity: 1; }
        90% { opacity: 1; }
        100% { transform: translateY(100vh); opacity: 0; }
    }
`;
document.head.appendChild(styleSheet);

// Start scan on page load and periodically
startSecurityScan();
setInterval(startSecurityScan, 15000);

// Handle window resize
let resizeTimer;
window.addEventListener('resize', () => {
    clearTimeout(resizeTimer);
    resizeTimer = setTimeout(() => {
        // Re-initialize any layout-dependent elements
        console.log('Window resized - layout recalculated');
    }, 250);
});

// Keyboard shortcuts
document.addEventListener('keydown', (e) => {
    // Ctrl/Cmd + K for search
    if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
        e.preventDefault();
        if (searchInput) {
            searchInput.focus();
        }
    }
    
    // Escape to close menu
    if (e.key === 'Escape' && navLinks.classList.contains('active')) {
        navLinks.classList.remove('active');
        menuToggle.classList.remove('active');
    }
});

// Password visibility toggle
const togglePasswordBtn = document.getElementById('togglePassword');
if (togglePasswordBtn) {
    togglePasswordBtn.addEventListener('click', function() {
        const passwordInput = document.getElementById('passwordInput');
        const icon = this.querySelector('i');

        if (!passwordInput || !icon) {
            return;
        }

        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            icon.className = 'fas fa-eye-slash';
        } else {
            passwordInput.type = 'password';
            icon.className = 'fas fa-eye';
        }
    });
}

// Initialize tooltips
const tooltipElements = document.querySelectorAll('[data-tooltip]');
tooltipElements.forEach(el => {
    el.addEventListener('mouseenter', function() {
        const tooltip = document.createElement('div');
        tooltip.className = 'cyber-tooltip';
        tooltip.textContent = this.getAttribute('data-tooltip');
        document.body.appendChild(tooltip);
        
        const rect = this.getBoundingClientRect();
        tooltip.style.left = `${rect.left + rect.width / 2}px`;
        tooltip.style.top = `${rect.top - 10}px`;
        tooltip.style.transform = 'translateX(-50%)';
        
        this.tooltip = tooltip;
    });
    
    el.addEventListener('mouseleave', function() {
        if (this.tooltip) {
            this.tooltip.remove();
            this.tooltip = null;
        }
    });
});