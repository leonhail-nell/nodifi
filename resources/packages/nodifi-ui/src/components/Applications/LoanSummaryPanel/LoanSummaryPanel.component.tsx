import { KeyValue, LayoutGrid, LayoutGridItem, Logo, StyledCard } from '@/components';
import { LenderLogosFromSlug } from '@/constants';
import {
  EnablementEnumsBrokerageMethod,
  EnumsApplicationsApplicationFormType,
  EnumsFinancialMethod,
  NodifiEnumValuesAppLoanType,
  NodifiEnumValuesFrequency,
  TypeOfEnumsApplicationsApplicationFormType,
} from '@/types/enums';
import { booleanToYesNoString, itemExists } from '@/utils';
import Edit from '@mui/icons-material/Edit';
import { Button, Divider, Stack, Typography } from '@mui/material';
import { t } from 'i18next';
import { useMemo } from 'react';

type LoanSummaryPanelProps = {
  applicationFormType: TypeOfEnumsApplicationsApplicationFormType;
  onEdit?: () => void;
  lenderDetails?: App.Enablement.Data.Responses.LenderDetailsData;
  fundingInsurance?: App.Enablement.Data.Responses.FundingInsuranceData;
  bidSent?: boolean;
};

export const LoanSummaryPanel = ({
  applicationFormType,
  onEdit,
  lenderDetails,
  fundingInsurance,
  bidSent,
}: LoanSummaryPanelProps) => {
  const lenderLogo = useMemo(() => LenderLogosFromSlug[lenderDetails?.lender?.slug ?? ''], [lenderDetails]);

  const balloonText = useMemo(
    () =>
      lenderDetails?.balloon?.method === EnumsFinancialMethod.Percentage
        ? `${lenderDetails?.balloon?.percentage}%`
        : lenderDetails?.balloon?.amount.currency,
    [lenderDetails]
  );

  const brokerageLabel = useMemo(
    () =>
      lenderDetails?.brokerageMethod === EnablementEnumsBrokerageMethod.IncGstDollar
        ? 'Brokerage Inc GST'
        : 'Brokerage Ex GST',
    [lenderDetails]
  );

  const brokerageText = useMemo(() => {
    if (lenderDetails?.brokerageMethod === EnablementEnumsBrokerageMethod.IncGstDollar) {
      return lenderDetails?.brokerageIncGst?.method === EnumsFinancialMethod.Percentage
        ? `${lenderDetails?.brokerageIncGst?.percentage}%`
        : lenderDetails?.brokerageIncGst?.amount.currency;
    } else {
      return lenderDetails?.brokerageExGst?.method === EnumsFinancialMethod.Percentage
        ? `${lenderDetails?.brokerageExGst?.percentage}%`
        : lenderDetails?.brokerageExGst?.amount.currency;
    }
  }, [lenderDetails]);

  return (
    <StyledCard sx={(theme) => ({ backgroundColor: theme.palette.grey[50], maxWidth: 350, minWidth: 300 })}>
      <Stack spacing={2}>
        <Stack direction={'row'} alignItems={'center'} justifyContent={'space-between'}>
          <Typography variant={'h5'}>Primary Lender</Typography>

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
              <Logo src={lenderLogo} alt={'Primary Lender Logo'} maxHeight={42} maxWidth={120} />
            </LayoutGridItem>
          )}

          <KeyValue keyText={'Lender'} valueText={lenderDetails?.lender?.name} />

          <KeyValue keyText={'Total Financed'} valueText={lenderDetails?.totalAmountFinanced.currency} />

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
            valueText={
              lenderDetails?.paymentTerm
                ? `${lenderDetails?.paymentTerm} ${t(lenderDetails?.paymentFrequency ?? NodifiEnumValuesFrequency.Monthly, { ns: 'frequencySuffix' })}`
                : null
            }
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
              valueText={balloonText}
            />
          )}

          {applicationFormType === EnumsApplicationsApplicationFormType.Individual && (
            <KeyValue
              direction={'row'}
              alignItems={'center'}
              justifyContent={'space-between'}
              keyText={'Base Rate'}
              valueText={lenderDetails?.baseRate ? `${lenderDetails.baseRate}%` : '-'}
            />
          )}

          {applicationFormType === EnumsApplicationsApplicationFormType.Individual && (
            <KeyValue
              direction={'row'}
              alignItems={'center'}
              justifyContent={'space-between'}
              keyText={'Customer Rate'}
              valueText={lenderDetails?.loanRate ? `${lenderDetails.loanRate}%` : '-'}
            />
          )}

          {applicationFormType === EnumsApplicationsApplicationFormType.Business && (
            <KeyValue
              direction={'row'}
              alignItems={'center'}
              justifyContent={'space-between'}
              keyText={'Wholesale Rate'}
              valueText={lenderDetails?.baseRate ? `${lenderDetails.baseRate}%` : '-'}
            />
          )}

          <KeyValue
            direction={'row'}
            alignItems={'center'}
            justifyContent={'space-between'}
            keyText={'Payment Frequency'}
            valueText={
              lenderDetails?.paymentFrequency ? t(lenderDetails.paymentFrequency, { ns: 'frequencyLabel' }) : null
            }
          />

          <KeyValue
            direction={'row'}
            alignItems={'center'}
            justifyContent={'space-between'}
            keyText={brokerageLabel}
            valueText={brokerageText}
          />

          <KeyValue
            direction={'row'}
            alignItems={'center'}
            justifyContent={'space-between'}
            keyText={'Origination Fee'}
            valueText={fundingInsurance?.originationFee?.currency}
          />

          <KeyValue
            direction={'row'}
            alignItems={'center'}
            justifyContent={'space-between'}
            keyText={'Origination Fee Financed'}
            valueText={booleanToYesNoString(fundingInsurance?.originationFeeFinanced)}
          />

          <KeyValue
            direction={'row'}
            alignItems={'center'}
            justifyContent={'space-between'}
            keyText={'Total Commission'}
            valueText={lenderDetails?.totalCommission?.currency}
          />

          <Typography variant={'small'}>
            <b>Bank Fees</b>
          </Typography>

          <KeyValue
            direction={'row'}
            alignItems={'center'}
            justifyContent={'space-between'}
            keyText={'Establishment Fee'}
            valueText={fundingInsurance?.establishmentFee?.currency}
          />

          <KeyValue
            direction={'row'}
            alignItems={'center'}
            justifyContent={'space-between'}
            keyText={'Establishment Fee Financed'}
            valueText={booleanToYesNoString(fundingInsurance?.establishmentFeeFinanced)}
          />

          <KeyValue
            direction={'row'}
            alignItems={'center'}
            justifyContent={'space-between'}
            keyText={'Risk Fee'}
            valueText={fundingInsurance?.riskFee?.currency}
          />

          <KeyValue
            direction={'row'}
            alignItems={'center'}
            justifyContent={'space-between'}
            keyText={'Risk Fee Financed'}
            valueText={booleanToYesNoString(fundingInsurance?.riskFeeFinanced)}
          />

          <KeyValue
            direction={'row'}
            alignItems={'center'}
            justifyContent={'space-between'}
            keyText={'PPSR Fee'}
            valueText={fundingInsurance?.ppsrFee?.currency}
          />

          <KeyValue
            direction={'row'}
            alignItems={'center'}
            justifyContent={'space-between'}
            keyText={'PPSR Fee Financed'}
            valueText={booleanToYesNoString(fundingInsurance?.ppsrFeeFinanced)}
          />

          <KeyValue
            direction={'row'}
            alignItems={'center'}
            justifyContent={'space-between'}
            keyText={'Total Bank Fees'}
            valueText={fundingInsurance?.totalBankFees?.currency}
          />
        </Stack>
      </Stack>
    </StyledCard>
  );
};
