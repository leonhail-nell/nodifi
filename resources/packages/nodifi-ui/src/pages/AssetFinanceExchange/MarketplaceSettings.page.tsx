import {
  LayoutGrid,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  ReferralFeePricingForm,
  ReferralHubAvailabilityForm,
} from '@/components';
import { ReferralFeePricingFinanceAmountDefault } from '@/constants';
import { MarketplaceSettingsSchemaType, marketplaceSettingsSchema } from '@/schemas';
import { EnumsReferralHubsReferralHubFeeType, EnumsReferralHubsReferralHubLoanType } from '@/types/enums';
import { zodResolver } from '@hookform/resolvers/zod';
import { Divider, Stack, Typography } from '@mui/material';
import { useCallback } from 'react';
import { FormProvider, useForm } from 'react-hook-form';

export const MarketplaceSettings = () => {
  const methods = useForm<MarketplaceSettingsSchemaType>({
    defaultValues: {
      referralHubAvailability: {
        availabilityType: '',
      },
      referralFeePricing: {
        [EnumsReferralHubsReferralHubLoanType.ConsumerAsset]: {
          financeAmount: ReferralFeePricingFinanceAmountDefault,
          pricingMethod: EnumsReferralHubsReferralHubFeeType.FlatFee,
          percentageAmount: '',
          upToMaximum: '',
        },
        [EnumsReferralHubsReferralHubLoanType.PersonalLoan]: {
          financeAmount: ReferralFeePricingFinanceAmountDefault,
          pricingMethod: EnumsReferralHubsReferralHubFeeType.FlatFee,
          percentageAmount: '',
          upToMaximum: '',
        },
        [EnumsReferralHubsReferralHubLoanType.CommercialAsset]: {
          financeAmount: ReferralFeePricingFinanceAmountDefault,
          pricingMethod: EnumsReferralHubsReferralHubFeeType.FlatFee,
          percentageAmount: '',
          upToMaximum: '',
        },
        [EnumsReferralHubsReferralHubLoanType.BusinessFunding]: {
          financeAmount: ReferralFeePricingFinanceAmountDefault,
          pricingMethod: EnumsReferralHubsReferralHubFeeType.FlatFee,
          percentageAmount: '',
          upToMaximum: '',
        },
      },
    },
    resolver: zodResolver(marketplaceSettingsSchema),
    mode: 'onBlur',
  });

  const { handleSubmit } = methods;

  const onSave = useCallback(() => {}, []);

  const handleSave = useCallback(() => handleSubmit(onSave)(), [handleSubmit, onSave]);

  return (
    <PageContainer size={'lg'} disableGutters={false}>
      <PageHeader>
        <PageTitle title={'Marketplace Settings'} />
      </PageHeader>
      <PageContent>
        <FormProvider {...methods}>
          <Stack spacing={3}>
            <ReferralHubAvailabilityForm />

            <Divider />

            <Typography variant={'h3'}>Referral Fee Pricing</Typography>
            <Typography>
              Manage your referral fee pricing shown within MyCRM and the Asset Finance Exchange. Referral partners will
              see your fees paid for referrals when looking for new asset referral partners.
            </Typography>

            <LayoutGrid container breakPoints={{ xs: 12, sm: 6 }} spacing={3}>
              <ReferralFeePricingForm referralHubLoanType={EnumsReferralHubsReferralHubLoanType.ConsumerAsset} />
              <ReferralFeePricingForm referralHubLoanType={EnumsReferralHubsReferralHubLoanType.PersonalLoan} />
              <ReferralFeePricingForm referralHubLoanType={EnumsReferralHubsReferralHubLoanType.CommercialAsset} />
              <ReferralFeePricingForm referralHubLoanType={EnumsReferralHubsReferralHubLoanType.BusinessFunding} />
            </LayoutGrid>
          </Stack>
        </FormProvider>
      </PageContent>
      <PageActions
        primaryAction={{
          text: 'Save',
          onClick: handleSave,
        }}
      />
    </PageContainer>
  );
};
