import { zodResolver } from '@hookform/resolvers/zod';
import ForwardToInbox from '@mui/icons-material/ForwardToInbox';
import Send from '@mui/icons-material/Send';
import { Divider } from '@mui/material';
import {
  CreateReferralForm,
  createReferralSchema,
  CreateReferralSchemaType,
  CreateReferringPartnerForm,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitleWithIcon,
  useCreateReferral,
  useGetGroupReferrers,
  useGetReferralPartners,
  useNotifications,
} from '@nodifi/ui';
import { useCallback } from 'react';
import { FormProvider, useForm } from 'react-hook-form';

const NewReferralPage = () => {
  const { addNotification } = useNotifications();
  const createReferral = useCreateReferral();
  const { data: groupList, isFetching } = useGetReferralPartners({ useErrorBoundary: true });

  const methods = useForm<CreateReferralSchemaType>({
    defaultValues: {
      createReferringPartnerForm: {
        groupId: '',
        referredById: '',
      },
      createReferralForm: {
        loanAmount: '',
        isForBusiness: undefined,
        loanPurpose: '',
        isNovatedLease: false,
        employerName: '',
        submissionNotes: '',
        firstName: '',
        lastName: '',
        mobileNumber: '',
        email: '',
        hasClientsConsent: false,
      },
    },
    resolver: zodResolver(createReferralSchema),
    mode: 'onBlur',
  });

  const { handleSubmit, watch } = methods;

  const groupId = watch('createReferringPartnerForm.groupId');

  const { data: referrersList } = useGetGroupReferrers(groupId);

  const handleSubmitReferral = useCallback(() => {
    handleSubmit(
      (data) => {
        createReferral.mutate(
          {
            ...data.createReferringPartnerForm,
            ...data.createReferralForm,
          },
          {
            onSuccess: (data) => (window.location.href = `/marketplace/owned/referrals/${data.applicationGuid}`),
            onError: () =>
              addNotification({
                title: 'Failed to create referral',
                severity: 'error',
              }),
          }
        );
      },
      (errors) => console.error('Form errors: ', errors)
    )();
  }, [addNotification, handleSubmit, createReferral]);

  return (
    <PageContainer size={'lg'} disableGutters={false} sx={{ pt: '3vh' }}>
      <PageHeader>
        <PageTitleWithIcon title={'New Referral'} icon={ForwardToInbox} />
      </PageHeader>

      <PageContent spacing={1}>
        <FormProvider {...methods}>
          <CreateReferringPartnerForm
            groupsFetching={isFetching}
            referrersList={referrersList ?? []}
            groupListData={groupList ?? []}
          />
          <Divider />
          <CreateReferralForm />
        </FormProvider>
      </PageContent>

      <PageActions
        primaryAction={{
          text: 'Submit Referral',
          onClick: handleSubmitReferral,
          buttonProps: {
            loading: createReferral.isLoading,
            startIcon: <Send />,
          },
        }}
      />
    </PageContainer>
  );
};

export default NewReferralPage;
