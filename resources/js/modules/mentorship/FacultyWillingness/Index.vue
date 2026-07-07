<template>
    <div class="container-fluid">
        <div class="row mx-1">
            <div class="col-lg-12">
                <div class="card table-card">
                    <div class="form-header">
                        <div class="header-content">
                            <div class="header-title-section">
                                <div class="header-icon-wrapper">
                                    <i class="pi pi-users header-icon"></i>
                                </div>
                                <div>
                                    <h2 class="page-title">Assigned Mentorship</h2>
                                    <p class="page-subtitle">Assign mentorship willingness forms to faculty and staff</p>
                                </div>
                            </div>
                            <div class="header-actions">
                                <IconField iconPosition="left">
                                    <InputIcon><i class="pi pi-search" /></InputIcon>
                                    <InputText placeholder="Search" v-model="searchQuery" @keyup.enter="onSearch" />
                                </IconField>
                                <Button label="Assign Mentorship Form To Faculty" icon="pi pi-plus" class="p-button-sm assign-button" @click="showDialog(null)" />
                                <Button label="Reload" icon="pi pi-refresh" class="p-button-sm p-button-success" @click="refetch" />
                            </div>
                        </div>
                    </div>

                    <div class="export-bar">
                        <Button label="Copy" class="p-button-sm export-button" @click="copyRows" />
                        <Button label="CSV" class="p-button-sm export-button" @click="exportCsv" />
                        <Button label="Excel" class="p-button-sm export-button" @click="exportCsv" />
                        <Button label="PDF" class="p-button-sm export-button" @click="printTable" />
                        <Button label="Print" class="p-button-sm export-button" @click="printTable" />
                    </div>

                    <div class="p-0 card-body">
                        <DataTable
                            ref="dataTable"
                            :value="store?.facultyWillingnessList?.data"
                            :paginator="true"
                            :rows="store?.facultyWillingnessList?.per_page"
                            :totalRecords="store?.facultyWillingnessList?.total"
                            :lazy="true"
                            :loading="isLoading"
                            size="small"
                            scrollable
                            scrollDirection="horizontal"
                            :first="(currentPage - 1) * (store?.facultyWillingnessList?.per_page || 10)"
                            @page="onPageChange"
                            @sort="onSortChange"
                            :sortField="sortField"
                            :sortOrder="sortOrder"
                        >
                            <Column field="title" header="Title" sortable style="min-width: 280px">
                                <template #body="{ data }">
                                    <a href="javascript:void(0)" class="title-link" @click="showDialog(data)">{{ data.title }}</a>
                                </template>
                            </Column>
                            <Column field="from_date" header="From Date" sortable style="min-width: 220px">
                                <template #body="{ data }">{{ data.from_date_display }}</template>
                            </Column>
                            <Column field="to_date" header="To Date" sortable style="min-width: 220px">
                                <template #body="{ data }">{{ data.to_date_display }}</template>
                            </Column>
                            <Column field="assigned_by" header="Assigned By" style="min-width: 160px" />
                            <Column field="total_submission" header="Total Submission" style="min-width: 150px" />
                            <Column field="created_at" header="Date Added" sortable style="min-width: 220px">
                                <template #body="{ data }">{{ data.date_added }}</template>
                            </Column>
                            <Column header="Action" style="min-width: 100px">
                                <template #body="{ data }">
                                    <button class="ellipsis-button" type="button" @click="toggleActionMenu($event, data)">
                                        <i class="pi pi-ellipsis-h"></i>
                                    </button>
                                </template>
                            </Column>
                            <template #empty>
                                <div class="empty-state-container">
                                    <i class="pi pi-inbox empty-state-icon"></i>
                                    <h4>No Records Found</h4>
                                </div>
                            </template>
                        </DataTable>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <Drawer
        v-if="store.sidebarVisible"
        :mentorship-programs="mentorshipPrograms"
        :loading-programs="loadingPrograms"
    />
    <Menu ref="actionMenu" :model="actionItems" :popup="true" />
    <Dialog v-model:visible="viewDialogVisible" modal header="Faculty Willingness Detail" :style="{ width: '58vw' }">
        <div v-if="selectedRecord" class="detail-grid">
            <div>
                <span class="detail-label">Title</span>
                <strong>{{ selectedRecord.title }}</strong>
            </div>
            <div>
                <span class="detail-label">Mentorship Program</span>
                <strong>{{ selectedRecord.mentorship_program?.name || 'N/A' }}</strong>
            </div>
            <div>
                <span class="detail-label">From Date</span>
                <strong>{{ selectedRecord.from_date_display }}</strong>
            </div>
            <div>
                <span class="detail-label">To Date</span>
                <strong>{{ selectedRecord.to_date_display }}</strong>
            </div>
            <div>
                <span class="detail-label">Assigned By</span>
                <strong>{{ selectedRecord.assigned_by }}</strong>
            </div>
            <div>
                <span class="detail-label">Total Submission</span>
                <strong>{{ selectedRecord.total_submission }}</strong>
            </div>
            <div>
                <span class="detail-label">Assign To</span>
                <strong>{{ formatAssignTo(selectedRecord.assign_to) }}</strong>
            </div>
            <div>
                <span class="detail-label">Date Added</span>
                <strong>{{ selectedRecord.date_added }}</strong>
            </div>
        </div>
    </Dialog>
    <Dialog v-model:visible="submissionDialogVisible" modal header="View Submission" :style="{ width: '64vw' }">
        <div v-if="selectedRecord">
            <div class="submission-summary">
                <div>
                    <span class="detail-label">Form</span>
                    <strong>{{ selectedRecord.title }}</strong>
                </div>
                <div>
                    <span class="detail-label">Submissions</span>
                    <strong>{{ selectedRecord.total_submission }}</strong>
                </div>
            </div>
            <DataTable :value="submissionRows" size="small" class="mt-3">
                <Column field="name" header="Employee" />
                <Column field="employee_id" header="Employee ID" />
                <Column field="department" header="Department" />
                <Column field="designation" header="Designation" />
                <Column field="status" header="Status">
                    <template #body="{ data }">
                        <Tag :value="data.status" :severity="data.status === 'Submitted' ? 'success' : 'warning'" />
                    </template>
                </Column>
                <template #empty>
                    <div class="empty-state-container">No assigned employees found.</div>
                </template>
            </DataTable>
        </div>
    </Dialog>
    <Toast />
    <ConfirmPopup />
