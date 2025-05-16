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

  console.log({ authenticated, isLoading });

  if (isLoading) {
    return onLoading;
  }

  if (!authenticated) {
    return onUnAuthenticated;
  }

  return onAuthenticated;
};
