import { KeyValue, LayoutGrid, LayoutGridItem, Logo, StyledCard } from '@/components';
import { LenderLogosFromSlug } from '@/constants';
import { Edit } from '@mui/icons-material';
import { Button, Divider, Stack, Typography } from '@mui/material';
import { useMemo } from 'react';

export const LoanSummaryPanel = ({ onEdit, loan }: { onEdit?: () => void; loan?: App.Data.Applications.LoanData }) => {
  const lenderLogo = useMemo(() => {
    const defaultLogo = `${import.meta.env.VITE_S3_URL}/img/no-image.png`;

    if (loan?.lender?.slug) {
      return LenderLogosFromSlug[loan.lender.slug] ?? defaultLogo;
    }

    return defaultLogo;
  }, [loan]);

  return (
    <StyledCard sx={(theme) => ({ backgroundColor: theme.palette.grey[50] })}>
      <Stack spacing={2}>
        <Stack direction={'row'} alignItems={'center'} justifyContent={'space-between'}>
          <Typography variant={'h5'}>Primary Lender</Typography>
          <Button variant={'text'} color={'info'} startIcon={<Edit fontSize={'small'} />} onClick={onEdit}>
            Edit
          </Button>
        </Stack>

        <LayoutGrid container spacing={2} breakPoints={{ xs: 6 }}>
          <LayoutGridItem
            direction={'row'}
            justifyContent={'flex-start'}
            alignItems={'center'}
            height={'100%'}
            breakPoints={{ xs: 12 }}
          >
            <Logo src={lenderLogo} alt={'Primary Lender Logo'} maxHeight={42} maxWidth={160} />
          </LayoutGridItem>
          <KeyValue keyText={'Lender'} valueText={loan?.lender?.name} />
          <KeyValue keyText={'Total Financed'} valueText={loan?.requiredLoanAmount.currency} />
          <KeyValue keyText={'Monthly Fee'} valueText={loan?.actualAccountFee.currency} />
          <KeyValue keyText={'Monthly Payment'} valueText={loan?.actualMonthlyPayments.currency} />
        </LayoutGrid>

        <Divider />

        <Stack spacing={1}>
          <KeyValue
            direction={'row'}
            alignItems={'center'}
            justifyContent={'space-between'}
            keyText={'Loan Term'}
            valueText={loan?.actualTermMonths}
          />
          <KeyValue
            direction={'row'}
            alignItems={'center'}
            justifyContent={'space-between'}
            keyText={'Payment Terms'}
            valueText={loan?.actualPaymentTerms}
          />
          <KeyValue
            direction={'row'}
            alignItems={'center'}
            justifyContent={'space-between'}
            keyText={'Balloon'}
            valueText={loan?.actualBalloon.currency}
          />
          <KeyValue
            direction={'row'}
            alignItems={'center'}
            justifyContent={'space-between'}
            keyText={'Base Rate'}
            valueText={loan?.actualBaseRate}
          />
          <KeyValue
            direction={'row'}
            alignItems={'center'}
            justifyContent={'space-between'}
            keyText={'Loan Rate'}
            valueText={loan?.actualCustomerRate}
          />
          <KeyValue
            direction={'row'}
            alignItems={'center'}
            justifyContent={'space-between'}
            keyText={'Payment Frequency'}
            valueText={loan?.actualPaymentFrequency}
          />
          <KeyValue
            direction={'row'}
            alignItems={'center'}
            justifyContent={'space-between'}
            keyText={'Brokerage Inc GST'}
            valueText={loan?.actualBrokerFee.currency}
          />
          <KeyValue
            direction={'row'}
            alignItems={'center'}
            justifyContent={'space-between'}
            keyText={'Origination Fee'}
            valueText={loan?.originationFee.currency}
          />
          <KeyValue
            direction={'row'}
            alignItems={'center'}
            justifyContent={'space-between'}
            keyText={'Origination Fee Financed'}
            valueText={loan?.originationFeeFinanced ? 'Yes' : 'No'}
          />
          <KeyValue
            direction={'row'}
            alignItems={'center'}
            justifyContent={'space-between'}
            keyText={'Total Commission'}
            valueText={loan?.totalCommissions.currency}
          />

          <Typography variant={'small'}>
            <b>Bank Fees</b>
          </Typography>
          <KeyValue
            direction={'row'}
            alignItems={'center'}
            justifyContent={'space-between'}
            keyText={'Establishment Fee'}
            valueText={loan?.establishmentFee.currency}
          />
          <KeyValue
            direction={'row'}
            alignItems={'center'}
            justifyContent={'space-between'}
            keyText={'Establishment Fee Financed'}
            valueText={loan?.establishmentFee ? 'Yes' : 'No'}
          />
          <KeyValue
            direction={'row'}
            alignItems={'center'}
            justifyContent={'space-between'}
            keyText={'Risk Fee'}
            valueText={loan?.riskFee.currency}
          />
          <KeyValue
            direction={'row'}
            alignItems={'center'}
            justifyContent={'space-between'}
            keyText={'Risk Fee Financed'}
            valueText={loan?.riskFeeFinanced ? 'Yes' : 'No'}
          />
          <KeyValue
            direction={'row'}
            alignItems={'center'}
            justifyContent={'space-between'}
            keyText={'PPSR Fee'}
            valueText={loan?.ppsrFee.currency}
          />
          <KeyValue
            direction={'row'}
            alignItems={'center'}
            justifyContent={'space-between'}
            keyText={'PPSR Fee Financed'}
            valueText={loan?.ppsrFeeFinanced ? 'Yes' : 'No'}
          />
          <KeyValue
            direction={'row'}
            alignItems={'center'}
            justifyContent={'space-between'}
            keyText={'Total Bank Fees'}
            valueText={loan?.totalBankFees.currency}
          />
        </Stack>
      </Stack>
    </StyledCard>
  );
};
