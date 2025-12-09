<script setup>
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';

const props = defineProps({
  href: {
    type: String,
    default: null,
  },
  label: {
    type: String,
    default: null,
  },
  variant: {
    type: String,
    default: 'primary',
  },
});

const classes = computed(() => {
  const variants = {
    primary: 'bg-indigo-600 text-white hover:bg-indigo-700',
    danger: 'bg-red-600 text-white hover:bg-red-700',
  };

  return `inline-flex items-center px-4 py-2 border border-transparent rounded-md font-semibold text-xs uppercase tracking-widest focus:outline-none focus:ring disabled:opacity-25 transition ${variants[props.variant]}`;
});
</script>
<template>
  <Component
    :is="href ? Link : 'button'"
    :href="href"
    :class="classes"
  >
    <slot>{{ label }}</slot>
  </Component>
</template>
