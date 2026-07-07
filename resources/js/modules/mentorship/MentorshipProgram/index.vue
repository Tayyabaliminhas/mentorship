<!-- Mentorships Index.vue -->
<template>
    <!-- 📄 DataTable Section: Mentorships List -->
    <div class="container-fluid">
        <div class="row mx-1">
            <div class="col-lg-12">
                <div class="card table-card">
                    <!-- Header Section -->
                    <div class="form-header">
                        <div class="header-content">
                            <div class="header-title-section">
                                <div class="header-icon-wrapper">
                                    <i class="pi pi-star header-icon"></i>
                                </div>
                                <div class="title-with-cog">
                                    <h2 class="page-title">
                                        Mentorship Programs Management
                                        <!-- ⚙️ Column Settings Toggle -->
                                    <ColumnVisibilityMenu
                                        :columnDefinitions="columnVisibility.columnDefinitions"
                                        moduleKey="mentorshipPrograms"
                                        :onSave="columnVisibility.saveColumnPreferences"
                                        :onShowAll="columnVisibility.showAllColumns"
                                        :onReset="columnVisibility.resetColumnPreferences"
                                        :copySettings="columnVisibility.copySettings"
                                        :onToggleCopyEnabled="columnVisibility.toggleCopyEnabled"
                                        :onToggleCopyColumn="columnVisibility.toggleCopyForColumn"
                                        :onEnableCopyAll="columnVisibility.enableCopyForAll"
                                        :onResetCopy="columnVisibility.resetCopySettings"
                                        :isCopyEnabled="columnVisibility.isCopyEnabled"
                                        :stickySettings="columnVisibility.stickySettings"
                                        :isSticky="columnVisibility.isSticky"
                                        :onToggleStickyColumn="columnVisibility.toggleStickyForColumn"
                                        :onResetSticky="columnVisibility.resetStickySettings"
                                        :columnOrder="columnVisibility.columnOrder"
                                        :onUpdateColumnOrder="columnVisibility.updateColumnOrder"
                                    />
                                    </h2>
                                    <p class="page-subtitle">Manage all mentorship programs and their information</p>
                                </div>
                            </div>
                            <div class="header-actions">
                                <!-- 🔍 Search Input -->
                                <IconField iconPosition="left">
                                    <InputIcon><i class="pi pi-search" /></InputIcon>
                                    <InputText
                                        placeholder="Search"
                                        v-model="searchQuery"
                                        @keyup.enter="onSearch"
                                    />
                                </IconField>
                                <!-- ➕ Add New Mentorship -->
                                <Button
                                    icon="pi pi-plus"
                                    label="Add"
                                    class="p-button-sm p-button-primary"
                                    @click.prevent="showSidebar(null)"
                                />
                            </div>
                        </div>
                    </div>
                    <div class="p-0 card-body">
                        <DataTable
                            :value="store?.mentorshipProgramList?.data"
                            :paginator="true"
                            :rows="store?.mentorshipProgramList?.per_page"
                            :totalRecords="store?.mentorshipProgramList?.total"
                            :lazy="true"
                            :loading="isLoading"
                            size="small"
                            scrollable
                            scrollDirection="horizontal"
                            :first="
                                (currentPage - 1) *
                                (store?.mentorshipProgramList?.per_page || 20)
                            "
                            @page="onPageChange"
                            @sort="onSortChange"
                            :sortField="sortField"
                            :sortOrder="sortOrder"
                        >
                            <template
                                v-for="col in orderedColumns"
                                :key="col.key"
                            >
                                <!-- 📌 Column: Mentorship Name -->
                                <Column
                                    v-if="col.key === 'name' && isColumnVisible('name')"
                                    field="name"
                                    header="Mentorship"
                                    sortable
                                    :pt="getStickyColumnProps('name')"
                                >
                                    <template #body="slotProps">
                                        <div
                                            class="copyable-cell"
                                            @mouseenter="hoveredCell = `name-${slotProps.data.id}`"
                                            @mouseleave="hoveredCell = null"
                                        >
                                            <span>{{ slotProps.data.name }}</span>
                                            <CopyButton
                                                v-if="hoveredCell === `name-${slotProps.data.id}` && columnVisibility.isCopyEnabled('name')"
                                                :text="slotProps.data.name"
                                                :cellId="`name-${slotProps.data.id}`"
                                                title="Copy Mentorship name"
                                            />
                                        </div>
                                    </template>
                                </Column>

                                <!-- 📌 Column: Description -->
                                <Column
                                    v-else-if="col.key === 'description' && isColumnVisible('description')"
                                    field="description"
                                    header="Description"
                                    sortable
                                    :pt="getStickyColumnProps('description')"
                                >
                                    <template #body="slotProps">
                                        <div
                                            class="copyable-cell"
                                            @mouseenter="hoveredCell = `description-${slotProps.data.id}`"
                                            @mouseleave="hoveredCell = null"
                                        >
                                            <span>{{ slotProps.data.description || 'N/A' }}</span>
                                            <CopyButton
                                                v-if="hoveredCell === `description-${slotProps.data.id}` && slotProps.data.description && columnVisibility.isCopyEnabled('description')"
                                                :text="slotProps.data.description"
                                                :cellId="`description-${slotProps.data.id}`"
                                                title="Copy description"
                                            />
                                        </div>
                                    </template>
                                </Column>


                                <!-- 📌 Column: Created At -->
                                <Column
                                    v-else-if="col.key === 'created_at' && isColumnVisible('created_at')"
                                    field="created_at"
                                    header="Created At"
                                    sortable
                                    :pt="getStickyColumnProps('created_at')"
                                >
                                    <template #body="slotProps">
                                        <div
                                            class="copyable-cell"
                                            @mouseenter="hoveredCell = `created-${slotProps.data.id}`"
                                            @mouseleave="hoveredCell = null"
                                        >
                                            <span>{{ slotProps.data.created_at }}</span>
                                            <CopyButton
                                                v-if="hoveredCell === `created-${slotProps.data.id}` && columnVisibility.isCopyEnabled('created_at')"
                                                :text="slotProps.data.created_at"
                                                :cellId="`created-${slotProps.data.id}`"
                                                title="Copy created date"
                                            />
                                        </div>
                                    </template>
                                </Column>

                                <!-- 📌 Column: Updated At -->
                                <Column
                                    v-else-if="col.key === 'updated_at' && isColumnVisible('updated_at')"
                                    field="updated_at"
                                    header="Updated At"
                                    sortable
                                    :pt="getStickyColumnProps('updated_at')"
                                >
                                    <template #body="slotProps">
                                        <div
                                            class="copyable-cell"
                                            @mouseenter="hoveredCell = `updated-${slotProps.data.id}`"
                                            @mouseleave="hoveredCell = null"
                                        >
                                            <span>{{ slotProps.data.updated_at }}</span>
                                            <CopyButton
                                                v-if="hoveredCell === `updated-${slotProps.data.id}` && columnVisibility.isCopyEnabled('updated_at')"
                                                :text="slotProps.data.updated_at"
                                                :cellId="`updated-${slotProps.data.id}`"
                                                title="Copy updated date"
                                            />
                                        </div>
                                    </template>
                                </Column>

                                <!-- ⚙️ Column: Action Buttons (Edit, Toggle Status) -->
                                <Column
                                    v-else-if="col.key === 'actions' && isColumnVisible('actions')"
                                    header="Actions"
                                    style="min-width: 200px"
                                    :pt="getStickyColumnProps('actions')"
                                >
                                    <template #body="slotProps">
                                        <div class="d-flex justify-content-start">
                                            <!-- ✏️ Edit -->
                                            <a
                                                href="javascript:void(0)"
                                                class="m-2 text-info"
                                                @click.prevent="showSidebar(slotProps.data)"
                                                title="Edit"
                                            >
                                                <i class="pi pi-pencil"></i>
                                            </a>

                                            <!-- 🔁 Toggle Active/Inactive -->
                                        </div>
                                    </template>
                                </Column>
                            </template>

                            <!-- 📭 Empty State Template -->
                            <template #empty>
                                <div class="empty-state-container">
                                    <div class="empty-state-icon">
                                        <i class="pi pi-inbox"></i>
                                    </div>
                                    <h4 class="empty-state-title">No Records Found</h4>
                                    <p class="empty-state-message">
                                        <span v-if="committedSearch">
                                            No Mentorships found matching "{{ committedSearch }}"
                                        </span>
                                        <span v-else>
                                            No Mentorships available. Click "Add" to create a new Mentorship.
                                        </span>
                                    </p>
                                </div>
                            </template>

                            <!-- ⏳ Loading State Template -->
                            <template #loading>
                                <div class="loading-state-container">
                                    <i class="pi pi-spin pi-spinner loading-spinner"></i>
                                    <p class="loading-message">Loading Mentorships...</p>
                                </div>
                            </template>
                        </DataTable>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 📦 Sidebar Drawer and UI Plugins -->
    <Drawer v-if="store.sidebarVisible" />
    <Toast />
    <ConfirmPopup />
