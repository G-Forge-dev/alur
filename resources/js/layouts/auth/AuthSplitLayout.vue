<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import AppLogoIcon from '@/components/AppLogoIcon.vue';
import { home } from '@/routes';

const page = usePage();
const name = page.props.name;

defineProps<{
    title?: string;
    description?: string;
}>();
</script>

<template>
    <div
        class="grid min-h-svh lg:grid-cols-[minmax(0,1.05fr)_minmax(400px,0.95fr)]"
    >
        <aside
            class="relative hidden flex-col justify-between overflow-hidden bg-ink px-12 py-10 text-paper lg:flex"
        >
            <Link
                :href="home()"
                class="relative z-10 inline-flex w-fit items-center gap-3"
            >
                <span
                    class="flex size-9 items-center justify-center rounded-[10px] bg-brand text-white"
                >
                    <AppLogoIcon class="size-5" />
                </span>
                <span class="flex flex-col">
                    <span class="text-lg leading-tight font-semibold">{{
                        name
                    }}</span>
                    <span
                        class="font-mono text-[9px] leading-tight tracking-[0.16em] text-paper/45 uppercase"
                        >Papan kerja</span
                    >
                </span>
            </Link>

            <div class="relative z-10 max-w-[520px]">
                <p
                    class="text-[44px] leading-[1.02] font-semibold tracking-[-0.035em]"
                >
                    Alur kerja yang terlihat, dari kolom pertama sampai selesai.
                </p>
                <p class="mt-6 max-w-[38ch] text-sm leading-6 text-paper/60">
                    Board, kartu, tenggat, dan komentar dalam satu tempat.
                </p>
                <div class="mt-10 h-px w-32 bg-brand" />
            </div>

            <p
                class="relative z-10 font-mono text-[9px] tracking-[0.18em] text-paper/35 uppercase"
            >
                Laravel · Inertia · Vue
            </p>
        </aside>

        <main
            class="flex items-center justify-center bg-paper px-6 py-10 sm:px-10"
        >
            <div class="page-enter w-full max-w-[400px]">
                <Link
                    :href="home()"
                    class="mb-10 inline-flex items-center gap-2.5 lg:hidden"
                >
                    <span
                        class="flex size-8 items-center justify-center rounded-[8px] bg-brand text-white"
                    >
                        <AppLogoIcon class="size-4.5" />
                    </span>
                    <span class="text-lg font-semibold tracking-[-0.02em]">{{
                        name
                    }}</span>
                </Link>

                <h1
                    class="text-[34px] leading-[1.05] font-semibold tracking-[-0.035em]"
                >
                    {{ title }}
                </h1>
                <p
                    class="mt-3 max-w-[42ch] text-sm leading-6 text-muted-foreground"
                >
                    {{ description }}
                </p>

                <div class="register-rule mt-7 h-px w-full bg-brand" />

                <div class="mt-8">
                    <slot />
                </div>
            </div>
        </main>
    </div>
</template>
