import ErrorOutlined from '@mui/icons-material/ErrorOutlined';
import { Stack, Typography } from '@mui/material';
import { useCallback } from 'react';
import { isRouteErrorResponse, useNavigate, useRouteError } from 'react-router-dom';
import { NavigationBack } from './Navigation/NavigationBack.component';
import { PageContainer } from './Page/PageContainer.component';
import { PageContent } from './Page/PageContent.component';

export const ErrorBoundary = () => {
  const error = useRouteError();
  const navigate = useNavigate();

  const getErrorMessage = useCallback((error: unknown) => {
    if (isRouteErrorResponse(error)) {
      switch (error.status) {
        case 401:
          return "You're not authorized to view this page!";
        case 503:
          return 'Looks like our API is down! Please try again later.';
        case 418:
          return "I'm a teapot!";
        case 404:
        default:
          return "This page doesn't exist.";
      }
    }

    return "This page doesn't exist.";
  }, []);

  return (
    <PageContainer size="lg">
      <PageContent justifyContent={'center'}>
        <Stack spacing={4} justifyContent={'center'} alignItems={'center'}>
          <ErrorOutlined fontSize={'large'} color={'primary'} />
          <Typography variant="h4">{getErrorMessage(error)}</Typography>
          <NavigationBack label="Go Back" buttonProps={{ onClick: () => navigate(-1) }} />
        </Stack>
      </PageContent>
    </PageContainer>
  );
};
