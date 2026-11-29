<script setup lang="ts">
import { Monitor, Moon, Sun } from '@lucide/vue';
import { useAppearance } from '@/composables/useAppearance';

const { appearance, updateAppearance } = useAppearance();

const tabs = [
    { value: 'light', Icon: Sun, label: 'Terang' },
    { value: 'dark', Icon: Moon, label: 'Gelap' },
    { value: 'system', Icon: Monitor, label: 'Sistem' },
] as const;
</script>

<template>
    <div
        class="inline-flex rounded-[6px] border border-rule bg-card p-1"
        role="group"
        aria-label="Tema tampilan"
    >
        <button
            v-for="{ value, Icon, label } in tabs"
            :key="value"
            type="button"
            @click="updateAppearance(value)"
            :class="[
                'flex items-center gap-1.5 rounded-[4px] px-3 py-1.5 font-mono text-[10px] tracking-[0.1em] uppercase transition-colors',
                appearance === value
                    ? 'bg-ink text-paper'
                    : 'text-muted-foreground hover:text-ink',
            ]"
        >
            <component :is="Icon" class="size-3.5" />
            {{ label }}
        </button>
    </div>
</template>
