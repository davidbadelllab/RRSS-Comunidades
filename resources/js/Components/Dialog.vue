<script setup>
import { computed } from 'vue';

const props = defineProps({
  title: String,
  modelValue: Boolean,
});

const emit = defineEmits(['update:modelValue']);

const showDialog = computed({
  get: () => props.modelValue,
  set: (value) => emit('update:modelValue', value),
});
</script>
<template>
  <div v-show="showDialog" class="fixed z-10 inset-0 overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen">
      <div class="fixed inset-0 bg-black opacity-30" @click="showDialog = false"></div>
<div class="bg-white rounded-lg overflow-hidden shadow-xl transform transition-all sm:max-w-lg sm:w-full">
    <div class="bg-gray-50 px-4 py-3 border-b">
      <h3 class="text-lg font-medium text-gray-900">{{ title }}</h3>
    </div>

    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
      <slot></slot>
    </div>

    <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
      <slot name="actions"></slot>
    </div>
  </div>
</div>
  </div>
</template>
