<!-- Column Visibility Menu Component -->
<template>
    <div>
        <!-- ⚙️ Column Visibility Toggle Icon -->
        <i
            ref="cogIcon"
            class="pi pi-cog column-toggle-icon"
            @click="toggleMenu"
            aria-haspopup="true"
            aria-controls="columnMenu"
            v-tooltip.top="'Column Settings'"
        ></i>

        <!-- ⚙️ Column Settings Menu -->
        <OverlayPanel
            ref="columnMenu"
            :style="{ width: '280px' }"
            :pt="{
                content: {
                    style: {
                        padding: '0.25rem',
                    },
                },
            }"
            :breakpoints="{ '960px': '75vw', '640px': '90vw' }"
            :dismissable="true"
        >
            <TabView 
                @tab-change="handleTabChange"
                :pt="{
                    nav: {
                        style: { position: 'relative' }
                    },
                    inkbar: {
                        style: { display: 'none' }
                    }
                }"
            >
                <!-- Tab 1: Show/Hide Columns -->
                <TabPanel header="Columns">
                    <div class="column-visibility-menu">
                        <div class="column-list" ref="columnsList">
                            <div
                                v-for="(column, index) in columnsForVisibility"
                                :key="column.key"
                                :draggable="true"
                                class="column-item"
                                :class="{ 'dragging': draggedIndex === index, 'drag-over': dragOverIndex === index }"
                                @dragstart="(e) => handleDragStart(e, index)"
                                @dragover="(e) => handleDragOver(e, index)"
                                @dragleave="handleDragLeave"
                                @drop="(e) => handleDrop(e, index)"
                                @dragend="handleDragEnd"
                            >
                                <i 
                                    class="pi pi-bars drag-handle"
                                    @mousedown.stop
                                ></i>
                                <Checkbox
                                    :inputId="`${moduleKey}-col-${column.key}`"
                                    :binary="true"
                                    :modelValue="column.visible"
                                    @update:modelValue="(value) => handleColumnChange(column.key, value)"
                                    @click.stop
                                />
                                <label
                                    :for="`${moduleKey}-col-${column.key}`"
                                    class="column-label"
                                    @mousedown.stop
                                >
                                    {{ column.label }}
                                </label>
                            </div>
                        </div>
                        <div class="menu-actions">
                            <Button
                                label="Show"
                                icon="pi pi-check-square"
                                class="p-button-sm p-button-text"
                                @click="handleShowAll"
                            />
                            <Button
                                label="Reset"
                                icon="pi pi-refresh"
                                class="p-button-sm p-button-text"
                                @click="handleReset"
                            />
                        </div>
                    </div>
                </TabPanel>

                <!-- Tab 2: Copy Text Controls -->
                <TabPanel header="Copy">
                    <div class="copy-settings-menu">
                        <div class="copy-columns-list" ref="copyColumnsList">
                            <div
                                v-for="column in copyableColumns"
                                :key="column.key"
                                class="copy-column-item"
                            >
                                <Checkbox
                                    :inputId="`${moduleKey}-copy-${column.key}`"
                                    :binary="true"
                                    :modelValue="isCopyEnabledForColumn(column.key)"
                                    @update:modelValue="(value) => handleToggleCopyColumn(column.key, value)"
                                />
                                <label
                                    :for="`${moduleKey}-copy-${column.key}`"
                                    class="copy-column-label"
                                >
                                    {{ column.label }}
                                </label>
                            </div>
                        </div>
                        <div class="menu-actions">
                            <Button
                                label="Enable"
                                icon="pi pi-check-square"
                                class="p-button-sm p-button-text"
                                @click="handleEnableCopyAll"
                            />
                            <Button
                                label="Reset"
                                icon="pi pi-refresh"
                                class="p-button-sm p-button-text"
                                @click="handleResetCopy"
                            />
                        </div>
                    </div>
                </TabPanel>

                <!-- Tab 3: Sticky Columns -->
                <TabPanel header="Sticky">
                    <div class="sticky-settings-menu">
                        <div class="sticky-columns-list" ref="stickyColumnsList">
                            <div
                                v-for="column in columns"
                                :key="column.key"
                                class="sticky-column-item"
                            >
                                <Checkbox
                                    :inputId="`${moduleKey}-sticky-${column.key}`"
                                    :binary="true"
                                    :modelValue="stickyStates[column.key] || false"
                                    @update:modelValue="(value) => handleToggleStickyColumn(column.key, value)"
                                />
                                <label
                                    :for="`${moduleKey}-sticky-${column.key}`"
                                    class="sticky-column-label"
                                >
                                    {{ column.label }}
                                </label>
                            </div>
                        </div>
                        <div class="menu-actions">
                            <Button
                                label="Reset"
                                icon="pi pi-refresh"
                                class="p-button-sm p-button-text"
                                @click="handleResetSticky"
                            />
                        </div>
                    </div>
                </TabPanel>
            </TabView>
        </OverlayPanel>
    </div>
