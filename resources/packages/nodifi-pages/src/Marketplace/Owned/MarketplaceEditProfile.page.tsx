import { zodResolver } from '@hookform/resolvers/zod';
import { Divider, Stack, TextField, Typography } from '@mui/material';
import { systemManagement as paths } from '@nodifi/paths/shared/systemManagement.paths';
import { EnumsCrm } from '@nodifi/types';
import {
  FieldWrapper,
  MarketplaceEditProfileSchemaType,
  MarketplaceProfileCard,
  MaskedPhoneField,
  NavigationBack,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageLoader,
  PageTitle,
  marketplaceEditProfileSchema,
  useCurrentUser,
  useGetOwnedReferralHub,
  useNotifications,
  useUpdateOwnedReferralHub,
} from '@nodifi/ui';
import { useCallback } from 'react';
import { useForm } from 'react-hook-form';
import { useNavigate } from 'react-router';

const MarketplaceEditProfile = () => {
  const { addNotification } = useNotifications();
  const { data: referralHub, isSuccess, isLoading: isFetching } = useGetOwnedReferralHub({ throwOnError: true });
  const { mutate: updateReferralHub, isPending: isUpdating } = useUpdateOwnedReferralHub();
  const { data: currentUser } = useCurrentUser();
  const navigate = useNavigate();

  const methods = useForm<MarketplaceEditProfileSchemaType>({
    defaultValues: {
      contactPhone: '',
      contactEmail: '',
      companyBackground: '',
    },
    ...(isSuccess && {
      values: {
        contactPhone: referralHub.phone ?? '',
        contactEmail: referralHub.email ?? '',
        companyBackground: referralHub.description,
      },
    }),
    resolver: zodResolver(marketplaceEditProfileSchema),
    mode: 'onBlur',
  });

  const {
    formState: { errors },
    register,
    watch,
    handleSubmit,
    control,
  } = methods;

  const companyBackground = watch('companyBackground');
  const profile = watch();

  const handleSave = useCallback(() => {
    handleSubmit(
      (data) => {
        updateReferralHub(
          {
            data: {
              phone: data.contactPhone,
              email: data.contactEmail,
              description: data.companyBackground,
            },
          },
          {
            onSuccess: () =>
              addNotification({
                description: 'Successfully Updated!',
                severity: 'success',
              }),
            onError: () => addNotification({ title: 'Error Updating Referral Hub', severity: 'error' }),
          }
        );
      },
      (errors) => console.error('Form errors: ', errors)
    )();
  }, [handleSubmit, updateReferralHub, addNotification]);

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
          title={'Marketplace Profile'}
        />
      </PageHeader>

      <PageContent spacing={3}>
        <PageLoader isLoading={isFetching} />

        <Stack spacing={2}>
          <Typography>
            Your public profile is visible to referral partners within the Asset Finance Exchange.
          </Typography>
          <Typography color={'text.secondary'} variant={'small'}>
            Note: To change the logo shown please update to your brand settings.
          </Typography>
        </Stack>

        <Divider />

        <Stack spacing={2}>
          <Typography variant={'h3'}>Edit Profile</Typography>
          <Stack direction={'row'} spacing={3}>
            <Stack spacing={2} width={'100%'}>
              <FieldWrapper
                fieldId={'contactPhone'}
                label={'Contact Phone'}
                error={!!errors?.contactPhone}
                errorMessage={errors?.contactPhone?.message}
                helpText={'A central contact number for people to contact your business.'}
                renderField={(error) => (
                  <MaskedPhoneField id={'contactPhone'} name={'contactPhone'} control={control} error={error} />
                )}
              />

              <FieldWrapper
                fieldId={'contactEmail'}
                label={'Contact Email'}
                error={!!errors?.contactEmail}
                errorMessage={errors?.contactEmail?.message}
                helpText={'A central email address for general enquiries.'}
                renderField={(error, id) => <TextField id={id} {...register('contactEmail')} error={error} />}
              />

              <FieldWrapper
                fieldId={'companyBackground'}
                label={'Company Background'}
                error={!!errors?.companyBackground}
                errorMessage={errors?.companyBackground?.message}
                length={companyBackground.length}
                maxLength={320}
                counter
                renderField={(error, id) => (
                  <TextField
                    id={id}
                    {...register('companyBackground')}
                    inputProps={{ maxLength: 320 }}
                    rows={4}
                    error={error}
                    multiline
                  />
                )}
              />
            </Stack>

            <MarketplaceProfileCard data={referralHub} profile={profile} />
          </Stack>
        </Stack>
      </PageContent>

      <PageActions
        primaryAction={{
          text: 'Save',
          onClick: handleSave,
          buttonProps: { loading: isFetching || isUpdating },
        }}
      />
    </PageContainer>
  );
};

export default MarketplaceEditProfile;
