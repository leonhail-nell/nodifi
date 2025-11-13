export {
  registerAuthInstance,
  getAuthInstance,
  waitForAuthInstance,
} from "./core/init";
export { AuthProvider, useAuth } from "./providers/AuthProvider";
export { useAuthClient } from "./hooks/useAuthClient";
export { getAccessToken } from "./utils/getAccessToken";
export { ProtectedRoute } from "./utils/ProtectedRoute";
export {
  storeRedirectPath,
  getAndClearRedirectPath,
  navigateToRedirectOrFallback,
} from "./utils/redirectHelpers";
export * from "./types";
