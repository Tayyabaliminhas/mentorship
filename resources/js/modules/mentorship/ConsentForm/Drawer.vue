<!-- Consent Form Drawer Component -->
<template>
    <!-- Sidebar Container -->
    <Sidebar
        v-model:visible="store.sidebarVisible"
        position="right"
        style="width: 45%"
        :dismissable="false"
        :pt="{
            header: {
                style: {
                    'background-color': '#8b2621',
                    color: 'white',
                    padding: '0.5rem 1rem',
                },
            },
            headerContent: {
                style: {
                    color: 'white',
                    padding: '0',
                    'font-size': '1rem',
                },
            },
            closeIcon: {
                style: {
                    color: 'white',
                    'font-size': '1rem',
                },
            },
        }"
    >
        <!-- Sidebar Header -->
        <template #header>
            <div class="flex align-items-center" style="padding: 0.25rem 0">
                <i
                    :class="
                        store.editMode ? 'pi pi-file-edit' : 'pi pi-star'
                    "
                    class="mr-2"
                    style="font-size: 1.25rem"
                ></i>
                <span style="font-size: 1.1rem; font-weight: 600">
                    {{
                        store.editMode ? "Edit Consent Form" : "Create Consent Form"
                    }}
                </span>
            </div>
        </template>

        <!-- Consent Form -->
        <form @submit.prevent="submitForm">
            <!-- Name Field -->
            <div class="row">
                <div class="col-md-12 mt-2">
                    <div class="flex flex-column gap-2">
                        <label for="title">Title</label>
                        <InputText
                            id="title"
                            v-model="store.form.title"
                            placeholder="Enter title"
                        />
                        <small
                            class="text-danger"
                            v-if="store.form.errors.has('title')"
                        >
                            {{ store.form.errors.get("title") }}
                        </small>
                    </div>
                </div>
            </div>

            <!-- Mentorship Program Dropdown -->
            <div class="row">
                <div class="col-md-12 mt-2">
                    <div class="flex flex-column gap-2">
                        <label for="mentorship_program">Mentorship Program</label>
                        <Dropdown
                            v-model="store.form.mentorship_program_id"
                            :options="mentorshipPrograms"
                            optionLabel="name"
                            optionValue="id"
                            :disabled="loadingPrograms"
                            placeholder="Select Program"
                        />
                        <small
                            class="text-danger"
                            v-if="store.form.errors.has('mentorship_program_id')"
                        >
                            {{ store.form.errors.get("mentorship_program_id") }}
                        </small>
                    </div>
                </div>
            </div>

            <!-- From Date -->
            <div class="row">
                <div class="col-md-6 mt-2">
                    <div class="flex flex-column gap-2">
                        <label for="from_date">From Date</label>
                        <Calendar
                            v-model="store.form.from_date"
                            dateFormat="yy-mm-dd"
                            showIcon
                        />
                    </div>
                </div>

                <!-- To Date -->
                <div class="col-md-6 mt-2">
                    <div class="flex flex-column gap-2">
                        <label for="to_date">To Date</label>
                        <Calendar
                            v-model="store.form.to_date"
                            dateFormat="yy-mm-dd"
                            showIcon
                        />
                    </div>
                </div>
            </div>

            <div class="row mt-3">
                <div class="col-md-12">
                    <div class="flex align-items-center justify-content-between gap-2 mb-2">
                        <div class="flex align-items-center gap-2">
                            <Checkbox
                                inputId="select_all_classes"
                                v-model="selectAllClasses"
                                binary
                            />
                            <label for="select_all_classes" class="mb-0">Select All Classes</label>
                        </div>
                        <button
                            type="button"
                            class="selection-action-button"
                            :disabled="loadingClasses"
                            @mousedown.prevent.stop
                            @click.prevent.stop="clearClasses"
                        >
                            <i class="pi pi-times"></i>
                            <span>Clear</span>
                        </button>
                    </div>
                    <div class="flex flex-column gap-2">
                        <label for="selected_classes">Classes</label>
                        <MultiSelect
                            :key="classSelectKey"
                            id="selected_classes"
                            v-model="selectedClasses"
                            :options="classOptions"
                            optionLabel="label"
                            optionValue="value"
                            :disabled="loadingClasses"
                            placeholder="Select classes"
                            filter
                            display="chip"
                            showClear
                            :maxSelectedLabels="3"
                            :selectedItemsLabel="`${selectedClassCount} classes selected`"
                            @update:modelValue="handleClassesChange"
                        />
                        <small class="text-muted">
                            {{ classHelperText }}
                        </small>
                        <small
                            class="text-danger"
                            v-if="store.form.errors.has('selected_classes')"
                        >
                            {{ store.form.errors.get("selected_classes") }}
                        </small>
                    </div>
                </div>
            </div>

            <div class="row mt-3">
                <div class="col-md-12">
                    <div class="flex align-items-center justify-content-between gap-2 mb-2">
                        <div class="flex align-items-center gap-2">
                            <Checkbox
                                inputId="select_all_students"
                                v-model="selectAllStudents"
                                binary
                                :disabled="!hasSelectedClasses || studentOptions.length === 0"
                            />
                            <label for="select_all_students" class="mb-0">Select All Students</label>
                        </div>
                        <button
                            type="button"
                            class="selection-action-button"
                            :disabled="selectedStudentCount === 0"
                            @mousedown.prevent.stop
                            @click.prevent.stop="clearStudents"
                        >
                            <i class="pi pi-times"></i>
                            <span>Clear</span>
                        </button>
                    </div>
                    <div class="flex flex-column gap-2">
                        <label for="selected_students">Students</label>
                        <MultiSelect
                            :key="studentSelectKey"
                            id="selected_students"
                            v-model="selectedStudents"
                            :options="studentOptions"
                            optionLabel="label"
                            optionValue="value"
                            :disabled="studentDropdownDisabled"
                            placeholder="Select students"
                            filter
                            display="chip"
                            showClear
                            :loading="loadingStudents"
                            :maxSelectedLabels="3"
                            :selectedItemsLabel="`${selectedStudentCount} students selected`"
                            @update:modelValue="handleStudentsChange"
                        />
                        <small class="text-muted">
                            {{ studentHelperText }}
                        </small>
                        <small
                            class="text-danger"
                            v-if="store.form.errors.has('selected_students')"
                        >
                            {{ store.form.errors.get("selected_students") }}
                        </small>
                    </div>
                </div>
            </div>

            <!-- Submit Button -->
            <Button
                type="submit"
                :label="store.editMode ? 'Update' : 'Create'"
                :icon="store.editMode ? 'pi pi-pencil' : 'pi pi-check'"
                :loading="form.busy"
                :disabled="form.busy"
                class="mt-4"
                style="background-color: #8b2621; border-color: #8b2621"
            />
        </form>
    </Sidebar>