</template>

<style scoped>
/* Header Section */
.form-header {
    background: linear-gradient(135deg, rgb(var(--primary-500)) 0%, rgb(var(--primary-700)) 100%);
    border-radius: 12px 12px 0 0;
    padding: 1.25rem 1.5rem;
    margin: 0;
    box-shadow: none;
}

.header-content {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 1rem;
    width: 100%;
}

.header-title-section {
    display: flex;
    align-items: center;
    gap: 0.875rem;
    color: #ffffff;
}

.header-icon-wrapper {
    width: 48px;
    height: 48px;
    background: rgba(255, 255, 255, 0.2);
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    backdrop-filter: blur(10px);
}

.header-icon {
    font-size: 1.5rem;
    color: #ffffff;
}

.page-title {
    margin: 0 0 0.25rem 0;
    font-size: 1.5rem;
    font-weight: 700;
    color: #ffffff;
    line-height: 1.2;
}

.page-subtitle {
    margin: 0;
    font-size: 0.875rem;
    color: rgba(255, 255, 255, 0.9);
    line-height: 1.4;
}

.title-with-cog {
    display: flex;
    flex-direction: column;
    gap: 0.25rem;
}

.title-with-cog .page-title {
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

/* Cog icon styling for header */
.form-header :deep(.column-toggle-icon) {
    color: rgba(255, 255, 255, 0.9) !important;
    font-size: 1.1rem;
    padding: 0.4rem;
    transition: all 0.2s ease;
}

.form-header :deep(.column-toggle-icon):hover {
    color: #ffffff !important;
    background-color: rgba(255, 255, 255, 0.15);
    transform: rotate(90deg);
}

.form-header :deep(.column-toggle-icon):active {
    transform: rotate(90deg) scale(0.95);
}

.header-actions {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    flex-wrap: wrap;
}

/* Table Card - Contains Header */
.table-card {
    margin: 1.5rem 0.5rem 1.5rem 0.5rem;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 4px 12px rgba(var(--primary-500), 0.3);
}

/* DataTable Header - Theme Color */
:deep(.p-datatable .p-datatable-thead > tr > th) {
    background-color: rgb(var(--primary)) !important;
    color: rgb(var(--primary-inverse)) !important;
    border-color: rgb(var(--primary)) !important;
}

:deep(.p-datatable .p-datatable-thead > tr > th:hover) {
    background-color: rgb(var(--primary-hover)) !important;
}

:deep(.p-datatable .p-datatable-thead > tr > th .p-column-header-content) {
    color: rgb(var(--primary-inverse)) !important;
}

:deep(.p-datatable .p-datatable-thead > tr > th .p-sortable-column-icon) {
    color: rgb(var(--primary-inverse)) !important;
}

/* Responsive Design */
@media (max-width: 768px) {
    .table-card {
        margin: 1rem 0.25rem 1rem 0.25rem;
    }

    .form-header {
        padding: 1rem 1.25rem;
        border-radius: 12px 12px 0 0;
    }

    .header-content {
        flex-direction: column;
        align-items: flex-start;
        gap: 0.75rem;
    }

    .header-title-section {
        flex-direction: column;
        text-align: center;
        width: 100%;
        gap: 0.75rem;
    }

    .header-actions {
        width: 100%;
        justify-content: flex-start;
    }

    .header-icon-wrapper {
        width: 40px;
        height: 40px;
    }

    .header-icon {
        font-size: 1.25rem;
    }

    .page-title {
        font-size: 1.25rem;
    }

    .page-subtitle {
        font-size: 0.8rem;
    }
}

/* Copyable Cell Styling */
.copyable-cell {
    position: relative;
    display: inline-block;
    width: 100%;
    padding-right: 30px;
    padding: 0.25rem 30px 0.25rem 0;
    cursor: default;
}

.copyable-cell span {
    display: block;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
    width: 100%;
}

/* Copy button hover effect */
.copyable-cell:hover :deep(.copy-btn) {
    opacity: 1;
    animation: fadeIn 0.2s ease forwards;
}

@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(-50%) scale(0.8);
    }
    to {
        opacity: 1;
        transform: translateY(-50%) scale(1);
    }
}

