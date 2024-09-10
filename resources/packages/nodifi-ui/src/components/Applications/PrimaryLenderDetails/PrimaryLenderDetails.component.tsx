import { KeyValue, LayoutGrid, LayoutGridItem, Logo } from '@/components';
import { LenderLogosFromSlug } from '@/constants';
import { booleanToYesNoString } from '@/utils';
import { Divider, Stack, Typography } from '@mui/material';
import { useMemo } from 'react';

export interface PrimaryLenderDetailsProps {
  loan: App.Data.Applications.LoanData;
}
export const PrimaryLenderDetails = ({ loan }: PrimaryLenderDetailsProps) => {
  const isSecured = useMemo(() => loan.loanType !== 'Unsecured', [loan.loanType]);
  const isPersonal = useMemo(() => !loan.financeForBusiness && !isSecured, [loan.financeForBusiness, isSecured]);

  return (
    <Stack spacing={2}>
      <Typography variant={'h5'}>Primary Lender</Typography>

      <LayoutGrid spacing={2} breakPoints={{ xs: 12, sm: 4, md: 3, lg: 2 }}>
        {loan.lender && (
          <Logo
            src={LenderLogosFromSlug[loan.lender.slug] ?? ''}
            alt={'Primary Lender Logo'}
            width={'100%'}
            maxWidth={100}
            height={'auto'}
          />
        )}

        <KeyValue keyText={'Lender'} valueText={loan.lender?.name} />

        <KeyValue keyText={'Required Amount'} valueText={loan.requiredLoanAmount.currency} />

        <KeyValue keyText={'Total Amount Financed'} valueText={loan.actualTotalAmountFinanced.currency} />

        <LayoutGridItem xs={12} sm={6} md={4}>
          <KeyValue keyText={'Regular Monthly Payment (inc AKF)'} valueText={loan.actualMonthlyPayments.currency} />
        </LayoutGridItem>
      </LayoutGrid>

      <Divider />

      <LayoutGrid spacing={2} breakPoints={{ xs: 12, sm: 4, md: 3, lg: 2 }}>
        <KeyValue keyText={'Lender Risk Tier'} valueText={loan.lender?.name} />

        <KeyValue keyText={'Loan Reference'} valueText={loan.lenderReference} />

        <KeyValue keyText={'Finance for Business Purposes'} valueText={booleanToYesNoString(loan.financeForBusiness)} />

        <KeyValue keyText={'Loan Product'} valueText={loan.saleType} />

        <KeyValue keyText={'Loan Type'} valueText={loan.loanType} />

        {isPersonal && <KeyValue keyText={'Personal Loan Reason'} valueText={loan.personalLoanReason} />}

        <KeyValue keyText={'Loan Term'} valueText={loan.actualTermMonths} />

        {isSecured && <KeyValue keyText={'Balloon'} valueText={loan.actualBalloon.currency} />}

        <KeyValue keyText={'Loan Rate'} valueText={loan.actualLenderRebate.currency} />

        <KeyValue keyText={'Base Rate'} valueText={loan.actualBaseRate} />

        <KeyValue keyText={'Brokerage Inc GST'} valueText={loan.actualBrokerCommission.currency} />

        <KeyValue keyText={'Brokerage Financed'} valueText={loan.actualBrokerFee.currency} />

        <KeyValue keyText={'Payment Frequency'} valueText={loan.actualPaymentFrequency} />

        {isSecured && <KeyValue keyText={'Payment Terms'} valueText={loan.actualPaymentTerms} />}

        <LayoutGridItem xs={12} sm={6} md={4}>
          <KeyValue keyText={'Monthly Account Keeping Fees (AKF)'} valueText={loan.actualAccountFee.currency} />
        </LayoutGridItem>
      </LayoutGrid>

      <Divider />

      <KeyValue keyText={'Total Commission'} valueText={loan.totalCommissions.currency} />
    </Stack>
  );
};
