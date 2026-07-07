// showToast.js
export function showToast(toast, response) {
    // Ensure toast object exists
    if (!toast || typeof toast.add !== 'function') {
        return;
    }

    // Handle axios response structure: response.data contains the API response
    // API response structure: { message: "...", status: true/false, data: {...} }
    const res = response?.data ? response.data : response;

    // Check if response has the expected structure
    if (!res) {
        return;
    }

    // Determine success/error
    // 1. Check explicit status field in the body
    // 2. If missing, check HTTP status code if it's an axios response
    // 3. Default to success if not explicitly false
    let isSuccess = true;
    if (res.status !== undefined) {
        isSuccess = res.status === true;
    } else if (response?.status !== undefined) {
        isSuccess = response.status >= 200 && response.status < 300;
    }

    const severity = isSuccess ? "success" : "error";
    const summary = isSuccess ? "Success" : "Error";
    const detail = res.message || (isSuccess ? "Operation successful" : "Something went wrong!");


    try {
        toast.add({
            severity: severity,
            summary: summary,
            detail: detail,
            life: 3000,
        });
    } catch (error) {
        // Silently fail if toast cannot be added
    }
}
