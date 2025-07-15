import { clientApi } from '@nodifi/client-api';
import { LoaderFunctionArgs, redirect } from 'react-router-dom';
import { paths } from '../paths';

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
