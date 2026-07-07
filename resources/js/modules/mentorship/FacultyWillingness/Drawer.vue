<template>
    <Sidebar
        v-model:visible="store.sidebarVisible"
        position="right"
        class="faculty-dialog"
        :dismissable="false"
        :style="{ width: '82vw' }"
        :pt="{
            header: {
                style: {
                    background: '#8b2621',
                    color: '#ffffff',
                    padding: '0.5rem 1rem',
                },
            },
            headerContent: {
                style: {
                    color: '#ffffff',
                    padding: '0',
                    fontSize: '1rem',
                },
            },
            content: {
                style: {
                    padding: '1.25rem 1.5rem 0',
                },
            },
            closeButton: {
                style: {
                    color: '#ffffff',
                },
            },
            closeIcon: {
                style: {
                    color: '#ffffff',
                },
            },
        }"
    >
        <template #header>
            <div class="dialog-title">Assign Mentorship Form To Faculty</div>
        </template>

        <form @submit.prevent="submitForm">
            <div class="row">
                <div class="col-md-12 mt-2">
                    <label class="required-label">Mentorship Program</label>
                    <Dropdown
                        v-model="store.form.mentorship_program_id"
                        :options="mentorshipPrograms"
                        optionLabel="name"
                        optionValue="id"
                        :disabled="loadingPrograms"
                        placeholder="Select"
                        class="w-100"
                    />
                    <small class="text-danger" v-if="store.form.errors.has('mentorship_program_id')">{{ store.form.errors.get("mentorship_program_id") }}</small>
                </div>
            </div>

            <div class="row mt-3">
                <div class="col-md-6">
                    <label class="required-label">Title</label>
                    <InputText v-model="store.form.title" class="w-100" />
                    <small class="text-danger" v-if="store.form.errors.has('title')">{{ store.form.errors.get("title") }}</small>
                </div>
                <div class="col-md-2">
                    <label class="required-label">From Date</label>
                    <Calendar v-model="store.form.from_date" dateFormat="yy-mm-dd" showIcon class="w-100" />
                    <small class="text-danger" v-if="store.form.errors.has('from_date')">{{ store.form.errors.get("from_date") }}</small>
                </div>
                <div class="col-md-2">
                    <label class="required-label">To Date</label>
                    <Calendar v-model="store.form.to_date" dateFormat="yy-mm-dd" showIcon class="w-100" />
                    <small class="text-danger" v-if="store.form.errors.has('to_date')">{{ store.form.errors.get("to_date") }}</small>
                </div>
                <div class="col-md-2">
                    <label class="required-label">Assign to</label>
                    <Dropdown
                        v-model="store.form.assign_to"
                        :options="assignToOptions"
                        optionLabel="label"
                        optionValue="value"
                        class="w-100"
                    />
                </div>
            </div>

            <div class="row mt-3">
                <div class="col-md-5">
                    <div class="filter-toolbar">
                        <span>Filter</span>
                        <IconField iconPosition="left">
                            <InputIcon><i class="pi pi-search" /></InputIcon>
                            <InputText v-model="designationSearch" placeholder="Search In Listed Records" />
                        </IconField>
                    </div>
                    <div class="selection-list">
                        <label v-for="designation in filteredDesignations" :key="designation.value" class="selection-row">
                            <Checkbox v-model="store.form.selected_designations" :value="designation.value" />
                            <span>{{ designation.label }}</span>
                        </label>
                    </div>
                </div>

                <div class="col-md-7">
                    <div class="employee-toolbar">
                        <label class="select-all-row">
                            <Checkbox v-model="selectAllEmployees" binary />
                            <span>Select All Employee</span>
                        </label>
                        <IconField iconPosition="left">
                            <InputIcon><i class="pi pi-search" /></InputIcon>
                            <InputText v-model="employeeSearch" placeholder="Search In Listed Records" @keyup.enter="refetchEmployees" />
                        </IconField>
                    </div>

                    <div class="selection-list employee-list">
                        <div v-if="loadingEmployees" class="list-message">Loading employees...</div>
                        <div v-else-if="employeeOptions.length === 0" class="list-message">No employees found.</div>
                        <label v-for="employee in employeeOptions" :key="employee.value" class="selection-row">
                            <Checkbox v-model="store.form.selected_employees" :value="employee.value" />
                            <span>{{ employee.label }}</span>
                        </label>
                    </div>
                    <small class="text-danger" v-if="store.form.errors.has('selected_employees')">{{ store.form.errors.get("selected_employees") }}</small>
                </div>
            </div>

            <div class="dialog-footer">
                <Button label="Cancel" class="p-button-secondary" type="button" @click="store.closeSidebar()" />
                <Button
                    label="Save"
                    class="save-button"
                    type="submit"
                    :loading="saving"
                    :disabled="saving"
                />
            </div>
        </form>
    </Sidebar>
