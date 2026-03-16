import { createContext, FC, useContext, useLayoutEffect, useMemo } from "react";
import { registerAuthInstance } from "../core/init";
import { useAuthClient } from "../hooks/useAuthClient";
import { AuthContextType, AuthProviderProps } from "../types/auth.types";

export const AuthProvider: FC<AuthProviderProps> = ({
  checkOnInit = true,
  children,
  token,
}) => {
  const {
    user,
    crm,
    authenticated,
    login,
    logout,
    isLoading,
    twoFactorChallenge,
    checkAuthentication,
    twoFactorGenerateQrCode,
    twoFactorVerifyCode,
    twoFactorResend,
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
      crm,
      authenticated,
      login,
      logout,
      isLoading,
      twoFactorChallenge,
      checkAuthentication,
      twoFactorGenerateQrCode,
      twoFactorVerifyCode,
      twoFactorResend,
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
      twoFactorResend,
      user,
      crm,
      resetPassword,
      accountSetup,
      csrf,
    ],
  );

  useLayoutEffect(() => {
    registerAuthInstance(authContextValue);
  }, [authContextValue]);

  return (
    <AuthContext.Provider value={authContextValue}>
      {children}
    </AuthContext.Provider>
  );
};

const AuthContext = createContext<AuthContextType | undefined>(undefined);

export const useAuth = () => {
  const context = useContext(AuthContext);

  if (context === undefined) {
    throw new Error("useAuth must be used within an AuthProvider");
  }

  return context;
};
