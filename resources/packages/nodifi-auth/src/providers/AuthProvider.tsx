import {
  createContext,
  FC,
  ReactNode,
  useCallback,
  useContext,
  useEffect,
  useMemo,
} from "react";
import { registerAuthInstance } from "../core/init";
import { useAuthClient } from "../hooks/useAuthClient";
import { AuthContextType, AuthProviderProps } from "../types/auth.types";
import { getAuthConfig } from "../utils/getAuthConfig";

const NodifiAuthProvider: FC<{ token?: string; children: ReactNode }> = ({
  token,
  children,
}) => {
  const {
    isAuthenticated,
    isLoading,
    loginWithRedirect,
    logout: authLogout,
    getAccessTokenSilently,
    user,
    error,
  } = useAuthClient(token);

  useEffect(() => {
    if (error) {
      throw new Error(`Auth error: ${error.message}`);
    }
  }, [error]);

  const login = useCallback(async () => {
    await loginWithRedirect().catch((error) => console.error(error));
  }, [loginWithRedirect]);

  const logout = useCallback(() => {
    authLogout({
      logoutParams: {
        returnTo: window.location.origin,
      },
    });
  }, [authLogout]);

  const authContextValue: AuthContextType = useMemo(
    () => ({
      isAuthenticated,
      isLoading,
      login,
      logout,
      user,
      getAccessToken: getAccessTokenSilently,
    }),
    [isAuthenticated, isLoading, login, logout, user, getAccessTokenSilently],
  );

  useEffect(() => {
    registerAuthInstance(authContextValue);
  }, [authContextValue]);

  return (
    <AuthContext.Provider value={authContextValue}>
      {children}
    </AuthContext.Provider>
  );
};

export const AuthContext = createContext<AuthContextType | undefined>(
  undefined,
);

export const AuthProvider: FC<AuthProviderProps> = ({ token, children }) => {
  const { clientId, domain } = getAuthConfig();

  if (!domain || !clientId) {
    console.warn(
      "Auth0 configuration is incomplete. Please check your environment variables.",
    );
  }

  return <NodifiAuthProvider token={token}>{children}</NodifiAuthProvider>;
};

export const useAuth = () => {
  const context = useContext(AuthContext);

  if (context === undefined) {
    throw new Error("useAuth must be used within an AuthProvider");
  }

  return context;
};