/* Empty State Styling */
.empty-state-container {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 4rem 2rem;
    text-align: center;
}

.empty-state-icon {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 1.5rem;
    border: 3px solid #dee2e6;
}

.empty-state-icon i {
    font-size: 2.5rem;
    color: rgb(var(--primary-500));
}

.empty-state-title {
    font-size: 1.5rem;
    font-weight: 600;
    color: #495057;
    margin-bottom: 0.75rem;
}

.empty-state-message {
    font-size: 1rem;
    color: #6c757d;
    max-width: 400px;
    line-height: 1.6;
    margin: 0;
}

/* Loading State Styling */
.loading-state-container {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 4rem 2rem;
    text-align: center;
}

.loading-spinner {
    font-size: 2.5rem;
    color: rgb(var(--primary-500));
    margin-bottom: 1rem;
    animation: spin 1s linear infinite;
}

.loading-message {
    font-size: 1rem;
    color: #6c757d;
    margin: 0;
}

/* Sticky Column Styling */
:deep(.p-datatable .p-datatable-thead > tr > th.sticky-header-cell),
:deep(.p-datatable .p-datatable-thead > tr > th[style*="position: sticky"]) {
    position: sticky !important;
    box-shadow: 2px 0 4px rgba(0, 0, 0, 0.1) !important;
    will-change: auto !important;
    backface-visibility: hidden !important;
    transform: translateZ(0) !important;
    -webkit-transform: translateZ(0) !important;
    margin: 0 !important;
    padding-left: 0.5rem !important;
    padding-right: 0.5rem !important;
    box-sizing: border-box !important;
}

