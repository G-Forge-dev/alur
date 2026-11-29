<script setup lang="ts">
withDefaults(
    defineProps<{
        class?: string;
    }>(),
    {
        class: 'size-4',
    },
);
</script>

<template>
    <svg
        xmlns="http://www.w3.org/2000/svg"
        viewBox="0 0 16 16"
        fill="none"
        :class="class"
        aria-hidden="true"
    >
        <rect
            x="2"
            y="2.5"
            width="3"
            height="11"
            rx="0.75"
            stroke="currentColor"
            stroke-width="1.5"
        />
        <rect
            x="6.5"
            y="2.5"
            width="3"
            height="6.5"
            rx="0.75"
            stroke="currentColor"
            stroke-width="1.5"
        />
        <rect
            x="11"
            y="2.5"
            width="3"
            height="8.5"
            rx="0.75"
            stroke="currentColor"
            stroke-width="1.5"
        />
        <circle cx="8" cy="12.5" r="1.2" fill="currentColor" />
    </svg>
</template>
