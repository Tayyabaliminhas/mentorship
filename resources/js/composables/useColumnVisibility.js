import { ref, computed } from "vue";

/**
 * Generic composable for managing column visibility in data tables
 * @param {string} moduleKey - Unique identifier for the module (e.g., 'organizations', 'users')
 * @param {Array} defaultColumns - Array of column definitions with { key, label, visible, field }
 * @returns {Object} Column visibility management functions and state
 */
export function useColumnVisibility(moduleKey, defaultColumns = []) {
    const columnDefinitions = ref(
        defaultColumns.map((col) => ({
            ...col,
            visible: col.visible !== undefined ? col.visible : true,
        }))
    );

    const storageKey = `${moduleKey}-columns`;

    // Initialize column order from default columns
    const defaultOrder = defaultColumns.map((col) => col.key);
    
    // Column order management
    const columnOrder = ref([...defaultOrder]);
    const columnOrderStorageKey = `${moduleKey}-column-order`;

    /**
     * Load column order from localStorage
     */
    function loadColumnOrder() {
        const saved = localStorage.getItem(columnOrderStorageKey);
        if (saved) {
            try {
                const savedOrder = JSON.parse(saved);
                // Validate that all saved keys exist in default columns
                const validOrder = savedOrder.filter((key) =>
                    defaultOrder.includes(key)
                );
                // Add any missing columns to the end
                const missingColumns = defaultOrder.filter(
                    (key) => !validOrder.includes(key)
                );
                if (validOrder.length > 0 || missingColumns.length > 0) {
                    columnOrder.value = [...validOrder, ...missingColumns];
                }
            } catch (e) {
                console.error(`Error loading column order for ${moduleKey}:`, e);
            }
        }
    }

    /**
     * Save column order to localStorage
     */
    function saveColumnOrder() {
        localStorage.setItem(
            columnOrderStorageKey,
            JSON.stringify(columnOrder.value)
        );
    }

    /**
     * Update column order by moving from oldIndex to newIndex
     * @param {number} oldIndex - Original index
     * @param {number} newIndex - New index
     */
    function updateColumnOrder(oldIndex, newIndex) {
        if (
            oldIndex < 0 ||
            newIndex < 0 ||
            oldIndex >= columnOrder.value.length ||
            newIndex >= columnOrder.value.length
        ) {
            return;
        }

        const newOrder = [...columnOrder.value];
        const [movedItem] = newOrder.splice(oldIndex, 1);
        newOrder.splice(newIndex, 0, movedItem);
        columnOrder.value = newOrder;
        saveColumnOrder();
    }

    /**
     * Reset column order to default
     */
    function resetColumnOrder() {
        columnOrder.value = [...defaultOrder];
        localStorage.removeItem(columnOrderStorageKey);
    }

    /**
     * Get ordered columns based on stored order
     * @returns {Array} Ordered column definitions
     */
    function getOrderedColumns() {
        const orderMap = new Map();
        columnDefinitions.value.forEach((col) => {
            orderMap.set(col.key, col);
        });

        return columnOrder.value
            .map((key) => orderMap.get(key))
            .filter((col) => col !== undefined);
    }

    // Load column order immediately
    loadColumnOrder();

    /**
     * Load column preferences from localStorage
     */
    function loadColumnPreferences() {
        const saved = localStorage.getItem(storageKey);
        if (saved) {
            try {
                const preferences = JSON.parse(saved);
                columnDefinitions.value.forEach((col) => {
                    if (preferences[col.key] !== undefined) {
                        col.visible = preferences[col.key];
                    }
                });
            } catch (e) {
                console.error(`Error loading column preferences for ${moduleKey}:`, e);
            }
        }
    }

    // Load preferences immediately
    loadColumnPreferences();

    /**
     * Save column preferences to localStorage
     */
    function saveColumnPreferences() {
        const preferences = {};
        columnDefinitions.value.forEach((col) => {
            preferences[col.key] = col.visible;
        });
        localStorage.setItem(storageKey, JSON.stringify(preferences));
    }

    /**
     * Show all columns
     */
    function showAllColumns() {
        columnDefinitions.value.forEach((col) => {
            col.visible = true;
        });
        saveColumnPreferences();
    }

    /**
     * Reset to default visibility (all visible) and column order
     */
    function resetColumnPreferences() {
        // Reset visibility to default values from defaultColumns
        columnDefinitions.value.forEach((col) => {
            const defaultCol = defaultColumns.find((dc) => dc.key === col.key);
            if (defaultCol) {
                col.visible = defaultCol.visible !== undefined ? defaultCol.visible : true;
            } else {
                col.visible = true; // Fallback to visible if not found
            }
        });
        // Reset column order to default
        columnOrder.value = [...defaultOrder];
        // Remove all saved preferences from localStorage
        localStorage.removeItem(storageKey);
        localStorage.removeItem(columnOrderStorageKey);
    }

    /**
     * Check if a column is visible
     * @param {string} key - Column key
     * @returns {boolean}
     */
    function isColumnVisible(key) {
        const col = columnDefinitions.value.find((c) => c.key === key);
        return col ? col.visible : true;
    }

    /**
     * Toggle column visibility
     * @param {string} key - Column key
     */
    function toggleColumn(key) {
        const col = columnDefinitions.value.find((c) => c.key === key);
        if (col) {
            col.visible = !col.visible;
            saveColumnPreferences();
        }
    }

    /**
     * Get visible columns
     * @returns {Array}
     */
    function getVisibleColumns() {
        return columnDefinitions.value.filter((col) => col.visible);
    }

    /**
     * Get all column definitions
     * @returns {Array}
     */
    function getColumnDefinitions() {
        return columnDefinitions.value;
    }

    // Copy functionality settings
    const copySettings = ref({
        enabled: true, // Global copy toggle
        columns: {}, // Per-column copy settings
    });

    const copyStorageKey = `${moduleKey}-copy-settings`;

    /**
     * Load copy settings from localStorage
     */
    function loadCopySettings() {
        const saved = localStorage.getItem(copyStorageKey);
        if (saved) {
            try {
                const settings = JSON.parse(saved);
                if (settings.enabled !== undefined) {
                    copySettings.value.enabled = settings.enabled;
                }
                if (settings.columns) {
                    copySettings.value.columns = settings.columns;
                }
            } catch (e) {
                console.error(`Error loading copy settings for ${moduleKey}:`, e);
            }
        } else {
            // Initialize all columns with copy enabled by default
            const defaultColumns = {};
            columnDefinitions.value.forEach((col) => {
                if (col.copyable !== false) {
                    defaultColumns[col.key] = true;
                }
            });
            copySettings.value.columns = defaultColumns;
        }
    }

    /**
     * Save copy settings to localStorage
     */
    function saveCopySettings() {
        localStorage.setItem(copyStorageKey, JSON.stringify(copySettings.value));
    }

    /**
     * Check if copy is enabled for a column
     * @param {string} key - Column key
     * @returns {boolean}
     */
    function isCopyEnabled(key) {
        if (!copySettings.value.enabled) {
            return false;
        }
        return copySettings.value.columns[key] !== false;
    }

    /**
     * Toggle copy for a column
     * @param {string} key - Column key
     */
    function toggleCopyForColumn(key) {
        if (!copySettings.value.columns[key]) {
            copySettings.value.columns[key] = true;
        } else {
            copySettings.value.columns[key] = false;
        }
        saveCopySettings();
    }

    /**
     * Toggle global copy functionality
     */
    function toggleCopyEnabled() {
        copySettings.value.enabled = !copySettings.value.enabled;
        saveCopySettings();
    }

    /**
     * Enable copy for all columns
     */
    function enableCopyForAll() {
        columnDefinitions.value.forEach((col) => {
            if (col.copyable !== false) {
                copySettings.value.columns[col.key] = true;
            }
        });
        copySettings.value.enabled = true;
        saveCopySettings();
    }

    /**
     * Reset copy settings
     */
    function resetCopySettings() {
        copySettings.value.enabled = true;
        const defaultColumns = {};
        columnDefinitions.value.forEach((col) => {
            if (col.copyable !== false) {
                defaultColumns[col.key] = true;
            }
        });
        copySettings.value.columns = defaultColumns;
        localStorage.removeItem(copyStorageKey);
    }

    // Load copy settings
    loadCopySettings();

    // Sticky columns functionality
    const stickySettings = ref({
        columns: {}, // Per-column sticky settings { key: true/false }
    });

    const stickyStorageKey = `${moduleKey}-sticky-settings`;

    /**
     * Load sticky settings from localStorage
     */
    function loadStickySettings() {
        const saved = localStorage.getItem(stickyStorageKey);
        if (saved) {
            try {
                const settings = JSON.parse(saved);
                if (settings.columns) {
                    stickySettings.value.columns = settings.columns;
                }
            } catch (e) {
                console.error(`Error loading sticky settings for ${moduleKey}:`, e);
            }
        }
    }

    /**
     * Save sticky settings to localStorage
     */
    function saveStickySettings() {
        localStorage.setItem(stickyStorageKey, JSON.stringify(stickySettings.value));
    }

    /**
     * Check if a column is sticky
     * @param {string} key - Column key
     * @returns {boolean}
     */
    function isSticky(key) {
        return stickySettings.value.columns[key] === true;
    }

    /**
     * Toggle sticky for a column
     * @param {string} key - Column key
     */
    function toggleStickyForColumn(key) {
        if (!stickySettings.value.columns[key]) {
            stickySettings.value.columns[key] = true;
        } else {
            stickySettings.value.columns[key] = false;
        }
        saveStickySettings();
    }

    /**
     * Reset sticky settings
     */
    function resetStickySettings() {
        stickySettings.value.columns = {};
        localStorage.removeItem(stickyStorageKey);
    }

    // Load sticky settings
    loadStickySettings();

    return {
        columnDefinitions,
        loadColumnPreferences,
        saveColumnPreferences,
        showAllColumns,
        resetColumnPreferences,
        isColumnVisible,
        toggleColumn,
        getVisibleColumns,
        getColumnDefinitions,
        // Column order functionality
        columnOrder,
        updateColumnOrder,
        resetColumnOrder,
        getOrderedColumns,
        // Copy functionality
        copySettings,
        loadCopySettings,
        saveCopySettings,
        isCopyEnabled,
        toggleCopyForColumn,
        toggleCopyEnabled,
        enableCopyForAll,
        resetCopySettings,
        // Sticky functionality
        stickySettings,
        loadStickySettings,
        saveStickySettings,
        isSticky,
        toggleStickyForColumn,
        resetStickySettings,
    };
}

