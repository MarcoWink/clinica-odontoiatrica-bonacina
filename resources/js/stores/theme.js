import { defineStore } from 'pinia';
import { ref, computed, watch } from 'vue';

export const useThemeStore = defineStore('theme', () => {
  // State
  const currentTheme = ref('light');
  const systemPreference = ref('light');

  // Getters
  const isDark = computed(() => currentTheme.value === 'dark');
  const isLight = computed(() => currentTheme.value === 'light');
  const themeIcon = computed(() => isDark.value ? 'fas fa-moon' : 'fas fa-sun');
  const themeLabel = computed(() => isDark.value ? 'Modalità Chiara' : 'Modalità Scura');

  // Actions
  const setTheme = (theme) => {
    if (['light', 'dark', 'system'].includes(theme)) {
      currentTheme.value = theme;
      applyTheme();
      saveThemePreference();
    }
  };

  const toggleTheme = () => {
    const newTheme = isDark.value ? 'light' : 'dark';
    setTheme(newTheme);
  };

  const applyTheme = () => {
    const html = document.documentElement;
    const body = document.body;
    
    // Remove existing theme classes
    html.classList.remove('light', 'dark');
    body.classList.remove('light', 'dark');
    
    let themeToApply = currentTheme.value;
    
    // If system preference, use the actual system preference
    if (currentTheme.value === 'system') {
      themeToApply = systemPreference.value;
    }
    
    // Apply theme classes
    html.classList.add(themeToApply);
    body.classList.add(themeToApply);
    
    // Update meta theme-color for mobile browsers
    updateMetaThemeColor(themeToApply);
    
    // Dispatch custom event for other components to listen
    window.dispatchEvent(new CustomEvent('themeChanged', {
      detail: { theme: themeToApply, isDark: themeToApply === 'dark' }
    }));
  };

  const updateMetaThemeColor = (theme) => {
    const metaThemeColor = document.querySelector('meta[name="theme-color"]');
    const color = theme === 'dark' ? '#1f2937' : '#ffffff';
    
    if (metaThemeColor) {
      metaThemeColor.setAttribute('content', color);
    } else {
      const meta = document.createElement('meta');
      meta.name = 'theme-color';
      meta.content = color;
      document.getElementsByTagName('head')[0].appendChild(meta);
    }
  };

  const detectSystemPreference = () => {
    if (window.matchMedia) {
      const mediaQuery = window.matchMedia('(prefers-color-scheme: dark)');
      systemPreference.value = mediaQuery.matches ? 'dark' : 'light';
      
      // Listen for changes in system preference
      mediaQuery.addEventListener('change', (e) => {
        systemPreference.value = e.matches ? 'dark' : 'light';
        if (currentTheme.value === 'system') {
          applyTheme();
        }
      });
    }
  };

  const saveThemePreference = () => {
    try {
      localStorage.setItem('theme-preference', currentTheme.value);
    } catch (error) {
      console.warn('Unable to save theme preference:', error);
    }
  };

  const loadThemePreference = () => {
    try {
      const saved = localStorage.getItem('theme-preference');
      if (saved && ['light', 'dark', 'system'].includes(saved)) {
        currentTheme.value = saved;
      } else {
        // Default to system preference if no saved preference
        currentTheme.value = 'system';
      }
    } catch (error) {
      console.warn('Unable to load theme preference:', error);
      currentTheme.value = 'light';
    }
  };

  const initializeTheme = () => {
    detectSystemPreference();
    loadThemePreference();
    applyTheme();
  };

  // CSS custom properties for theme colors
  const updateCSSVariables = (theme) => {
    const root = document.documentElement;
    
    if (theme === 'dark') {
      // Dark theme variables
      root.style.setProperty('--bg-primary', '#1f2937');
      root.style.setProperty('--bg-secondary', '#374151');
      root.style.setProperty('--bg-tertiary', '#4b5563');
      root.style.setProperty('--text-primary', '#f9fafb');
      root.style.setProperty('--text-secondary', '#d1d5db');
      root.style.setProperty('--text-tertiary', '#9ca3af');
      root.style.setProperty('--border-color', '#4b5563');
      root.style.setProperty('--shadow-color', 'rgba(0, 0, 0, 0.5)');
    } else {
      // Light theme variables
      root.style.setProperty('--bg-primary', '#ffffff');
      root.style.setProperty('--bg-secondary', '#f9fafb');
      root.style.setProperty('--bg-tertiary', '#f3f4f6');
      root.style.setProperty('--text-primary', '#111827');
      root.style.setProperty('--text-secondary', '#374151');
      root.style.setProperty('--text-tertiary', '#6b7280');
      root.style.setProperty('--border-color', '#e5e7eb');
      root.style.setProperty('--shadow-color', 'rgba(0, 0, 0, 0.1)');
    }
  };

  // Watch for theme changes to update CSS variables
  watch(currentTheme, () => {
    applyTheme();
  });

  watch(systemPreference, () => {
    if (currentTheme.value === 'system') {
      applyTheme();
    }
  });

  return {
    // State
    currentTheme,
    systemPreference,
    
    // Getters
    isDark,
    isLight,
    themeIcon,
    themeLabel,
    
    // Actions
    setTheme,
    toggleTheme,
    initializeTheme,
    applyTheme,
    updateCSSVariables
  };
});
