import { Stack, Typography } from '@mui/material';
import { t } from '@nodifi/i18n';
import { isApplicationError } from '@nodifi/utils';
import { isAxiosError } from 'axios';
import { useCallback } from 'react';
import { isRouteErrorResponse, useNavigate, useRouteError } from 'react-router-dom';
import { NavigationBack } from './Navigation/NavigationBack.component';
import { PageContainer } from './Page/PageContainer.component';
import { PageContent } from './Page/PageContent.component';

export const ApplicationErrorBoundary = () => {
  const error = useRouteError();
  const navigate = useNavigate();

  const getStatus = useCallback((error: unknown) => {
    if (isApplicationError(error)) {
      return error.data.status;
    }

    if (isRouteErrorResponse(error)) {
      return error.status;
    }

    if (isAxiosError(error)) {
      return error.response?.status;
    }

    return;
  }, []);

  const getErrorMessage = useCallback((error: unknown) => {
    if (isApplicationError(error)) {
      return error.message;
    }

    if (isRouteErrorResponse(error)) {
      return t([`http:error.${error.status}`, 'http:error.unspecific']);
    }

    if (isAxiosError(error)) {
      return t([`http:error.${error.response?.status}`, 'http:error.unspecific']);
    }

    return "This page doesn't exist.";
  }, []);

  return (
    <PageContainer size="xs">
      <PageContent justifyContent={'center'}>
        <Stack spacing={4}>
          <Stack spacing={1} alignItems={'left'}>
            <Typography variant={'h1'}>Error {getStatus(error)}</Typography>

            <Typography>{getErrorMessage(error)}</Typography>

            <Typography>
              Please try again. If the problem persists please contact support to help with your issue.
            </Typography>
          </Stack>

          <NavigationBack label="Go Back" buttonProps={{ onClick: () => navigate(-1) }} />
        </Stack>
      </PageContent>
    </PageContainer>
  );
};
