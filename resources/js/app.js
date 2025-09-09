/**
 * Main JavaScript untuk Education CMS Frontend
 * 
 * File JavaScript utama yang menggunakan Alpine.js untuk interaktivitas
 * dan berbagai library untuk fitur-fitur modern.
 */

import './bootstrap';
import Alpine from 'alpinejs';
import axios from 'axios';

// Import libraries untuk fitur-fitur khusus
import { marked } from 'marked';
import hljs from 'highlight.js';
import Prism from 'prismjs';

// Import Swiper untuk carousel/slider
import { Swiper, Navigation, Pagination, Autoplay, EffectFade } from 'swiper';
import 'swiper/css';
import 'swiper/css/navigation';
import 'swiper/css/pagination';
import 'swiper/css/autoplay';
import 'swiper/css/effect-fade';

// Configure Swiper modules
Swiper.use([Navigation, Pagination, Autoplay, EffectFade]);

/**
 * Global Configuration
 */
window.Alpine = Alpine;
window.axios = axios;
window.marked = marked;
window.hljs = hljs;
window.Prism = Prism;
window.Swiper = Swiper;

// Configure axios defaults
axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
axios.defaults.headers.common['Accept'] = 'application/json';

// Add CSRF token to axios requests
const token = document.head.querySelector('meta[name="csrf-token"]');
if (token) {
    axios.defaults.headers.common['X-CSRF-TOKEN'] = token.content;
}

/**
 * Alpine.js Components
 * Komponen-komponen Alpine.js untuk interaktivitas
 */

// Navigation Component
Alpine.data('navigation', () => ({
    isOpen: false,
    isScrolled: false,
    
    init() {
        // Handle scroll events untuk navbar
        window.addEventListener('scroll', () => {
            this.isScrolled = window.scrollY > 10;
        });
        
        // Close mobile menu when clicking outside
        document.addEventListener('click', (e) => {
            if (!this.$el.contains(e.target)) {
                this.isOpen = false;
            }
        });
    },
    
    toggle() {
        this.isOpen = !this.isOpen;
    },
    
    close() {
        this.isOpen = false;
    }
}));

// Search Component
Alpine.data('search', () => ({
    query: '',
    results: [],
    isLoading: false,
    isOpen: false,
    
    async search() {
        if (this.query.length < 2) {
            this.results = [];
            this.isOpen = false;
            return;
        }
        
        this.isLoading = true;
        this.isOpen = true;
        
        try {
            const response = await axios.get('/api/search/suggestions', {
                params: { q: this.query }
            });
            
            this.results = response.data;
        } catch (error) {
            console.error('Search error:', error);
            this.results = [];
        } finally {
            this.isLoading = false;
        }
    },
    
    selectResult(result) {
        window.location.href = `/artikel/${result.slug}`;
    },
    
    close() {
        this.isOpen = false;
    }
}));