:deep(.p-datatable .p-datatable-tbody > tr > td.sticky-body-cell),
:deep(.p-datatable .p-datatable-tbody > tr > td[style*="position: sticky"]) {
    position: sticky !important;
    box-shadow: 2px 0 4px rgba(0, 0, 0, 0.1) !important;
    will-change: auto !important;
    backface-visibility: hidden !important;
    transform: translateZ(0) !important;
    -webkit-transform: translateZ(0) !important;
    margin: 0 !important;
    padding-left: 0.5rem !important;
    padding-right: 0.5rem !important;
    box-sizing: border-box !important;
}

:deep(.p-datatable-wrapper) {
    overflow-x: auto !important;
    overflow-y: auto !important;
    position: relative !important;
}

:deep(.p-datatable .p-datatable-thead > tr > th[style*="position: sticky"] + th[style*="position: sticky"]),
:deep(.p-datatable .p-datatable-tbody > tr > td[style*="position: sticky"] + td[style*="position: sticky"]) {
    border-left: none !important;
}

:deep(.p-datatable-table) {
    border-collapse: separate !important;
    border-spacing: 0 !important;
    table-layout: auto !important;
}

:deep(.p-datatable .p-datatable-thead > tr > th[style*="position: sticky"]) {
    background-color: #f8f9fa !important;
    background-clip: padding-box !important;
}

:deep(.p-datatable .p-datatable-tbody > tr > td[style*="position: sticky"]) {
    background-color: #ffffff !important;
    background-clip: padding-box !important;
}

:deep(.p-datatable .p-datatable-tbody > tr:nth-child(even) > td[style*="position: sticky"]) {
    background-color: #f8f9fa !important;
}

:deep(.p-datatable-scrollable-body) {
    overflow-x: auto !important;
    overflow-y: auto !important;
    position: relative !important;
}

:deep(.p-datatable .p-datatable-thead > tr > th[style*="position: sticky"]),
:deep(.p-datatable .p-datatable-tbody > tr > td[style*="position: sticky"]) {
    isolation: isolate !important;
}

@keyframes spin {
    from {
        transform: rotate(0deg);
    }
    to {
        transform: rotate(360deg);
    }
}
</style>

<!-- 🔧 Script Setup -->
<script setup>
// -------------------- 📦 Imports --------------------
import { ref, computed } from "vue";
import { useToast } from "primevue/usetoast";
import Drawer from "./Drawer.vue";
import { useConfirmDelete } from "@/directives/useConfirmDelete";
import {
    useResourceQuery,
    useDeleteResourceMutation,
} from "@/composables/useResourceQuery";
import { createDynamicStore } from "@/stores/useDynamicStore";
import { useColumnVisibility } from "@/composables/useColumnVisibility";
import ColumnVisibilityMenu from "@/components/ColumnVisibilityMenu.vue";
import { MENTOR_PROGRAM_SIDEBAR_MODES } from "@/constants/sidebarModes";
import CopyButton from "@/components/CopyButton.vue";

