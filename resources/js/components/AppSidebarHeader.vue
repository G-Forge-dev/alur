<script setup lang="ts">
import Breadcrumbs from '@/components/Breadcrumbs.vue';
import { SidebarTrigger } from '@/components/ui/sidebar';
import type { BreadcrumbItem } from '@/types';

withDefaults(
    defineProps<{
        breadcrumbs?: BreadcrumbItem[];
    }>(),
    {
        breadcrumbs: () => [],
    },
);
</script>

<template>
    <header
        class="flex h-14 shrink-0 items-center justify-between border-b border-rule/80 px-4 md:px-8"
    >
        <div class="flex min-w-0 items-center gap-3">
            <SidebarTrigger
                class="-ml-1 size-8 text-ink-soft hover:bg-paper-soft hover:text-ink"
            />
            <div class="h-4 w-px bg-rule" aria-hidden="true" />
            <Breadcrumbs :breadcrumbs="breadcrumbs" />
        </div>
    </header>
</template>