// Article Content Component
Alpine.data('articleContent', () => ({
    init() {
        // Initialize syntax highlighting
        this.initSyntaxHighlighting();
        
        // Initialize reading progress
        this.initReadingProgress();
        
        // Initialize table of contents
        this.initTableOfContents();
        
        // Initialize social sharing
        this.initSocialSharing();
    },
    
    initSyntaxHighlighting() {
        // Highlight code blocks with highlight.js
        document.querySelectorAll('pre code').forEach((block) => {
            hljs.highlightElement(block);
        });
        
        // Also try Prism.js for additional highlighting
        Prism.highlightAll();
    },
    
    initReadingProgress() {
        const progressBar = document.querySelector('.reading-progress');
        if (!progressBar) return;
        
        window.addEventListener('scroll', () => {
            const article = document.querySelector('.article-content');
            if (!article) return;
            
            const articleTop = article.offsetTop;
            const articleHeight = article.offsetHeight;
            const windowHeight = window.innerHeight;
            const scrollTop = window.scrollY;
            
            const progress = Math.min(
                Math.max((scrollTop - articleTop + windowHeight) / articleHeight, 0),
                1
            );
            
            progressBar.style.width = `${progress * 100}%`;
        });
    },
    
    initTableOfContents() {
        const tocContainer = document.querySelector('.table-of-contents');
        if (!tocContainer) return;
        
        const headings = document.querySelectorAll('.article-content h2, .article-content h3, .article-content h4');
        if (headings.length === 0) return;
        
        const tocList = document.createElement('ul');
        tocList.className = 'space-y-2';
        
        headings.forEach((heading, index) => {
            // Add ID to heading if it doesn't have one
            if (!heading.id) {
                heading.id = `heading-${index}`;
            }
            
            const listItem = document.createElement('li');
            const link = document.createElement('a');
            
            link.href = `#${heading.id}`;
            link.textContent = heading.textContent;
            link.className = `block text-sm text-neutral-600 hover:text-primary-600 transition-colors duration-200 ${
                heading.tagName === 'H3' ? 'ml-4' : heading.tagName === 'H4' ? 'ml-8' : ''
            }`;
            
            // Smooth scroll to heading
            link.addEventListener('click', (e) => {
                e.preventDefault();
                heading.scrollIntoView({ behavior: 'smooth' });
            });
            
            listItem.appendChild(link);
            tocList.appendChild(listItem);
        });
        
        tocContainer.appendChild(tocList);
    },
    
    initSocialSharing() {
        const shareButtons = document.querySelectorAll('[data-share]');
        
        shareButtons.forEach(button => {
            button.addEventListener('click', (e) => {
                e.preventDefault();
                
                const platform = button.dataset.share;
                const url = encodeURIComponent(window.location.href);
                const title = encodeURIComponent(document.title);
                
                let shareUrl = '';
                
                switch (platform) {
                    case 'facebook':
                        shareUrl = `https://www.facebook.com/sharer/sharer.php?u=${url}`;
                        break;
                    case 'twitter':
                        shareUrl = `https://twitter.com/intent/tweet?url=${url}&text=${title}`;
                        break;
                    case 'linkedin':
                        shareUrl = `https://www.linkedin.com/sharing/share-offsite/?url=${url}`;
                        break;
                    case 'whatsapp':
                        shareUrl = `https://wa.me/?text=${title} ${url}`;
                        break;
                    case 'telegram':
                        shareUrl = `https://t.me/share/url?url=${url}&text=${title}`;
                        break;
                }
                
                if (shareUrl) {
                    window.open(shareUrl, '_blank', 'width=600,height=400');
                }
            });
        });
        
        // Native Web Share API support
        const nativeShareButton = document.querySelector('[data-native-share]');
        if (nativeShareButton && navigator.share) {
            nativeShareButton.style.display = 'block';
            
            nativeShareButton.addEventListener('click', async () => {
                try {
                    await navigator.share({
                        title: document.title,
                        url: window.location.href
                    });
                } catch (error) {
                    console.log('Error sharing:', error);
                }
            });
        }
    }
}));

// Theme Switcher Component
Alpine.data('themeSwitcher', () => ({
    theme: localStorage.getItem('theme') || 'light',
    
    init() {
        this.updateTheme();
    },
    
    toggle() {
        this.theme = this.theme === 'light' ? 'dark' : 'light';
        this.updateTheme();
    },
    
    updateTheme() {
        localStorage.setItem('theme', this.theme);
        
        if (this.theme === 'dark') {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    }
}));

// Newsletter Subscription Component
Alpine.data('newsletter', () => ({
    email: '',
    isLoading: false,
    message: '',
    messageType: '',
    
    async subscribe() {
        if (!this.email || !this.isValidEmail(this.email)) {
            this.showMessage('Please enter a valid email address.', 'error');
            return;
        }
        
        this.isLoading = true;
        
        try {
            const response = await axios.post('/api/newsletter/subscribe', {
                email: this.email
            });
            
            this.showMessage('Thank you for subscribing!', 'success');
            this.email = '';
        } catch (error) {
            this.showMessage('Something went wrong. Please try again.', 'error');
        } finally {
            this.isLoading = false;
        }
    },
    
    isValidEmail(email) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(email);
    },
    
    showMessage(text, type) {
        this.message = text;
        this.messageType = type;
        
        setTimeout(() => {
            this.message = '';
            this.messageType = '';
        }, 5000);
    }
}));

// Lazy Loading Component
Alpine.data('lazyLoad', () => ({
    init() {
        const images = this.$el.querySelectorAll('img[data-src]');
        
        const imageObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    img.src = img.dataset.src;
                    img.classList.remove('opacity-0');
                    img.classList.add('opacity-100');
                    observer.unobserve(img);
                }
            });
        });
        
        images.forEach(img => {
            img.classList.add('opacity-0', 'transition-opacity', 'duration-300');
            imageObserver.observe(img);
        });
    }
}));

