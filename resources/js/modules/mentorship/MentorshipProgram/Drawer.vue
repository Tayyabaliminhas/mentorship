<!-- Grade Drawer Component -->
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
                        store.editMode ? "Edit Grade" : "Create Grade"
                    }}
                </span>
            </div>
        </template>

        <!-- Grade Form -->
        <form @submit.prevent="submitForm">
            <!-- Name Field -->
            <div class="row">
                <div class="col-md-12 mt-2">
                    <div class="flex flex-column gap-2">
                        <label for="name">Mentorship Program Name</label>
                        <InputText
                            id="name"
                            v-model="store.form.name"
                            placeholder="Enter mentorship program name"
                        />
                        <small
                            class="text-danger"
                            v-if="store.form.errors.has('name')"
                        >
                            {{ store.form.errors.get("name") }}
                        </small>
                    </div>
                </div>
            </div>

            <!-- Description Field -->
            <div class="row">
                <div class="col-md-12 mt-2">
                    <div class="flex flex-column gap-2">
                        <label for="description">Description</label>
                        <Textarea
                            id="description"
                            v-model="store.form.description"
                            placeholder="Enter description"
                            rows="4"
                        />
                        <small
                            class="text-danger"
                            v-if="store.form.errors.has('description')"
                        >
                            {{ store.form.errors.get("description") }}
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
import { useToast } from "primevue/usetoast";
import Sidebar from "primevue/sidebar";
import Textarea from "primevue/textarea";
import { createDynamicStore } from "@/stores/useDynamicStore";
import {
    useSubmitResourceMutation,
    useUpdateResourceMutation,
} from "@/composables/useResourceQuery";
import { MENTOR_PROGRAM_SIDEBAR_MODES } from "@/constants/sidebarModes";

/* --------------------- Store Setup --------------------- */
const useStore = createDynamicStore("mentorshipProgram", {
    name: "",
    description: "",
});
const store = useStore();
const form = store.form;

/* --------------------- Utility & Constants --------------------- */
const toast = useToast();
const key = "mentorshipProgram";
const endpoint = "/api/mentorship-programs";

/* --------------------- Mutations --------------------- */
const { mutate: submitMutate } = useSubmitResourceMutation({
    url: endpoint,
    store,
    toast,
    key,
    match: MENTOR_PROGRAM_SIDEBAR_MODES.CREATE.urlMatch,
});

const { mutate: updateMutate } = useUpdateResourceMutation({
    url: endpoint,
    store,
    toast,
    key,
    match: MENTOR_PROGRAM_SIDEBAR_MODES.EDIT.urlMatch,
});

/* --------------------- Form Submit Handler --------------------- */
const submitForm = () => {
    if (store.editMode) {
        updateMutate({ id: store.form.id, form: store.form });
    } else {
        submitMutate();
    }
};
</script>
