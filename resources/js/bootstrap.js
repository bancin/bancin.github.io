/**
 * Bootstrap JavaScript untuk Education CMS
 * 
 * File ini berisi konfigurasi dasar untuk libraries dan utilities
 * yang digunakan di seluruh aplikasi.
 */

import axios from 'axios';
import _ from 'lodash';

/**
 * We'll load the axios HTTP library which allows us to easily issue requests
 * to our Laravel back-end. This library automatically handles sending the
 * CSRF token as a header based on the value of the "XSRF" token cookie.
 */

window.axios = axios;
window._ = _;

axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

/**
 * Configure axios interceptors untuk error handling
 */
axios.interceptors.response.use(
    response => response,
    error => {
        // Handle 401 Unauthorized
        if (error.response?.status === 401) {
            // Redirect to login if not already there
            if (!window.location.pathname.includes('/login')) {
                window.location.href = '/login';
            }
        }
        
        // Handle 403 Forbidden
        if (error.response?.status === 403) {
            // Show error message or redirect
            console.error('Access denied:', error.response.data.message);
        }
        
        // Handle 422 Validation Errors
        if (error.response?.status === 422) {
            console.error('Validation errors:', error.response.data.errors);
        }
        
        // Handle 500 Server Errors
        if (error.response?.status >= 500) {
            console.error('Server error:', error.response.data.message);
        }
        
        return Promise.reject(error);
    }
);

/**
 * Echo exposes an expressive API for subscribing to channels and listening
 * for events that are broadcast by Laravel. Echo and event broadcasting
 * allows your team to easily build robust real-time web applications.
 */

// import Echo from 'laravel-echo';
// import Pusher from 'pusher-js';
// window.Pusher = Pusher;

// window.Echo = new Echo({
//     broadcaster: 'pusher',
//     key: import.meta.env.VITE_PUSHER_APP_KEY,
//     cluster: import.meta.env.VITE_PUSHER_APP_CLUSTER ?? 'mt1',
//     wsHost: import.meta.env.VITE_PUSHER_HOST ? import.meta.env.VITE_PUSHER_HOST : `ws-${import.meta.env.VITE_PUSHER_APP_CLUSTER}.pusher-channels.com`,
//     wsPort: import.meta.env.VITE_PUSHER_PORT ?? 80,
//     wssPort: import.meta.env.VITE_PUSHER_PORT ?? 443,
//     forceTLS: (import.meta.env.VITE_PUSHER_SCHEME ?? 'https') === 'https',
//     enabledTransports: ['ws', 'wss'],
// });

/**
 * Global utility functions
 */

// CSRF Token helper
window.getCsrfToken = () => {
    return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
};

// API helper functions
window.api = {
    get: (url, config = {}) => axios.get(url, config),
    post: (url, data = {}, config = {}) => axios.post(url, data, config),
    put: (url, data = {}, config = {}) => axios.put(url, data, config),
    patch: (url, data = {}, config = {}) => axios.patch(url, data, config),
    delete: (url, config = {}) => axios.delete(url, config),
};

// Local storage helpers
window.storage = {
    get: (key, defaultValue = null) => {
        try {
            const item = localStorage.getItem(key);
            return item ? JSON.parse(item) : defaultValue;
        } catch (error) {
            console.error('Error getting from localStorage:', error);
            return defaultValue;
        }
    },
    
    set: (key, value) => {
        try {
            localStorage.setItem(key, JSON.stringify(value));
            return true;
        } catch (error) {
            console.error('Error setting to localStorage:', error);
            return false;
        }
    },
    
    remove: (key) => {
        try {
            localStorage.removeItem(key);
            return true;
        } catch (error) {
            console.error('Error removing from localStorage:', error);
            return false;
        }
    },
    
    clear: () => {
        try {
            localStorage.clear();
            return true;
        } catch (error) {
            console.error('Error clearing localStorage:', error);
            return false;
        }
    }
};

// Session storage helpers
window.sessionStorage = {
    get: (key, defaultValue = null) => {
        try {
            const item = sessionStorage.getItem(key);
            return item ? JSON.parse(item) : defaultValue;
        } catch (error) {
            console.error('Error getting from sessionStorage:', error);
            return defaultValue;
        }
    },
    
    set: (key, value) => {
        try {
            sessionStorage.setItem(key, JSON.stringify(value));
            return true;
        } catch (error) {
            console.error('Error setting to sessionStorage:', error);
            return false;
        }
    },
    
    remove: (key) => {
        try {
            sessionStorage.removeItem(key);
            return true;
        } catch (error) {
            console.error('Error removing from sessionStorage:', error);
            return false;
        }
    }
};

