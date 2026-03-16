import { setDatadogUser } from "@nodifi/datadog";
import { TypeOfEnumsCrm } from "@nodifi/types";
import { useQueryClient } from "@tanstack/react-query";
import axios from "axios";
import { useCallback, useEffect, useRef, useState } from "react";
import { getAuthConfig } from "../utils/getAuthConfig";
import { storeRedirectPath } from "../utils/redirectHelpers";

type UseAuthClientProps = {
  checkOnInit: boolean;
  token?: string | null;
};

export const useAuthClient = ({
  checkOnInit = true,
  token,
}: UseAuthClientProps) => {
  const {
    csrfCookieRoute,
    signInRoute,
    signOutRoute,
    userObjectRoute,
    twoFactorChallengeRoute = "",
    twoFactorConfirmRoute = "",
    twoFactorQrCodeRoute = "",
    twoFactorResendRoute,
    forgotPasswordRoute,
    resetPasswordRoute,
    accountSetupRoute,
    axiosInstance,
    usernameKey,
  } = getAuthConfig();

  const [sanctumState, setSanctumState] = useState<{
    user?: App.Data.UserData;
    authenticated?: boolean;
    isLoading: boolean;
    crm?: TypeOfEnumsCrm;
  }>({
    user: undefined,
    authenticated: undefined,
    isLoading: true,
    crm: undefined,
  });
  const user = sanctumState.user;
  const authenticated = sanctumState.authenticated;
  const isLoading = sanctumState.isLoading;
  const crm = sanctumState.crm;
  const isInitialized = useRef(false);
  const queryClient = useQueryClient();

  const csrf = useCallback(() => {
    return axiosInstance.get(csrfCookieRoute);
  }, [csrfCookieRoute, axiosInstance]);

  const setUser = useCallback(
    (user: App.Data.UserData, authenticated: boolean = true) => {
      setSanctumState((prev) => ({
        ...prev,
        user,
        authenticated,
        crm: user.defaultGroup?.crm ?? undefined,
      }));
      setDatadogUser({ currentUser: user });
    },
    [],
  );

  const revalidate = useCallback(async (): Promise<
    false | App.Data.UserData
  > => {
    try {
      const { data } = await axiosInstance.get<
        unknown,
        { data: { user: App.Data.UserData } }
      >(userObjectRoute, {
        maxRedirects: 0,
        withCredentials: true,
      });

      setUser(data.user);

      return data.user;
    } catch (error) {
      if (axios.isAxiosError(error)) {
        if (error.response && error.response.status === 401) {
          // If there's a 401 error the user is not signed in.
          setSanctumState({
            user: undefined,
            authenticated: false,
            isLoading: false,
          });
          return false;
        }
      }

      throw error;
    }
  }, [userObjectRoute, axiosInstance, setUser]);

  const twoFactorGenerateQrCode =
    useCallback(async (): Promise<App.Actions.Fortify.Data.Responses.SetupTwoFactorAuthenticationData> => {
      const res =
        await axiosInstance.get<App.Actions.Fortify.Data.Responses.SetupTwoFactorAuthenticationData>(
          twoFactorQrCodeRoute,
          {
            withCredentials: true,
          },
        );

      return res.data;
    }, [twoFactorQrCodeRoute, axiosInstance]);

  const twoFactorResend = useCallback(
    async () =>
      await axiosInstance.post(twoFactorResendRoute, {
        withCredentials: true,
      }),
    [twoFactorResendRoute, axiosInstance],
  );

  const twoFactorVerifyCode = useCallback(
    async (code: string) => {
      await axiosInstance.post(
        twoFactorConfirmRoute,
        {
          code,
        },
        {
          withCredentials: true,
        },
      );

      await revalidate();
    },
    [twoFactorConfirmRoute, axiosInstance, revalidate],
  );

  const logout = useCallback(async () => {
    storeRedirectPath();

    try {
      await axiosInstance.post(signOutRoute, null, {
        withCredentials: true,
      });
    } catch (error) {
      console.warn("Logout API call failed: ", error);
    } finally {
      setSanctumState((prev) => ({
        ...prev,
        user: undefined,
        authenticated: false,
        isLoading: false,
      }));

      setDatadogUser({ currentUser: null });

      queryClient.clear();
    }
  }, [axiosInstance, signOutRoute, queryClient]);

  const twoFactorChallenge = useCallback(
    async ({
      code,
      recoveryCode,
    }: {
      code?: string;
      recoveryCode?: string;
    }): Promise<false | App.Data.UserData> => {
      await axiosInstance.post(
        twoFactorChallengeRoute,
        {
          code,
          recovery_code: recoveryCode,
        },
        {
          withCredentials: true,
        },
      );

      const user = await revalidate();

      return user;
    },
    [twoFactorChallengeRoute, axiosInstance, revalidate],
  );

  const login = useCallback(
    async (
      username: string,
      password: string,
      remember: boolean = true,
    ): Promise<{
      twoFactor: boolean;
      signedIn: boolean;
      twoFactorSetup: boolean;
      user?: false | App.Data.UserData;
    }> => {
      await csrf();

      const { data: signInData } = await axiosInstance.post(
        signInRoute,
        {
          [usernameKey || "email"]: username,
          password,
          remember: remember ? true : null,
        },
        {
          maxRedirects: 0,
          withCredentials: true,
          withXSRFToken: true,
        },
      );
      if (
        typeof signInData === "object" &&
        signInData.two_factor_setup === true
      ) {
        return {
          twoFactor: false,
          signedIn: false,
          twoFactorSetup: true,
        };
      }

      if (typeof signInData === "object" && signInData.two_factor === true) {
        return {
          twoFactor: true,
          signedIn: false,
          twoFactorSetup: false,
        };
      }

      const user = await revalidate();

      return {
        twoFactor: false,
        signedIn: true,
        user,
        twoFactorSetup: false,
      };
    },
    [signInRoute, usernameKey, csrf, axiosInstance, revalidate],
  );

  const forgotPassword = useCallback(
    async (email: string) => {
      await axiosInstance.post(
        forgotPasswordRoute,
        {
          email,
        },
        {
          withCredentials: true,
        },
      );
    },
    [forgotPasswordRoute, axiosInstance],
  );

  const resetPassword = useCallback(
    async (
      email: string,
      password: string,
      repeatPassword: string,
      token: string,
    ) => {
      const { data: resetPasswordData } = await axiosInstance.post(
        resetPasswordRoute,
        {
          email,
          password,
          password_confirmation: repeatPassword,
          token,
        },
        {
          withCredentials: true,
        },
      );

      if (
        typeof resetPasswordData === "object" &&
        resetPasswordData.two_factor_setup === true
      ) {
        return {
          twoFactor: false,
          signedIn: false,
          twoFactorSetup: true,
        };
      }

      if (
        typeof resetPasswordData === "object" &&
        resetPasswordData.two_factor === true
      ) {
        return {
          twoFactor: true,
          signedIn: false,
          twoFactorSetup: false,
        };
      }

      const user = await revalidate();

      return {
        twoFactor: false,
        signedIn: true,
        user,
        twoFactorSetup: false,
      };
    },
    [axiosInstance, resetPasswordRoute, revalidate],
  );

  const accountSetup = useCallback(
    async (
      email: string,
      password: string,
      repeatPassword: string,
      termsOfUse: boolean,
      token: string,
    ) => {
      const { data: accountSetupData } = await axiosInstance.post(
        accountSetupRoute,
        {
          email,
          password,
          password_confirmation: repeatPassword,
          token,
          termsOfUse,
        },
        {
          withCredentials: true,
        },
      );

      if (
        typeof accountSetupData === "object" &&
        accountSetupData.two_factor_setup === true
      ) {
        return {
          twoFactor: false,
          signedIn: false,
          twoFactorSetup: true,
        };
      }

      const user = await revalidate();

      return {
        twoFactor: false,
        signedIn: true,
        user,
        twoFactorSetup: false,
      };
    },
    [accountSetupRoute, axiosInstance, revalidate],
  );

  const checkAuthentication = useCallback(async (): Promise<boolean> => {
    if (authenticated === false) {
      return authenticated;
    }

    try {
      await revalidate();

      return true;
    } catch (error) {
      if (axios.isAxiosError(error)) {
        if (error.response && error.response.status === 401) {
          // If there's a 401 error the user is not signed in.
          setSanctumState({
            user: undefined,
            authenticated: false,
            isLoading: false,
          });

          return false;
        }
      }
      throw error;
    }
  }, [authenticated, revalidate]);

  const getAccessToken = useCallback(async () => {
    // TODO This is only used for backwards compat for Inertia
    if (window.inertiaToken) {
      return window.inertiaToken;
    }

    return null;
  }, []);

  useEffect(() => {
    const initAuth = async () => {
      if (isInitialized.current) {
        return;
      }

      if (checkOnInit) {
        isInitialized.current = true;

        await checkAuthentication();

        setSanctumState((prev) => ({ ...prev, isLoading: false }));
      } else {
        setSanctumState((prev) => ({ ...prev, isLoading: true }));
      }
    };

    if (token || token === "") {
      isInitialized.current = true;
      window.inertiaToken = token;
    } else {
      initAuth();
    }
  }, [checkAuthentication, checkOnInit, isLoading, token]);

  return {
    user,
    crm,
    authenticated,
    login,
    isLoading,
    twoFactorChallenge,
    logout,
    checkAuthentication,
    twoFactorGenerateQrCode,
    twoFactorVerifyCode,
    twoFactorResend,
    forgotPassword,
    getAccessToken,
    resetPassword,
    accountSetup,
    csrf,
  };
};
