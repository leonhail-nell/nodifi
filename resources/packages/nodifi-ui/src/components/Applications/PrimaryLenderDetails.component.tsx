import { Divider, Stack, Typography } from '@mui/material';
import { t } from '@nodifi/i18n';
import {
  EnablementEnumsBrokerageMethod,
  EnumsApplicationsProductType,
  EnumsFinancialMethod,
  EnumsLenderSlug,
  EnumsReferralHubsReferralHubLoanType,
  NodifiEnumValuesFrequency,
} from '@nodifi/types';
import { useMemo } from 'react';
import { useParams } from 'react-router-dom';
import { LenderLogosFromSlug } from '../../constants';
import { useGetLoanSpecificDetails } from '../../hooks';
import { booleanToYesNoString, formatNumber } from '../../utils';
import { KeyValue } from '../common/KeyValue.component';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';
import { LayoutGridItem } from '../common/LayoutGrid/LayoutGridItem';
import { Logo } from '../common/Logo.component';

export const PrimaryLenderDetails = () => {
  const { application } = useParams();
  const { data: loanDetails } = useGetLoanSpecificDetails(application, { useErrorBoundary: true });

  const showOtherLenderName = useMemo(
    () =>
      loanDetails?.lenderDetailsData.lender?.slug === EnumsLenderSlug.Other &&
      loanDetails?.lenderDetailsData.otherLenderName,
    [loanDetails?.lenderDetailsData.lender?.slug, loanDetails?.lenderDetailsData.otherLenderName]
  );

  const showIndividualRates = useMemo(
    () =>
      loanDetails?.productType === EnumsApplicationsProductType.ConsumerLoan ||
      loanDetails?.productType === EnumsApplicationsProductType.PersonalLoan,
    [loanDetails]
  );

  const showBusinessRates = useMemo(
    () =>
      loanDetails?.productType !== EnumsApplicationsProductType.ConsumerLoan &&
      loanDetails?.productType !== EnumsApplicationsProductType.PersonalLoan,
    [loanDetails]
  );

  const showBalloon = useMemo(
    () =>
      loanDetails?.productType !== EnumsApplicationsProductType.PersonalLoan &&
      loanDetails?.productType !== EnumsApplicationsProductType.BusinessFunding,
    [loanDetails]
  );

  const balloonText = useMemo(
    () =>
      `${loanDetails?.lenderDetailsData.balloon?.amount.currency} (${loanDetails?.lenderDetailsData.balloon?.percentage}%)`,
    [loanDetails?.lenderDetailsData.balloon]
  );

  const brokerageLabel = useMemo(
    () =>
      loanDetails?.lenderDetailsData.brokerageMethod === EnablementEnumsBrokerageMethod.IncGstDollar
        ? 'Brokerage Inc GST'
        : 'Brokerage Ex GST',
    [loanDetails]
  );

  const brokerageText = useMemo(() => {
    if (loanDetails?.lenderDetailsData.brokerageMethod === EnablementEnumsBrokerageMethod.IncGstDollar) {
      return loanDetails?.lenderDetailsData.brokerageIncGst?.method === EnumsFinancialMethod.Percentage
        ? `${loanDetails?.lenderDetailsData.brokerageIncGst?.percentage}%`
        : loanDetails?.lenderDetailsData.brokerageIncGst?.amount.currency;
    } else {
      return loanDetails?.lenderDetailsData.brokerageExGst?.method === EnumsFinancialMethod.Percentage
        ? `${loanDetails?.lenderDetailsData.brokerageExGst?.percentage}%`
        : loanDetails?.lenderDetailsData.brokerageExGst?.amount.currency;
    }
  }, [loanDetails]);

  return (
    <Stack spacing={2}>
      <Typography variant={'h5'}>Primary Lender</Typography>

      <LayoutGrid spacing={2} breakPoints={{ xs: 6, sm: 4, md: 3, lg: 2 }}>
        {loanDetails?.lenderDetailsData?.lender && (
          <Stack direction={'row'} justifyContent={'flex-start'} alignItems={'center'} height={'100%'}>
            <Logo
              src={
                LenderLogosFromSlug[loanDetails?.lenderDetailsData.lender.slug] ??
                `${import.meta.env.VITE_S3_URL}/img/no-image.png`
              }
              alt={'Primary Lender Logo'}
              maxHeight={42}
              maxWidth={160}
            />
          </Stack>
        )}

        {showOtherLenderName ? (
          <KeyValue keyText={'Lender'} valueText={loanDetails?.lenderDetailsData.otherLenderName} />
        ) : (
          <KeyValue keyText={'Lender'} valueText={loanDetails?.lenderDetailsData.lender?.name} />
        )}

        <KeyValue keyText={'Required Amount'} valueText={loanDetails?.lenderDetailsData.requiredAmount?.currency} />
        <KeyValue
          keyText={'Total Amount Financed'}
          valueText={loanDetails?.lenderDetailsData.totalAmountFinanced?.currency}
        />

        <KeyValue
          keyText={'Regular Repayment (ex AKF)'}
          valueText={loanDetails?.lenderDetailsData.regularRepayment?.currency}
        />

        <KeyValue
          keyText={'Monthly Payment (inc AKF)'}
          valueText={loanDetails?.lenderDetailsData.monthlyRepayment?.currency}
        />
      </LayoutGrid>

      <Divider />

      <LayoutGrid spacing={2} breakPoints={{ xs: 6, sm: 4, md: 3, lg: 2 }}>
        <KeyValue keyText={'Loan Reference'} valueText={loanDetails?.lenderDetailsData.loanReference} />
        <KeyValue
          keyText={'Finance for Business Purposes'}
          valueText={booleanToYesNoString(loanDetails?.lenderDetailsData.financeForBusinessPurpose)}
        />
        <KeyValue keyText={'Loan Product'} valueText={loanDetails?.lenderDetailsData.loanProduct} />
        <KeyValue keyText={'Loan Type'} valueText={loanDetails?.lenderDetailsData.loanType} />

        {loanDetails?.lenderDetailsData.loanType === EnumsReferralHubsReferralHubLoanType.PersonalLoan && (
          <KeyValue keyText={'Personal Loan Reason'} valueText={loanDetails?.lenderDetailsData.personalLoanReason} />
        )}

        <KeyValue
          keyText={'Loan Term'}
          valueText={
            loanDetails?.lenderDetailsData?.paymentTerm
              ? `${loanDetails?.lenderDetailsData?.paymentTerm} ${t(loanDetails?.lenderDetailsData?.paymentFrequency ?? NodifiEnumValuesFrequency.Monthly, { ns: 'frequencySuffix' })}`
              : null
          }
        />

        {showBalloon && <KeyValue keyText={'Balloon'} valueText={balloonText} />}

        {showIndividualRates && (
          <KeyValue
            keyText={'Customer Rate'}
            valueText={
              loanDetails?.lenderDetailsData.loanRate
                ? formatNumber({
                    value: loanDetails?.lenderDetailsData.loanRate / 100,
                    options: { style: 'percent', minimumFractionDigits: 2 },
                  })
                : null
            }
          />
        )}

        {showIndividualRates && (
          <KeyValue
            keyText={'Base Rate'}
            valueText={
              loanDetails?.lenderDetailsData.baseRate
                ? formatNumber({
                    value: loanDetails.lenderDetailsData.baseRate / 100,
                    options: { style: 'percent', minimumFractionDigits: 2 },
                  })
                : null
            }
          />
        )}

        {showBusinessRates && (
          <KeyValue
            keyText={'Wholesale Rate'}
            valueText={
              loanDetails?.lenderDetailsData.baseRate
                ? formatNumber({
                    value: loanDetails.lenderDetailsData.baseRate / 100,
                    options: { style: 'percent', minimumFractionDigits: 2 },
                  })
                : null
            }
          />
        )}

        {showBusinessRates && (
          <KeyValue
            keyText={'Effective Rate'}
            valueText={
              loanDetails?.lenderDetailsData.loanRate
                ? formatNumber({
                    value: loanDetails.lenderDetailsData.loanRate / 100,
                    options: { style: 'percent', minimumFractionDigits: 2 },
                  })
                : null
            }
          />
        )}

        <KeyValue keyText={brokerageLabel} valueText={brokerageText} />

        <KeyValue
          keyText={'Payment Frequency'}
          valueText={
            loanDetails?.lenderDetailsData?.paymentFrequency
              ? t(loanDetails?.lenderDetailsData.paymentFrequency, { ns: 'frequencyLabel' })
              : null
          }
        />

        {!loanDetails?.isUnsecured && (
          <KeyValue keyText={'Payment Terms'} valueText={loanDetails?.lenderDetailsData.paymentTerms} />
        )}

        <LayoutGridItem breakPoints={{ xs: 12, sm: 6, md: 4 }}>
          <KeyValue
            keyText={'Monthly Account Keeping Fees (AKF)'}
            valueText={loanDetails?.lenderDetailsData.monthlyAccountKeepingFee?.currency}
          />
        </LayoutGridItem>
      </LayoutGrid>

      <Divider />

      <KeyValue keyText={'Total Commission'} valueText={loanDetails?.lenderDetailsData.totalCommission?.currency} />
    </Stack>
  );
};
