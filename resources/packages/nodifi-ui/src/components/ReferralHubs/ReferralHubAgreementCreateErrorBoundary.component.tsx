import ErrorOutlined from '@mui/icons-material/ErrorOutlined';
import { List, ListItem, Stack, Typography } from '@mui/material';
import { AxiosError } from 'axios';
import { startCase } from 'lodash';
import { useMemo } from 'react';
import { useNavigate, useRouteError } from 'react-router-dom';
import { HTTP_STATUS } from '../../constants';
import { ValidationErrorResponse } from '../../types';
import { NavigationBack } from '../common/Navigation/NavigationBack.component';
import { PageContainer } from '../common/Page/PageContainer.component';
import { PageContent } from '../common/Page/PageContent.component';

export const ReferralHubAgreementCreateErrorBoundary = () => {
  const navigate = useNavigate();
  const error = useRouteError() as AxiosError<ValidationErrorResponse>;

  const errors = useMemo(() => {
    return Object.entries(error?.response?.data.errors || {}).map(([field]) => startCase(field));
  }, [error?.response?.data.errors]);

  if (error.status === HTTP_STATUS.UNPROCESSABLE_ENTITY) {
    return (
      <PageContainer size="lg">
        <PageContent justifyContent={'center'}>
          <Stack spacing={4} justifyContent={'center'} alignItems={'center'}>
            <ErrorOutlined fontSize={'large'} color={'error'} />
            <Typography variant="h4">An error has occurred.</Typography>
            <Typography padding={1}>
              The following required data is unavailable so an agreement is unable to be generated. Please contact your
              support representative for further investigation:
            </Typography>
            {errors.length > 0 && (
              <List dense>
                {errors.map((field) => (
                  <ListItem key={field} sx={{ fontWeight: 400 }}>
                    {field}
                  </ListItem>
                ))}
              </List>
            )}
            <NavigationBack label="Back to Marketplace" buttonProps={{ onClick: () => navigate('../../') }} />
          </Stack>
        </PageContent>
      </PageContainer>
    );
  }

  throw error;
};
