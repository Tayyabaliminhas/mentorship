// stores/useDynamicStore.js
import { defineStore } from "pinia";
import { Form } from "vform";

export function createDynamicStore(storeId, formFields, listKey = "items") {
    return defineStore(storeId, {
        state: () => ({
            modalVisible: false,
            sidebarVisible: false,
            editMode: false,
            actionText: "",
            staleTime: 10000,
            urlMatch: "exact",
            form: new Form(formFields),
            items: [],
        }),

        getters: listKey !== "items" ? {
            [listKey]: (state) => state.items,
        } : {},

        actions: {
            openSidebar(
                edit = false,
                data = null,
                urlMatch = null,
                staleTime = null,
                actionText = ""
            ) {
                this.editMode = edit;
                this.staleTime = staleTime;
                this.urlMatch = urlMatch;
                this.actionText = actionText;
                if (edit && data) {
                    this.form.fill(data);
                } else {
                    this.form.reset();
                }

                this.sidebarVisible = true;
            },

            closeSidebar() {
                this.sidebarVisible = false;

                setTimeout(() => {
                    this.form.reset();
                    this.editMode = false;
                }, 300);
            },

            openModal(
                edit = false,
                data = null,
                urlMatch = "exact",
                staleTime = 10000,
                actionText = ""
            ) {
                this.editMode = edit;
                this.staleTime = staleTime;
                this.urlMatch = urlMatch;
                this.actionText = actionText;
                if (edit && data) {
                    this.form.fill(data);
                } else {
                    this.form.reset();
                }

                this.modalVisible = true;
            },

            closeModal() {
                this.modalVisible = false;

                setTimeout(() => {
                    this.form.reset();
                    this.editMode = false;
                }, 300);
            },

            setList(data) {
                this.items = data;
            },

            reset() {
                this.form.reset();
                this.editMode = false;
            },
        },
    });
}
