<template>
  <div class="notification-panel w-80 max-h-96 glass-morphism rounded-2xl shadow-2xl border border-white/20 overflow-hidden">
    <!-- Header -->
    <div class="p-4 border-b border-white/10 bg-white/5">
      <div class="flex items-center justify-between">
        <h3 class="font-semibold text-gray-900 dark:text-white">
          Notifiche
          <span v-if="unreadCount > 0" class="ml-2 px-2 py-1 text-xs bg-danger-500 text-white rounded-full">
            {{ unreadCount }}
          </span>
        </h3>
        <div class="flex items-center space-x-2">
          <button
            v-if="unreadCount > 0"
            @click="markAllAsRead"
            class="text-xs text-dental-600 hover:text-dental-700 dark:text-dental-400 dark:hover:text-dental-300 font-medium"
          >
            Segna tutto come letto
          </button>
          <button
            @click="closePanel"
            class="p-1 text-gray-400 hover:text-gray-600 dark:text-gray-500 dark:hover:text-gray-300 rounded transition-colors duration-200"
          >
            <i class="fas fa-times text-sm"></i>
          </button>
        </div>
      </div>
    </div>

    <!-- Notifications List -->
    <div class="max-h-80 overflow-y-auto">
      <div v-if="sortedNotifications.length === 0" class="p-6 text-center">
        <div class="w-16 h-16 mx-auto mb-3 bg-gray-100 dark:bg-gray-700 rounded-full flex items-center justify-center">
          <i class="fas fa-bell text-gray-400 dark:text-gray-500 text-xl"></i>
        </div>
        <p class="text-sm text-gray-600 dark:text-gray-400">Nessuna notifica al momento</p>
      </div>

      <div v-else class="divide-y divide-gray-100 dark:divide-gray-700">
        <div
          v-for="notification in sortedNotifications"
          :key="notification.id"
          :class="[
            'p-4 hover:bg-gray-50 dark:hover:bg-gray-800 transition-colors duration-200 cursor-pointer',
            !notification.read ? 'bg-blue-50 dark:bg-blue-900/20' : ''
          ]"
          @click="handleNotificationClick(notification)"
        >
          <div class="flex items-start space-x-3">
            <!-- Icon -->
            <div :class="[
              'flex-shrink-0 w-8 h-8 rounded-lg flex items-center justify-center',
              getIconColorClass(notification.type)
            ]">
              <i :class="[notification.icon, 'text-sm']"></i>
            </div>

            <!-- Content -->
            <div class="flex-1 min-w-0">
              <div class="flex items-start justify-between">
                <div class="flex-1">
                  <p class="text-sm font-medium text-gray-900 dark:text-white">
                    {{ notification.title }}
                  </p>
                  <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">
                    {{ notification.message }}
                  </p>
                </div>
                
                <!-- Unread indicator -->
                <div v-if="!notification.read" class="flex-shrink-0 w-2 h-2 bg-dental-500 rounded-full ml-2"></div>
              </div>

              <!-- Action button -->
              <div v-if="notification.action" class="mt-2">
                <button
                  @click.stop="handleActionClick(notification)"
                  class="text-xs text-dental-600 hover:text-dental-700 dark:text-dental-400 dark:hover:text-dental-300 font-medium"
                >
                  {{ notification.action.label }}
                  <i class="fas fa-chevron-right ml-1"></i>
                </button>
              </div>

              <!-- Timestamp -->
              <div class="mt-2 flex items-center justify-between">
                <span class="text-xs text-gray-500 dark:text-gray-400">
                  {{ formatTimestamp(notification.created_at) }}
                </span>
                
                <!-- Remove button -->
                <button
                  @click.stop="removeNotification(notification.id)"
                  class="text-xs text-gray-400 hover:text-red-500 dark:text-gray-500 dark:hover:text-red-400 transition-colors duration-200"
                >
                  <i class="fas fa-times"></i>
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Footer -->
    <div v-if="sortedNotifications.length > 0" class="p-3 border-t border-white/10 bg-white/5">
      <div class="flex items-center justify-between">
        <button
          @click="clearAll"
          class="text-xs text-gray-600 hover:text-red-600 dark:text-gray-400 dark:hover:text-red-400 font-medium"
        >
          Cancella tutto
        </button>
        <span class="text-xs text-gray-500 dark:text-gray-400">
          {{ sortedNotifications.length }} notifiche
        </span>
      </div>
    </div>
  </div>
</template>

<script>
import { computed } from 'vue';
import { useNotificationsStore } from '@/stores/notifications';
import { useRouter } from 'vue-router';

export default {
  name: 'NotificationPanel',
  emits: ['close'],
  setup(_, { emit }) {
    const notificationsStore = useNotificationsStore();
    const router = useRouter();

    const sortedNotifications = computed(() => notificationsStore.sortedNotifications);
    const unreadCount = computed(() => notificationsStore.unreadCount);

    const closePanel = () => {
      notificationsStore.hidePanel();
      emit('close');
    };

    const markAllAsRead = () => {
      notificationsStore.markAllAsRead();
    };

    const removeNotification = (id) => {
      notificationsStore.removeNotification(id);
    };

    const clearAll = () => {
      notificationsStore.clearAll();
    };

    const handleNotificationClick = (notification) => {
      // Mark as read when clicked
      if (!notification.read) {
        notificationsStore.markAsRead(notification.id);
      }
    };

    const handleActionClick = (notification) => {
      if (notification.action && notification.action.route) {
        router.push(notification.action.route);
        closePanel();
      }
    };

    const getIconColorClass = (type) => {
      const classes = {
        info: 'bg-blue-100 text-blue-600 dark:bg-blue-900/30 dark:text-blue-400',
        success: 'bg-green-100 text-green-600 dark:bg-green-900/30 dark:text-green-400',
        warning: 'bg-yellow-100 text-yellow-600 dark:bg-yellow-900/30 dark:text-yellow-400',
        error: 'bg-red-100 text-red-600 dark:bg-red-900/30 dark:text-red-400'
      };
      return classes[type] || classes.info;
    };

    const formatTimestamp = (timestamp) => {
      const date = new Date(timestamp);
      const now = new Date();
      const diffInMinutes = Math.floor((now - date) / (1000 * 60));
      
      if (diffInMinutes < 1) {
        return 'Ora';
      } else if (diffInMinutes < 60) {
        return `${diffInMinutes} min fa`;
      } else if (diffInMinutes < 1440) {
        const hours = Math.floor(diffInMinutes / 60);
        return `${hours}h fa`;
      } else {
        const days = Math.floor(diffInMinutes / 1440);
        return `${days}g fa`;
      }
    };

    return {
      sortedNotifications,
      unreadCount,
      closePanel,
      markAllAsRead,
      removeNotification,
      clearAll,
      handleNotificationClick,
      handleActionClick,
      getIconColorClass,
      formatTimestamp
    };
  }
};
</script>

<style scoped>
/* Custom scrollbar for notifications */
.max-h-80::-webkit-scrollbar {
  width: 6px;
}

.max-h-80::-webkit-scrollbar-track {
  background: transparent;
}

.max-h-80::-webkit-scrollbar-thumb {
  background: rgba(156, 163, 175, 0.5);
  border-radius: 3px;
}

.max-h-80::-webkit-scrollbar-thumb:hover {
  background: rgba(156, 163, 175, 0.7);
}

/* Dark theme scrollbar */
.dark .max-h-80::-webkit-scrollbar-thumb {
  background: rgba(75, 85, 99, 0.5);
}

.dark .max-h-80::-webkit-scrollbar-thumb:hover {
  background: rgba(75, 85, 99, 0.7);
}
</style>