</template>

<!-- Script Setup -->
<script setup>
/* --------------------- Imports --------------------- */
import { ref, computed, watch, nextTick } from "vue";
import { useToast } from "primevue/usetoast";
import Sidebar from "primevue/sidebar";
import InputText from "primevue/inputtext";
import Dropdown from "primevue/dropdown";
import Calendar from "primevue/calendar";
import Checkbox from "primevue/checkbox";
import MultiSelect from "primevue/multiselect";
import { createDynamicStore } from "@/stores/useDynamicStore";
import {
    useResourceQuery,
    useSubmitResourceMutation,
    useUpdateResourceMutation,
} from "@/composables/useResourceQuery";
import { CONSENT_FORM_SIDEBAR_MODES } from "@/constants/sidebarModes";

/* --------------------- Store Setup --------------------- */
const useStore = createDynamicStore("consentForm", {
    id: null,
    title: "",
    mentorship_program_id: "",
    from_date: "",
    to_date: "",
    selected_classes: [],
    selected_students: [],
});
const store = useStore();
const form = store.form;
const selectAllClasses = ref(false);
const selectAllStudents = ref(false);
const selectedClasses = ref([]);
const selectedStudents = ref([]);
const classSelectKey = ref(0);
const studentSelectKey = ref(0);

/* --------------------- Utility & Constants --------------------- */
const toast = useToast();
const key = "consentForms";
const endpoint = "/api/consent-forms";


const mentorshipPrograms = ref([]);
const classOptions = ref([]);
const studentOptions = ref([]);

const mentorshipQueryKey = "mentorshipPrograms";
const mentorshipEndpoint = "/api/mentorship-programs";
const classQueryKey = "mentorshipClasses";
const classEndpoint = "/api/mentorship-classes/options";
const studentQueryKey = "consentFormStudents";
const studentEndpoint = "/api/mentorship-classes/students";
/* --------------------- Mutations --------------------- */
const { mutate: submitMutate } = useSubmitResourceMutation({
    url: endpoint,
    store,
    toast,
    key,
    match: CONSENT_FORM_SIDEBAR_MODES.CREATE.urlMatch,
});

