import { KeyValue, LayoutGrid, LayoutGridItem, Logo, StyledCard } from '@/components';
import { LenderLogosFromSlug } from '@/constants';
import { NodifiEnumValuesAppLoanType } from '@/types/enums';
import { itemExists } from '@/utils';
import { Edit } from '@mui/icons-material';
import { Button, Divider, Stack, Typography } from '@mui/material';
import { useMemo } from 'react';

export const LoanSummaryPanel = ({
  onEdit,
  lenderDetails,
}: {
  onEdit?: () => void;
  lenderDetails?: App.Enablement.Data.Responses.LenderDetailsData;
}) => {
  const lenderLogo = useMemo(() => LenderLogosFromSlug[lenderDetails?.lender?.slug ?? ''], [lenderDetails]);

  return (
    <StyledCard sx={(theme) => ({ backgroundColor: theme.palette.grey[50], maxWidth: 350 })}>
      <Stack spacing={2}>
        <Stack direction={'row'} alignItems={'center'} justifyContent={'space-between'}>
          <Typography variant={'h5'}>Primary Lender</Typography>

          <Button variant={'text'} color={'info'} startIcon={<Edit fontSize={'small'} />} onClick={onEdit}>
            Edit
          </Button>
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
              <Logo src={lenderLogo} alt={'Primary Lender Logo'} maxHeight={42} maxWidth={120} />
            </LayoutGridItem>
          )}

          <KeyValue keyText={'Lender'} valueText={lenderDetails?.lender?.name} />

          <KeyValue keyText={'Total Financed'} valueText={lenderDetails?.totalAmountFinanced.currency} />

          <KeyValue keyText={'Monthly Fee'} valueText={lenderDetails?.requiredAmount.currency} />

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

          {itemExists(
            [
              NodifiEnumValuesAppLoanType.CommercialAsset,
              NodifiEnumValuesAppLoanType.BusinessFunding,
              NodifiEnumValuesAppLoanType.ConsumerAsset,
              NodifiEnumValuesAppLoanType.PersonalLoan,
            ],
            lenderDetails?.loanType
          ) && (
            <KeyValue
              direction={'row'}
              alignItems={'center'}
              justifyContent={'space-between'}
              keyText={'Payment Terms'}
              valueText={lenderDetails?.paymentTerms}
            />
          )}

          {itemExists(
            [
              NodifiEnumValuesAppLoanType.CommercialAsset,
              NodifiEnumValuesAppLoanType.BusinessFunding,
              NodifiEnumValuesAppLoanType.ConsumerAsset,
              NodifiEnumValuesAppLoanType.PersonalLoan,
            ],
            lenderDetails?.loanType
          ) && (
            <KeyValue
              direction={'row'}
              alignItems={'center'}
              justifyContent={'space-between'}
              keyText={'Balloon'}
              valueText={lenderDetails?.balloon?.currency}
            />
          )}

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
            keyText={'Loan Rate'}
            valueText={lenderDetails?.loanRate}
          />

          <KeyValue
            direction={'row'}
            alignItems={'center'}
            justifyContent={'space-between'}
            keyText={'Payment Frequency'}
            valueText={lenderDetails?.paymentFrequency}
          />

          {/* TODO: no mapping on DTO yet */}
          <KeyValue
            direction={'row'}
            alignItems={'center'}
            justifyContent={'space-between'}
            keyText={'Brokerage Inc GST'}
            valueText={''}
          />

          <KeyValue
            direction={'row'}
            alignItems={'center'}
            justifyContent={'space-between'}
            keyText={'Origination Fee'}
            valueText={''}
          />

          <KeyValue
            direction={'row'}
            alignItems={'center'}
            justifyContent={'space-between'}
            keyText={'Origination Fee Financed'}
            valueText={''}
          />

          <KeyValue
            direction={'row'}
            alignItems={'center'}
            justifyContent={'space-between'}
            keyText={'Total Commission'}
            valueText={''}
          />

          <Typography variant={'small'}>
            <b>Bank Fees</b>
          </Typography>

          <KeyValue
            direction={'row'}
            alignItems={'center'}
            justifyContent={'space-between'}
            keyText={'Establishment Fee'}
            valueText={''}
          />

          <KeyValue
            direction={'row'}
            alignItems={'center'}
            justifyContent={'space-between'}
            keyText={'Establishment Fee Financed'}
            valueText={''}
          />

          <KeyValue
            direction={'row'}
            alignItems={'center'}
            justifyContent={'space-between'}
            keyText={'Risk Fee'}
            valueText={''}
          />

          <KeyValue
            direction={'row'}
            alignItems={'center'}
            justifyContent={'space-between'}
            keyText={'Risk Fee Financed'}
            valueText={''}
          />

          <KeyValue
            direction={'row'}
            alignItems={'center'}
            justifyContent={'space-between'}
            keyText={'PPSR Fee'}
            valueText={''}
          />

          <KeyValue
            direction={'row'}
            alignItems={'center'}
            justifyContent={'space-between'}
            keyText={'PPSR Fee Financed'}
            valueText={''}
          />

          <KeyValue
            direction={'row'}
            alignItems={'center'}
            justifyContent={'space-between'}
            keyText={'Total Bank Fees'}
            valueText={''}
          />
        </Stack>
      </Stack>
    </StyledCard>
  );
};
