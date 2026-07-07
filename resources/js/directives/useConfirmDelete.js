// composables/useConfirmDelete.js
import { useConfirm } from "primevue/useconfirm";

export function useConfirmDelete() {
    const confirm = useConfirm();

    const confirmDelete = (
        event,
        onConfirm,
        message = "Are you sure you want to delete this record?"
    ) => {
        confirm.require({
            target: event?.currentTarget,
            message,
            header: "Confirmation",
            icon: "pi pi-exclamation-triangle",
            acceptLabel: "Yes",
            rejectLabel: "No",
            acceptClass: "p-button-danger p-button-sm",
            rejectClass: "p-button-secondary p-button-outlined p-button-sm",
            accept: onConfirm,
            // no reject callback needed
        });
    };

    return {
        confirmDelete,
    };
}
