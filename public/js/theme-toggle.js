// Theme Toggle Functionality
document.addEventListener('DOMContentLoaded', function() {
    const themeToggle = document.getElementById('themeToggle');
    const themeIcon = document.getElementById('themeIcon');
    const body = document.body;
    const navbar = document.getElementById('mainNav');
    
    // Check for saved theme preference or default to light theme
    const currentTheme = localStorage.getItem('theme') || 'light';
    setTheme(currentTheme);
    
    // Theme toggle event listener
    themeToggle.addEventListener('click', function() {
        const currentTheme = body.getAttribute('data-theme');
        const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
        setTheme(newTheme);
        localStorage.setItem('theme', newTheme);
    });
    
    // Function to set theme
    function setTheme(theme) {
        body.setAttribute('data-theme', theme);
        
        if (theme === 'dark') {
            themeIcon.className = 'fas fa-sun';
            body.classList.add('dark-theme');
        } else {
            themeIcon.className = 'fas fa-moon';
            body.classList.remove('dark-theme');
        }
    }
    
    // Navbar scroll effect
    window.addEventListener('scroll', function() {
        if (window.scrollY > 50) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
    });
    
    // Smooth scrolling for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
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
    
    // Add loading animation
    window.addEventListener('load', function() {
        body.classList.add('loaded');
    });
});
// Add CSS for dark theme
const darkThemeCSS = `
    [data-theme="dark"] {
        --bs-body-color: #ffffff;
        --bs-body-bg: #0a0a0a;
        --bs-primary: #ffc800;
        --bs-secondary: #6c757d;
    }
    
    [data-theme="dark"] body {
        background: linear-gradient(135deg, #0a0a0a 0%, #1a1a1a 100%);
        color: #ffffff;
    }
    
    [data-theme="dark"] .masthead {
        background: linear-gradient(135deg, rgba(0,0,0,0.7) 0%, rgba(0,0,0,0.5) 100%), var(--bg-image) !important;
    }
    
    [data-theme="dark"] .section-heading,
    [data-theme="dark"] .section-subheading {
        color: #ffffff !important;
    }
    
    [data-theme="dark"] .text-muted {
        color: rgba(255, 255, 255, 0.7) !important;
    }
    
    [data-theme="dark"] .card {
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(10px);
    }
    
    [data-theme="dark"] .btn-primary {
        background: linear-gradient(45deg, #ffc800, #ffd700);
        border: none;
        color: #000;
        font-weight: 600;
    }
    
    [data-theme="dark"] .btn-primary:hover {
        background: linear-gradient(45deg, #ffd700, #ffc800);
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(255, 200, 0, 0.3);
    }
    
    /* Dark theme navigation text */
    [data-theme="dark"] .glass-nav .nav-link {
        color: #ffffff !important;
        text-shadow: 0 1px 2px rgba(0, 0, 0, 0.8);
    }
    
    [data-theme="dark"] .glass-dropdown .dropdown-item {
        color: #ffffff !important;
        text-shadow: 0 1px 2px rgba(0, 0, 0, 0.8);
    }
`;

// Inject dark theme CSS
const style = document.createElement('style');
style.textContent = darkThemeCSS;
document.head.appendChild(style);

