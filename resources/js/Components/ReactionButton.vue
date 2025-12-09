<template>
  <div class="relative inline-block">
    <!-- Botón principal -->
    <button
      @click="togglePicker"
      @mouseenter="isOpen = true"
      class="flex items-center space-x-1 text-gray-500 hover:text-blue-500 transition-colors"
    >
      <span class="text-lg">{{ mostReactedEmoji.emoji }}</span>
      <span class="text-sm">{{ getTotalReactions }}</span>
    </button>

    <!-- Panel flotante de reacciones -->
    <div
      v-if="isOpen"
      @mouseleave="isOpen = false"
      class="absolute bottom-full left-0 mb-2 transform -translate-x-1/4 z-50"
    >
      <div class="bg-white rounded-full shadow-lg px-2 py-1 border flex items-center space-x-1">
        <button
          v-for="emoji in availableEmojis"
          :key="emoji"
          @click="selectEmoji(emoji)"
          class="hover:scale-125 transition-transform duration-150 ease-in-out p-1 rounded-full relative group"
        >
          <span class="text-xl">{{ emoji }}</span>
          <!-- Tooltip con contador -->
          <span
            v-if="getReactionCount(emoji) > 0"
            class="absolute -top-2 -right-2 bg-gray-800 text-white text-xs px-1 rounded-full opacity-0 group-hover:opacity-100 transition-opacity"
          >
            {{ getReactionCount(emoji) }}
          </span>
        </button>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue';

const props = defineProps({
  itemId: {
    type: Number,
    required: true
  },
  initialReactions: {
    type: Object,
    default: () => ({})
  }
});

const emit = defineEmits(['reaction']);

const isOpen = ref(false);
const availableEmojis = ['👍', '❤️', '😆', '😮', '😢', '😡'];

const getTotalReactions = computed(() => {
  return Object.values(props.initialReactions || {}).reduce((a, b) => a + b, 0);
});

const getReactionCount = (emoji) => {
  return props.initialReactions?.[emoji] || 0;
};

const togglePicker = () => {
  isOpen.value = !isOpen.value;
};

const selectEmoji = (emoji) => {
  emit('reaction', props.itemId, emoji);
  isOpen.value = false;
};

const closeOnClickOutside = (e) => {
  if (!e.target.closest('.relative')) {
    isOpen.value = false;
  }
};

onMounted(() => {
  document.addEventListener('click', closeOnClickOutside);
});

onUnmounted(() => {
  document.removeEventListener('click', closeOnClickOutside);
});

const mostReactedEmoji = computed(() => {
  if (!props.initialReactions || Object.keys(props.initialReactions).length === 0) {
    return { emoji: '👍', count: 0 };
  }

  const [emoji, count] = Object.entries(props.initialReactions).reduce((prev, current) =>
    current[1] > prev[1] ? current : prev
  );

  return { emoji, count };
});
</script>

<style scoped>
.shadow-lg {
  box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
}

/* Animación suave para el hover */
button {
  transition: transform 0.15s ease;
}

/* Efecto de elevación en hover */
.shadow-lg:hover {
  box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
}

/* Animación para mostrar/ocultar el panel */
.absolute {
  transition: opacity 0.2s ease, transform 0.2s ease;
}

/* Ajuste para el panel flotante */
.transform {
  will-change: transform;
}
</style>