</template>

<script setup>
import { ref, computed, watch } from "vue";

const props = defineProps({
    /**
     * Column definitions ref (reactive)
     * @type {Ref<Array<{key: string, label: string, visible: boolean}>>}
     */
    columnDefinitions: {
        type: Object,
        required: true,
    },
    /**
     * Module key for unique identification
     */
    moduleKey: {
        type: String,
        required: true,
    },
    /**
     * Function to save column preferences
     */
    onSave: {
        type: Function,
        default: () => {},
    },
    /**
     * Function to show all columns
     */
    onShowAll: {
        type: Function,
        default: () => {},
    },
    /**
     * Function to reset column preferences
     */
    onReset: {
        type: Function,
        default: () => {},
    },
    /**
     * Copy settings ref (reactive)
     */
    copySettings: {
        type: Object,
        required: true,
    },
    /**
     * Function to toggle global copy
     */
    onToggleCopyEnabled: {
        type: Function,
        default: () => {},
    },
    /**
     * Function to toggle copy for a column
     */
    onToggleCopyColumn: {
        type: Function,
        default: () => {},
    },
    /**
     * Function to enable copy for all columns
     */
    onEnableCopyAll: {
        type: Function,
        default: () => {},
    },
    /**
     * Function to reset copy settings
     */
    onResetCopy: {
        type: Function,
        default: () => {},
    },
    /**
     * Function to check if copy is enabled for a column
     */
    isCopyEnabled: {
        type: Function,
        default: () => true,
    },
    /**
     * Sticky settings ref (reactive)
     */
    stickySettings: {
        type: Object,
        required: false,
        default: () => ({ value: { columns: {} } }),
    },
    /**
     * Function to check if a column is sticky
     */
    isSticky: {
        type: Function,
        default: () => false,
    },
    /**
     * Function to toggle sticky for a column
     */
    onToggleStickyColumn: {
        type: Function,
        default: () => {},
    },
    /**
     * Function to reset sticky settings
     */
    onResetSticky: {
        type: Function,
        default: () => {},
    },
    /**
     * Column order ref (reactive)
     */
    columnOrder: {
        type: Object,
        required: false,
        default: null,
    },
    /**
     * Function to update column order
     */
    onUpdateColumnOrder: {
        type: Function,
        default: () => {},
    },
});

const columnMenu = ref(null);
const columnsList = ref(null);
const copyColumnsList = ref(null);
const stickyColumnsList = ref(null);
const cogIcon = ref(null);

// Drag and drop state
const draggedIndex = ref(null);
const dragOverIndex = ref(null);

// Get the actual array from the ref
const columns = computed(() => {
    return props.columnDefinitions.value || props.columnDefinitions;
});

// Get ordered columns based on column order
const orderedColumns = computed(() => {
    // If columnOrder is available, use it to order columns
    if (props.columnOrder && (props.columnOrder.value || Array.isArray(props.columnOrder))) {
        const orderArray = props.columnOrder.value || props.columnOrder;
        const orderMap = new Map();
        columns.value.forEach((col) => {
            orderMap.set(col.key, col);
        });
        return orderArray
            .map((key) => orderMap.get(key))
            .filter((col) => col !== undefined);
    }
    // Fallback to original order
    return columns.value;
});

// Get columns for visibility tab (excluding actions column)
const columnsForVisibility = computed(() => {
    return orderedColumns.value.filter((col) => col.key !== 'actions');
});

