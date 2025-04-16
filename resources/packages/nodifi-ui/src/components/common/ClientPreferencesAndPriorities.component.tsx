import EditOutlined from '@mui/icons-material/EditOutlined';
import WarningAmber from '@mui/icons-material/WarningAmber';
import { Alert, Button, Stack, Typography } from '@mui/material';
import { useCallback, useMemo } from 'react';
import { useNavigate } from 'react-router-dom';
import { KeyValue } from './KeyValue.component';
import { LayoutGrid } from './LayoutGrid/LayoutGrid';
import { LayoutGridItem } from './LayoutGrid/LayoutGridItem';

export const ClientPreferencesAndPriorities = ({
  clientPreferences,
  balloon,
  priorities,
  isSecured,
}: {
  clientPreferences?: App.Enablement.Data.Responses.ClientPreferencesData;
  priorities?: string;
  balloon?: string;
  isSecured?: boolean;
}) => {
  const navigate = useNavigate();

  const isInvalid = useMemo(() => {
    const splitPriorities = priorities?.split(',') || [];

    return (
      splitPriorities.length !== 5 ||
      !clientPreferences?.preferredLender ||
      !clientPreferences?.loanAmount ||
      !clientPreferences?.payment ||
      !clientPreferences?.term ||
      !clientPreferences?.paymentFrequency
    );
  }, [clientPreferences, priorities]);

  const handleClickEdit = useCallback(() => {
    navigate('../individual/preferences-and-priorities');
  }, [navigate]);

  return (
    <Stack spacing={2}>
      <Typography variant={'h3'}>Client Preferences and Priorities</Typography>

      <LayoutGrid container spacing={2} breakPoints={{ xs: 6, sm: 4, md: 3, lg: 2 }}>
        <KeyValue keyText={'Lender'} valueText={clientPreferences?.preferredLender} />

        <KeyValue keyText={'Loan Amount'} valueText={clientPreferences?.loanAmount.currency} />

        <KeyValue keyText={'Payment'} valueText={clientPreferences?.payment.currency} />

        <KeyValue keyText={'Term'} valueText={clientPreferences?.term} />

        <KeyValue keyText={'Payment Frequency'} valueText={clientPreferences?.paymentFrequency} />

        {isSecured && <KeyValue keyText={'Balloon'} valueText={balloon} />}

        <LayoutGridItem breakPoints={{ xs: 12 }}>
          <KeyValue keyText={'Priorities'} valueText={priorities} />
        </LayoutGridItem>
      </LayoutGrid>

      {isInvalid && (
        <Alert
          severity="warning"
          icon={<WarningAmber fontSize={'medium'} />}
          sx={{ width: '100%' }}
          action={
            <Button
              endIcon={<EditOutlined fontSize={'small'} />}
              variant={'text'}
              color={'inherit'}
              size={'small'}
              data-testid={'editClientPreferencesAndPriorities'}
              onClick={handleClickEdit}
            >
              Edit
            </Button>
          }
        >
          <Typography>Preferences and priorities are invalid, please complete these within the application.</Typography>
        </Alert>
      )}
    </Stack>
  );
};
