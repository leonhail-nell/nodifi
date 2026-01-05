import { zodResolver } from '@hookform/resolvers/zod';
import { Divider, Stack, Typography } from '@mui/material';
import { systemManagement as paths } from '@nodifi/paths/shared/systemManagement.paths';
import { EnumsCrm, EnumsReferralHubsReferralHubFeeType } from '@nodifi/types';
import {
  LayoutGrid,
  MarketplaceSettingsSchemaType,
  NavigationBack,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageLoader,
  PageTitle,
  ReferralFeePricingForm,
  ReferralHubAvailabilityForm,
  availabilityTypes,
  marketplaceSettingsSchema,
  useCurrentUser,
  useGetOwnedReferralHub,
  useNotifications,
  useUpdateReferralSettings,
} from '@nodifi/ui';
import { getReferralHubFeesData } from '@nodifi/utils';
import { useCallback } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate } from 'react-router';

const MarketplaceSettings = () => {
  const { addNotification } = useNotifications();
  const { data: referralHub, isSuccess, isLoading: isFetching } = useGetOwnedReferralHub({ throwOnError: true });
  const { mutate: updateReferralSettings, isPending: isUpdating } = useUpdateReferralSettings();
  const { data: currentUser } = useCurrentUser();
  const navigate = useNavigate();

  const methods = useForm<MarketplaceSettingsSchemaType>({
    defaultValues: {
      referralHubAvailability: {
        availabilityType: '',
      },
      referralFeePricing: [],
    },
    ...(isSuccess && {
      values: {
        referralHubAvailability: {
          availabilityType: referralHub?.available ? availabilityTypes.open : availabilityTypes.closed,
        },
        referralFeePricing: getReferralHubFeesData(referralHub),
      },
    }),
    resolver: zodResolver(marketplaceSettingsSchema),
    mode: 'onBlur',
  });

  const { handleSubmit, watch } = methods;

  const referralFeePricing = watch('referralFeePricing');

  const handleSave = useCallback(() => {
    handleSubmit(
      (data) => {
        updateReferralSettings(
          {
            data: {
              available: data.referralHubAvailability.availabilityType === availabilityTypes.open,
              rates: data.referralFeePricing.map((fee) => ({
                feeType: fee.feeType,
                loanType: fee.loanType,
                ...(fee.feeType === EnumsReferralHubsReferralHubFeeType.FlatFee
                  ? { fees: fee.flatFee }
                  : { fees: fee.percentageFee }),
              })),
            },
          },
          {
            onSuccess: () =>
              addNotification({
                description: 'Successfully Updated!',
                severity: 'success',
              }),
            onError: () => addNotification({ title: 'Error Updating Referral Settings', severity: 'error' }),
          }
        );
      },
      (errors) => console.error('Form errors: ', errors)
    )();
  }, [handleSubmit, updateReferralSettings, addNotification]);

  return (
    <PageContainer size={'xl'} disableGutters={false}>
      <PageHeader>
        <PageTitle
          startAdornment={
            <NavigationBack
              label="Back"
              buttonProps={{ onClick: () => navigate(paths.systemManagement.href()) }}
              hide={currentUser?.user?.defaultGroup?.crm === EnumsCrm.MyCRM}
            />
          }
          title={'Marketplace Settings'}
        />
      </PageHeader>

      <PageContent>
        <PageLoader isLoading={isFetching} />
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
              {referralFeePricing.map((fee, index) => (
                <ReferralFeePricingForm key={index} referralFee={fee} parentIndex={index} />
              ))}
            </LayoutGrid>
          </Stack>
        </FormProvider>
      </PageContent>
      <PageActions
        primaryAction={{
          text: 'Save',
          onClick: handleSave,
          buttonProps: {
            loading: isUpdating || isFetching,
          },
        }}
      />
    </PageContainer>
  );
};

export default MarketplaceSettings;
