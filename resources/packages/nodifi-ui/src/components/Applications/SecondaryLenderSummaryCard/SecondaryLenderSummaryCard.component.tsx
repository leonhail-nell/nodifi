import { KeyValue, LayoutGrid, LayoutGridItem, Logo, StyledCard } from '@/components';
import { LenderLogosFromSlug } from '@/constants';
import Edit from '@mui/icons-material/Edit';
import { Button, Divider, Stack, Typography } from '@mui/material';
import { useMemo } from 'react';

type SecondaryLenderSummaryCardProps = {
  onEdit?: () => void;
  lenderDetails?: App.Enablement.Data.Responses.BidSecondaryLenderData;
  bidSent?: boolean;
};

export const SecondaryLenderSummaryCard = ({ onEdit, lenderDetails, bidSent }: SecondaryLenderSummaryCardProps) => {
  const lenderLogo = useMemo(() => LenderLogosFromSlug[lenderDetails?.lender?.slug ?? ''], [lenderDetails]);

  return (
    <StyledCard sx={(theme) => ({ backgroundColor: theme.palette.grey[50], maxWidth: 350 })}>
      <Stack spacing={2}>
        <Stack direction={'row'} alignItems={'center'} justifyContent={'space-between'}>
          <Typography variant={'h6'}>Secondary Lender</Typography>

          {!bidSent && (
            <Button variant={'text'} color={'info'} startIcon={<Edit fontSize={'small'} />} onClick={onEdit}>
              Edit
            </Button>
          )}
        </Stack>

        <LayoutGrid container spacing={2} breakPoints={{ xs: 6 }}>
          {lenderLogo && (
            <LayoutGridItem
              direction={'row'}
              justifyContent={'flex-start'}
              alignItems={'center'}
              height={'100%'}
              breakPoints={{ xs: 12 }}
            >
              <Logo src={lenderLogo} alt={'Secondary Lender Logo'} maxHeight={42} maxWidth={120} />
            </LayoutGridItem>
          )}

          <KeyValue keyText={'Lender'} valueText={lenderDetails?.lender?.name} />

          <KeyValue keyText={'Monthly Fee'} valueText={lenderDetails?.monthlyAccountKeepingFee?.currency} />

          <KeyValue keyText={'Monthly Payment'} valueText={lenderDetails?.monthlyRepayment?.currency} />
        </LayoutGrid>

        <Divider />

        <Stack spacing={1}>
          <KeyValue
            direction={'row'}
            alignItems={'center'}
            justifyContent={'space-between'}
            keyText={'Loan Term'}
            valueText={lenderDetails?.loanTerm}
          />

          <KeyValue
            direction={'row'}
            alignItems={'center'}
            justifyContent={'space-between'}
            keyText={'Payment Terms'}
            valueText={lenderDetails?.paymentTerms}
          />

          <KeyValue
            direction={'row'}
            alignItems={'center'}
            justifyContent={'space-between'}
            keyText={'Balloon'}
            valueText={lenderDetails?.balloon?.currency}
          />

          <KeyValue
            direction={'row'}
            alignItems={'center'}
            justifyContent={'space-between'}
            keyText={'Base Rate'}
            valueText={lenderDetails?.baseRate}
          />

          <KeyValue
            direction={'row'}
            alignItems={'center'}
            justifyContent={'space-between'}
            keyText={'Brokerage Inc GST'}
            valueText={lenderDetails?.brokerageIncGst?.currency}
          />

          <KeyValue
            direction={'row'}
            alignItems={'center'}
            justifyContent={'space-between'}
            keyText={'Origination Fee'}
            valueText={lenderDetails?.originationFee?.currency}
          />

          <Typography variant={'small'}>
            <b>Bank Fees</b>
          </Typography>

          <KeyValue
            direction={'row'}
            alignItems={'center'}
            justifyContent={'space-between'}
            keyText={'Establishment Fee'}
            valueText={lenderDetails?.establishmentFee?.currency}
          />

          <KeyValue
            direction={'row'}
            alignItems={'center'}
            justifyContent={'space-between'}
            keyText={'Risk Fee'}
            valueText={lenderDetails?.riskFee?.currency}
          />

          <KeyValue
            direction={'row'}
            alignItems={'center'}
            justifyContent={'space-between'}
            keyText={'PPSR Fee'}
            valueText={lenderDetails?.ppsrFee?.currency}
          />
        </Stack>
      </Stack>
    </StyledCard>
  );
};
