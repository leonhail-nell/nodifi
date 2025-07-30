import { clientApi } from '@nodifi/client-api';
import { LoaderFunctionArgs, redirect } from 'react-router-dom';

interface ValidateResetPasswordTokenLoaderParams extends LoaderFunctionArgs {
  loginPath: string;
}

export const validateResetPasswordTokenLoader = async ({
  loginPath,
  params,
  request,
}: ValidateResetPasswordTokenLoaderParams) => {
  const { token } = params;
  const url = new URL(request.url);
  const email = url.searchParams.get('email');

  if (!token || !email) {
    return redirect(loginPath);
  }

  try {
    await clientApi.post('reset-password/validate-token', {
      token,
      email,
    });
    return null;
  } catch {
    return redirect(loginPath);
  }
};
