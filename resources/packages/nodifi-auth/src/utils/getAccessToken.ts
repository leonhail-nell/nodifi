import { getAuthInstance } from "../core/init";

export const getAccessToken = async (): Promise<string | null | undefined> => {
  try {
    const instance = getAuthInstance();

    if (instance && instance.getAccessToken) {
      return await instance.getAccessToken();
    }

    return null;
  } catch (error) {
    console.error("Failed to get access token: ", error);
    return null;
  }
};
