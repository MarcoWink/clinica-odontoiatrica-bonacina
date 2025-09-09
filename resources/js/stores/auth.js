import { defineStore } from 'pinia';
import authService from '@/services/auth.service';

export const useAuthStore = defineStore('auth', {
  state: () => ({
    user: authService.getStoredUser(),
    token: authService.getStoredToken(),
    isAuthenticated: authService.isAuthenticated(),
    loading: false,
    error: null
  }),

  actions: {
    async login(credentials) {
      this.loading = true;
      this.error = null;
      
      try {
        const result = await authService.login(credentials);
        
        if (result.success) {
          this.user = result.user;
          this.token = result.token;
          this.isAuthenticated = true;
          
          return {
            success: true,
            message: 'Login successful'
          };
        } else {
          this.error = result.message;
          
          return {
            success: false,
            message: result.message,
            errors: result.errors || {}
          };
        }
      } catch (error) {
        this.error = 'An unexpected error occurred';
        
        return {
          success: false,
          message: 'An unexpected error occurred'
        };
      } finally {
        this.loading = false;
      }
    },

    async logout() {
      this.loading = true;
      
      try {
        await authService.logout();
      } catch (error) {
        console.error('Logout error:', error);
      } finally {
        this.user = null;
        this.token = null;
        this.isAuthenticated = false;
        this.loading = false;
        this.error = null;
      }
    },

    async checkAuth() {
      if (!this.token) {
        return false;
      }

      try {
        const result = await authService.getUser();
        
        if (result.success) {
          this.user = result.user;
          this.isAuthenticated = true;
          return true;
        } else {
          this.logout();
          return false;
        }
      } catch (error) {
        this.logout();
        return false;
      }
    },

    async refreshToken() {
      try {
        const result = await authService.refreshToken();
        
        if (result.success) {
          this.token = result.token;
          return true;
        } else {
          this.logout();
          return false;
        }
      } catch (error) {
        this.logout();
        return false;
      }
    },

    clearError() {
      this.error = null;
    }
  },

  getters: {
    userName: (state) => {
      return state.user ? `${state.user.name}` : '';
    },
    
    userEmail: (state) => {
      return state.user ? state.user.email : '';
    }
  }
});
