<template>
    <div class="container-fluid">
        <div class="row mx-1">
            <div class="col-lg-12">
                <div class="card table-card">
                    <div class="form-header">
                        <div class="header-content">
                            <div class="header-title-section">
                                <div class="header-icon-wrapper">
                                    <i class="pi pi-file-edit header-icon"></i>
                                </div>
                                <div class="title-with-cog">
                                    <h2 class="page-title">Mentorship Agreement Form</h2>
                                    <p class="page-subtitle">Manage mentor-mentee agreement assignments</p>
                                </div>
                            </div>
                            <div class="header-actions">
                                <Button label="Assign Agreement Form" class="p-button-sm assign-button" @click="showSidebar(null)" />
                                <Button label="Reload" icon="pi pi-refresh" class="p-button-sm p-button-success" @click="refetch" />
                            </div>
                        </div>
                        <div class="utility-panel">
                            <div class="utility-group">
                                <Button label="Email Sample" icon="pi pi-envelope" class="p-button-sm sample-button" @click="downloadEmailSample" />
                                <Button label="Download Sample" icon="pi pi-download" class="p-button-sm sample-button" @click="downloadSample" />
                            </div>
                            <div class="utility-group">
                                <span class="file-control">
                                    <i class="pi pi-file-excel"></i>
                                    <input ref="xlsxInput" type="file" accept=".xlsx,.xls,.csv" class="native-file" />
                                </span>
                                <Button label="Upload XLSX" icon="pi pi-upload" class="p-button-sm upload-button" @click="uploadXlsx" />
                            </div>
                            <div class="utility-group">
                                <span class="file-control">
                                    <i class="pi pi-file"></i>
                                    <input ref="emailCsvInput" type="file" accept=".csv,.txt" class="native-file" />
                                </span>
                                <Button label="Upload Email CSV" icon="pi pi-upload" class="p-button-sm sample-button" @click="uploadEmailCsv" />
                            </div>
                        </div>
                    </div>

                    <div class="export-bar">
                        <Button label="Copy" class="p-button-sm export-button" @click="copyRows" />
                        <Button label="CSV" class="p-button-sm export-button" @click="exportCsv" />
                        <Button label="Excel" class="p-button-sm export-button" @click="exportCsv" />
                        <Button label="PDF" class="p-button-sm export-button" @click="printTable" />
                        <Button label="Print" class="p-button-sm export-button" @click="printTable" />
                        <IconField iconPosition="left" class="ms-auto">
                            <InputIcon><i class="pi pi-search" /></InputIcon>
                            <InputText placeholder="Search" v-model="searchQuery" @keyup.enter="onSearch" />
                        </IconField>
                    </div>

                    <div class="p-0 card-body">
                        <DataTable
                            ref="dataTable"
                            :value="store?.agreementFormList?.data"
                            :paginator="true"
                            :rows="store?.agreementFormList?.per_page"
                            :totalRecords="store?.agreementFormList?.total"
                            :lazy="true"
                            :loading="isLoading"
                            size="small"
                            scrollable
                            scrollDirection="horizontal"
                            :first="(currentPage - 1) * (store?.agreementFormList?.per_page || 10)"
                            @page="onPageChange"
                            @sort="onSortChange"
                            :sortField="sortField"
                            :sortOrder="sortOrder"
                        >
                            <Column field="title" header="Title" sortable style="min-width: 320px" />
                            <Column header="MSP Title" style="min-width: 320px">
                                <template #body="{ data }">{{ data.faculty_willingness?.title || 'N/A' }}</template>
                            </Column>
                            <Column header="Willingness Form" style="min-width: 240px">
                                <template #body="{ data }">{{ data.faculty_willingness?.program || data.mentorship_program?.name || 'N/A' }}</template>
                            </Column>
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

    <Drawer v-if="store.sidebarVisible" :mentorship-programs="mentorshipPrograms" :loading-programs="loadingPrograms" />
    <Menu ref="actionMenu" :model="actionItems" :popup="true" />
    <Sidebar v-model:visible="agreementViewVisible" position="right" :dismissable="false" :style="{ width: '92vw' }" :pt="viewSidebarPt">
        <template #header>
            <div class="dialog-title">Assign Mentor-Mentee Agreement</div>
        </template>

        <div v-if="selectedRecord" class="agreement-view">
            <div class="agreement-view-scroll">
                <section class="view-section-card">
                    <div class="view-form-grid">
                        <div>
                            <label class="required-label">Mentorship Program</label>
                            <InputText :modelValue="selectedRecord.mentorship_program?.name || 'N/A'" readonly class="w-100" />
                        </div>
                        <div>
                            <label class="required-label">Title</label>
                            <InputText :modelValue="selectedRecord.title" readonly class="w-100" />
                        </div>
                        <div>
                            <label class="required-label">Willingness Form</label>
                            <InputText :modelValue="selectedRecord.faculty_willingness?.title || 'N/A'" readonly class="w-100" />
                        </div>
                    </div>
                </section>

                <section class="view-section-card">
                    <div class="view-toolbar">
                        <span class="view-search">
                            <i class="pi pi-search"></i>
                            <InputText v-model="agreementGroupSearch" placeholder="Search In Listed Records" />
                        </span>
                    </div>
                    <div class="agreement-group-list">
                        <div v-for="group in filteredAgreementGroups" :key="group.id" class="agreement-group-row">
                            <div>
                                <h4>{{ group.title }}</h4>
                                <p>Total Mentees - {{ group.total_mentees }} Confirmed Mentor by Mentees - {{ group.confirmed_by_mentees }}</p>
                                <p>Confirmed Mentees by Mentor - {{ group.confirmed_by_mentor }}</p>
                                <p>(Admin: {{ group.mentor_name }})</p>
                                <p>(Department: {{ group.department }})</p>
                            </div>
                            <div class="group-actions">
                                <Button label="Delete" class="p-button-sm p-button-danger rounded-action" @click="removeGroup(group.id)" />
                                <Button label="View Member" class="p-button-sm p-button-info rounded-action" @click="openGroupMembers(group)" />
                            </div>
                        </div>
                        <div v-if="!filteredAgreementGroups.length" class="empty-group-state">No agreement groups found</div>
                    </div>
                </section>
            </div>
            <div class="dialog-footer">
                <Button label="Cancel" class="p-button-secondary" type="button" @click="agreementViewVisible = false" />
                <Button label="Save As Draft" class="save-button" type="button" />
                <Button label="Save And Send" class="send-button" type="button" />
            </div>
        </div>
    </Sidebar>

    <Sidebar v-model:visible="detailDrawerVisible" position="right" :dismissable="false" :style="{ width: '92vw' }" :pt="viewSidebarPt">
        <template #header>
            <div class="dialog-title">Assign Mentor-Mentee Agreement</div>
        </template>

        <div v-if="selectedRecord" class="agreement-detail-view">
            <div class="detail-search-row">
                <span class="view-search">
                    <i class="pi pi-search"></i>
                    <InputText v-model="detailSearch" placeholder="Search In Listed Records" />
                </span>
            </div>

            <div class="agreement-detail-table-wrap">
                <table class="agreement-detail-table">
                    <thead>
                        <tr>
                            <th>Group Title</th>
                            <th>Mentor</th>
                            <th>Department</th>
                            <th>Mentees</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="group in filteredDetailGroups" :key="group.id">
                            <td><strong>{{ group.title }}</strong></td>
                            <td>{{ group.mentor_name }}</td>
                            <td>{{ group.department }}</td>
                            <td>
                                <ol class="mentees-list">
                                    <li v-for="student in group.students" :key="student.student_id">
                                        {{ student.student_name || student.student_id }}
                                    </li>
                                </ol>
                                <span v-if="!group.students?.length">N/A</span>
                            </td>
                        </tr>
                        <tr v-if="!filteredDetailGroups.length">
                            <td colspan="4" class="empty-group-state">No agreement details found</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </Sidebar>

    <Dialog v-model:visible="memberDialogVisible" modal header="Agreement Members" :style="{ width: '58vw' }">
        <DataTable :value="selectedGroup?.students || []" size="small" scrollable scrollHeight="360px">
            <Column field="student_id" header="Student ID" />
            <Column field="student_name" header="Student Name" />
            <Column field="program" header="Program" />
            <Column field="academic_session" header="Session" />
            <template #empty>
                <div class="empty-state-container">No members found</div>
            </template>
        </DataTable>
    </Dialog>
    <Toast />
    <ConfirmPopup />