</template>

<script setup>
import { computed, ref, watch } from "vue";
import { useToast } from "primevue/usetoast";
import { createDynamicStore } from "@/stores/useDynamicStore";
import { useResourceQuery, useDeleteResourceMutation } from "@/composables/useResourceQuery";
import Drawer from "./Drawer.vue";
import { FACULTY_WILLINGNESS_SIDEBAR_MODES } from "@/constants/sidebarModes";
import { useConfirmDelete } from "@/directives/useConfirmDelete";

const toast = useToast();
const { confirmDelete } = useConfirmDelete();
const dataTable = ref(null);
const actionMenu = ref(null);
const selectedRecord = ref(null);
const viewDialogVisible = ref(false);
const submissionDialogVisible = ref(false);

const useStore = createDynamicStore("facultyWillingness", {
    id: null,
    mentorship_program_id: "",
    title: "",
    from_date: "",
    to_date: "",
    assign_to: "select_all",
    selected_designations: [],
    selected_employees: [],
}, "facultyWillingnessList");
const store = useStore();

const currentPage = ref(1);
const sortField = ref(null);
const sortOrder = ref(null);
const searchQuery = ref("");
const committedSearch = ref("");
const mentorshipPrograms = ref([]);

const endpoint = "/api/faculty-willingness";
const queryKey = "facultyWillingness";
const queryParams = computed(() => ({
    page: currentPage.value,
    sortField: sortField.value,
    sortOrder: sortOrder.value,
    search: committedSearch.value,
}));

const { isLoading, refetch } = useResourceQuery({
    key: queryKey,
    url: endpoint,
    store,
    queryParams,
});

const { mutate: deleteMutation } = useDeleteResourceMutation({
    url: endpoint,
    toast,
    key: queryKey,
});

const actionItems = computed(() => [
    {
        label: "Edit",
        icon: "pi pi-pencil",
        command: () => showDialog(selectedRecord.value),
    },
    {
        label: "View",
        icon: "pi pi-eye",
        command: () => {
            viewDialogVisible.value = true;
        },
    },
    {
        label: "View Submission",
        icon: "pi pi-eye",
        command: () => {
            submissionDialogVisible.value = true;
        },
    },
    {
        label: "Delete",
        icon: "pi pi-trash",
        command: (event) => handleDelete(event.originalEvent, selectedRecord.value?.id),
    },
]);

