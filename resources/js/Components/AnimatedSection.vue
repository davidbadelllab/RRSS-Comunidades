<script setup>
import { ref, onMounted } from 'vue';

const props = defineProps({
  title: String,
  description: String,
  imageUrl: String,
  imageAlt: String,
  reverse: Boolean,
});

const isVisible = ref(false);

onMounted(() => {
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        isVisible.value = true;
        observer.unobserve(entry.target);
      }
    });
  }, { threshold: 0.1 });

  const element = document.querySelector('.animated-section');
  if (element) {
    observer.observe(element);
  }
});
</script>

<template>
  <div class="animated-section py-16">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex flex-col md:flex-row items-center" :class="{ 'md:flex-row-reverse': reverse }">
        <!-- Text Content -->
        <div class="w-full md:w-1/2 p-8"
             :class="[
               isVisible ? 'opacity-100 transform translate-x-0' : 'opacity-0 transform -translate-x-full',
               { 'md:pr-12': !reverse, 'md:pl-12': reverse }
             ]">
          <h2 class="text-3xl font-bold mb-6 bg-gradient-to-r from-purple-600 via-pink-500 to-blue-500 text-transparent bg-clip-text">
            {{ title }}
          </h2>
          <p class="text-lg text-black leading-relaxed text-justify">
            {{ description }}
          </p>
        </div>

        <!-- Image -->
        <div class="w-full md:w-1/2 p-8"
             :class="[
               isVisible ? 'opacity-100 transform translate-x-0' : 'opacity-0 transform translate-x-full',
               { 'md:pl-12': !reverse, 'md:pr-12': reverse }
             ]">
          <div class="relative overflow-hidden rounded-xl ">
            <img
              :src="imageUrl"
              :alt="imageAlt"
              class="w-full h-auto transform transition-transform duration-500 hover:scale-105"
            >
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<style scoped>
.animated-section > div > div {
  transition: all 0.8s cubic-bezier(0.4, 0, 0.2, 1);
}

.animated-section img {
  will-change: transform;
}

img{
    width: 400px;
}
</style>
