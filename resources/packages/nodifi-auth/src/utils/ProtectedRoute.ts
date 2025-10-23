import { ReactNode } from "react";
import { useAuth } from "../providers/AuthProvider";

type ProtectedRouteProps = {
  onLoading: ReactNode;
  onAuthenticated: ReactNode;
  onUnAuthenticated: ReactNode;
};

export const ProtectedRoute = ({
  onLoading,
  onAuthenticated,
  onUnAuthenticated,
}: ProtectedRouteProps) => {
  const { authenticated, isLoading } = useAuth();
  if (isLoading) {
    return onLoading;
  }

  if (!authenticated) {
    console.log(
      `User is not authenticated, redirecting to login from current path: ${window.location.pathname}`,
    );

    return onUnAuthenticated;
  }

  return onAuthenticated;
};
