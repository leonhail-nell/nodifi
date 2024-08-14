import {
  CreateReferralForm,
  CreateReferringPartnerForm,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitleWithIcon,
} from '@/components';
import { useAccessibleUsers, useCreateReferral, useGetReferralPartners } from '@/hooks';
import { useNotifications } from '@/providers';
import { CreateReferralSchemaType, createReferralSchema } from '@/schemas';
import { zodResolver } from '@hookform/resolvers/zod';
import { ForwardToInbox, Send } from '@mui/icons-material';
import { Divider } from '@mui/material';
import { useCallback } from 'react';
import { FormProvider, useForm } from 'react-hook-form';

export const CreateReferral = () => {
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
        otherContactNumber: '',
        email: '',
        hasClientsConsent: false,
      },
    },
    resolver: zodResolver(createReferralSchema),
    mode: 'onBlur',
  });

  const { handleSubmit, watch } = methods;

  const groupId = watch('createReferringPartnerForm.groupId');

  const { data: usersList } = useAccessibleUsers({ groupId: groupId });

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
      (errors) => console.warn('Form errors:', errors)
    )();
  }, [addNotification, handleSubmit, createReferral]);

  return (
    <PageContainer size={'lg'} disableGutters={false}>
      <PageHeader>
        <PageTitleWithIcon title={'New Referral'} icon={ForwardToInbox} />
      </PageHeader>

      <PageContent spacing={1}>
        <FormProvider {...methods}>
          <CreateReferringPartnerForm
            groupsFetching={isFetching}
            accessibleUsersList={usersList ?? []}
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
