import { ErrorOutlined } from '@mui/icons-material';
import { Stack, Typography } from '@mui/material';
import { AxiosError } from 'axios';
import { useCallback } from 'react';
import { ErrorResponse, useNavigate, useRouteError } from 'react-router-dom';
import { NavigationBack } from '../NavigationBack';
import { PageContainer, PageContent } from '../Page';

export const ErrorBoundary = () => {
  const error = useRouteError();
  const navigate = useNavigate();

  const getErrorMessage = useCallback(() => {
    const { code, status } = error as ErrorResponse & AxiosError;

    switch (code || status) {
      case 401:
        return "You're not authorized to view this page!";
      case 503:
        return 'Looks like our API is down! Please try again later.';
      case 418:
        return "I'm a teapot!";
      case 404:
      default:
        return "This page doesn't exist!";
    }
  }, [error]);

  return (
    <PageContainer size="lg">
      <PageContent justifyContent={'center'}>
        <Stack spacing={4} justifyContent={'center'} alignItems={'center'}>
          <ErrorOutlined fontSize={'large'} color={'primary'} />
          <Typography variant="h4">{getErrorMessage()}</Typography>
          <NavigationBack label="Go Back" buttonProps={{ onClick: () => navigate('../', { relative: 'path' }) }} />
        </Stack>
      </PageContent>
    </PageContainer>
  );
};
