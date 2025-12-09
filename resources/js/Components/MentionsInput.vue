<script setup>
import { ref, watch } from 'vue';

const props = defineProps({
    modelValue: String,
    users: Array,
    placeholder: String
});

const emit = defineEmits(['update:modelValue']);
const showSuggestions = ref(false);
const suggestions = ref([]);
const inputRef = ref(null);
const currentMention = ref('');

const filterSuggestions = (query) => {
    if (!query) return [];
    const searchTerm = query.toLowerCase();
    return props.users.filter(user =>
        user.name.toLowerCase().includes(searchTerm) ||
        user.email.toLowerCase().includes(searchTerm)
    );
};

const handleInput = (event) => {
    const text = event.target.value;
    emit('update:modelValue', text);

    // Buscar menciones
    const lastWord = text.split(' ').pop();
    if (lastWord.startsWith('@')) {
        currentMention.value = lastWord.slice(1);
        suggestions.value = filterSuggestions(currentMention.value);
        showSuggestions.value = true;
    } else {
        showSuggestions.value = false;
    }
};

const insertMention = (user) => {
    const text = props.modelValue;
    const lastIndex = text.lastIndexOf('@');
    const newText = text.slice(0, lastIndex) + `@${user.name} `;
    emit('update:modelValue', newText);
    showSuggestions.value = false;
};
</script>

<template>
    <div class="relative">
        <textarea
            ref="inputRef"
            :value="modelValue"
            @input="handleInput"
            :placeholder="placeholder"
            class="w-full resize-none bg-transparent text-xl text-white placeholder-gray-500 focus:outline-none"
        ></textarea>

        <!-- Suggestions Dropdown -->
        <div v-if="showSuggestions && suggestions.length"
             class="absolute z-50 mt-1 w-64 rounded-lg bg-black border border-gray-700 shadow-lg">
            <div v-for="user in suggestions"
                 :key="user.id"
                 @click="insertMention(user)"
                 class="flex items-center gap-2 p-2 hover:bg-gray-800 cursor-pointer">
                <img :src="user.profile_photo_url"
                     :alt="user.name"
                     class="h-6 w-6 rounded-full" />
                <span class="text-white">{{ user.name }}</span>
            </div>
        </div>
    </div>
</template>
