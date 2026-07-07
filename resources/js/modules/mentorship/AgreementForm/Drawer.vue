<template>
    <Sidebar
        v-model:visible="store.sidebarVisible"
        position="right"
        :dismissable="false"
        :style="{ width: '92vw' }"
        :pt="sidebarPt"
    >
        <template #header>
            <div class="dialog-title">Assign Mentor-Mentee Agreement</div>
        </template>

        <form class="agreement-form" @submit.prevent="submitForm">
            <div class="agreement-scroll">
                <section class="section-card">
                    <div class="section-header">
                        <div>
                            <h3>Agreement Details</h3>
                            <p>Program, willingness form, title, and active dates</p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12 mt-2">
                            <label class="required-label">Mentorship Program</label>
                            <Dropdown v-model="store.form.mentorship_program_id" :options="mentorshipPrograms" optionLabel="name" optionValue="id" :disabled="loadingPrograms" placeholder="Select" class="w-100" />
                            <small class="text-danger" v-if="store.form.errors.has('mentorship_program_id')">{{ store.form.errors.get("mentorship_program_id") }}</small>
                        </div>
                    </div>

                    <div class="row mt-3">
                        <div class="col-md-4">
                            <label class="required-label">Title</label>
                            <InputText v-model="store.form.title" class="w-100" />
                            <small class="text-danger" v-if="store.form.errors.has('title')">{{ store.form.errors.get("title") }}</small>
                        </div>
                        <div class="col-md-4">
                            <label class="required-label">Willingness Form</label>
                            <Dropdown v-model="store.form.faculty_willingness_id" :options="willingnessForms" optionLabel="title" optionValue="id" placeholder="Select" class="w-100" :disabled="loadingWillingness" />
                            <small class="text-danger" v-if="store.form.errors.has('faculty_willingness_id')">{{ store.form.errors.get("faculty_willingness_id") }}</small>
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
                    </div>
                </section>

                <section class="section-card">
                    <div class="section-header">
                        <div>
                            <h3>Assignment Scope</h3>
                            <p>Choose programs, employees, classes, and students for this agreement</p>
                        </div>
                    </div>
                    <div class="agreement-grid scope-grid">
                        <SelectionBox title="Select All Program" v-model:selectAll="selectAllPrograms" v-model:search="programSearch" v-model:selected="store.form.selected_programs" :items="filteredPrograms" />
                        <SelectionBox title="Select All Employees" v-model:selectAll="selectAllEmployees" v-model:search="employeeSearch" v-model:selected="store.form.selected_employees" :items="employeeOptions" />
                        <SelectionBox title="Select All Class" v-model:selectAll="selectAllClasses" v-model:search="classSearch" v-model:selected="store.form.selected_classes" :items="filteredClasses" />
                        <SelectionBox title="Select All Students" v-model:selectAll="selectAllStudents" v-model:search="studentSearch" v-model:selected="store.form.selected_students" :items="filteredStudents" />
                    </div>
                </section>
            </div>
            <div class="dialog-footer">
                <Button label="Cancel" class="p-button-secondary" type="button" @click="store.closeSidebar()" />
                <Button label="Save As Draft" class="save-button" type="submit" :loading="saving" :disabled="saving" />
            </div>
        </form>
    </Sidebar>
</template>

<script setup>
import { computed, defineComponent, h, ref, watch } from "vue";
import { useToast } from "primevue/usetoast";
import Checkbox from "primevue/checkbox";
import InputText from "primevue/inputtext";
import { createDynamicStore } from "@/stores/useDynamicStore";
import { useResourceQuery, useSubmitResourceMutation, useUpdateResourceMutation } from "@/composables/useResourceQuery";
import { AGREEMENT_FORM_SIDEBAR_MODES } from "@/constants/sidebarModes";

defineProps({
    mentorshipPrograms: { type: Array, default: () => [] },
    loadingPrograms: { type: Boolean, default: false },
});

