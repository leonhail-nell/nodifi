import { KeyValue, LayoutGrid, LayoutGridItem, Logo } from '@/components';
import { LenderLogosFromSlug } from '@/constants';
import { EnumsLenderSlug, EnumsReferralHubsReferralHubLoanType } from '@/types/enums';
import { booleanToYesNoString } from '@/utils';
import { Divider, Stack, Typography } from '@mui/material';
import { useMemo } from 'react';

export interface PrimaryLenderDetailsProps {
  isSecured: boolean;
  lenderDetails: App.Enablement.Data.Responses.LenderDetailsData;
}
export const PrimaryLenderDetails = ({ isSecured, lenderDetails }: PrimaryLenderDetailsProps) => {
  const showOtherLenderName = useMemo(
    () => lenderDetails.lender?.slug === EnumsLenderSlug.Other && lenderDetails.otherLenderName,
    [lenderDetails.lender?.slug, lenderDetails.otherLenderName]
  );

  return (
    <Stack spacing={2}>
      <Typography variant={'h5'}>Primary Lender</Typography>

      <LayoutGrid spacing={2} breakPoints={{ xs: 12, sm: 4, md: 3, lg: 2 }}>
        {lenderDetails.lender && (
          <Logo
            src={LenderLogosFromSlug[lenderDetails.lender.slug] ?? `${import.meta.env.VITE_S3_URL}/img/no-image.png`}
            alt={'Primary Lender Logo'}
            width={'100%'}
            maxWidth={100}
            height={'auto'}
          />
        )}

        {showOtherLenderName ? (
          <KeyValue keyText={'Lender'} valueText={lenderDetails.otherLenderName} />
        ) : (
          <KeyValue keyText={'Lender'} valueText={lenderDetails.lender?.name} />
        )}

        <KeyValue keyText={'Required Amount'} valueText={lenderDetails.requiredAmount?.currency} />

        <KeyValue keyText={'Total Amount Financed'} valueText={lenderDetails.totalAmountFinanced?.currency} />

        <LayoutGridItem xs={12} sm={6} md={4}>
          <KeyValue
            keyText={'Regular Monthly Payment (inc AKF)'}
            valueText={lenderDetails.monthlyRepayment?.currency}
          />
        </LayoutGridItem>
      </LayoutGrid>

      <Divider />

      <LayoutGrid spacing={2} breakPoints={{ xs: 12, sm: 4, md: 3, lg: 2 }}>
        {/* POST MVP => <KeyValue keyText={'Lender Risk Tier'} valueText={lenderDetails.lender?.name} /> */}

        <KeyValue keyText={'Loan Reference'} valueText={lenderDetails.loanReference} />

        <KeyValue
          keyText={'Finance for Business Purposes'}
          valueText={booleanToYesNoString(lenderDetails.financeForBusinessPurpose)}
        />

        <KeyValue keyText={'Loan Product'} valueText={lenderDetails.loanProduct} />

        <KeyValue keyText={'Loan Type'} valueText={lenderDetails.loanType} />

        {lenderDetails.loanType === EnumsReferralHubsReferralHubLoanType.PersonalLoan && (
          <KeyValue keyText={'Personal Loan Reason'} valueText={lenderDetails.personalLoanReason} />
        )}

        <KeyValue keyText={'Loan Term'} valueText={lenderDetails.loanTerm} />

        {isSecured && <KeyValue keyText={'Balloon'} valueText={lenderDetails.balloon?.currency} />}

        <KeyValue keyText={'Loan Rate'} valueText={lenderDetails.loanRate ? `${lenderDetails.loanRate} %` : null} />

        <KeyValue keyText={'Base Rate'} valueText={lenderDetails.baseRate ? `${lenderDetails.baseRate} %` : null} />

        <KeyValue keyText={'Brokerage Inc GST'} valueText={lenderDetails.brokerageIncGst?.currency} />

        <KeyValue keyText={'Brokerage Financed'} valueText={lenderDetails.brokerageFinanced?.currency} />

        <KeyValue keyText={'Payment Frequency'} valueText={lenderDetails.paymentFrequency} />

        {isSecured && <KeyValue keyText={'Payment Terms'} valueText={lenderDetails.paymentTerms} />}

        <LayoutGridItem xs={12} sm={6} md={4}>
          <KeyValue
            keyText={'Monthly Account Keeping Fees (AKF)'}
            valueText={lenderDetails.monthlyAccountKeepingFee?.currency}
          />
        </LayoutGridItem>
      </LayoutGrid>

      <Divider />

      <KeyValue keyText={'Total Commission'} valueText={lenderDetails.totalCommission?.currency} />
    </Stack>
  );
};
