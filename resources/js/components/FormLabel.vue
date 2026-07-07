<template>
    <label class="flex align-items-center gap-2">
        {{ label }}
        <span v-if="isRequired" class="text-danger">*</span>
        <slot></slot>
    </label>
</template>

<script setup>
import { computed } from 'vue';

const props = defineProps({
    /**
     * Label text to display
     */
    label: {
        type: String,
        required: true,
    },
    /**
     * Field name to check for errors/required status
     */
    field: {
        type: String,
        required: true,
    },
    /**
     * Form errors object (should have .has() method)
     */
    errors: {
        type: Object,
        default: null,
    },
    /**
     * Force required status (optional, overrides error check)
     */
    required: {
        type: Boolean,
        default: null,
    },
});

/**
 * Determine if field is required
 * Priority: 1. required prop, 2. errors.has(field)
 */
const isRequired = computed(() => {
    if (props.required !== null) {
        return props.required;
    }
    if (props.errors && typeof props.errors.has === 'function') {
        return props.errors.has(props.field);
    }
    return false;
});
</script>