const SelectionBox = defineComponent({
    props: {
        title: String,
        items: { type: Array, default: () => [] },
        selected: { type: Array, default: () => [] },
        selectAll: Boolean,
        search: String,
    },
    emits: ["update:selected", "update:selectAll", "update:search"],
    setup(props, { emit }) {
        const toggleItem = (value, checked) => {
            const item = props.items.find((entry) => entry.value === value);
            if (item?.disabled) return;

            const next = new Set(props.selected || []);
            checked ? next.add(value) : next.delete(value);
            emit("update:selected", Array.from(next));
        };
        const studentInitial = (student) => String(student?.student_name || student?.student_id || "S").trim().slice(0, 1).toUpperCase();
        const studentTooltip = (students) => students
            .map((student, index) => `${index + 1}. ${student.label || student.student_name || student.student_id}`)
            .join("\n");

        return () => h("div", { class: "selection-panel" }, [
            h("div", { class: "selection-toolbar" }, [
                h("label", { class: "select-all-row" }, [
                    h(Checkbox, {
                        modelValue: props.selectAll,
                        binary: true,
                        "onUpdate:modelValue": (value) => emit("update:selectAll", value),
                    }),
                    h("span", props.title),
                ]),
                h("span", { class: "compact-search" }, [
                    h("i", { class: "pi pi-search" }),
                    h(InputText, {
                        modelValue: props.search,
                        placeholder: "Search In Listed Records",
                        "onUpdate:modelValue": (value) => emit("update:search", value),
                    }),
                ]),
            ]),
            h("div", { class: "selection-list" }, props.items.map((item) =>
                h("label", {
                    class: ["selection-row", item.disabled ? "is-disabled" : ""],
                    key: item.value,
                    title: item.disabled_reason || "",
                }, [
                    h(Checkbox, {
                        modelValue: props.selected?.includes(item.value),
                        binary: true,
                        disabled: item.disabled,
                        "onUpdate:modelValue": (checked) => toggleItem(item.value, checked),
                    }),
                    h("span", { class: "selection-label" }, item.label),
                    item.disabled ? h("span", { class: "assigned-chip" }, item.disabled_reason || "Assigned") : null,
                    item.assigned_students_count
                        ? h("span", { class: "student-avatar-wrap" }, [
                            ...item.assigned_students.slice(0, 4).map((student) =>
                                h("span", { class: "student-avatar", title: student.label || student.student_name || student.student_id }, studentInitial(student))
                            ),
                            item.assigned_students_count > 4 ? h("span", { class: "student-count" }, `+${item.assigned_students_count - 4}`) : null,
                            h("span", { class: "student-tooltip" }, studentTooltip(item.assigned_students)),
                        ])
                        : null,
                ])
            )),
        ]);
    },
});

const toast = useToast();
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
});
const store = useStore();

const endpoint = "/api/agreement-forms";
const key = "agreementForms";
const programSearch = ref("");
const employeeSearch = ref("");
const classSearch = ref("");
const studentSearch = ref("");
const selectAllPrograms = ref(false);
const selectAllEmployees = ref(false);
const selectAllClasses = ref(false);
const selectAllStudents = ref(false);

const sidebarPt = {
    header: { style: { background: "#8b2621", color: "#ffffff", padding: "0.5rem 1rem" } },
    headerContent: { style: { color: "#ffffff", padding: "0", fontSize: "1rem" } },
    closeIcon: { style: { color: "#ffffff", fontSize: "1rem" } },
    content: { style: { padding: "0", overflow: "hidden" } },
};

const { data: willingnessData, isLoading: loadingWillingness, refetch: refetchWillingness } = useResourceQuery({
    key: computed(() => ["agreementWillingness", store.form.mentorship_program_id]),
    url: "/api/agreement-forms/willingness-options",
    queryParams: computed(() => ({ mentorship_program_id: store.form.mentorship_program_id })),
});
const { data: programData } = useResourceQuery({ key: "agreementPrograms", url: "/api/agreement-forms/programs" });
const { data: employeeData, refetch: refetchEmployees } = useResourceQuery({
    key: computed(() => ["agreementEmployees", store.form.mentorship_program_id, store.form.faculty_willingness_id, employeeSearch.value]),
    url: "/api/agreement-forms/employees",
    queryParams: computed(() => ({
        mentorship_program_id: store.form.mentorship_program_id,
        faculty_willingness_id: store.form.faculty_willingness_id,
        search: employeeSearch.value,
    })),
});
const { data: classData, refetch: refetchClasses } = useResourceQuery({
    key: computed(() => ["agreementClasses", (store.form.selected_programs || []).join(",")]),
    url: "/api/agreement-forms/classes",
    queryParams: computed(() => ({ programs: (store.form.selected_programs || []).join(",") })),
});
const { data: studentData, refetch: refetchStudents } = useResourceQuery({
    key: computed(() => ["agreementStudents", store.form.mentorship_program_id, (store.form.selected_classes || []).join(","), (store.form.selected_programs || []).join(",")]),
    url: "/api/agreement-forms/students",
    queryParams: computed(() => ({
        mentorship_program_id: store.form.mentorship_program_id,
        classes: (store.form.selected_classes || []).join(","),
        programs: (store.form.selected_programs || []).join(","),
    })),
});

