import { nodifiPortalPaths as paths } from "@nodifi/paths/apps/nodifi-portal.paths";
import { redirect } from "react-router";
import { waitForAuthInstance } from "../core/init";

export async function ensuresUnauthenticated({
  request,
}: {
  request: Request;
}) {
  const authInstance = await waitForAuthInstance();

  if (
    authInstance &&
    authInstance.authenticated === true &&
    request.url.includes(paths.twoFactorConfirmRecoveryCodes.path) === false
  ) {
    // throwing to root path as each app will handle its own routing
    // from there to relevant authenticated entry page
    return redirect(paths.home.href());
  }
}