// -------------------- 🌐 Global Utilities --------------------
const toast = useToast();
const { confirmDelete } = useConfirmDelete();
const useStore = createDynamicStore("mentorshipProgram", {
    id: null,
    name: "",
    description: "",
}, "mentorshipProgramList");
const store = useStore();
// -------------------- 📍 Local State --------------------
const currentPage = ref(1);
const sortField = ref(null);
const sortOrder = ref(null);
const searchQuery = ref(""); // What user types
const committedSearch = ref(""); // Actual query param
const hoveredCell = ref(null);

// Column visibility management using composable
const columnVisibility = useColumnVisibility("mentorshipPrograms", [
    { key: "name", label: "Mentorship", visible: true, sticky: true },
    { key: "description", label: "Description", visible: true, sticky: false },
    { key: "created_at", label: "Created At", visible: true, sticky: false },
    { key: "updated_at", label: "Updated At", visible: true, sticky: false },
    { key: "actions", label: "Actions", visible: true, sticky: true },
]);

// Check if column is visible - access the ref directly for reactivity
function isColumnVisible(key) {
    const col = columnVisibility.columnDefinitions.value.find((c) => c.key === key);
    return col ? col.visible : true;
}

// Ordered columns for rendering
const orderedColumns = computed(() => columnVisibility.getOrderedColumns());


// -------------------- 📡 Query & Mutations --------------------
const queryKey = "mentorpshipPrograms";
const endpoint = "/api/mentorship-programs";

const queryParams = computed(() => ({
    page: currentPage.value,
    sortField: sortField.value,
    sortOrder: sortOrder.value,
    search: committedSearch.value,
}));

const { data, isLoading, refetch } = useResourceQuery({
    key: queryKey,
    url: endpoint,
    store,
    queryParams,
    staleTime: store.staleTime,
});

const { mutate: deleteMutation } = useDeleteResourceMutation({
    url: endpoint,
    toast,
    key: queryKey,
});

// -------------------- 🔍 Handlers --------------------
function onSearch() {
    currentPage.value = 1;
    committedSearch.value = searchQuery.value;
    refetch();
}

function showSidebar(data) {
    const isEditMode = data !== null;
    const mode = isEditMode
        ? MENTOR_PROGRAM_SIDEBAR_MODES.EDIT
        : MENTOR_PROGRAM_SIDEBAR_MODES.CREATE;

    store.openSidebar(isEditMode, data, mode.urlMatch, mode.staleTime);
}

function handleDelete(event, id) {
    confirmDelete(
        event,
        () => deleteMutation(id),
        "Do you really want to change the status?"
    );
}

function onPageChange(event) {
    currentPage.value = event.page + 1;
}

function onSortChange(event) {
    sortField.value = event.sortField;
    sortOrder.value = event.sortOrder;
    currentPage.value = 1;
}

// 📌 Sticky column helpers
function getStickyColumnProps(columnKey) {
    if (columnVisibility.isSticky(columnKey)) {
        const leftPos = getStickyLeftPosition(columnKey);
        const columnWidths = {
            name: 200,
            description: 300,
            created_at: 180,
            updated_at: 180,
            actions: 200,
        };
        const width = columnWidths[columnKey] || 150;

        return {
            headerCell: {
                style: {
                    position: "sticky",
                    left: leftPos,
                    top: 0,
                    zIndex: 100,
                    backgroundColor: "#f8f9fa",
                    borderRight: "1px solid #dee2e6",
                    marginRight: "-1px",
                    width: `${width}px`,
                    minWidth: `${width}px`,
                    maxWidth: `${width}px`,
                },
                class: "sticky-header-cell",
            },
            bodyCell: {
                style: {
                    position: "sticky",
                    left: leftPos,
                    zIndex: 90,
                    backgroundColor: "#ffffff",
                    borderRight: "1px solid #dee2e6",
                    marginRight: "-1px",
                    width: `${width}px`,
                    minWidth: `${width}px`,
                    maxWidth: `${width}px`,
                },
                class: "sticky-body-cell",
            },
        };
    }
    return {};
}

function getStickyLeftPosition(columnKey) {
    let left = 0;
    const ordered = orderedColumns.value;
    const columnWidths = {
        name: 200,
        description: 300,
        created_at: 180,
        updated_at: 180,
        actions: 200,
    };

    for (const col of ordered) {
        if (col.key === columnKey) break;
        if (col.visible && columnVisibility.isSticky(col.key)) {
            left += columnWidths[col.key] || 150;
        }
    }
    return `${left}px`;
}
 
</script>
