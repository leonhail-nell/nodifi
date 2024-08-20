import { NavigationBack, PageContainer, PageContent } from '@/components';
import { isApplicationError } from '@/utils';
import { Stack, Typography } from '@mui/material';
import { useCallback } from 'react';
import { isRouteErrorResponse, useNavigate, useRouteError } from 'react-router-dom';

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

    return;
  }, []);

  const getErrorMessage = useCallback((error: unknown) => {
    if (isApplicationError(error)) {
      return error.message;
    }

    if (isRouteErrorResponse(error)) {
      switch (error.status) {
        case 401:
          return "You're not authorized to view this page!";
        case 503:
          return 'Looks like our API is down! Please try again later.';
        case 418:
          return "I'm a teapot!";
        default:
          return "This page doesn't exist.";
      }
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
