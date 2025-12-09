<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import AuthenticationCardLogo from '@/Components/AuthenticationCardLogo.vue';
import InputError from '@/Components/InputError.vue';
import TextInput from '@/Components/TextInput.vue';
import Checkbox from '@/Components/Checkbox.vue';

const form = useForm({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
    terms: false,
});

const submit = () => {
    form.post(route('register'), {
        onFinish: () => form.reset('password', 'password_confirmation'),
    });
};
</script>

<template>
    <Head title="Register" />

    <div class="min-h-screen flex items-center justify-center relative overflow-hidden bg-gradient-to-br from-indigo-950 via-purple-900 to-pink-900">
        <!-- Animated background elements -->
        <div class="absolute inset-0 overflow-hidden">
            <div class="absolute -inset-[10px] opacity-50">
                <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[500px] h-[500px] rounded-full bg-purple-500/30 blur-3xl animate-pulse"></div>
                <div class="absolute top-1/4 left-1/3 w-[300px] h-[300px] rounded-full bg-blue-500/20 blur-3xl animate-pulse delay-700"></div>
                <div class="absolute bottom-1/4 right-1/3 w-[400px] h-[400px] rounded-full bg-pink-500/20 blur-3xl animate-pulse delay-1000"></div>
            </div>
        </div>

        <!-- Register container with glassmorphism -->
        <div class="w-full max-w-sm p-8 relative">
            <div class="backdrop-blur-xl bg-white/10 rounded-3xl p-8 shadow-2xl border border-white/20">
                <div class="text-center mb-8">

                    <h1 class="mt-6 text-3xl font-bold bg-gradient-to-r from-white to-white/80 bg-clip-text text-transparent">
                        Books News
                    </h1>
                    <p class="mt-2 text-sm text-white/60">Create your account</p>
                </div>

                <form @submit.prevent="submit" class="space-y-4">
                    <div class="group">
                        <TextInput
                            id="name"
                            v-model="form.name"
                            type="text"
                            placeholder="Full name"
                            class="w-full px-5 py-3.5 rounded-xl border-0 bg-white/10 text-white placeholder-white/50 focus:bg-white/15 focus:ring-2 focus:ring-white/50 transition-all duration-300"
                            required
                            autofocus
                            autocomplete="name"
                        />
                        <InputError class="mt-2 text-xs text-pink-300" :message="form.errors.name" />
                    </div>

                    <div class="group">
                        <TextInput
                            id="email"
                            v-model="form.email"
                            type="email"
                            placeholder="Email address"
                            class="w-full px-5 py-3.5 rounded-xl border-0 bg-white/10 text-white placeholder-white/50 focus:bg-white/15 focus:ring-2 focus:ring-white/50 transition-all duration-300"
                            required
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
                            autocomplete="new-password"
                        />
                        <InputError class="mt-2 text-xs text-pink-300" :message="form.errors.password" />
                    </div>

                    <div class="group">
                        <TextInput
                            id="password_confirmation"
                            v-model="form.password_confirmation"
                            type="password"
                            placeholder="Confirm password"
                            class="w-full px-5 py-3.5 rounded-xl border-0 bg-white/10 text-white placeholder-white/50 focus:bg-white/15 focus:ring-2 focus:ring-white/50 transition-all duration-300"
                            required
                            autocomplete="new-password"
                        />
                        <InputError class="mt-2 text-xs text-pink-300" :message="form.errors.password_confirmation" />
                    </div>

                    <div v-if="$page.props.jetstream.hasTermsAndPrivacyPolicyFeature" class="mt-4">
                        <label class="flex items-center">
                            <Checkbox
                                id="terms"
                                v-model:checked="form.terms"
                                name="terms"
                                class="rounded border-white/20 bg-white/10 text-purple-500 focus:ring-purple-500"
                                required
                            />
                            <span class="ms-2 text-sm text-white/60">
                                I agree to the
                                <a target="_blank" :href="route('terms.show')" class="text-white hover:text-purple-300 transition-colors">Terms of Service</a>
                                and
                                <a target="_blank" :href="route('policy.show')" class="text-white hover:text-purple-300 transition-colors">Privacy Policy</a>
                            </span>
                        </label>
                        <InputError class="mt-2 text-xs text-pink-300" :message="form.errors.terms" />
                    </div>

                    <div class="flex items-center justify-between pt-2">
                        <Link
                            :href="route('login')"
                            class="text-sm text-white/60 hover:text-white transition-colors duration-300"
                        >
                            Already have an account?
                        </Link>

                        <button
                            type="submit"
                            class="px-8 py-3 bg-gradient-to-r from-purple-500 to-pink-500 hover:from-purple-600 hover:to-pink-600 text-white font-medium rounded-xl transition-all duration-300 transform hover:scale-105 focus:scale-95"
                            :class="{ 'opacity-50 cursor-not-allowed': form.processing }"
                            :disabled="form.processing"
                        >
                            Create account
                        </button>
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
