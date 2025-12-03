export {
  getAuthInstance,
  registerAuthInstance,
  waitForAuthInstance,
} from "./core/init";
export { useAuthClient } from "./hooks/useAuthClient";
export { ensuresUnauthenticated } from "./middleware/EnsuresUnauthenticated";
export { AuthProvider, useAuth } from "./providers/AuthProvider";
export * from "./types";
export { getAccessToken } from "./utils/getAccessToken";
export { ProtectedRoute } from "./utils/ProtectedRoute";
export {
  getAndClearRedirectPath,
  navigateToRedirectOrFallback,
  storeRedirectPath,
} from "./utils/redirectHelpers";
