import axios from "axios";
import { AuthConfig } from "../types/auth.types";

export const getAuthConfig = (): AuthConfig => {
  return {
    authUrl: window.appConfig.authUrl,
    csrfCookieRoute: `${window.appConfig.authUrl}/sanctum/csrf-cookie`,
    signInRoute: `${window.appConfig.authUrl}/login`,
    signOutRoute: `${window.appConfig.authUrl}/logout`,
    userObjectRoute: `${window.appConfig.authUrl}/users/current-user`,
    twoFactorChallengeRoute: `${window.appConfig.authUrl}/two-factor-challenge`,
    twoFactorQrCodeRoute: `${window.appConfig.authUrl}/two-factor-qr-code`,
    twoFactorConfirmRoute: `${window.appConfig.authUrl}/two-factor-confirm`,
    forgotPasswordRoute: `${window.appConfig.authUrl}/forgot-password`,
    axiosInstance: axios.create(),
    usernameKey: "",
  };
};
