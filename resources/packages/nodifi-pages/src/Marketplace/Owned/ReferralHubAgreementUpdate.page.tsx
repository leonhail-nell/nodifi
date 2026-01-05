import { zodResolver } from '@hookform/resolvers/zod';
import { Stack } from '@mui/material';
import { marketplace as paths } from '@nodifi/paths/shared/marketplace.paths';
import { EnumsReferralHubsReferralHubFeeType } from '@nodifi/types';
import {
  AgreementUpdateDialog,
  LayoutGrid,
  Modal,
  NavigationBack,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageLoader,
  PageTitle,
  ReferralFeePricingForm,
  ReferralHubAgreementUpdateSchemaType,
  referralHubAgreementUpdateSchema,
  useGetOwnedReferralHubAgreement,
  useModal,
  useNotifications,
  useUpdateOwnedReferralHubAgreement,
} from '@nodifi/ui';
import { getReferralHubFeesData } from '@nodifi/utils';
import { useCallback } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router';

const ReferralHubAgreementUpdate = () => {
  const { id } = useParams();
  const navigate = useNavigate();
  const { addNotification } = useNotifications();
  const { data, isSuccess, isFetching } = useGetOwnedReferralHubAgreement(id, { throwOnError: true });
  const { mutate: updateReferralHubAgreement, isPending: isUpdating } = useUpdateOwnedReferralHubAgreement();
  const [setOpen, setClose, isOpen] = useModal(Modal.ReferralHubAgreementUpdateDialog);

  const methods = useForm<ReferralHubAgreementUpdateSchemaType>({
    defaultValues: {
      referralFeePricing: [],
    },
    ...(isSuccess && {
      values: {
        referralFeePricing: data.agreement ? getReferralHubFeesData(data.agreement) : [],
      },
    }),
    resolver: zodResolver(referralHubAgreementUpdateSchema),
    mode: 'onBlur',
  });

  const { watch, handleSubmit, trigger } = methods;

  const referralFeePricing = watch('referralFeePricing');

  const handleOpenDialog = useCallback(() => {
    trigger().then((isValid) => {
      if (isValid) {
        setOpen();
      }
    });
  }, [trigger, setOpen]);

  const handleSendAgreement = useCallback(() => {
    setClose();
    handleSubmit(
      (data) => {
        updateReferralHubAgreement(
          {
            id: id,
            rates: data.referralFeePricing.map((fee) => ({
              feeType: fee.feeType,
              loanType: fee.loanType,
              ...(fee.feeType === EnumsReferralHubsReferralHubFeeType.FlatFee
                ? { fees: fee.flatFee }
                : { fees: fee.percentageFee }),
            })),
          },
          {
            onSuccess: () => {
              addNotification({
                title: 'Successfully Sent an Agreement',
                severity: 'success',
              });
              navigate(paths.marketplace.owned.agreement.href(id));
            },
            onError: () => {
              addNotification({
                title: 'Failed to send Agreement',
                severity: 'error',
              });
            },
          }
        );
      },
      (errors) => console.error('Form errors: ', errors)
    )();
  }, [addNotification, handleSubmit, updateReferralHubAgreement, id, setClose, navigate]);

  if (isFetching) {
    return <PageLoader isLoading />;
  }

  return (
    <PageContainer size={'xl'} disableGutters={false}>
      <PageHeader>
        <PageTitle
          startAdornment={
            <Stack
              direction={{
                xs: 'row',
              }}
              justifyContent={'space-between'}
              alignItems={'center'}
              spacing={1}
            >
              <NavigationBack buttonProps={{ onClick: () => navigate(paths.marketplace.owned.agreement.href(id)) }} />
            </Stack>
          }
          title={'Manage Referral Agreement Fee Structure'}
          subtitle={data?.hub.name}
        />
      </PageHeader>

      <PageContent>
        <FormProvider {...methods}>
          <LayoutGrid container breakPoints={{ xs: 12, sm: 6 }} spacing={3}>
            {referralFeePricing.map((fee, index) => (
              <ReferralFeePricingForm key={index} referralFee={fee} parentIndex={index} />
            ))}
          </LayoutGrid>
        </FormProvider>
        <AgreementUpdateDialog
          open={isOpen}
          title={'Send New Agreement'}
          onSendAgreement={handleSendAgreement}
          onClose={setClose}
        />
      </PageContent>

      <PageActions
        primaryAction={{
          text: 'Send New Agreement',
          onClick: handleOpenDialog,
          buttonProps: {
            loading: isUpdating,
          },
        }}
      />
    </PageContainer>
  );
};

export default ReferralHubAgreementUpdate;
