<script setup lang="ts">
import { useForm, Link } from '@inertiajs/vue3';
import { onMounted, ref } from 'vue';

const mounted = ref(false);
const showPassword = ref(false);
const showConfirmPassword = ref(false);

const form = useForm({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
});

const submit = () => {
    form.post('/register', {
        onFinish: () => form.reset('password', 'password_confirmation'),
    });
};

onMounted(() => {
    requestAnimationFrame(() => {
        mounted.value = true;
    });
});
</script>

<template>
    <div class="relative flex min-h-screen items-center justify-center overflow-hidden bg-slate-100 px-4 py-10">
        <!-- Soft background glow -->
        <div
            aria-hidden="true"
            class="pointer-events-none absolute -top-28 -left-24 h-80 w-80 rounded-full bg-slate-300/45 blur-3xl animate-drift-slow"
        />
        <div
            aria-hidden="true"
            class="pointer-events-none absolute -right-24 -bottom-28 h-80 w-80 rounded-full bg-stone-300/50 blur-3xl animate-drift-reverse"
        />

        <!-- Main register card -->
        <div
            class="relative w-full max-w-md overflow-hidden rounded-2xl border border-slate-200/90 bg-white shadow-xl shadow-slate-900/5 transition-all duration-500 ease-out"
            :class="mounted ? 'translate-y-0 opacity-100 scale-100' : 'translate-y-4 opacity-0 scale-[0.99]'"
        >
            <!-- Top accent bar -->
            <div class="h-1.5 w-full bg-gradient-to-r from-slate-800 via-slate-900 to-zinc-700" />

            <div class="p-8 sm:p-9">
                <!-- Brand badge & heading -->
                <div class="mb-7">
                    <div class="mb-4 inline-flex items-center gap-2 rounded-full border border-slate-200 bg-slate-50 px-3 py-1 text-xs font-semibold tracking-wide text-slate-700 uppercase">
                        <span class="h-2 w-2 rounded-full bg-emerald-500" />
                        Basonti
                    </div>
                    <h1 class="text-2xl font-bold tracking-tight text-slate-900">Create Account</h1>
                    <p class="mt-1 text-sm text-slate-500">Get started with your Basonti workspace</p>
                </div>

                <form @submit.prevent="submit" class="space-y-4">
                    <!-- Full Name -->
                    <div>
                        <label for="name" class="mb-1.5 block text-sm font-medium text-slate-700">
                            Full Name
                        </label>
                        <input
                            id="name"
                            v-model="form.name"
                            type="text"
                            autocomplete="name"
                            placeholder="Your full name"
                            required
                            autofocus
                            class="w-full rounded-xl border border-slate-300 bg-slate-50/50 px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 transition-all duration-200 focus:bg-white focus:border-slate-900 focus:ring-4 focus:ring-slate-900/10 focus:outline-none"
                            :class="{
                                'border-rose-500 bg-rose-50/30 focus:border-rose-500 focus:ring-rose-500/15': form.errors.name,
                            }"
                        />
                        <Transition
                            enter-active-class="transition-all duration-200 ease-out"
                            enter-from-class="-translate-y-1 opacity-0"
                            enter-to-class="translate-y-0 opacity-100"
                            leave-active-class="transition-all duration-150 ease-in"
                            leave-from-class="translate-y-0 opacity-100"
                            leave-to-class="-translate-y-1 opacity-0"
                        >
                            <p v-if="form.errors.name" class="mt-1.5 text-xs font-medium text-rose-600">
                                {{ form.errors.name }}
                            </p>
                        </Transition>
                    </div>

                    <!-- Email -->
                    <div>
                        <label for="email" class="mb-1.5 block text-sm font-medium text-slate-700">
                            Email
                        </label>
                        <input
                            id="email"
                            v-model="form.email"
                            type="email"
                            autocomplete="email"
                            placeholder="name@company.com"
                            required
                            class="w-full rounded-xl border border-slate-300 bg-slate-50/50 px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 transition-all duration-200 focus:bg-white focus:border-slate-900 focus:ring-4 focus:ring-slate-900/10 focus:outline-none"
                            :class="{
                                'border-rose-500 bg-rose-50/30 focus:border-rose-500 focus:ring-rose-500/15': form.errors.email,
                            }"
                        />
                        <Transition
                            enter-active-class="transition-all duration-200 ease-out"
                            enter-from-class="-translate-y-1 opacity-0"
                            enter-to-class="translate-y-0 opacity-100"
                            leave-active-class="transition-all duration-150 ease-in"
                            leave-from-class="translate-y-0 opacity-100"
                            leave-to-class="-translate-y-1 opacity-0"
                        >
                            <p v-if="form.errors.email" class="mt-1.5 text-xs font-medium text-rose-600">
                                {{ form.errors.email }}
                            </p>
                        </Transition>
                    </div>

                    <!-- Password -->
                    <div>
                        <label for="password" class="mb-1.5 block text-sm font-medium text-slate-700">
                            Password
                        </label>
                        <div class="relative">
                            <input
                                id="password"
                                v-model="form.password"
                                :type="showPassword ? 'text' : 'password'"
                                autocomplete="new-password"
                                placeholder="Create a strong password"
                                required
                                class="w-full rounded-xl border border-slate-300 bg-slate-50/50 py-2.5 pr-11 pl-3.5 text-sm text-slate-900 placeholder-slate-400 transition-all duration-200 focus:bg-white focus:border-slate-900 focus:ring-4 focus:ring-slate-900/10 focus:outline-none"
                                :class="{
                                    'border-rose-500 bg-rose-50/30 focus:border-rose-500 focus:ring-rose-500/15': form.errors.password,
                                }"
                            />
                            <button
                                type="button"
                                @click="showPassword = !showPassword"
                                :aria-label="showPassword ? 'Hide password' : 'Show password'"
                                class="absolute inset-y-0 right-0 flex items-center pr-3 text-slate-400 transition-colors hover:text-slate-700 focus:outline-none"
                            >
                                <svg
                                    v-if="showPassword"
                                    class="h-4 w-4"
                                    xmlns="http://www.w3.org/2000/svg"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88"
                                    />
                                </svg>
                                <svg
                                    v-else
                                    class="h-4 w-4"
                                    xmlns="http://www.w3.org/2000/svg"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"
                                    />
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"
                                    />
                                </svg>
                            </button>
                        </div>
                        <Transition
                            enter-active-class="transition-all duration-200 ease-out"
                            enter-from-class="-translate-y-1 opacity-0"
                            enter-to-class="translate-y-0 opacity-100"
                            leave-active-class="transition-all duration-150 ease-in"
                            leave-from-class="translate-y-0 opacity-100"
                            leave-to-class="-translate-y-1 opacity-0"
                        >
                            <p v-if="form.errors.password" class="mt-1.5 text-xs font-medium text-rose-600">
                                {{ form.errors.password }}
                            </p>
                        </Transition>
                    </div>

                    <!-- Confirm Password -->
                    <div>
                        <label for="password_confirmation" class="mb-1.5 block text-sm font-medium text-slate-700">
                            Confirm Password
                        </label>
                        <div class="relative">
                            <input
                                id="password_confirmation"
                                v-model="form.password_confirmation"
                                :type="showConfirmPassword ? 'text' : 'password'"
                                autocomplete="new-password"
                                placeholder="Re-enter your password"
                                required
                                class="w-full rounded-xl border border-slate-300 bg-slate-50/50 py-2.5 pr-11 pl-3.5 text-sm text-slate-900 placeholder-slate-400 transition-all duration-200 focus:bg-white focus:border-slate-900 focus:ring-4 focus:ring-slate-900/10 focus:outline-none"
                                :class="{
                                    'border-rose-500 bg-rose-50/30 focus:border-rose-500 focus:ring-rose-500/15': form.errors.password_confirmation,
                                }"
                            />
                            <button
                                type="button"
                                @click="showConfirmPassword = !showConfirmPassword"
                                :aria-label="showConfirmPassword ? 'Hide confirm password' : 'Show confirm password'"
                                class="absolute inset-y-0 right-0 flex items-center pr-3 text-slate-400 transition-colors hover:text-slate-700 focus:outline-none"
                            >
                                <svg
                                    v-if="showConfirmPassword"
                                    class="h-4 w-4"
                                    xmlns="http://www.w3.org/2000/svg"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88"
                                    />
                                </svg>
                                <svg
                                    v-else
                                    class="h-4 w-4"
                                    xmlns="http://www.w3.org/2000/svg"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"
                                    />
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"
                                    />
                                </svg>
                            </button>
                        </div>
                        <Transition
                            enter-active-class="transition-all duration-200 ease-out"
                            enter-from-class="-translate-y-1 opacity-0"
                            enter-to-class="translate-y-0 opacity-100"
                            leave-active-class="transition-all duration-150 ease-in"
                            leave-from-class="translate-y-0 opacity-100"
                            leave-to-class="-translate-y-1 opacity-0"
                        >
                            <p v-if="form.errors.password_confirmation" class="mt-1.5 text-xs font-medium text-rose-600">
                                {{ form.errors.password_confirmation }}
                            </p>
                        </Transition>
                    </div>

                    <!-- Submit button -->
                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="mt-2 flex w-full items-center justify-center gap-2 rounded-xl bg-slate-900 py-2.5 px-4 text-sm font-semibold text-white shadow-sm transition-all duration-200 hover:-translate-y-0.5 hover:bg-slate-800 hover:shadow-md active:translate-y-0 active:scale-[0.99] disabled:cursor-not-allowed disabled:opacity-50 disabled:hover:translate-y-0 disabled:hover:shadow-none"
                    >
                        <svg
                            v-if="form.processing"
                            class="h-4 w-4 animate-spin text-white"
                            xmlns="http://www.w3.org/2000/svg"
                            fill="none"
                            viewBox="0 0 24 24"
                        >
                            <circle
                                class="opacity-25"
                                cx="12"
                                cy="12"
                                r="10"
                                stroke="currentColor"
                                stroke-width="4"
                            />
                            <path
                                class="opacity-75"
                                fill="currentColor"
                                d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"
                            />
                        </svg>
                        <span>{{ form.processing ? 'Creating account...' : 'Register' }}</span>
                    </button>
                </form>

                <!-- Footer link -->
                <p class="mt-6 border-t border-slate-100 pt-5 text-center text-sm text-slate-500">
                    Already have an account?
                    <Link
                        href="/login"
                        class="ml-1 font-semibold text-slate-900 underline decoration-slate-300 underline-offset-4 transition-colors hover:text-slate-600 hover:decoration-slate-900"
                    >
                        Log in
                    </Link>
                </p>
            </div>
        </div>
    </div>
</template>

<style scoped>
@keyframes driftSlow {
    0%,
    100% {
        transform: translate(0, 0) scale(1);
    }
    50% {
        transform: translate(20px, 16px) scale(1.05);
    }
}

@keyframes driftReverse {
    0%,
    100% {
        transform: translate(0, 0) scale(1);
    }
    50% {
        transform: translate(-20px, -16px) scale(1.05);
    }
}

.animate-drift-slow {
    animation: driftSlow 10s ease-in-out infinite;
}

.animate-drift-reverse {
    animation: driftReverse 12s ease-in-out infinite;
}
</style>