// Scroll to Top Component
Alpine.data('scrollToTop', () => ({
    isVisible: false,
    
    init() {
        window.addEventListener('scroll', () => {
            this.isVisible = window.scrollY > 300;
        });
    },
    
    scrollToTop() {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    }
}));

/**
 * Utility Functions
 * Fungsi-fungsi utility yang bisa digunakan di seluruh aplikasi
 */

// Format date function
window.formatDate = (dateString, options = {}) => {
    const date = new Date(dateString);
    const defaultOptions = {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
        ...options
    };
    
    return date.toLocaleDateString('id-ID', defaultOptions);
};

// Format number function
window.formatNumber = (number) => {
    return new Intl.NumberFormat('id-ID').format(number);
};

// Truncate text function
window.truncateText = (text, length = 100) => {
    if (text.length <= length) return text;
    return text.substring(0, length) + '...';
};

// Copy to clipboard function
window.copyToClipboard = async (text) => {
    try {
        await navigator.clipboard.writeText(text);
        return true;
    } catch (error) {
        // Fallback for older browsers
        const textArea = document.createElement('textarea');
        textArea.value = text;
        document.body.appendChild(textArea);
        textArea.select();
        document.execCommand('copy');
        document.body.removeChild(textArea);
        return true;
    }
};

// Debounce function
window.debounce = (func, wait) => {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
};

// Throttle function
window.throttle = (func, limit) => {
    let inThrottle;
    return function() {
        const args = arguments;
        const context = this;
        if (!inThrottle) {
            func.apply(context, args);
            inThrottle = true;
            setTimeout(() => inThrottle = false, limit);
        }
    };
};

/**
 * Initialize Application
 */
document.addEventListener('DOMContentLoaded', () => {
    // Initialize syntax highlighting for any existing code blocks
    document.querySelectorAll('pre code').forEach((block) => {
        hljs.highlightElement(block);
    });
    
    // Initialize Prism.js
    Prism.highlightAll();
    
    // Initialize Swiper instances
    initializeSwiper();
    
    // Initialize other features
    initializeFeatures();
});

/**
 * Initialize Swiper Instances
 */
function initializeSwiper() {
    // Hero slider
    const heroSlider = document.querySelector('.hero-slider');
    if (heroSlider) {
        new Swiper(heroSlider, {
            effect: 'fade',
            autoplay: {
                delay: 5000,
                disableOnInteraction: false,
            },
            pagination: {
                el: '.swiper-pagination',
                clickable: true,
            },
            navigation: {
                nextEl: '.swiper-button-next',
                prevEl: '.swiper-button-prev',
            },
        });
    }
    
    // Article carousel
    const articleCarousel = document.querySelector('.article-carousel');
    if (articleCarousel) {
        new Swiper(articleCarousel, {
            slidesPerView: 1,
            spaceBetween: 20,
            autoplay: {
                delay: 4000,
                disableOnInteraction: false,
            },
            pagination: {
                el: '.swiper-pagination',
                clickable: true,
            },
            breakpoints: {
                640: {
                    slidesPerView: 2,
                },
                768: {
                    slidesPerView: 3,
                },
                1024: {
                    slidesPerView: 4,
                },
            },
        });
    }
}

/**
 * Initialize Additional Features
 */
function initializeFeatures() {
    // Initialize tooltips
    initializeTooltips();
    
    // Initialize modals
    initializeModals();
    
    // Initialize form enhancements
    initializeFormEnhancements();
    
    // Initialize analytics tracking
    initializeAnalytics();
}

/**
 * Initialize Tooltips
 */
function initializeTooltips() {
    const tooltips = document.querySelectorAll('[data-tooltip]');
    
    tooltips.forEach(element => {
        element.addEventListener('mouseenter', showTooltip);
        element.addEventListener('mouseleave', hideTooltip);
    });
}

function showTooltip(e) {
    const tooltip = document.createElement('div');
    tooltip.className = 'absolute z-50 px-2 py-1 text-sm text-white bg-neutral-900 rounded shadow-lg pointer-events-none';
    tooltip.textContent = e.target.dataset.tooltip;
    tooltip.id = 'tooltip';
    
    document.body.appendChild(tooltip);
    
    const rect = e.target.getBoundingClientRect();
    tooltip.style.left = rect.left + (rect.width / 2) - (tooltip.offsetWidth / 2) + 'px';
    tooltip.style.top = rect.top - tooltip.offsetHeight - 5 + 'px';
}