const submissionRows = computed(() => selectedRecord.value?.selected_employee_details || []);

const { data: programData, isLoading: loadingPrograms } = useResourceQuery({
    key: "facultyWillingnessMentorshipPrograms",
    url: "/api/mentorship-programs",
    queryParams: computed(() => ({ dataFor: "dropdown" })),
});

watch(
    () => programData.value,
    (value) => {
        mentorshipPrograms.value = Array.isArray(value?.data) ? value.data : [];
    },
    { immediate: true }
);

function onSearch() {
    currentPage.value = 1;
    committedSearch.value = searchQuery.value;
    refetch();
}

function onPageChange(event) {
    currentPage.value = event.page + 1;
}

function onSortChange(event) {
    sortField.value = event.sortField;
    sortOrder.value = event.sortOrder;
    currentPage.value = 1;
}

function showDialog(data) {
    if (!data) {
        selectedRecord.value = null;
    }

    const isEditMode = data !== null;
    const mode = isEditMode
        ? FACULTY_WILLINGNESS_SIDEBAR_MODES.EDIT
        : FACULTY_WILLINGNESS_SIDEBAR_MODES.CREATE;

    store.openSidebar(isEditMode, data, mode.urlMatch, mode.staleTime);
}

function toggleActionMenu(event, data) {
    selectedRecord.value = data;
    actionMenu.value?.toggle(event);
}

function handleDelete(event, id) {
    if (!id) return;

    confirmDelete(
        event,
        () => deleteMutation(id),
        "Are you sure you want to delete this faculty willingness assignment?"
    );
}

function formatAssignTo(value) {
    const labels = {
        select_all: "Select All",
        faculty: "Faculty",
        staff: "Staff",
    };

    return labels[value] || value || "N/A";
}

function exportCsv() {
    dataTable.value?.exportCSV();
}

async function copyRows() {
    const rows = store?.facultyWillingnessList?.data || [];
    const text = rows.map((row) => [row.title, row.from_date_display, row.to_date_display, row.assigned_by, row.total_submission, row.date_added].join("\t")).join("\n");
    await navigator.clipboard?.writeText(text);
    toast.add({ severity: "success", summary: "Copied", detail: "Visible records copied.", life: 2500 });
}

function printTable() {
    window.print();
}
</script>

<style scoped>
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
}

.header-title-section,
.header-actions {
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.header-icon-wrapper {
    width: 44px;
    height: 44px;
    display: grid;
    place-items: center;
    border-radius: 10px;
    color: #ffffff;
    background: rgba(255, 255, 255, 0.2);
    backdrop-filter: blur(10px);
}

.page-title {
    color: #ffffff;
    font-size: 1.5rem;
    font-weight: 700;
    margin: 0;
    line-height: 1.2;
}

.page-subtitle {
    color: rgba(255, 255, 255, 0.9);
    margin: 0.15rem 0 0;
    font-size: 0.875rem;
}

.table-card {
    margin: 1.5rem 0.5rem;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 4px 12px rgba(var(--primary-500), 0.3);
}

.export-bar {
    display: flex;
    gap: 0.75rem;
    padding: 0.85rem 1rem;
    border-bottom: 1px solid #e9ecef;
}

.export-button {
    background: #ff5b2e;
    border-color: #ff5b2e;
    color: #ffffff;
}

.assign-button {
    background: rgb(var(--primary-500));
    border-color: rgb(var(--primary-500));
    color: rgb(var(--primary-inverse));
}

.assign-button:hover,
.export-button:hover {
    filter: brightness(0.95);
}

.title-link {
    color: #0000ee;
}

.ellipsis-button {
    border: 0;
    background: transparent;
    color: #ff5b2e;
    font-weight: 700;
}

.empty-state-container {
    padding: 3rem;
    text-align: center;
}

.empty-state-icon {
    display: block;
    font-size: 2.5rem;
    margin-bottom: 1rem;
    color: rgb(var(--primary-500));
}

.detail-grid,
.submission-summary {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 1rem;
}

.detail-label {
    display: block;
    color: #6b7280;
    font-size: 0.78rem;
    margin-bottom: 0.25rem;
}

:deep(.p-menu .p-menuitem-icon) {
    color: #ff5b2e;
}

:deep(.p-menu .p-menuitem-text) {
    color: #111827;
}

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

@media (max-width: 768px) {
    .header-content,
    .header-actions {
        flex-direction: column;
        align-items: stretch;
    }
}
</style>
