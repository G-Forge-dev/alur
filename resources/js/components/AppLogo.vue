<script setup lang="ts">
import { usePage } from '@inertiajs/vue3';
import AppLogoIcon from '@/components/AppLogoIcon.vue';

const name = usePage().props.name;
</script>

<template>
    <div
        class="flex aspect-square size-9 items-center justify-center rounded-[10px] bg-brand text-white group-data-[collapsible=icon]:size-8"
    >
        <AppLogoIcon class="size-5" />
    </div>
    <div
        class="ml-1 grid flex-1 text-left group-data-[collapsible=icon]:hidden"
    >
        <span
            class="truncate text-[15px] leading-tight font-semibold tracking-[-0.02em] text-sidebar-foreground"
            >{{ name }}</span
        >
        <span
            class="font-mono text-[9px] leading-tight tracking-[0.16em] text-sidebar-foreground/45 uppercase"
            >Papan kerja</span
        >
    </div>
</template>
