import { createContext, FC, useContext, useEffect, useMemo } from "react";
import { useAuthClient } from "../hooks/useAuthClient";
import { AuthContextType, AuthProviderProps } from "../types/auth.types";
import { registerAuthInstance } from "../core/init";

export const AuthProvider: FC<AuthProviderProps> = ({
  checkOnInit = true,
  children,
  token,
}) => {
  const {
    user,
    authenticated,
    login,
    logout,
    isLoading,
    twoFactorChallenge,
    checkAuthentication,
    twoFactorGenerateQrCode,
    twoFactorVerifyCode,
    forgotPassword,
    getAccessToken,
    resetPassword,
    accountSetup,
    csrf,
  } = useAuthClient({
    checkOnInit,
    token,
  });

  const authContextValue: AuthContextType = useMemo(
    () => ({
      user,
      authenticated,
      login,
      logout,
      isLoading,
      twoFactorChallenge,
      checkAuthentication,
      twoFactorGenerateQrCode,
      twoFactorVerifyCode,
      forgotPassword,
      getAccessToken,
      resetPassword,
      accountSetup,
      csrf,
    }),
    [
      authenticated,
      checkAuthentication,
      forgotPassword,
      getAccessToken,
      isLoading,
      login,
      logout,
      twoFactorChallenge,
      twoFactorGenerateQrCode,
      twoFactorVerifyCode,
      user,
      resetPassword,
      accountSetup,
      csrf,
    ],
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

export const useAuth = () => {
  const context = useContext(AuthContext);

  if (context === undefined) {
    throw new Error("useAuth must be used within an AuthProvider");
  }

  return context;
};
