import { Typography } from '@mui/material';
import { HttpStatusCode, isAxiosError } from 'axios';
import { useMemo } from 'react';
import { isRouteErrorResponse, useRouteError } from 'react-router-dom';
import { ClientExperienceBrandedMessage } from '../ClientExperience/ClientExperienceBrandedMessage.component';
import { ClientExperienceHeroLayout } from '../ClientExperience/ClientExperienceHeroLayout.component';
import { PageTitleMeta } from './Page/PageTitleMeta.component';

export const BankStatementErrorBoundary = () => {
  const error = useRouteError();

  const status = useMemo((): number => {
    if (isRouteErrorResponse(error)) {
      return error.status;
    }

    if (isAxiosError(error)) {
      return error.response?.status ?? 0;
    }

    return 0;
  }, [error]);

  return (
    <ClientExperienceHeroLayout>
      <PageTitleMeta showAppName={false}>
        <title>Bank Statements</title>
      </PageTitleMeta>
      <ClientExperienceBrandedMessage logo={''} title={'Bank Statement Request Not Found'}>
        {status === HttpStatusCode.NotFound ? (
          <Typography>The link you are trying to access is no longer available or is invalid.</Typography>
        ) : (
          <Typography>An unexpected error occured.</Typography>
        )}
        <Typography>Please contact your broker for assistance.</Typography>
      </ClientExperienceBrandedMessage>
    </ClientExperienceHeroLayout>
  );
};
