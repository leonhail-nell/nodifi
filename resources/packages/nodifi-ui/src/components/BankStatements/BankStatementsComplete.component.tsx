import { Box, Button, Stack, Typography } from '@mui/material';
import { customerPortalPaths as paths } from '@nodifi/paths/apps/customer-portal.paths';
import { Link } from 'react-router-dom';
import { usePlatformContext } from '../../providers';

export const BankStatementsComplete = ({
  application,
  completeDescription = 'Your statements have been retrieved successfully. You may close this window.',
}: {
  application?: string;
  completeDescription?: string;
}) => {
  const { isCustomerPortal } = usePlatformContext();

  return (
    <Stack height="100%" spacing={2} justifyContent={'flex-start'}>
      <Typography variant="h3">Thank You!</Typography>
      <Typography>{completeDescription}</Typography>

      {isCustomerPortal && !!application && (
        <Box display={'flex'} justifyContent={'start'}>
          <Button
            component={Link}
            to={paths.applications.application.href(application)}
            variant={'contained'}
            color={'primary'}
          >
            Back to application
          </Button>
        </Box>
      )}
    </Stack>
  );
};
