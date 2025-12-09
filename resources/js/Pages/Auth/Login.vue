<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import AuthenticationCardLogo from '@/Components/AuthenticationCardLogo.vue';
import InputError from '@/Components/InputError.vue';
import TextInput from '@/Components/TextInput.vue';

defineProps({
    canResetPassword: Boolean,
    status: String,
});

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

const submit = () => {
    form.transform(data => ({
        ...data,
        remember: form.remember ? 'on' : '',
    })).post(route('login'), {
        onFinish: () => form.reset('password'),
    });
};
</script>

<template>
    <Head title="Log in" />

    <div class="min-h-screen flex items-center justify-center relative overflow-hidden bg-gradient-to-br from-indigo-950 via-purple-900 to-pink-900">
        <!-- Animated background elements -->
        <div class="absolute inset-0 overflow-hidden">
            <div class="absolute -inset-[10px] opacity-50">
                <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[500px] h-[500px] rounded-full bg-purple-500/30 blur-3xl animate-pulse"></div>
                <div class="absolute top-1/4 left-1/3 w-[300px] h-[300px] rounded-full bg-blue-500/20 blur-3xl animate-pulse delay-700"></div>
                <div class="absolute bottom-1/4 right-1/3 w-[400px] h-[400px] rounded-full bg-pink-500/20 blur-3xl animate-pulse delay-1000"></div>
            </div>
        </div>

        <!-- Login container with glassmorphism -->
        <div class="w-full max-w-sm p-8 relative">
            <div class="backdrop-blur-xl bg-white/10 rounded-3xl p-8 shadow-2xl border border-white/20">
                <div class="text-center mb-8">

                    <h1 class="mt-6 text-3xl font-bold bg-gradient-to-r from-white to-white/80 bg-clip-text text-transparent">
                       Books News
                    </h1>
                    <p class="mt-2 text-sm text-white/60">Connect with your community</p>
                </div>

                <div v-if="status" class="mb-4 text-sm text-emerald-400 text-center">
                    {{ status }}
                </div>

                <form @submit.prevent="submit" class="space-y-5">
                    <div class="group">
                        <TextInput
                            id="email"
                            v-model="form.email"
                            type="email"
                            placeholder="Email address"
                            class="w-full px-5 py-3.5 rounded-xl border-0 bg-white/10 text-white placeholder-white/50 focus:bg-white/15 focus:ring-2 focus:ring-white/50 transition-all duration-300"
                            required
                            autofocus
                            autocomplete="username"
                        />
                        <InputError class="mt-2 text-xs text-pink-300" :message="form.errors.email" />
                    </div>

                    <div class="group">
                        <TextInput
                            id="password"
                            v-model="form.password"
                            type="password"
                            placeholder="Password"
                            class="w-full px-5 py-3.5 rounded-xl border-0 bg-white/10 text-white placeholder-white/50 focus:bg-white/15 focus:ring-2 focus:ring-white/50 transition-all duration-300"
                            required
                            autocomplete="current-password"
                        />
                        <InputError class="mt-2 text-xs text-pink-300" :message="form.errors.password" />
                    </div>

                    <div class="flex items-center justify-between pt-2">
                        <Link
                            v-if="canResetPassword"
                            :href="route('password.request')"
                            class="text-sm text-white/60 hover:text-white transition-colors duration-300"
                        >
                            Forgot password?
                        </Link>

                        <button
                            type="submit"
                            class="px-8 py-3 bg-gradient-to-r from-purple-500 to-pink-500 hover:from-purple-600 hover:to-pink-600 text-white font-medium rounded-xl transition-all duration-300 transform hover:scale-105 focus:scale-95"
                            :class="{ 'opacity-50 cursor-not-allowed': form.processing }"
                            :disabled="form.processing"
                        >
                            Sign in
                        </button>
                    </div>

                    <div class="mt-8 text-center">
                        <p class="text-sm text-white/60">
                            New here?
                            <Link
                                :href="route('register')"
                                class="text-white hover:text-purple-300 font-medium transition-colors duration-300"
                            >
                                Create account
                            </Link>
                        </p>
                    </div>
                </form>
            </div>
        </div>
    </div>
</template>

<style scoped>
@keyframes pulse {
    0%, 100% { opacity: 0.5; }
    50% { opacity: 0.8; }
}

.delay-700 {
    animation-delay: 700ms;
}

.delay-1000 {
    animation-delay: 1000ms;
}
</style>
