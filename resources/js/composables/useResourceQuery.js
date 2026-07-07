// composables/useResourceQuery.js
import { useQuery, useMutation, useQueryClient } from "@tanstack/vue-query";
import { useRouter } from "vue-router"; // ✅ Import Vue Router
import { toValue, computed, nextTick } from "vue";
import axios from "axios";
import { showToast } from "@/utils";
import { useToast } from "primevue/usetoast";

export function useResourceQuery({
    key,
    url,
    store,
    queryParams = {},
    headers = {},
    ...options
}) {
    return useQuery({
        queryKey: computed(() => {
            const params = toValue(queryParams);
            const k = toValue(key);
            return Array.isArray(k) ? [...k, params] : [k, params];
        }),
        queryFn: async () => {
            const params = toValue(queryParams);
            const finalUrl = toValue(url);
            if (!finalUrl) return null;
            
            const res = await axios.get(finalUrl, { 
                params,
                headers: {
                    'Cache-Control': 'no-cache',
                    'Pragma': 'no-cache',
                    'Expires': '0',
                    ...headers
                }
            });
            if (store?.setList) store.setList(res.data);
            return res.data;
        },
        staleTime: 500,
        ...options,
    });
}

export function useSubmitResourceMutation({
    url,
    store,
    toast,
    key,
    redirectURL = "",
    drawerClose = true,
    urlMode = "",
    match = "exact",
    onSuccessCallback = null, // Optional callback for component-level actions
}) {
    const queryClient = useQueryClient();
    const router = useRouter(); // ✅ Initialize router
    const toastInstance = toast || useToast();

    return useMutation({
        mutationFn: async () => {
            return await store.form.post(url);
        },
        onSuccess: async (response) => {
            // Show toast first - this happens immediately
            // store.form.post() returns axios response object
            // The API response is in response.data: { message: "...", status: true, data: {...} }
            // Pass the full response to showToast, it will extract response.data internally
            if (toastInstance) {
                showToast(toastInstance, response);
            }

            // Invalidate queries
            if (match === "exact") {
                queryClient.invalidateQueries({
                    queryKey: [key],
                    exact: true,
                });
            } else {
                queryClient.invalidateQueries([key]);
            }

            // Wait for next tick to ensure toast renders before any navigation
            await nextTick();

            // ✅ Redirect to desired route (if provided)
            if (redirectURL) {
                router.push({
                    path: redirectURL,
                    query: { id: response?.data?.data?.id, mode: urlMode },
                });
            }

            // Execute optional callback for component-level actions (e.g., URL updates)
            if (onSuccessCallback && typeof onSuccessCallback === "function") {
                await nextTick(); // Additional tick to ensure toast is visible
                onSuccessCallback(response);
            }

            if (drawerClose) {
                store.closeSidebar?.();
            }
        },
        onError: (error) => {
            // Show toast for all errors, including 422 (validation)
            // This ensures the main "message" from backend is visible to user
            if (toastInstance) {
                showToast(toastInstance, error.response || { status: false, message: "Failed to create record" });
            }
        },
    });
}

export function useUpdateResourceMutation({
    url,
    store,
    toast,
    key,
    redirectURL = "",
    drawerClose = true,
    urlMode = "",
    onSuccessCallback = null, // Optional callback for component-level actions
    // match = "exact",
}) {
    const queryClient = useQueryClient();
    const router = useRouter();
    const toastInstance = toast || useToast();

    return useMutation({
        mutationFn: async ({ id, form }) => {
            // Use POST with _method=PUT to support multipart/form-data in PHP
            return await form.post(`${url}/${id}?_method=PUT`);
        },
        onSuccess: async (response) => {
            // Show toast first - this happens immediately
            // form.put() returns axios response object
            // The API response is in response.data: { message: "...", status: true, data: {...} }
            // Pass the full response to showToast, it will extract response.data internally
            if (toastInstance) {
                showToast(toastInstance, response);
            }

            // Invalidate queries
            queryClient.invalidateQueries([key]);

            // Wait for next tick to ensure toast renders before any navigation
            await nextTick();

            // ✅ Redirect to desired route (if provided)
            if (redirectURL) {
                router.push({
                    path: redirectURL,
                    query: { id: response?.data?.data?.id, mode: urlMode },
                });
            }

            // Execute optional callback for component-level actions (e.g., URL updates)
            if (onSuccessCallback && typeof onSuccessCallback === "function") {
                await nextTick(); // Additional tick to ensure toast is visible
                onSuccessCallback(response);
            }

            if (drawerClose && store?.closeSidebar) {
                store.closeSidebar();
            }
        },
        onError: (error) => {
            // Show toast for all errors, including 422 (validation)
            // This ensures the main "message" from backend is visible to user
            if (toastInstance) {
                showToast(toastInstance, error.response || { status: false, message: "Failed to update record" });
            }
        },
    });
}