const willingnessForms = computed(() => Array.isArray(willingnessData.value?.data) ? willingnessData.value.data : []);
const programOptions = computed(() => Array.isArray(programData.value?.data) ? programData.value.data : []);
const employeeOptions = computed(() => Array.isArray(employeeData.value?.data) ? employeeData.value.data : []);
const classOptions = computed(() => Array.isArray(classData.value?.data) ? classData.value.data : []);
const studentOptions = computed(() => Array.isArray(studentData.value?.data) ? studentData.value.data : []);

const filteredPrograms = computed(() => filterItems(programOptions.value, programSearch.value));
const filteredClasses = computed(() => filterItems(classOptions.value, classSearch.value));
const filteredStudents = computed(() => filterItems(studentOptions.value, studentSearch.value));

watch(() => store.form.mentorship_program_id, () => {
    refetchWillingness();
    refetchEmployees();
    refetchStudents();
});
watch(() => store.form.faculty_willingness_id, (value, oldValue) => {
    if (oldValue && value !== oldValue) {
        store.form.selected_employees = [];
        selectAllEmployees.value = false;
        employeeSearch.value = "";
    }

    refetchEmployees();
});
watch(() => store.form.selected_programs, () => {
    refetchClasses();
    refetchStudents();
}, { deep: true });
watch(() => store.form.selected_classes, () => refetchStudents(), { deep: true });

watch(selectAllPrograms, (checked) => checked && (store.form.selected_programs = programOptions.value.map((item) => item.value)));
watch(selectAllEmployees, (checked) => checked && (store.form.selected_employees = employeeOptions.value.map((item) => item.value)));
watch(selectAllClasses, (checked) => checked && (store.form.selected_classes = classOptions.value.map((item) => item.value)));
watch(selectAllStudents, (checked) => checked && (store.form.selected_students = studentOptions.value.filter((item) => !item.disabled).map((item) => item.value)));
watch(employeeSearch, () => refetchEmployees());

watch(employeeOptions, (options) => {
    const allowedIds = new Set(options.map((item) => item.value));
    store.form.selected_employees = (store.form.selected_employees || []).filter((id) => allowedIds.has(id));
});

const { mutate: submitMutate, isPending: creating } = useSubmitResourceMutation({ url: endpoint, store, toast, key, match: AGREEMENT_FORM_SIDEBAR_MODES.CREATE.urlMatch });
const { mutate: updateMutate, isPending: updating } = useUpdateResourceMutation({ url: endpoint, store, toast, key });
const saving = computed(() => creating.value || updating.value);

function filterItems(items, search) {
    const term = search.trim().toLowerCase();
    if (!term) return items;
    return items.filter((item) => String(item.label).toLowerCase().includes(term));
}

function formatDate(value) {
    if (!value) return "";
    if (typeof value === "string") return value.slice(0, 10);
    const date = new Date(value);
    return `${date.getFullYear()}-${`${date.getMonth() + 1}`.padStart(2, "0")}-${`${date.getDate()}`.padStart(2, "0")}`;
}

