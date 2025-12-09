<template>
    <div v-if="modelValue" class="notifications-overlay" @click.self="closeNotifications">
      <div class="notifications-sidebar" @click.stop>
        <!-- Cabecera -->
        <div class="p-4 border-b">
          <div class="flex justify-between items-center">
            <h2 class="text-lg font-semibold">Notificaciones</h2>
            <div class="flex items-center gap-4">
              <button
                v-if="hasUnreadNotifications"
                @click="markAllAsRead"
                class="text-sm text-blue-600 hover:text-blue-800"
              >
                Marcar todas como leídas
              </button>
              <button
                @click="closeNotifications"
                class="p-2 rounded-lg hover:bg-gray-100 transition-colors"
                aria-label="Cerrar notificaciones"
              >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
              </button>
            </div>
          </div>
        </div>

        <!-- Lista de Notificaciones -->
        <div class="overflow-y-auto max-h-[calc(100vh-80px)]">
          <div v-if="loading" class="p-4 text-center">
            <span class="text-gray-500">Cargando notificaciones...</span>
          </div>

          <div v-else-if="notifications.length === 0" class="p-4 text-center">
            <span class="text-gray-500">No hay notificaciones</span>
          </div>

          <div v-else class="divide-y">
            <div
              v-for="notification in notifications"
              :key="notification.id"
              class="p-4 hover:bg-gray-50 transition-colors"
              :class="{ 'bg-blue-50': !notification.read_at }"
            >
              <div class="flex items-start space-x-3">
                <!-- Avatar -->
                <img
                  :src="notification.author?.profile_photo_url || '/img/default-avatar.png'"
                  :alt="notification.author?.name"
                  class="w-10 h-10 rounded-full object-cover border border-gray-200"
                  @error="$event.target.src = '/img/default-avatar.png'"
                />

                <!-- Contenido -->
                <div class="flex-1 min-w-0">
                  <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-2">
                      <span class="font-medium">{{ notification.author?.name }}</span>
                      <span class="text-gray-500 text-sm">·</span>
                      <span class="text-sm text-gray-500">{{ notification.created_at }}</span>
                    </div>
                    <span
                      v-if="!notification.read_at"
                      class="h-2 w-2 bg-blue-600 rounded-full"
                    />
                  </div>

                  <!-- Contenido según tipo -->
                  <!-- Publicación -->
                  <template v-if="notification.type === 'news'">
                    <p class="text-sm text-gray-600 mt-1">
                      {{ notification.data?.title }}
                    </p>
                    <div class="mt-2 flex items-center space-x-4">
                      <button
                        @click="openCommentDialog(notification)"
                        class="text-sm text-gray-500 hover:text-blue-600 flex items-center space-x-1"
                      >
                        <i class="fas fa-comment"></i>
                        <span>{{ notification.comments_count || 0 }} comentarios</span>
                      </button>
                      <div class="flex items-center space-x-2">
                        <button
                          v-for="reaction in notification.reactions_summary"
                          :key="reaction.emoji_type"
                          class="text-sm text-gray-500 hover:text-blue-600"
                          @click="handleReaction(notification.notifiable?.id, reaction.emoji_type)"
                        >
                          <span>{{ reaction.emoji_type }}</span>
                          <span class="text-xs">({{ reaction.count }})</span>
                        </button>
                        <button
                          class="text-sm text-gray-500 hover:text-blue-600"
                          @click="handleReaction(notification.notifiable?.id, '👍')"
                        >
                          + Reaccionar
                        </button>
                      </div>
                    </div>
                  </template>

                  <!-- Comentario -->
                  <template v-else-if="notification.type === 'comment'">
                    <p class="text-sm text-gray-600 mt-1">
                      Comentó en: {{ notification.data?.news_title }}
                    </p>
                    <p class="text-sm mt-2 p-2 bg-gray-50 rounded">
                      {{ notification.data?.comment_content }}
                    </p>
                    <button
                      @click="replyToComment(notification)"
                      class="mt-2 text-sm text-blue-600 hover:text-blue-800"
                    >
                      Responder
                    </button>
                  </template>

                  <!-- Reacción -->
                  <template v-else-if="notification.type === 'reaction'">
                    <p class="text-sm text-gray-600 mt-1">
                      Reaccionó con {{ notification.data?.reaction_type }} a tu publicación
                    </p>
                    <p class="text-sm font-medium mt-1">
                      {{ notification.data?.news_title }}
                    </p>
                  </template>

                  <!-- Botón marcar como leída -->
                  <button
                    v-if="!notification.read_at"
                    @click="markAsRead(notification)"
                    class="mt-2 text-sm text-blue-600 hover:text-blue-800"
                  >
                    Marcar como leída
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Paginación -->
        <div v-if="showPagination" class="p-4 border-t">
          <div class="flex justify-between items-center">
            <button
              :disabled="pagination.currentPage === 1"
              @click="loadPage(pagination.currentPage - 1)"
              class="px-4 py-2 text-sm text-blue-600 hover:text-blue-800 disabled:opacity-50"
            >
              Anterior
            </button>
            <span class="text-sm text-gray-600">
              Página {{ pagination.currentPage }} de {{ pagination.lastPage }}
            </span>
            <button
              :disabled="pagination.currentPage === pagination.lastPage"
              @click="loadPage(pagination.currentPage + 1)"
              class="px-4 py-2 text-sm text-blue-600 hover:text-blue-800 disabled:opacity-50"
            >
              Siguiente
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Modal para comentarios -->
    <CreateNewsModal
      v-if="showCommentDialog"
      :show="showCommentDialog"
      :community-id="selectedNotification?.community_id"
      @close="closeCommentDialog"
    />
  </template>

  <script setup>
  import { ref, computed, onMounted, onUnmounted, watch } from 'vue'
  import axios from 'axios'
  import CreateNewsModal from '@/Components/CreateNewsModal.vue'

  const props = defineProps({
    modelValue: Boolean,
    unreadCount: Number
  })

  const emit = defineEmits(['update:modelValue', 'update:unread-count'])

  const notifications = ref([])
  const pagination = ref({
    currentPage: 1,
    lastPage: 1,
    total: 0
  })
  const loading = ref(false)
  const showCommentDialog = ref(false)
  const selectedNotification = ref(null)

  const showPagination = computed(() =>
    notifications.value.length > 0 && pagination.value.lastPage > 1
  )

  const hasUnreadNotifications = computed(() =>
    notifications.value.some(notification => !notification.read_at)
  )

  const closeNotifications = () => {
    emit('update:modelValue', false)
  }

  const fetchNotifications = async (page = 1) => {
    if (!props.modelValue) return

    loading.value = true
    try {
      const response = await axios.get(route('notifications.index', { page }))
      console.log('Respuesta:', response.data)

      const { notifications: notificationData, meta, unread_count } = response.data
      notifications.value = notificationData
      pagination.value = {
        currentPage: meta.current_page,
        lastPage: meta.last_page,
        total: meta.total
      }
      emit('update:unread-count', unread_count)
    } catch (error) {
      console.error('Error cargando notificaciones:', error)
      notifications.value = []
    } finally {
      loading.value = false
    }
  }

  const markAsRead = async (notification) => {
    if (!notification.read_at) {
      try {
        await axios.post(route('notifications.mark-as-read', notification.id))
        notification.read_at = new Date().toISOString()
        emit('update:unread-count', Math.max(0, (props.unreadCount || 0) - 1))
      } catch (error) {
        console.error('Error marcando notificación como leída:', error)
      }
    }
  }

  const markAllAsRead = async () => {
    try {
      await axios.post(route('notifications.mark-all-as-read'))
      notifications.value = notifications.value.map(notification => ({
        ...notification,
        read_at: notification.read_at || new Date().toISOString()
      }))
      emit('update:unread-count', 0)
    } catch (error) {
      console.error('Error marcando todas como leídas:', error)
    }
  }

  const openCommentDialog = (notification) => {
    selectedNotification.value = notification
    showCommentDialog.value = true
  }

  const closeCommentDialog = () => {
    showCommentDialog.value = false
    selectedNotification.value = null
  }

  const replyToComment = (notification) => {
    selectedNotification.value = notification
    showCommentDialog.value = true
  }

  const handleReaction = async (itemId, emoji) => {
    try {
      await axios.post(route('news.react', itemId), {
        emoji_type: emoji
      })
      await fetchNotifications(pagination.value.currentPage)
    } catch (error) {
      console.error('Error enviando reacción:', error)
    }
  }

  const loadPage = (page) => {
    if (page >= 1 && page <= pagination.value.lastPage) {
      fetchNotifications(page)
    }
  }

  // Lifecycle hooks
  let updateInterval

  onMounted(() => {
    if (props.modelValue) {
      fetchNotifications()
    }
    updateInterval = setInterval(() => {
      if (props.modelValue) {
        fetchNotifications(pagination.value.currentPage)
      }
    }, 30000)
  })

  onUnmounted(() => {
    if (updateInterval) {
      clearInterval(updateInterval)
    }
  })

  watch(() => props.modelValue, (newValue) => {
    if (newValue) {
      fetchNotifications()
    }
  })
  </script>

  <style scoped>
  .notifications-overlay {
    position: fixed;
    top: 0;
    right: 0;
    bottom: 0;
    left: 0;
    z-index: 50;
    background-color: rgba(0, 0, 0, 0.5);
    display: flex;
    justify-content: flex-end;
    animation: fadeIn 0.2s ease-in-out;
  }

  .notifications-sidebar {
    width: 100%;
    max-width: 400px;
    height: 100vh;
    background-color: white;
    box-shadow: -4px 0 6px -1px rgba(0, 0, 0, 0.1);
    overflow-y: auto;
    animation: slideIn 0.3s ease-out;
  }

  @keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
  }

  @keyframes slideIn {
    from { transform: translateX(100%); }
    to { transform: translateX(0); }
  }

  @media (max-width: 640px) {
    .notifications-sidebar {
      max-width: 100%;
    }
  }

  .notifications-sidebar::-webkit-scrollbar {
    width: 6px;
  }

  .notifications-sidebar::-webkit-scrollbar-track {
    background: #f1f1f1;
  }

  .notifications-sidebar::-webkit-scrollbar-thumb {
    background: #888;
    border-radius: 3px;
  }

  .notifications-sidebar::-webkit-scrollbar-thumb:hover {
    background: #555;
  }
  </style>
