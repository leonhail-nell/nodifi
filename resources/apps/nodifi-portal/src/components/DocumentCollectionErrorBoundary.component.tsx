import { Typography } from '@mui/material';
import { ClientExperienceBrandedMessage, ClientExperienceHeroLayout, PageTitleMeta } from '@nodifi/ui';
import { HttpStatusCode, isAxiosError } from 'axios';
import { useMemo } from 'react';
import { isRouteErrorResponse, useRouteError } from 'react-router-dom';

export const DocumentCollectionErrorBoundary = () => {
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
        <title>Document Collection</title>
      </PageTitleMeta>
      <ClientExperienceBrandedMessage logo={''} title={'Document Collection Request Not Found'}>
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
