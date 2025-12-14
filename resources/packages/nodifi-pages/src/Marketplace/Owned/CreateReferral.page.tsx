import { zodResolver } from '@hookform/resolvers/zod';
import ForwardToInbox from '@mui/icons-material/ForwardToInbox';
import Send from '@mui/icons-material/Send';
import { Divider } from '@mui/material';
import { marketplace as paths } from '@nodifi/paths/shared/marketplace.paths';
import {
  CreateReferralForm,
  CreateReferralSchemaType,
  CreateReferringPartnerForm,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitleWithIcon,
  createReferralSchema,
  useCreateReferral,
  useGetGroupReferrers,
  useGetReferralPartners,
  useNotifications,
} from '@nodifi/ui';
import { useCallback } from 'react';
import { FormProvider, useForm, useWatch } from 'react-hook-form';
import { useNavigate } from 'react-router-dom';

const CreateReferral = () => {
  const navigate = useNavigate();
  const { addNotification } = useNotifications();
  const { mutate: createReferral, isPending } = useCreateReferral();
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

  const { handleSubmit, control } = methods;

  const groupId = useWatch({ control: control, name: 'createReferringPartnerForm.groupId' });

  const { data: referrersList } = useGetGroupReferrers(groupId);

  const handleSubmitReferral = useCallback(() => {
    handleSubmit(
      (data) => {
        createReferral(
          {
            ...data.createReferringPartnerForm,
            ...data.createReferralForm,
          },
          {
            onSuccess: (data) => navigate(paths.marketplace.owned.referrals.referral.href(data.applicationGuid)),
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
  }, [handleSubmit, createReferral, navigate, addNotification]);

  return (
    <PageContainer size={'xl'} disableGutters={false}>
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
            loading: isPending,
            startIcon: <Send />,
          },
        }}
      />
    </PageContainer>
  );
};

export default CreateReferral;