function submitForm() {
    store.form.from_date = formatDate(store.form.from_date);
    store.form.to_date = formatDate(store.form.to_date);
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
    font-size: 1rem;
    font-weight: 700;
    text-transform: uppercase;
}
.required-label::before {
    content: "*";
    color: #8b2621;
}
.agreement-form {
    display: flex;
    flex-direction: column;
    height: calc(100vh - 52px);
    min-height: 0;
    background: #f4f6f9;
}
.agreement-scroll {
    flex: 1;
    min-height: 0;
    overflow-y: auto;
    padding: 1.25rem 1.5rem;
}
.agreement-scroll::-webkit-scrollbar,
:deep(.selection-list::-webkit-scrollbar) {
    width: 9px;
    height: 9px;
}
.agreement-scroll::-webkit-scrollbar-thumb,
:deep(.selection-list::-webkit-scrollbar-thumb) {
    background: #9ca3af;
    border-radius: 999px;
}
.agreement-scroll::-webkit-scrollbar-track,
:deep(.selection-list::-webkit-scrollbar-track) {
    background: #edf0f3;
}
.section-card {
    background: #ffffff;
    border: 1px solid #e5e7eb;
    border-radius: 8px;
    padding: 1rem;
    box-shadow: 0 2px 8px rgba(17, 24, 39, 0.06);
}
.section-card + .section-card,
.scope-grid {
    margin-top: 1rem;
}
.section-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 1rem;
    margin-bottom: 0.85rem;
    padding-bottom: 0.75rem;
    border-bottom: 1px solid #eef0f3;
}
.section-header h3 {
    margin: 0;
    color: #111827;
    font-size: 0.98rem;
    font-weight: 700;
}
.section-header p {
    margin: 0.2rem 0 0;
    color: #6b7280;
    font-size: 0.82rem;
}
.agreement-grid {
    display: grid;
    grid-template-columns: 1fr 1fr 1fr 1fr;
    gap: 1rem;
}
.scope-grid {
    align-items: stretch;
}
:deep(.selection-panel) {
    display: flex;
    flex-direction: column;
    height: 430px;
    min-height: 430px;
    max-height: 430px;
    overflow: hidden;
    border: 1px solid #e1e5ea;
    border-radius: 8px;
    background: #ffffff;
    box-shadow: 0 1px 4px rgba(17, 24, 39, 0.05);
    padding: 0.75rem;
}
.selection-toolbar,
.select-all-row {
    display: flex;
    align-items: center;
    gap: 0.5rem;
}
:deep(.selection-toolbar) {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    justify-content: space-between;
    margin-bottom: 0.65rem;
    min-height: 38px;
    flex-shrink: 0;
}
:deep(.select-all-row) {
    display: inline-flex;
    align-items: center;
    gap: 0.55rem;
    min-width: 0;
    margin: 0;
    white-space: nowrap;
}
:deep(.select-all-row .p-checkbox) {
    flex: 0 0 auto;
}
:deep(.compact-search) {
    display: inline-flex;
    align-items: center;
    gap: 0.45rem;
    flex: 0 0 auto;
}
:deep(.compact-search .pi-search) {
    color: #111827;
    font-size: 0.9rem;
    line-height: 1;
}
:deep(.compact-search .p-inputtext) {
    width: 155px;
    height: 34px;
    font-size: 0.82rem;
}
:deep(.selection-list) {
    flex: 1;
    min-height: 0;
    height: 100%;
    max-height: 340px;
    overflow-y: auto;
    overflow-x: hidden;
    border: 1px solid #d6d6d6;
    background: #ffffff;
    border-radius: 4px;
}
:deep(.selection-row) {
    display: flex;
    align-items: flex-start;
    gap: 0.65rem;
    min-height: 31px;
    padding: 0.45rem 0.65rem;
    border-bottom: 1px solid #d6d6d6;
    font-size: 0.8rem;
    font-weight: 600;
    line-height: 1.35;
    position: relative;
}
:deep(.selection-row:hover) {
    background: #fff7f6;
}
:deep(.selection-row.is-disabled) {
    cursor: not-allowed;
    background: #f3f4f6;
    color: #9ca3af;
}
:deep(.selection-row.is-disabled:hover) {
    background: #f3f4f6;
}
:deep(.selection-label) {
    flex: 1;
    min-width: 0;
}
:deep(.assigned-chip) {
    flex: 0 0 auto;
    border-radius: 999px;
    background: #dcfce7;
    color: #15803d;
    padding: 0.12rem 0.45rem;
    font-size: 0.7rem;
    font-weight: 700;
}
:deep(.student-avatar-wrap) {
    position: relative;
    display: inline-flex;
    align-items: center;
    gap: 0.25rem;
    flex: 0 0 auto;
    margin-left: auto;
}
:deep(.student-avatar) {
    display: inline-grid;
    place-items: center;
    width: 22px;
    height: 22px;
    border-radius: 999px;
    background: rgb(var(--primary-500));
    color: rgb(var(--primary-inverse));
    font-size: 0.72rem;
    font-weight: 700;
}
:deep(.student-count) {
    color: rgb(var(--primary-600));
    font-size: 0.75rem;
    font-weight: 700;
}
:deep(.student-tooltip) {
    display: none;
    position: absolute;
    top: calc(100% + 0.35rem);
    right: 0;
    z-index: 10;
    width: 280px;
    max-height: 220px;
    overflow-y: auto;
    white-space: pre-line;
    padding: 0.65rem 0.75rem;
    border-radius: 6px;
    background: #111827;
    color: #ffffff;
    box-shadow: 0 12px 24px rgba(17, 24, 39, 0.22);
    font-size: 0.78rem;
    line-height: 1.45;
}
:deep(.student-avatar-wrap:hover .student-tooltip) {
    display: block;
}
.dialog-footer {
    display: flex;
    gap: 0.75rem;
    padding: 1rem 1.5rem;
    border-top: 1px solid #e5e7eb;
    background: #ffffff;
    flex-shrink: 0;
    box-shadow: 0 -4px 12px rgba(17, 24, 39, 0.06);
}
.save-button {
    background: #19b54a;
    border-color: #19b54a;
    color: #ffffff;
}
@media (max-width: 1200px) {
    .agreement-grid {
        grid-template-columns: 1fr 1fr;
    }
}
@media (max-width: 768px) {
    .agreement-grid {
        grid-template-columns: 1fr;
    }
    .agreement-scroll {
        padding: 1rem;
    }
    .compact-search :deep(.p-inputtext) {
        width: 100%;
    }
    .selection-toolbar {
        flex-direction: column;
        align-items: stretch;
    }
}
</style>