export function useDeleteResourceMutation({ url, toast, key }) {
    const queryClient = useQueryClient();
    const toastInstance = toast || useToast();
    
    return useMutation({
        mutationFn: async (id) => {
            return await axios.delete(`${url}/${id}`);
        },
        onSuccess: (response) => {
            showToast(toastInstance, response);
            queryClient.invalidateQueries([key]);
        },
        onError: (error) => {
            // Error handling handled by showToast or component if needed
        },
    });
}

export function useRestoreResourceMutation({ url, toast, key }) {
    const queryClient = useQueryClient();
    const toastInstance = toast || useToast();
    
    return useMutation({
        mutationFn: async (id) => {
            return await axios.post(`${url}/${id}/restore`);
        },
        onSuccess: (response) => {
            showToast(toastInstance, response);
            queryClient.invalidateQueries([key]);
        },
        onError: (error) => {
            if (toastInstance) {
                toastInstance.add({
                    severity: "error",
                    summary: "Error",
                    detail: error.response?.data?.message || "Failed to restore record",
                    life: 3000,
                });
            }
        },
    });
}

export function useForceDeleteResourceMutation({ url, toast, key }) {
    const queryClient = useQueryClient();
    const toastInstance = toast || useToast();
    
    return useMutation({
        mutationFn: async (id) => {
            return await axios.delete(`${url}/${id}/force-delete`);
        },
        onSuccess: (response) => {
            showToast(toastInstance, response);
            queryClient.invalidateQueries([key]);
        },
        onError: (error) => {
            if (toastInstance) {
                toastInstance.add({
                    severity: "error",
                    summary: "Error",
                    detail: error.response?.data?.message || "Failed to delete permanently",
                    life: 3000,
                });
            }
        },
    });
}

export function useCustomPostMutation({ url, toast, key, onSuccessCallback }) {
    const queryClient = useQueryClient();
    const toastInstance = toast || useToast();
    
    return useMutation({
        mutationFn: async (data) => {
            const finalUrl = typeof url === 'function' ? url(data) : url;
            const payload = data?.form || data;
            return await axios.post(finalUrl, payload);
        },
        onSuccess: (response) => {
            if (toastInstance) showToast(toastInstance, response);
            if (key) queryClient.invalidateQueries([key]);
            if (onSuccessCallback) onSuccessCallback(response);
        },
        onError: (error) => {
            if (toastInstance) showToast(toastInstance, error.response);
        },
    });
}

export function useCustomGetMutation({ url, toast, key, onSuccessCallback }) {
    const queryClient = useQueryClient();
    const toastInstance = toast || useToast();
    
    return useMutation({
        mutationFn: async (data) => {
            const finalUrl = typeof url === 'function' ? url(data) : url;
            return await axios.get(finalUrl, { responseType: data?.responseType || 'json' });
        },
        onSuccess: (response) => {
            if (key) queryClient.invalidateQueries([key]);
            if (onSuccessCallback) onSuccessCallback(response);
        },
        onError: (error) => {
            if (toastInstance) showToast(toastInstance, error.response);
        },
    });
}