const mentorshipQueryParams = computed(() => ({
    page: 1,
    per_page: 100,
}));

const { data: mentorshipData, isLoading: loadingPrograms, refetch: refetchPrograms } = useResourceQuery({
    key: mentorshipQueryKey,
    url: mentorshipEndpoint,
    queryParams: mentorshipQueryParams,
});

watch(
    () => mentorshipData.value,
    (newVal) => {
        if (newVal?.data) {
            mentorshipPrograms.value = newVal.data;
        }
    },
    { immediate: true }
);

const { data: classData, isLoading: loadingClasses } = useResourceQuery({
    key: classQueryKey,
    url: classEndpoint,
});

watch(
    () => classData.value,
    (newVal) => {
        const values = Array.isArray(newVal?.data) ? newVal.data : [];
        classOptions.value = values.map((item) => ({
            label: item.label,
            value: item.value,
        }));

        if (selectAllClasses.value) {
            selectedClasses.value = classOptions.value.map((item) => item.value);
            store.form.selected_classes = [...selectedClasses.value];
        }
    },
    { immediate: true }
);

const selectedClassesCsv = computed(() => {
    if (selectAllClasses.value) {
        return classOptions.value.map((item) => item.value).join(",");
    }

    return Array.isArray(selectedClasses.value)
        ? selectedClasses.value.join(",")
        : "";
});

const hasSelectedClasses = computed(
    () =>
        selectAllClasses.value ||
        (Array.isArray(selectedClasses.value) &&
            selectedClasses.value.length > 0)
);

const selectedClassCount = computed(() =>
    Array.isArray(selectedClasses.value)
        ? selectedClasses.value.length
        : 0
);

const selectedStudentCount = computed(() =>
    Array.isArray(selectedStudents.value)
        ? selectedStudents.value.length
        : 0
);

const studentDropdownDisabled = computed(
    () => !hasSelectedClasses.value
);

const classHelperText = computed(() => {
    if (loadingClasses.value) return "Loading classes...";
    if (classOptions.value.length === 0) return "No classes found.";
    if (selectedClassCount.value === 0) return "Choose one or more classes to load students.";

    return `${selectedClassCount.value} of ${classOptions.value.length} classes selected.`;
});

const studentHelperText = computed(() => {
    if (!hasSelectedClasses.value) return "Select a class first.";
    if (loadingStudents.value) return "Loading students...";
    if (studentOptions.value.length === 0) return "No students found for selected class.";
    if (selectedStudentCount.value === 0) return `${studentOptions.value.length} students available.`;

    return `${selectedStudentCount.value} of ${studentOptions.value.length} students selected.`;
});

const studentQueryParams = computed(() => ({
    classes: selectedClassesCsv.value,
}));

const {
    data: studentData,
    isLoading: loadingStudents,
    refetch: refetchStudents,
} = useResourceQuery({
    key: computed(() => [studentQueryKey, selectedClassesCsv.value]),
    url: studentEndpoint,
    queryParams: studentQueryParams,
    enabled: hasSelectedClasses,
});

watch(
    () => studentData.value,
    (newVal) => {
        const values = Array.isArray(newVal?.data) ? newVal.data : [];
        studentOptions.value = values.map((student) => ({
            label:
                student.student_id && student.student_name
                    ? `${String(student.student_id)} - ${student.student_name}`
                    : String(
                          student.student_id ??
                              student.value ??
                              student.label ??
                              ""
                      ),
            value: String(student.value ?? student.student_id ?? ""),
        }));
    },
    { immediate: true }
);

watch(selectAllClasses, (isChecked) => {
    if (isChecked) {
        selectedClasses.value = classOptions.value.map((item) => item.value);
        store.form.selected_classes = [...selectedClasses.value];
    }
});

const resetFormArray = (field) => {
    if (Array.isArray(store.form[field])) {
        store.form[field].splice(0);
    }

    store.form[field] = [];
};

