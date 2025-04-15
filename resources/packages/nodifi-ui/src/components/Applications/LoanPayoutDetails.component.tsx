import { Stack, Typography } from '@mui/material';
import { useMemo } from 'react';
import { useParams } from 'react-router-dom';
import { useGetPayoutDetails } from '../../hooks';
import { KeyValue } from '../common/KeyValue.component';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';

export const LoanPayoutDetails = () => {
  const { application } = useParams();
  const { data } = useGetPayoutDetails(application);

  const showPayoutDetails = useMemo(() => data && Object.values(data).some((value) => value), [data]);

  if (!showPayoutDetails) {
    return null;
  }

  return (
    <Stack spacing={2}>
      <Typography variant={'h5'}>Payout Details</Typography>
      <LayoutGrid spacing={2} breakPoints={{ xs: 6, sm: 4, md: 3, lg: 2 }}>
        <KeyValue keyText={'Quoted Amount'} valueText={data?.payoutQuote?.currency} />
        <KeyValue keyText={'Quote Expiry'} valueText={data?.payoutExpiry} />
        <KeyValue keyText={'Actual Amount'} valueText={data?.actualPayoutAmount?.currency} />
        <KeyValue keyText={'Actual Date'} valueText={data?.actualPayoutDate} />
      </LayoutGrid>
    </Stack>
  );
};
