import axios from "axios";
import { useCallback, useEffect, useRef, useState } from "react";
import pkceChallenge from "pkce-challenge";
import { TokenResponse } from "../types/auth.types";
import { getAuthConfig } from "../utils/getAuthConfig";
import {
  setStorage,
  getFromStorage,
  removeFromStorage,
} from "../utils/storageHelpers";

export const useAuthClient = (token?: string) => {
  const [isAuthenticated, setIsAuthenticated] = useState(false);
  const [isLoading, setIsLoading] = useState(true);
  const [user, setUser] = useState<App.Data.UserData | null>(null);
  const [error, setError] = useState<Error | null>(null);

  const {
    domain,
    clientId,
    redirectUri,
    responseType,
    scope,
    state,
    codeChallengeMethod,
    prompt,
  } = getAuthConfig();

  const isHandlingCallback = useRef(false);
  const isInitialized = useRef(false);

  const fetchUserInfo = useCallback(
    async (token: string) => {
      const response = await axios
        .get(`${domain}/api/v2/users/current-user`, {
          headers: {
            Authorization: `Bearer ${token}`,
          },
        })
        .catch((error) => console.error("Fetch user error: ", error));

      const userData = response?.data;

      setStorage("auth_user", JSON.stringify(userData));
      setUser(userData);
    },
    [domain],
  );

  const loginWithRedirect = useCallback(async () => {
    try {
      const challenge = await pkceChallenge();

      const authUrl = new URL(`${domain}/oauth/authorize`);
      authUrl.searchParams.append("client_id", clientId);
      authUrl.searchParams.append("redirect_uri", redirectUri);
      authUrl.searchParams.append("response_type", responseType);
      authUrl.searchParams.append("code_challenge", challenge.code_challenge);
      authUrl.searchParams.append("code_challenge_method", codeChallengeMethod);
      authUrl.searchParams.append("scope", scope);
      authUrl.searchParams.append("state", state);
      authUrl.searchParams.append("prompt", prompt);

      setStorage("auth_code_verifier", challenge.code_verifier);
      setStorage("auth_state", state);

      window.location.href = authUrl.toString();
    } catch (error) {
      setError(error instanceof Error ? error : new Error(String(error)));
    }
  }, [
    domain,
    clientId,
    prompt,
    redirectUri,
    responseType,
    scope,
    state,
    codeChallengeMethod,
  ]);

  const exchangeCodeForToken = useCallback(
    async (code: string) => {
      const codeVerifier = getFromStorage("auth_code_verifier");

      if (!codeVerifier) throw new Error("Code verifier not found");

      return await axios
        .post(
          `${domain}/oauth/token`,
          {
            grant_type: "authorization_code",
            client_id: clientId,
            code,
            code_verifier: codeVerifier,
            redirect_uri: redirectUri,
          },
          {
            headers: {
              "Content-Type": "application/json",
            },
          },
        )
        .then((response) => response.data)
        .catch((error) => console.error(error))
        .finally(() => removeFromStorage(["auth_code_verifier"]));
    },
    [domain, clientId, redirectUri],
  );

  const processTokenResponse = useCallback(
    async (tokenResponse: TokenResponse) => {
      const { access_token, refresh_token, expires_in, token_type } =
        tokenResponse;

      if (!access_token) throw new Error("Invalid token response");

      const expTime = Math.floor(Date.now() / 1000) + parseInt(expires_in, 10);

      setStorage("auth_access_token", access_token);
      setStorage("auth_token_type", token_type || "Bearer");
      setStorage("auth_expires_at", expTime.toString());

      if (refresh_token) {
        setStorage("auth_refresh_token", refresh_token);
      }

      setIsAuthenticated(true);

      await fetchUserInfo(access_token).catch((error) => console.error(error));
    },
    [fetchUserInfo],
  );

  const handleAuthCallback = useCallback(async () => {
    if (isHandlingCallback.current) {
      return;
    }

    isHandlingCallback.current = true;

    const query = new URLSearchParams(window.location.search);
    const code = query.get("code");
    const state = query.get("state");
    const error = query.get("error");
    const storedState = localStorage.getItem("auth_state");

    window.history.replaceState({}, document.title, window.location.pathname);

    if (error) {
      throw new Error(query.get("error_description") || "Authentication error");
    }

    if (!code) {
      isHandlingCallback.current = false;
      return;
    }

    if (state !== storedState) {
      throw new Error("Invalid state parameter");
    }

    const tokenResponse = await exchangeCodeForToken(code);

    removeFromStorage(["auth_state"]);

    await processTokenResponse(tokenResponse)
      .catch((error) => console.error(error))
      .finally(() => {
        setIsLoading(false);
        isHandlingCallback.current = false;
      });
    return null;
  }, [exchangeCodeForToken, processTokenResponse]);

  const refreshAccessToken = useCallback(async () => {
    const currentRefreshToken = getFromStorage("auth_refresh_token");

    if (!currentRefreshToken) {
      console.error("No refresh token available");
      await loginWithRedirect();
      return null;
    }

    await axios
      .post(
        `${domain}/oauth/token`,
        {
          grant_type: "refresh_token",
          client_id: clientId,
          refresh_token: currentRefreshToken,
          scope: scope,
        },
        { headers: { "Content-Type": "application/json" } },
      )
      .then((response) => {
        const { access_token, refresh_token, expires_in } = response.data;
        const newExpiresAt = Math.floor(Date.now() / 1000) + expires_in;

        setStorage("auth_access_token", access_token);
        setStorage("auth_expires_at", newExpiresAt.toString());

        const newRefreshToken = refresh_token || currentRefreshToken;
        setStorage("auth_refresh_token", newRefreshToken);

        return access_token;
      })
      .catch(async (error) => {
        console.error("Token refresh failed:", error);
        removeFromStorage([
          "auth_access_token",
          "auth_refresh_token",
          "auth_expires_at",
        ]);

        setIsAuthenticated(false);

        await loginWithRedirect();
        return null;
      });
  }, [clientId, domain, scope, loginWithRedirect]);

  const checkSession = useCallback(async () => {
    const storedToken = getFromStorage("auth_access_token");
    const storedRefreshToken = getFromStorage("auth_refresh_token");
    const storedExpiresAt = getFromStorage("auth_expires_at");
    const storedUser = getFromStorage("auth_user");

    if (storedUser) setUser(JSON.parse(storedUser) || null);

    return Promise.resolve()
      .then(async () => {
        if (!storedToken || !storedExpiresAt) return false;

        const now = Date.now();
        const expiresAt = getFromStorage("auth_expires_at");

        if (expiresAt && parseInt(expiresAt, 10) * 1000 > now) return true;

        if (storedRefreshToken) {
          await refreshAccessToken()
            .then((newToken) => !!newToken)
            .catch(() => false);
        }

        return false;
      })
      .then((isValid) => {
        setIsAuthenticated(isValid);

        if (!isValid) {
          return loginWithRedirect();
        }
      })
      .catch((error) => {
        setError(error instanceof Error ? error : new Error(String(error)));
        setIsAuthenticated(false);
        return loginWithRedirect();
      })
      .finally(() => setIsLoading(false));
  }, [refreshAccessToken, loginWithRedirect]);

  const logout = useCallback(
    ({ logoutParams = { returnTo: window.location.origin } }) => {
      removeFromStorage([
        "auth_access_token",
        "auth_token_type",
        "auth_expires_at",
        "auth_user",
        "auth_refresh_token",
        "auth_state",
        "auth_code_verifier",
      ]);
      setIsAuthenticated(false);
      setUser(null);

      window.location.href = `${domain}/logout?client_id=${clientId}&returnTo=${encodeURIComponent(logoutParams.returnTo)}`;
    },
    [domain, clientId],
  );

  const getAccessTokenSilently = useCallback(async () => {
    const now = Date.now();
    const accessToken = getFromStorage("auth_access_token");
    const expiresAt = getFromStorage("auth_expires_at");
    const currentRefreshToken = getFromStorage("auth_refresh_token");

    if (window.inertiaToken) {
      return window.inertiaToken;
    }

    if (expiresAt && parseInt(expiresAt, 10) * 1000 > now) {
      return accessToken;
    }

    if (currentRefreshToken) {
      try {
        const newToken = await refreshAccessToken();
        if (newToken) {
          return newToken;
        }
      } catch (error) {
        console.error("Silent token refresh failed:", error);
      }
    }
  }, [refreshAccessToken]);

  useEffect(() => {
    const initAuth = async () => {
      if (isHandlingCallback.current || isInitialized.current) {
        return;
      }

      isInitialized.current = true;

      if (window.location.search && window.location.search.includes("code=")) {
        await handleAuthCallback();
      } else {
        await checkSession();
      }
    };

    // TODO: this token logic should be removed when fully off of Inertia
    if (token || token === "") {
      setIsAuthenticated(true);
      setIsLoading(false);
      window.inertiaToken = token;
    } else {
      initAuth();
    }
  }, [handleAuthCallback, checkSession, isLoading, token]);

  return {
    isAuthenticated,
    isLoading,
    loginWithRedirect,
    logout,
    getAccessTokenSilently,
    user,
    error,
  };
};
