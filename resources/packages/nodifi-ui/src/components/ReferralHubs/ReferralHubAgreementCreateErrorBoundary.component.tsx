import { NavigationBack, PageContainer, PageContent } from '@/components';
import { HTTP_STATUS } from '@/constants';
import { ErrorOutlined } from '@mui/icons-material';
import { Stack, Typography } from '@mui/material';
import { AxiosError } from 'axios';
import { useNavigate, useRouteError } from 'react-router-dom';

export const ReferralHubAgreementCreateErrorBoundary = () => {
  const navigate = useNavigate();
  const error = useRouteError() as AxiosError;

  if (error.status === HTTP_STATUS.UNPROCESSABLE_ENTITY) {
    return (
      <PageContainer size="lg">
        <PageContent justifyContent={'center'}>
          <Stack spacing={4} justifyContent={'center'} alignItems={'center'}>
            <ErrorOutlined fontSize={'large'} color={'error'} />
            <Typography variant="h4">An error has occurred.</Typography>
            <Typography padding={1}>
              Not enough data is available to generate an agreement. Please contact your support representative for
              further investigation.
            </Typography>
            <NavigationBack label="Back to Marketplace" buttonProps={{ onClick: () => navigate('../../') }} />
          </Stack>
        </PageContent>
      </PageContainer>
    );
  }

  throw error;
};