// Get copyable columns (columns that can have copy functionality)
const copyableColumns = computed(() => {
    return columns.value.filter((col) => col.copyable !== false);
});

// Get copy settings
const copySettings = computed(() => {
    return props.copySettings.value || props.copySettings;
});

// Get sticky settings
const stickySettings = computed(() => {
    if (!props.stickySettings) {
        return { columns: {} };
    }
    return props.stickySettings.value || props.stickySettings || { columns: {} };
});

// Create a computed map of sticky states for reactivity
const stickyStates = computed(() => {
    const states = {};
    const settings = stickySettings.value;
    if (settings && settings.columns) {
        columns.value.forEach((col) => {
            states[col.key] = settings.columns[col.key] === true;
        });
    }
    return states;
});

/**
 * Toggle the column menu overlay
 */
function toggleMenu(event) {
    const target = cogIcon.value || event.currentTarget;
    columnMenu.value.toggle(event, target);
}

/**
 * Handle column visibility change
 */
function handleColumnChange(key, value) {
    // Update the column visibility in the ref
    const cols = props.columnDefinitions.value || props.columnDefinitions;
    const col = cols.find((c) => c.key === key);
    if (col) {
        col.visible = value;
        if (props.onSave) {
            props.onSave();
        }
    }
}

/**
 * Handle show all columns
 */
function handleShowAll() {
    if (props.onShowAll) {
        props.onShowAll();
    }
}

/**
 * Handle reset column preferences
 */
function handleReset() {
    if (props.onReset) {
        props.onReset();
    }
}

/**
 * Handle toggle global copy enabled
 */
function handleToggleCopyEnabled(value) {
    if (props.onToggleCopyEnabled) {
        props.onToggleCopyEnabled();
    }
}

/**
 * Handle toggle copy for a column
 */
function handleToggleCopyColumn(key, value) {
    if (props.onToggleCopyColumn) {
        props.onToggleCopyColumn(key);
    }
}

/**
 * Handle enable copy for all columns
 */
function handleEnableCopyAll() {
    if (props.onEnableCopyAll) {
        props.onEnableCopyAll();
    }
}

/**
 * Handle reset copy settings
 */
function handleResetCopy() {
    if (props.onResetCopy) {
        props.onResetCopy();
    }
}

/**
 * Check if copy is enabled for a column
 */
function isCopyEnabledForColumn(key) {
    if (props.isCopyEnabled) {
        return props.isCopyEnabled(key);
    }
    return true;
}

/**
 * Get sticky state for a column (computed for reactivity)
 */
function isStickyForColumn(key) {
    // Access stickySettings reactively
    const settings = stickySettings.value;
    if (settings && settings.columns) {
        return settings.columns[key] === true;
    }
    // Fallback to prop function
    if (props.isSticky) {
        return props.isSticky(key);
    }
    return false;
}

/**
 * Handle toggle sticky for a column
 */
function handleToggleStickyColumn(key, value) {
    if (props.onToggleStickyColumn) {
        // Call the toggle function - it will update the reactive state
        props.onToggleStickyColumn(key);
    }
}

/**
 * Handle reset sticky settings
 */
function handleResetSticky() {
    if (props.onResetSticky) {
        props.onResetSticky();
    }
}

/**
 * Get the original index in orderedColumns from the filtered index
 */
function getOriginalIndex(filteredIndex) {
    const filteredCol = columnsForVisibility.value[filteredIndex];
    if (!filteredCol) return null;
    return orderedColumns.value.findIndex((col) => col.key === filteredCol.key);
}

/**
 * Handle drag start
 */
function handleDragStart(event, index) {
    const originalIndex = getOriginalIndex(index);
    if (originalIndex !== null) {
        draggedIndex.value = originalIndex;
        event.dataTransfer.effectAllowed = 'move';
        event.dataTransfer.setData('text/html', originalIndex.toString());
        event.dataTransfer.setData('text/plain', originalIndex.toString());
        // Add visual feedback
        if (event.target) {
            event.target.style.opacity = '0.5';
        }
    }
}

/**
 * Handle drag over
 */
