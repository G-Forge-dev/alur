<script setup lang="ts">
type Props = {
    title: string;
    description?: string;
    variant?: 'default' | 'small';
};

withDefaults(defineProps<Props>(), {
    variant: 'default',
});
</script>

<template>
    <header :class="variant === 'small' ? '' : 'mb-8 space-y-1.5'">
        <h2
            :class="
                variant === 'small'
                    ? 'text-lg leading-tight font-medium tracking-[-0.02em]'
                    : 'text-[26px] leading-[1.05] font-semibold tracking-[-0.03em]'
            "
        >
            {{ title }}
        </h2>
        <p
            v-if="description"
            class="max-w-[65ch] text-sm leading-6 text-muted-foreground"
        >
            {{ description }}
        </p>
    </header>
</template>
