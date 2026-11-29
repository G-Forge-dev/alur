<script setup lang="ts">
import type { HTMLAttributes } from 'vue';

defineOptions({
    inheritAttrs: false,
});

type Props = {
    className?: HTMLAttributes['class'];
};

defineProps<Props>();
</script>

<template>
    <svg
        xmlns="http://www.w3.org/2000/svg"
        viewBox="0 0 24 24"
        fill="none"
        :class="className"
        v-bind="$attrs"
        aria-hidden="true"
    >
        <path
            d="M4 20V8M12 20V4M20 20V11"
            stroke="currentColor"
            stroke-width="1.2"
            stroke-linecap="round"
            opacity="0.35"
        />
        <path
            d="M4 20V11h8V7h8v13"
            stroke="currentColor"
            stroke-width="2.2"
            stroke-linecap="round"
            stroke-linejoin="round"
        />
        <circle cx="4" cy="20" r="1.8" fill="currentColor" />
        <circle cx="20" cy="20" r="1.8" fill="currentColor" />
    </svg>
</template>