function handleDragOver(event, index) {
    event.preventDefault();
    event.dataTransfer.dropEffect = 'move';
    
    const originalIndex = getOriginalIndex(index);
    if (draggedIndex.value !== null && originalIndex !== null && draggedIndex.value !== originalIndex) {
        // Find the filtered index for visual feedback
        const filteredIndex = columnsForVisibility.value.findIndex(
            (col) => orderedColumns.value.findIndex((oc) => oc.key === col.key) === originalIndex
        );
        dragOverIndex.value = filteredIndex;
    }
}

/**
 * Handle drag leave
 */
function handleDragLeave(event) {
    // Only clear dragOverIndex if we're leaving the column list area
    if (!event.currentTarget.contains(event.relatedTarget)) {
        dragOverIndex.value = null;
    }
}

/**
 * Handle drop
 */
function handleDrop(event, newIndex) {
    event.preventDefault();
    
    const originalNewIndex = getOriginalIndex(newIndex);
    if (draggedIndex.value !== null && originalNewIndex !== null && draggedIndex.value !== originalNewIndex) {
        if (props.onUpdateColumnOrder) {
            props.onUpdateColumnOrder(draggedIndex.value, originalNewIndex);
        }
    }
    
    // Reset drag state
    draggedIndex.value = null;
    dragOverIndex.value = null;
}

/**
 * Handle drag end
 */
function handleDragEnd(event) {
    // Reset drag state
    draggedIndex.value = null;
    dragOverIndex.value = null;
    
    // Reset opacity
    if (event.target) {
        event.target.style.opacity = '1';
    }
}

/**
 * Handle tab change - reset scroll positions
 */
function handleTabChange(event) {
    // Reset scroll position when switching tabs
    if (columnsList.value) {
        columnsList.value.scrollTop = 0;
    }
    if (copyColumnsList.value) {
        copyColumnsList.value.scrollTop = 0;
    }
    if (stickyColumnsList.value) {
        stickyColumnsList.value.scrollTop = 0;
    }
}

// Expose toggle method for parent components
defineExpose({
    toggle: toggleMenu,
});
</script>

<style scoped>
/* Column Toggle Icon Styling */
.column-toggle-icon {
    font-size: 1.25rem;
    color: #8b2621;
    cursor: pointer;
    transition: all 0.2s ease;
    padding: 0.5rem;
    border-radius: 50%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
}

.column-toggle-icon:hover {
    color: #6e1e1a;
    background-color: rgba(139, 38, 33, 0.1);
    transform: rotate(90deg);
}

.column-toggle-icon:active {
    transform: rotate(90deg) scale(0.95);
}

/* Column Visibility Menu Styling */
.column-visibility-menu {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
    padding: 0.25rem 0;
}

.menu-title {
    font-size: 1.1rem;
    font-weight: 600;
    color: #495057;
    margin: 0 0 0.5rem 0;
    padding-bottom: 0.75rem;
    border-bottom: 2px solid #e9ecef;
    display: flex;
    align-items: center;
}

.menu-title i {
    color: #8b2621;
}

.column-list {
    display: flex;
    flex-direction: column;
    gap: 0.25rem;
    max-height: 250px;
    overflow-y: auto;
    overflow-x: hidden;
    scrollbar-width: thin;
    scrollbar-color: #dee2e6 transparent;
}

.column-list::-webkit-scrollbar {
    width: 6px;
}

.column-list::-webkit-scrollbar-track {
    background: transparent;
}

.column-list::-webkit-scrollbar-thumb {
    background-color: #dee2e6;
    border-radius: 3px;
}

.column-list::-webkit-scrollbar-thumb:hover {
    background-color: #adb5bd;
}

.column-item {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.35rem 0.5rem;
    border-radius: 4px;
    transition: background-color 0.2s ease, opacity 0.2s ease, border-color 0.2s ease;
    cursor: move;
    user-select: none;
    border: 2px solid transparent;
}

.column-item:hover {
    background-color: #f8f9fa;
}

.column-item.dragging {
    opacity: 0.5;
    border-color: #8b2621;
}

.column-item.drag-over {
    border-top: 2px solid #8b2621;
    background-color: #fff5f5;
}

.drag-handle {
    color: #adb5bd;
    cursor: grab;
    font-size: 0.9rem;
    padding: 0.25rem;
    transition: color 0.2s ease;
    flex-shrink: 0;
}

.drag-handle:hover {
    color: #8b2621;
}