</template>

<script setup>
import { computed, ref, watch } from "vue";
import axios from "axios";
import { useToast } from "primevue/usetoast";
import { createDynamicStore } from "@/stores/useDynamicStore";
import { useResourceQuery, useDeleteResourceMutation } from "@/composables/useResourceQuery";
import { useConfirmDelete } from "@/directives/useConfirmDelete";
import { AGREEMENT_FORM_SIDEBAR_MODES } from "@/constants/sidebarModes";
import Drawer from "./Drawer.vue";

const toast = useToast();
const { confirmDelete } = useConfirmDelete();
const dataTable = ref(null);
const actionMenu = ref(null);
const selectedRecord = ref(null);
const agreementViewVisible = ref(false);
const detailDrawerVisible = ref(false);
const memberDialogVisible = ref(false);
const selectedGroup = ref(null);
const agreementGroupSearch = ref("");
const detailSearch = ref("");
const viewLoading = ref(false);
const xlsxInput = ref(null);
const emailCsvInput = ref(null);

const useStore = createDynamicStore("agreementForm", {
    id: null,
    mentorship_program_id: "",
    faculty_willingness_id: "",
    title: "",
    from_date: "",
    to_date: "",
    selected_programs: [],
    selected_employees: [],
    selected_classes: [],
    selected_students: [],
}, "agreementFormList");
const store = useStore();