// URL helpers
window.url = {
    current: () => window.location.href,
    path: () => window.location.pathname,
    query: () => new URLSearchParams(window.location.search),
    hash: () => window.location.hash,
    
    // Build URL with query parameters
    build: (base, params = {}) => {
        const url = new URL(base, window.location.origin);
        Object.keys(params).forEach(key => {
            if (params[key] !== null && params[key] !== undefined) {
                url.searchParams.set(key, params[key]);
            }
        });
        return url.toString();
    },
    
    // Navigate to URL
    go: (url) => {
        window.location.href = url;
    },
    
    // Reload current page
    reload: () => {
        window.location.reload();
    },
    
    // Go back in history
    back: () => {
        window.history.back();
    }
};

// Cookie helpers
window.cookie = {
    get: (name) => {
        const value = `; ${document.cookie}`;
        const parts = value.split(`; ${name}=`);
        if (parts.length === 2) {
            return parts.pop().split(';').shift();
        }
        return null;
    },
    
    set: (name, value, days = 7) => {
        const expires = new Date();
        expires.setTime(expires.getTime() + (days * 24 * 60 * 60 * 1000));
        document.cookie = `${name}=${value};expires=${expires.toUTCString()};path=/`;
    },
    
    remove: (name) => {
        document.cookie = `${name}=;expires=Thu, 01 Jan 1970 00:00:00 UTC;path=/;`;
    }
};

// Event helpers
window.events = {
    // Dispatch custom event
    dispatch: (name, detail = {}) => {
        const event = new CustomEvent(name, { detail });
        document.dispatchEvent(event);
    },
    
    // Listen to custom event
    listen: (name, callback) => {
        document.addEventListener(name, callback);
    },
    
    // Remove event listener
    remove: (name, callback) => {
        document.removeEventListener(name, callback);
    }
};

// Form helpers
window.form = {
    // Serialize form data
    serialize: (form) => {
        const formData = new FormData(form);
        const data = {};
        
        for (let [key, value] of formData.entries()) {
            if (data[key]) {
                // Handle multiple values (checkboxes, multiple selects)
                if (Array.isArray(data[key])) {
                    data[key].push(value);
                } else {
                    data[key] = [data[key], value];
                }
            } else {
                data[key] = value;
            }
        }
        
        return data;
    },
    
    // Reset form
    reset: (form) => {
        form.reset();
        
        // Clear custom validation errors
        form.querySelectorAll('.form-error').forEach(error => {
            error.textContent = '';
        });
        
        // Remove error classes
        form.querySelectorAll('.border-red-500').forEach(input => {
            input.classList.remove('border-red-500');
        });
    },
    
    // Show validation errors
    showErrors: (form, errors) => {
        // Clear previous errors
        form.querySelectorAll('.form-error').forEach(error => {
            error.textContent = '';
        });
        
        form.querySelectorAll('.border-red-500').forEach(input => {
            input.classList.remove('border-red-500');
        });
        
        // Show new errors
        Object.keys(errors).forEach(field => {
            const input = form.querySelector(`[name="${field}"]`);
            const errorElement = input?.parentNode.querySelector('.form-error');
            
            if (input) {
                input.classList.add('border-red-500');
            }
            
            if (errorElement && errors[field][0]) {
                errorElement.textContent = errors[field][0];
            }
        });
    }
};

// Notification helpers
window.notify = {
    success: (message, duration = 5000) => {
        showNotification(message, 'success', duration);
    },
    
    error: (message, duration = 5000) => {
        showNotification(message, 'error', duration);
    },
    
    warning: (message, duration = 5000) => {
        showNotification(message, 'warning', duration);
    },
    
    info: (message, duration = 5000) => {
        showNotification(message, 'info', duration);
    }
};

function showNotification(message, type, duration) {
    // Create notification element
    const notification = document.createElement('div');
    notification.className = `fixed top-4 right-4 z-50 p-4 rounded-lg shadow-lg max-w-sm transform transition-all duration-300 translate-x-full`;
    
    // Set type-specific classes
    switch (type) {
        case 'success':
            notification.classList.add('bg-green-500', 'text-white');
            break;
        case 'error':
            notification.classList.add('bg-red-500', 'text-white');
            break;
        case 'warning':
            notification.classList.add('bg-yellow-500', 'text-white');
            break;
        case 'info':
            notification.classList.add('bg-blue-500', 'text-white');
            break;
    }
    
    notification.innerHTML = `
        <div class="flex items-center justify-between">
            <span>${message}</span>
            <button class="ml-4 text-white hover:text-gray-200" onclick="this.parentElement.parentElement.remove()">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                </svg>
            </button>
        </div>
    `;
    
    document.body.appendChild(notification);
    
    // Animate in
    setTimeout(() => {
        notification.classList.remove('translate-x-full');
    }, 100);
    
    // Auto remove
    setTimeout(() => {
        notification.classList.add('translate-x-full');
        setTimeout(() => {
            notification.remove();
        }, 300);
    }, duration);
}