const clearClasses = async () => {
    selectAllClasses.value = false;
    selectAllStudents.value = false;
    selectedClasses.value = [];
    selectedStudents.value = [];
    resetFormArray("selected_classes");
    resetFormArray("selected_students");
    studentOptions.value = [];
    classSelectKey.value += 1;
    studentSelectKey.value += 1;

    await nextTick();
    selectedClasses.value = [];
    selectedStudents.value = [];
    resetFormArray("selected_classes");
    resetFormArray("selected_students");
};

const clearStudents = async () => {
    selectAllStudents.value = false;
    selectedStudents.value = [];
    resetFormArray("selected_students");
    studentSelectKey.value += 1;

    await nextTick();
    selectedStudents.value = [];
    resetFormArray("selected_students");
};

const normalizeSelectedValues = (values) =>
    Array.isArray(values) ? values.map((value) => String(value)) : [];

const handleClassesChange = (value) => {
    const normalizedClasses = normalizeSelectedValues(
        value ?? []
    );
    selectedClasses.value = normalizedClasses;
    selectedStudents.value = [];
    store.form.selected_classes = [...normalizedClasses];
    store.form.selected_students = [];
    studentSelectKey.value += 1;
    selectAllClasses.value = normalizedClasses.length === classOptions.value.length;
    selectAllStudents.value = false;
};

const handleStudentsChange = (value) => {
    const normalizedStudents = normalizeSelectedValues(
        value ?? []
    );
    selectedStudents.value = normalizedStudents;
    store.form.selected_students = [...normalizedStudents];
    selectAllStudents.value = normalizedStudents.length === studentOptions.value.length;
};

watch(
    () => selectedClasses.value,
    async (classes) => {
        if (!Array.isArray(classes) || classes.length === 0) {
            selectedStudents.value = [];
            store.form.selected_classes = [];
            store.form.selected_students = [];
            studentOptions.value = [];
            selectAllStudents.value = false;
            return;
        }

        store.form.selected_classes = [...classes];

        if (
            !selectAllClasses.value &&
            classes.length !== classOptions.value.length
        ) {
            selectAllClasses.value = false;
        }

        await nextTick();
        refetchStudents();
    },
    { deep: true }
);

watch(selectAllStudents, (isChecked) => {
    if (isChecked) {
        selectedStudents.value = studentOptions.value.map((item) => String(item.value));
        store.form.selected_students = [...selectedStudents.value];
    }
});

watch(
    () => studentOptions.value,
    (options) => {
        const optionIds = options.map((item) => item.value);
        if (!selectAllStudents.value) {
            selectedStudents.value = (selectedStudents.value || [])
                .map((id) => String(id))
                .filter((id) => optionIds.includes(id));
            store.form.selected_students = [...selectedStudents.value];
            return;
        }

        selectedStudents.value = optionIds;
        store.form.selected_students = [...selectedStudents.value];
    },
    { deep: true }
);

watch(
    () => store.sidebarVisible,
    (visible) => {
        if (visible) {
            selectAllClasses.value = false;
            selectAllStudents.value = false;
            selectedClasses.value = normalizeSelectedValues(store.form.selected_classes);
            selectedStudents.value = normalizeSelectedValues(store.form.selected_students);
        }
    },
    { immediate: true }
);

const { mutate: updateMutate } = useUpdateResourceMutation({
    url: endpoint,
    store,
    toast,
    key,
    match: CONSENT_FORM_SIDEBAR_MODES.EDIT.urlMatch,
});

/* --------------------- Form Submit Handler --------------------- */
const submitForm = () => {
    store.form.selected_classes = normalizeSelectedValues(selectedClasses.value);
    store.form.selected_students = normalizeSelectedValues(selectedStudents.value);

    if (store.editMode) {
        updateMutate({ id: store.form.id, form: store.form });
    } else {
        submitMutate();
    }
};
</script>

<style scoped>
.selection-action-button {
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
    border: 1px solid #ead6d4;
    color: #8b2621;
    background: #fff7f6;
    border-radius: 999px;
    padding: 0.35rem 0.75rem;
    font-weight: 600;
    line-height: 1;
    cursor: pointer;
    transition:
        background 0.15s ease,
        border-color 0.15s ease,
        color 0.15s ease,
        transform 0.15s ease;
}

.selection-action-button:not(:disabled):hover {
    border-color: #8b2621;
    background: #8b2621;
    color: #ffffff;
    transform: translateY(-1px);
}

.selection-action-button:disabled {
    opacity: 0.45;
    cursor: not-allowed;
}
</style>