const currentPage = ref(1);
const sortField = ref(null);
const sortOrder = ref(null);
const searchQuery = ref("");
const committedSearch = ref("");
const mentorshipPrograms = ref([]);

const endpoint = "/api/agreement-forms";
const queryKey = "agreementForms";
const queryParams = computed(() => ({
    page: currentPage.value,
    sortField: sortField.value,
    sortOrder: sortOrder.value,
    search: committedSearch.value,
}));

const { isLoading, refetch } = useResourceQuery({ key: queryKey, url: endpoint, store, queryParams });
const { mutate: deleteMutation } = useDeleteResourceMutation({ url: endpoint, toast, key: queryKey });

const { data: programData, isLoading: loadingPrograms } = useResourceQuery({
    key: "agreementMentorshipPrograms",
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

const actionItems = computed(() => [
    { label: "View Agreement", icon: "pi pi-eye", command: () => openAgreementView() },
    { label: "View Agreement Detail", icon: "pi pi-eye", command: () => openAgreementDetail() },
    { label: "Edit", icon: "pi pi-pencil", command: () => showSidebar(selectedRecord.value) },
    { label: "Delete", icon: "pi pi-trash", command: (event) => handleDelete(event.originalEvent, selectedRecord.value?.id) },
]);

const filteredAgreementGroups = computed(() => {
    const groups = selectedRecord.value?.agreement_groups || [];
    const term = agreementGroupSearch.value.trim().toLowerCase();

    if (!term) return groups;

    return groups.filter((group) => [
        group.title,
        group.class_label,
        group.mentor_name,
        group.department,
    ].some((value) => String(value || "").toLowerCase().includes(term)));
});

const filteredDetailGroups = computed(() => {
    const groups = selectedRecord.value?.agreement_groups || [];
    const term = detailSearch.value.trim().toLowerCase();

    if (!term) return groups;

    return groups.filter((group) => {
        const studentNames = (group.students || []).map((student) => student.student_name || student.student_id).join(" ");

        return [
            group.title,
            group.mentor_name,
            group.department,
            studentNames,
        ].some((value) => String(value || "").toLowerCase().includes(term));
    });
});

const viewSidebarPt = {
    header: { style: { background: "rgb(var(--primary-500))", color: "#ffffff", padding: "0.5rem 1rem" } },
    headerContent: { style: { color: "#ffffff", padding: "0", fontSize: "1rem" } },
    closeIcon: { style: { color: "#ffffff", fontSize: "1rem" } },
    content: { style: { padding: "0", overflow: "hidden" } },
};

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

function showSidebar(data) {
    const isEditMode = data !== null;
    const mode = isEditMode ? AGREEMENT_FORM_SIDEBAR_MODES.EDIT : AGREEMENT_FORM_SIDEBAR_MODES.CREATE;
    store.openSidebar(isEditMode, data, mode.urlMatch, mode.staleTime);
}

function toggleActionMenu(event, data) {
    selectedRecord.value = data;
    actionMenu.value?.toggle(event);
}

async function loadAgreementRecord() {
    if (!selectedRecord.value?.id) return null;

    viewLoading.value = true;
    try {
        const response = await axios.get(`${endpoint}/${selectedRecord.value.id}`);
        selectedRecord.value = response.data?.data || selectedRecord.value;
        return selectedRecord.value;
    } catch (error) {
        toast.add({ severity: "error", summary: "Unable To Load", detail: "Agreement data could not be loaded.", life: 3000 });
        return null;
    } finally {
        viewLoading.value = false;
    }
}

async function openAgreementView() {
    agreementGroupSearch.value = "";
    const record = await loadAgreementRecord();
    agreementViewVisible.value = !!record;
}

async function openAgreementDetail() {
    detailSearch.value = "";
    const record = await loadAgreementRecord();
    detailDrawerVisible.value = !!record;
}

function openGroupMembers(group) {
    selectedGroup.value = group;
    memberDialogVisible.value = true;
}

function removeGroup(groupId) {
    if (!selectedRecord.value?.agreement_groups) return;
    selectedRecord.value.agreement_groups = selectedRecord.value.agreement_groups.filter((group) => group.id !== groupId);
}

function handleDelete(event, id) {
    if (!id) return;
    confirmDelete(event, () => deleteMutation(id), "Are you sure you want to delete this agreement form?");
}

function exportCsv() {
    dataTable.value?.exportCSV();
}

async function copyRows() {
    const rows = store?.agreementFormList?.data || [];
    const text = rows.map((row) => [row.title, row.faculty_willingness?.title, row.faculty_willingness?.program, row.date_added].join("\t")).join("\n");
    await navigator.clipboard?.writeText(text);
    toast.add({ severity: "success", summary: "Copied", detail: "Visible records copied.", life: 2500 });
}

function printTable() {
    window.print();
}

function downloadSample() {
    window.location.href = "/api/agreement-forms/sample";
}

function downloadEmailSample() {
    window.location.href = "/api/agreement-forms/email-sample";
}

async function uploadXlsx() {
    await uploadFile(xlsxInput.value?.files?.[0], "/api/agreement-forms/upload-xlsx");
}

async function uploadEmailCsv() {
    await uploadFile(emailCsvInput.value?.files?.[0], "/api/agreement-forms/upload-email-csv");
}

async function uploadFile(file, url) {
    if (!file) {
        toast.add({ severity: "warn", summary: "Select File", detail: "Please choose a file first.", life: 2500 });
        return;
    }

    const formData = new FormData();
    formData.append("file", file);
    const response = await axios.post(url, formData, { headers: { "Content-Type": "multipart/form-data" } });
    toast.add({ severity: "success", summary: "Uploaded", detail: response.data?.message || "File uploaded successfully.", life: 3000 });
}
</script>

<style scoped>
.form-header {
    background: linear-gradient(135deg, rgb(var(--primary-500)) 0%, rgb(var(--primary-700)) 100%);
    border-radius: 12px 12px 0 0;
    padding: 1.25rem 1.5rem 1rem;
}
.header-content,
.header-title-section,
.header-actions {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    flex-wrap: wrap;
}
.header-content {
    justify-content: space-between;
}
.header-icon-wrapper {
    width: 48px;
    height: 48px;
    background: rgba(255, 255, 255, 0.2);
    border-radius: 10px;
    display: grid;
    place-items: center;
}
.header-icon,
.page-title {
    color: #ffffff;
}
.page-title {
    margin: 0;
    font-size: 1.5rem;
    font-weight: 700;
}
.page-subtitle {
    margin: 0.25rem 0 0;
    color: rgba(255, 255, 255, 0.9);
}
.table-card {
    margin: 1.5rem 0.5rem;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 4px 12px rgba(var(--primary-500), 0.3);
}
.utility-panel {
    display: grid;
    grid-template-columns: auto minmax(320px, 1fr) minmax(320px, 1fr);
    gap: 0.75rem;
    align-items: center;
    margin-top: 1rem;
    padding: 0.85rem;
    background: rgba(255, 255, 255, 0.96);
    border: 1px solid rgba(255, 255, 255, 0.25);
    border-radius: 8px;
}
.utility-group {
    display: flex;
    align-items: center;
    gap: 0.65rem;
    min-width: 0;
}
.export-bar {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    flex-wrap: wrap;
    padding: 0.85rem 1rem;
    border-bottom: 1px solid #e9ecef;
}
.export-button {
    background: #ff5b2e;
    border-color: #ff5b2e;
    color: #ffffff;
}
.sample-button {
    background: #ffb22e;
    border-color: #ffb22e;
    color: #ffffff;
}
.assign-button {
    background: rgb(var(--primary-500));
    border-color: rgb(var(--primary-500));
    color: rgb(var(--primary-inverse));
}
.upload-button {
    background: #16a34a;
    border-color: #16a34a;
    color: #ffffff;
}
.file-control {
    display: flex;
    align-items: center;
    gap: 0.55rem;
    min-width: 0;
    flex: 1;
    background: #ffffff;
    border: 1px solid #dce1e7;
    border-radius: 6px;
    padding: 0.35rem 0.55rem;
}
.file-control i {
    color: rgb(var(--primary-600));
    flex: 0 0 auto;
}
.native-file {
    width: 100%;
    min-width: 0;
    color: #111827;
    font-size: 0.85rem;
    background: transparent;
    border: 0;
    padding: 0;
}
.native-file::file-selector-button {
    margin-right: 0.65rem;
    border: 1px solid #d1d5db;
    border-radius: 5px;
    background: #ffffff;
    color: #111827;
    padding: 0.35rem 0.65rem;
    cursor: pointer;
}
.native-file::file-selector-button:hover {
    background: #f3f4f6;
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
.detail-grid {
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
.dialog-title {
    color: #ffffff;
    font-size: 1rem;
    font-weight: 700;
    text-transform: uppercase;
}
.required-label::before {
    content: "*";
    color: rgb(var(--primary-500));
}
.agreement-view {
    display: flex;
    flex-direction: column;
    height: calc(100vh - 52px);
    min-height: 0;
    background: #f4f6f9;
}
.agreement-detail-view {
    height: calc(100vh - 52px);
    min-height: 0;
    overflow: hidden;
    background: #ffffff;
    padding: 2rem 1.5rem 4.5rem;
}
.agreement-view-scroll {
    flex: 1;
    min-height: 0;
    overflow-y: auto;
    padding: 1.25rem 1.5rem;
}
.agreement-view-scroll::-webkit-scrollbar,
.agreement-group-list::-webkit-scrollbar,
.detail-list-card::-webkit-scrollbar {
    width: 9px;
}
.agreement-view-scroll::-webkit-scrollbar-thumb,
.agreement-group-list::-webkit-scrollbar-thumb,
.detail-list-card::-webkit-scrollbar-thumb {
    background: #9ca3af;
    border-radius: 999px;
}
.agreement-view-scroll::-webkit-scrollbar-track,
.agreement-group-list::-webkit-scrollbar-track,
.detail-list-card::-webkit-scrollbar-track {
    background: #edf0f3;
}
.view-section-card {
    background: #ffffff;
    border: 1px solid #e5e7eb;
    border-radius: 8px;
    padding: 1rem;
    box-shadow: 0 2px 8px rgba(17, 24, 39, 0.06);
}
.view-section-card + .view-section-card {
    margin-top: 1rem;
}
.view-form-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 1.25rem;
}
.view-toolbar {
    display: flex;
    justify-content: center;
    margin-bottom: 0.75rem;
}
.view-search {
    display: inline-flex;
    align-items: center;
    gap: 0.55rem;
    min-width: 280px;
    color: #4b5563;
}
.detail-search-row {
    display: flex;
    justify-content: flex-end;
    margin-bottom: 0.65rem;
}
.agreement-detail-table-wrap {
    height: calc(100vh - 180px);
    overflow-y: auto;
    border: 1px solid #e5e7eb;
}
.agreement-detail-table-wrap::-webkit-scrollbar {
    width: 9px;
}
.agreement-detail-table-wrap::-webkit-scrollbar-thumb {
    background: #9ca3af;
    border-radius: 999px;
}
.agreement-detail-table-wrap::-webkit-scrollbar-track {
    background: #edf0f3;
}
.agreement-detail-table {
    width: 100%;
    border-collapse: collapse;
    table-layout: fixed;
}
.agreement-detail-table th {
    position: sticky;
    top: 0;
    z-index: 1;
    background: #ffffff;
    color: #111827;
    font-size: 0.82rem;
    font-weight: 700;
    text-transform: uppercase;
    text-align: left;
    padding: 0.85rem 0.7rem;
    border-bottom: 1px solid #e5e7eb;
    border-right: 1px solid #edf0f3;
}
.agreement-detail-table td {
    padding: 0.9rem 0.7rem;
    border-bottom: 1px solid #e5e7eb;
    border-right: 1px solid #edf0f3;
    color: #556170;
    vertical-align: middle;
}
.agreement-detail-table tbody tr:nth-child(odd) {
    background: #f4f4f4;
}
.agreement-detail-table td:first-child strong {
    color: #008000;
}
.agreement-detail-table th:nth-child(1) {
    width: 37%;
}
.agreement-detail-table th:nth-child(2) {
    width: 22%;
}
.agreement-detail-table th:nth-child(3) {
    width: 20%;
}
.agreement-detail-table th:nth-child(4) {
    width: 21%;
}
.mentees-list {
    margin: 0;
    padding-left: 1.1rem;
}
.mentees-list li {
    margin-bottom: 0.2rem;
}
.agreement-group-list {
    height: 500px;
    overflow-y: auto;
    border: 1px solid #dfe3e8;
    border-radius: 6px;
    background: #ffffff;
}
.agreement-group-row {
    display: flex;
    justify-content: space-between;
    gap: 1rem;
    padding: 1rem;
    border-bottom: 1px solid #dfe3e8;
}
.agreement-group-row h4 {
    margin: 0 0 0.3rem;
    color: #0f7a22;
    font-size: 0.95rem;
    font-weight: 700;
}
.agreement-group-row p {
    margin: 0.12rem 0;
    color: #2f3742;
    font-size: 0.86rem;
    font-weight: 600;
}
.group-actions {
    display: flex;
    align-items: flex-start;
    gap: 0.25rem;
    flex: 0 0 auto;
}
.rounded-action {
    border-radius: 999px;
}
.empty-group-state {
    padding: 2rem;
    text-align: center;
    color: #6b7280;
}
.dialog-footer {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.9rem 1rem;
    border-top: 1px solid #e5e7eb;
    background: #ffffff;
}
.save-button {
    background: #16a34a;
    border-color: #16a34a;
    color: #ffffff;
}
.send-button {
    background: rgb(var(--primary-500));
    border-color: rgb(var(--primary-500));
    color: rgb(var(--primary-inverse));
}
.detail-dialog-content {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}
.detail-summary-grid,
.detail-list-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 0.85rem;
}
.summary-card,
.detail-list-card {
    border: 1px solid #e5e7eb;
    border-radius: 8px;
    background: #ffffff;
}
.summary-card {
    padding: 0.9rem;
}
.summary-card span {
    display: block;
    color: #6b7280;
    font-size: 0.8rem;
}
.summary-card strong {
    color: rgb(var(--primary-500));
    font-size: 1.5rem;
}
.detail-list-card {
    height: 220px;
    overflow-y: auto;
    padding: 0.85rem;
}
.detail-list-card h4 {
    margin: 0 0 0.55rem;
    font-size: 0.9rem;
}
.detail-list-card p,
.detail-list-card span {
    margin: 0 0 0.4rem;
    color: #4b5563;
    font-size: 0.84rem;
}
:deep(.p-datatable .p-datatable-thead > tr > th) {
    background-color: rgb(var(--primary)) !important;
    color: rgb(var(--primary-inverse)) !important;
    border-color: rgb(var(--primary)) !important;
}
:deep(.p-datatable .p-datatable-thead > tr > th .p-column-header-content),
:deep(.p-datatable .p-datatable-thead > tr > th .p-sortable-column-icon) {
    color: rgb(var(--primary-inverse)) !important;
}
:deep(.p-menu .p-menuitem-icon) {
    color: #ff5b2e;
}
@media (max-width: 1100px) {
    .utility-panel {
        grid-template-columns: 1fr;
    }

    .utility-group {
        flex-wrap: wrap;
    }

    .view-form-grid,
    .detail-summary-grid,
    .detail-list-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 768px) {
    .header-content {
        align-items: flex-start;
        flex-direction: column;
    }

    .header-actions,
    .utility-group,
    .export-bar {
        width: 100%;
    }

    .header-actions .p-button,
    .utility-group .p-button,
    .export-bar .p-button {
        flex: 1 1 auto;
    }

    .detail-grid,
    .view-form-grid,
    .detail-summary-grid,
    .detail-list-grid {
        grid-template-columns: 1fr;
    }

    .agreement-group-row {
        flex-direction: column;
    }
}
</style>
