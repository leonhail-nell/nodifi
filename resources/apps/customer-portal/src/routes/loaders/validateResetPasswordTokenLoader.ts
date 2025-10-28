import { clientApi } from '@nodifi/client-api';
import { customerPortalPaths as paths } from '@nodifi/paths/apps/customer-portal.paths';
import { LoaderFunctionArgs, redirect } from 'react-router-dom';

export const validateResetPasswordTokenLoader = async ({ params, request }: LoaderFunctionArgs) => {
  const { token } = params;
  const url = new URL(request.url);
  const email = url.searchParams.get('email');

  if (!token || !email) {
    return redirect(paths.login.href());
  }

  try {
    await clientApi.post('reset-password/validate-token', {
      token,
      email,
    });
    return null;
  } catch {
    return redirect(paths.login.href());
  }
};
