<script setup lang="ts">
defineProps<{
    message?: string;
}>();
</script>

<template>
    <div v-show="message">
        <p class="text-xs leading-5 font-medium text-destructive">
            {{ message }}
        </p>
    </div>
</template>
