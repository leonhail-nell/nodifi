import axios from "axios";
import { AuthConfig } from "../types/auth.types";

export const getAuthConfig = (): AuthConfig => {
  return {
    authUrl: window.appConfig.authUrl,
    csrfCookieRoute: `${window.appConfig.authUrl}/sanctum/csrf-cookie`,
    signInRoute: `${window.appConfig.authUrl}/login`,
    signOutRoute: `${window.appConfig.authUrl}/logout`,
    resetPasswordRoute: `${window.appConfig.authUrl}/reset-password`,
    userObjectRoute: `${window.appConfig.authUrl}/api/v2/users/current-user`,
    twoFactorChallengeRoute: `${window.appConfig.authUrl}/two-factor-challenge`,
    twoFactorQrCodeRoute: `${window.appConfig.authUrl}/api/v2/two-factor-setup`,
    twoFactorResendRoute: `${window.appConfig.authUrl}/api/v2/two-factor-resend`,
    twoFactorConfirmRoute: `${window.appConfig.authUrl}/two-factor-confirm`,
    forgotPasswordRoute: `${window.appConfig.authUrl}/forgot-password`,
    accountSetupRoute: `${window.appConfig.authUrl}/account-setup`,
    axiosInstance: axios.create({
      headers: {
        Accept: "application/json",
        "Content-Type": "application/json",
      },
    }),
    usernameKey: "",
  };
};