function hideTooltip() {
    const tooltip = document.getElementById('tooltip');
    if (tooltip) {
        tooltip.remove();
    }
}

/**
 * Initialize Modals
 */
function initializeModals() {
    const modalTriggers = document.querySelectorAll('[data-modal]');
    
    modalTriggers.forEach(trigger => {
        trigger.addEventListener('click', (e) => {
            e.preventDefault();
            const modalId = trigger.dataset.modal;
            const modal = document.getElementById(modalId);
            
            if (modal) {
                modal.classList.remove('hidden');
                modal.classList.add('flex');
                document.body.style.overflow = 'hidden';
            }
        });
    });
    
    // Close modal when clicking outside or on close button
    document.addEventListener('click', (e) => {
        if (e.target.classList.contains('modal-backdrop') || e.target.classList.contains('modal-close')) {
            const modal = e.target.closest('.modal');
            if (modal) {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
                document.body.style.overflow = '';
            }
        }
    });
    
    // Close modal with Escape key
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            const openModal = document.querySelector('.modal:not(.hidden)');
            if (openModal) {
                openModal.classList.add('hidden');
                openModal.classList.remove('flex');
                document.body.style.overflow = '';
            }
        }
    });
}

/**
 * Initialize Form Enhancements
 */
function initializeFormEnhancements() {
    // Auto-resize textareas
    const textareas = document.querySelectorAll('textarea[data-auto-resize]');
    textareas.forEach(textarea => {
        textarea.addEventListener('input', () => {
            textarea.style.height = 'auto';
            textarea.style.height = textarea.scrollHeight + 'px';
        });
    });
    
    // Form validation
    const forms = document.querySelectorAll('form[data-validate]');
    forms.forEach(form => {
        form.addEventListener('submit', (e) => {
            if (!validateForm(form)) {
                e.preventDefault();
            }
        });
    });
}

function validateForm(form) {
    let isValid = true;
    const inputs = form.querySelectorAll('input[required], textarea[required], select[required]');
    
    inputs.forEach(input => {
        const errorElement = input.parentNode.querySelector('.form-error');
        
        if (!input.value.trim()) {
            isValid = false;
            input.classList.add('border-red-500');
            if (errorElement) {
                errorElement.textContent = 'This field is required.';
            }
        } else {
            input.classList.remove('border-red-500');
            if (errorElement) {
                errorElement.textContent = '';
            }
        }
    });
    
    return isValid;
}

/**
 * Initialize Analytics Tracking
 */
function initializeAnalytics() {
    // Track article reading time
    if (document.querySelector('.article-content')) {
        let startTime = Date.now();
        let isReading = true;
        
        // Track when user leaves/returns to page
        document.addEventListener('visibilitychange', () => {
            if (document.hidden) {
                isReading = false;
            } else {
                isReading = true;
                startTime = Date.now();
            }
        });
        
        // Send reading time when user leaves
        window.addEventListener('beforeunload', () => {
            if (isReading) {
                const readingTime = Math.round((Date.now() - startTime) / 1000);
                
                // Send to analytics (implement based on your analytics service)
                if (typeof gtag !== 'undefined') {
                    gtag('event', 'article_reading_time', {
                        'reading_time': readingTime,
                        'article_url': window.location.pathname
                    });
                }
            }
        });
    }
    
    // Track scroll depth
    let maxScroll = 0;
    window.addEventListener('scroll', throttle(() => {
        const scrollPercent = Math.round((window.scrollY / (document.body.scrollHeight - window.innerHeight)) * 100);
        
        if (scrollPercent > maxScroll) {
            maxScroll = scrollPercent;
            
            // Send milestone events
            if (maxScroll >= 25 && maxScroll < 50) {
                trackScrollMilestone(25);
            } else if (maxScroll >= 50 && maxScroll < 75) {
                trackScrollMilestone(50);
            } else if (maxScroll >= 75 && maxScroll < 100) {
                trackScrollMilestone(75);
            } else if (maxScroll >= 100) {
                trackScrollMilestone(100);
            }
        }
    }, 1000));
}

function trackScrollMilestone(percent) {
    if (typeof gtag !== 'undefined') {
        gtag('event', 'scroll_depth', {
            'percent_scrolled': percent,
            'page_url': window.location.pathname
        });
    }
}

// Start Alpine.js
Alpine.start();