</template>

<script setup>
import { computed, ref, watch } from "vue";
import { useToast } from "primevue/usetoast";
import { createDynamicStore } from "@/stores/useDynamicStore";
import {
    useResourceQuery,
    useSubmitResourceMutation,
    useUpdateResourceMutation,
} from "@/composables/useResourceQuery";
import { FACULTY_WILLINGNESS_SIDEBAR_MODES } from "@/constants/sidebarModes";

defineProps({
    mentorshipPrograms: {
        type: Array,
        default: () => [],
    },
    loadingPrograms: {
        type: Boolean,
        default: false,
    },
});

const toast = useToast();

const useStore = createDynamicStore("facultyWillingness", {
    id: null,
    mentorship_program_id: "",
    title: "",
    from_date: "",
    to_date: "",
    assign_to: "select_all",
    selected_designations: [],
    selected_employees: [],
});
const store = useStore();

const designationSearch = ref("");
const employeeSearch = ref("");
const employeeOptions = ref([]);
const selectAllEmployees = ref(false);
const key = "facultyWillingness";
const endpoint = "/api/faculty-willingness";

const assignToOptions = [
    { label: "Select All", value: "select_all" },
    { label: "Faculty", value: "faculty" },
    { label: "Staff", value: "staff" },
];

const { data: designationData } = useResourceQuery({
    key: "facultyWillingnessDesignations",
    url: "/api/faculty-willingness/designations",
});

const designations = computed(() => Array.isArray(designationData.value?.data) ? designationData.value.data : []);
const filteredDesignations = computed(() => {
    const search = designationSearch.value.trim().toLowerCase();
    if (!search) return designations.value;

    return designations.value.filter((designation) => designation.label.toLowerCase().includes(search));
});

const employeeQueryParams = computed(() => ({
    assign_to: store.form.assign_to || "select_all",
    designations: Array.isArray(store.form.selected_designations) ? store.form.selected_designations.join(",") : "",
    search: employeeSearch.value,
}));

const { data: employeeData, isLoading: loadingEmployees, refetch: refetchEmployees } = useResourceQuery({
    key: computed(() => ["facultyWillingnessEmployees", employeeQueryParams.value]),
    url: "/api/faculty-willingness/employees",
    queryParams: employeeQueryParams,
});

watch(
    () => employeeData.value,
    (value) => {
        employeeOptions.value = Array.isArray(value?.data) ? value.data : [];
        keepValidSelectedEmployees();
    },
    { immediate: true }
);

watch(
    () => [store.form.assign_to, JSON.stringify(store.form.selected_designations || [])],
    () => {
        selectAllEmployees.value = false;
        refetchEmployees();
    }
);

watch(selectAllEmployees, (checked) => {
    if (checked) {
        store.form.selected_employees = employeeOptions.value.map((employee) => employee.value);
    }
});

watch(
    () => store.form.selected_employees,
    (selected) => {
        const selectedCount = Array.isArray(selected) ? selected.length : 0;
        selectAllEmployees.value = employeeOptions.value.length > 0 && selectedCount === employeeOptions.value.length;
    },
    { deep: true }
);

