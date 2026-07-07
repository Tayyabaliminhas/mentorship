<!-- Generic Copy Button Component -->
<template>
    <button
        v-if="showButton"
        type="button"
        class="copy-btn"
        :class="{ 'copied': isCopied }"
        @click="handleCopy"
        :title="title"
    >
        <i :class="isCopied ? 'pi pi-check' : 'pi pi-copy'"></i>
    </button>
</template>

<script setup>
import { ref, computed } from "vue";

const props = defineProps({
    /**
     * Text to copy to clipboard
     */
    text: {
        type: String,
        required: true,
    },
    /**
     * Unique identifier for this copy button instance
     */
    cellId: {
        type: String,
        required: true,
    },
    /**
     * Whether to show the button
     */
    showButton: {
        type: Boolean,
        default: true,
    },
    /**
     * Tooltip title
     */
    title: {
        type: String,
        default: "Copy",
    },
    /**
     * Duration to show checkmark in milliseconds
     */
    copiedDuration: {
        type: Number,
        default: 2000,
    },
});

const emit = defineEmits(["copied", "error"]);

const isCopied = ref(false);
let copyTimeout = null;

/**
 * Handle copy to clipboard
 */
async function handleCopy() {
    try {
        await navigator.clipboard.writeText(props.text);
        // Show checkmark
        isCopied.value = true;
        emit("copied", props.text, props.cellId);
        
        // Reset after duration
        if (copyTimeout) {
            clearTimeout(copyTimeout);
        }
        copyTimeout = setTimeout(() => {
            isCopied.value = false;
        }, props.copiedDuration);
    } catch (err) {
        // Fallback for older browsers
        const textArea = document.createElement("textarea");
        textArea.value = props.text;
        textArea.style.position = "fixed";
        textArea.style.opacity = "0";
        document.body.appendChild(textArea);
        textArea.select();
        try {
            document.execCommand("copy");
            // Show checkmark
            isCopied.value = true;
            emit("copied", props.text, props.cellId);
            
            // Reset after duration
            if (copyTimeout) {
                clearTimeout(copyTimeout);
            }
            copyTimeout = setTimeout(() => {
                isCopied.value = false;
            }, props.copiedDuration);
        } catch (fallbackErr) {
            emit("error", fallbackErr);
        }
        document.body.removeChild(textArea);
    }
}

// Cleanup timeout on unmount
import { onUnmounted } from "vue";
onUnmounted(() => {
    if (copyTimeout) {
        clearTimeout(copyTimeout);
    }
});
</script>

<style scoped>
.copy-btn {
    position: absolute;
    right: 4px;
    top: 50%;
    transform: translateY(-50%);
    background: #8b2621;
    color: white;
    border: none;
    border-radius: 4px;
    width: 24px;
    height: 24px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.2s ease;
    opacity: 0;
    padding: 0;
    z-index: 10;
}

.copy-btn.copied {
    background: #22c55e;
    opacity: 1;
}

.copy-btn.copied:hover {
    background: #16a34a;
}

.copy-btn i {
    font-size: 0.75rem;
}
</style>