.drag-handle:active {
    cursor: grabbing;
}

.column-label {
    flex: 1;
    cursor: pointer;
    font-size: 0.85rem;
    color: #495057;
    margin: 0;
    user-select: none;
    line-height: 1.4;
}

.menu-actions {
    display: flex;
    gap: 0.25rem;
    padding-top: 0.5rem;
    border-top: 1px solid #e9ecef;
    justify-content: space-between;
    margin-top: 0.25rem;
}

.menu-actions .p-button {
    flex: 1;
    font-size: 0.8rem;
    padding: 0.35rem 0.5rem;
}

.menu-actions .p-button .p-button-label {
    font-size: 0.8rem;
    padding: 0;
}

.menu-actions .p-button .p-button-icon {
    font-size: 0.75rem;
    margin-right: 0.25rem;
}


/* Copy Settings Styling */
.copy-settings-menu {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
    padding: 0.25rem 0;
}

.copy-global-toggle {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.75rem;
    background-color: #f8f9fa;
    border-radius: 6px;
    margin-bottom: 0.5rem;
}

.copy-global-label {
    font-weight: 600;
    font-size: 0.95rem;
    color: #495057;
    cursor: pointer;
    margin: 0;
    user-select: none;
}

.copy-columns-list {
    display: flex;
    flex-direction: column;
    gap: 0.25rem;
    max-height: 250px;
    overflow-y: auto;
    overflow-x: hidden;
    scrollbar-width: thin;
    scrollbar-color: #dee2e6 transparent;
}

.copy-columns-list::-webkit-scrollbar {
    width: 6px;
}

.copy-columns-list::-webkit-scrollbar-track {
    background: transparent;
}

.copy-columns-list::-webkit-scrollbar-thumb {
    background-color: #dee2e6;
    border-radius: 3px;
}

.copy-columns-list::-webkit-scrollbar-thumb:hover {
    background-color: #adb5bd;
}

.copy-column-item {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.35rem 0.5rem;
    border-radius: 4px;
    transition: background-color 0.2s ease;
}

.copy-column-item:hover {
    background-color: #f8f9fa;
}

.copy-column-label {
    flex: 1;
    cursor: pointer;
    font-size: 0.85rem;
    color: #495057;
    margin: 0;
    user-select: none;
    line-height: 1.4;
}

/* Sticky Settings Styling */
.sticky-settings-menu {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
    padding: 0.25rem 0;
}

.sticky-columns-list {
    display: flex;
    flex-direction: column;
    gap: 0.25rem;
    max-height: 250px;
    overflow-y: auto;
    overflow-x: hidden;
    scrollbar-width: thin;
    scrollbar-color: #dee2e6 transparent;
}

.sticky-columns-list::-webkit-scrollbar {
    width: 6px;
}

.sticky-columns-list::-webkit-scrollbar-track {
    background: transparent;
}

.sticky-columns-list::-webkit-scrollbar-thumb {
    background-color: #dee2e6;
    border-radius: 3px;
}

.sticky-columns-list::-webkit-scrollbar-thumb:hover {
    background-color: #adb5bd;
}

.sticky-column-item {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.35rem 0.5rem;
    border-radius: 4px;
    transition: background-color 0.2s ease;
}

.sticky-column-item:hover {
    background-color: #f8f9fa;
}

.sticky-column-label {
    flex: 1;
    cursor: pointer;
    font-size: 0.85rem;
    color: #495057;
    margin: 0;
    user-select: none;
    line-height: 1.4;
}

/* TabView Styling */
:deep(.p-tabview) {
    border: none;
}

:deep(.p-tabview-nav) {
    border-bottom: 1px solid #dee2e6;
    margin-bottom: 0.25rem;
}

:deep(.p-tabview-nav li .p-tabview-nav-link) {
    padding: 0.5rem 0.75rem;
    font-size: 0.85rem;
}

:deep(.p-tabview-panels) {
    padding: 0;
}

/* Hide the inkbar indicator */
:deep(.p-tabview-nav li[data-pc-section="inkbar"]) {
    display: none !important;
}

:deep(.p-tabview-nav li[role="presentation"][aria-hidden="true"][data-pc-section="inkbar"]) {
    display: none !important;
}
</style>