watch(
    () => store.sidebarVisible,
    (visible) => {
        if (!visible) return;

        store.form.assign_to = store.form.assign_to || "select_all";
        store.form.selected_designations = normalizeIds(store.form.selected_designations);
        store.form.selected_employees = normalizeIds(store.form.selected_employees);
        refetchEmployees();
    },
    { immediate: true }
);

const { mutate: submitMutate, isPending: creating } = useSubmitResourceMutation({
    url: endpoint,
    store,
    toast,
    key,
    match: FACULTY_WILLINGNESS_SIDEBAR_MODES.CREATE.urlMatch,
});

const { mutate: updateMutate, isPending: updating } = useUpdateResourceMutation({
    url: endpoint,
    store,
    toast,
    key,
});

const saving = computed(() => creating.value || updating.value);

function keepValidSelectedEmployees() {
    const validIds = employeeOptions.value.map((employee) => Number(employee.value));
    store.form.selected_employees = normalizeIds(store.form.selected_employees).filter((id) => validIds.includes(Number(id)));
}

function normalizeIds(values) {
    return Array.isArray(values) ? values.map((value) => Number(value)).filter(Boolean) : [];
}

function formatDate(value) {
    if (!value) return "";
    if (typeof value === "string") return value.slice(0, 10);

    const date = new Date(value);
    const month = `${date.getMonth() + 1}`.padStart(2, "0");
    const day = `${date.getDate()}`.padStart(2, "0");
    return `${date.getFullYear()}-${month}-${day}`;
}

function submitForm() {
    store.form.errors.clear();

    store.form.from_date = formatDate(store.form.from_date);
    store.form.to_date = formatDate(store.form.to_date);
    store.form.assign_to = store.form.assign_to || "select_all";
    store.form.selected_designations = normalizeIds(store.form.selected_designations);
    store.form.selected_employees = normalizeIds(store.form.selected_employees);

    if (store.editMode) {
        updateMutate({ id: store.form.id, form: store.form });
        return;
    }

    submitMutate();
}
</script>

<style scoped>
.dialog-title {
    color: #ffffff;
    font-size: 0.95rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0;
}

.required-label::before {
    content: "*";
    color: #8b2621;
}

.required-label {
    color: #5b6472;
    font-size: 0.86rem;
    margin-bottom: 0.35rem;
}

.filter-toolbar,
.employee-toolbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 0.75rem;
    margin-bottom: 0.25rem;
}

.selection-list {
    height: 300px;
    overflow: auto;
    border: 1px solid #d6d6d6;
    background: #fff;
    border-radius: 3px;
}

.employee-list {
    height: 305px;
}

.selection-row {
    display: flex;
    align-items: flex-start;
    gap: 0.65rem;
    min-height: 31px;
    padding: 0.45rem 0.65rem;
    border-bottom: 1px solid #d6d6d6;
    font-size: 0.8rem;
    font-weight: 600;
    line-height: 1.35;
    color: #111827;
}

.selection-row:hover {
    background: #fff7f6;
}

.select-all-row {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    margin: 0;
}

.list-message {
    padding: 1rem;
    color: #6b7280;
}

.dialog-footer {
    display: flex;
    gap: 0.75rem;
    margin: 2rem -1.5rem -1.5rem;
    padding: 1rem 1.5rem;
    border-top: 1px solid #e5e7eb;
    background: #ffffff;
}

:deep(.p-sidebar-header) {
    background: #8b2621 !important;
    color: #ffffff !important;
    padding: 0.5rem 1rem !important;
}

:deep(.p-sidebar-close),
:deep(.p-sidebar-close-icon) {
    color: #ffffff !important;
}

.save-button {
    background: #8b2621;
    border-color: #8b2621;
    color: #ffffff;
}

.save-button:hover {
    background: #7a211d;
    border-color: #7a211d;
}

:deep(.p-button-secondary) {
    background: #e5e7eb;
    border-color: #e5e7eb;
    color: #111827;
}
</style>
