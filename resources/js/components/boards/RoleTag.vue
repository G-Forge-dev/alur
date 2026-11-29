<script setup lang="ts">
import type { BoardRole } from '@/types';

defineProps<{
    role: BoardRole;
}>();
</script>

<template>
    <span
        class="inline-flex items-center gap-1.5 rounded-[4px] border border-rule-strong/50 px-2 py-1 font-mono text-[9px] font-medium tracking-[0.12em] uppercase"
        :class="role === 'owner' ? 'text-ink' : 'text-ink-soft'"
    >
        <span
            class="size-1.5"
            :class="role === 'owner' ? 'bg-brand' : 'border border-current'"
            aria-hidden="true"
        />
        {{ role === 'owner' ? 'Pemilik' : 'Anggota' }}
    </span>
</template>