// Loading helpers
window.loading = {
    show: (target = document.body) => {
        const loader = document.createElement('div');
        loader.className = 'loading-overlay fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50';
        loader.innerHTML = `
            <div class="bg-white rounded-lg p-6 flex items-center space-x-3">
                <div class="animate-spin rounded-full h-6 w-6 border-b-2 border-primary-600"></div>
                <span class="text-neutral-700">Loading...</span>
            </div>
        `;
        
        target.appendChild(loader);
    },
    
    hide: (target = document.body) => {
        const loader = target.querySelector('.loading-overlay');
        if (loader) {
            loader.remove();
        }
    }
};

// Device detection
window.device = {
    isMobile: () => window.innerWidth < 768,
    isTablet: () => window.innerWidth >= 768 && window.innerWidth < 1024,
    isDesktop: () => window.innerWidth >= 1024,
    
    // Touch device detection
    isTouch: () => 'ontouchstart' in window || navigator.maxTouchPoints > 0,
    
    // Browser detection
    getBrowser: () => {
        const userAgent = navigator.userAgent;
        
        if (userAgent.includes('Chrome')) return 'Chrome';
        if (userAgent.includes('Firefox')) return 'Firefox';
        if (userAgent.includes('Safari')) return 'Safari';
        if (userAgent.includes('Edge')) return 'Edge';
        if (userAgent.includes('Opera')) return 'Opera';
        
        return 'Unknown';
    },
    
    // OS detection
    getOS: () => {
        const userAgent = navigator.userAgent;
        
        if (userAgent.includes('Windows')) return 'Windows';
        if (userAgent.includes('Mac')) return 'macOS';
        if (userAgent.includes('Linux')) return 'Linux';
        if (userAgent.includes('Android')) return 'Android';
        if (userAgent.includes('iOS')) return 'iOS';
        
        return 'Unknown';
    }
};

// Performance helpers
window.performance = {
    // Measure function execution time
    measure: (name, fn) => {
        const start = performance.now();
        const result = fn();
        const end = performance.now();
        
        console.log(`${name} took ${end - start} milliseconds`);
        return result;
    },
    
    // Debounce function
    debounce: (func, wait) => {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func(...args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    },
    
    // Throttle function
    throttle: (func, limit) => {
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
    }
};

/**
 * Initialize global event listeners
 */
document.addEventListener('DOMContentLoaded', () => {
    // Handle CSRF token refresh
    const csrfToken = getCsrfToken();
    if (csrfToken) {
        axios.defaults.headers.common['X-CSRF-TOKEN'] = csrfToken;
    }
    
    // Handle responsive navigation
    const navToggle = document.querySelector('[data-nav-toggle]');
    const navMenu = document.querySelector('[data-nav-menu]');
    
    if (navToggle && navMenu) {
        navToggle.addEventListener('click', () => {
            navMenu.classList.toggle('hidden');
        });
    }
    
    // Handle external links
    document.querySelectorAll('a[href^="http"]').forEach(link => {
        if (!link.href.includes(window.location.hostname)) {
            link.setAttribute('target', '_blank');
            link.setAttribute('rel', 'noopener noreferrer');
        }
    });
    
    // Handle smooth scrolling for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(link => {
        link.addEventListener('click', (e) => {
            const target = document.querySelector(link.getAttribute('href'));
            if (target) {
                e.preventDefault();
                target.scrollIntoView({ behavior: 'smooth' });
            }
        });
    });
});

/**
 * Handle page visibility changes
 */
document.addEventListener('visibilitychange', () => {
    if (document.hidden) {
        // Page is hidden
        events.dispatch('page:hidden');
    } else {
        // Page is visible
        events.dispatch('page:visible');
    }
});

/**
 * Handle online/offline status
 */
window.addEventListener('online', () => {
    events.dispatch('connection:online');
    notify.success('Connection restored');
});

window.addEventListener('offline', () => {
    events.dispatch('connection:offline');
    notify.warning('Connection lost');
});

/**
 * Handle unhandled promise rejections
 */
window.addEventListener('unhandledrejection', (event) => {
    console.error('Unhandled promise rejection:', event.reason);
    
    // Prevent the default browser behavior
    event.preventDefault();
    
    // Show user-friendly error message
    notify.error('Something went wrong. Please try again.');
});

/**
 * Handle JavaScript errors
 */
window.addEventListener('error', (event) => {
    console.error('JavaScript error:', event.error);
    
    // Log error to monitoring service (implement based on your needs)
    // logError(event.error);
});

console.log('Education CMS Bootstrap loaded successfully! 🚀');
