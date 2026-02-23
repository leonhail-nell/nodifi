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
  PageTitle,
  createReferralSchema,
  useCreateReferral,
  useGetGroupReferrers,
  useGetReferralPartners,
  useNotifications,
} from '@nodifi/ui';
import { useCallback, useState } from 'react';
import { FormProvider, useForm, useWatch } from 'react-hook-form';
import { useNavigate } from 'react-router-dom';

const CreateReferral = () => {
  const navigate = useNavigate();
  const { addNotification } = useNotifications();
  const { mutate: createReferral, isPending } = useCreateReferral();
  const [files, setFiles] = useState<File[]>([]);
  const { data: groupList, isFetching } = useGetReferralPartners({ throwOnError: true });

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
            files,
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
  }, [handleSubmit, createReferral, navigate, addNotification, files]);

  return (
    <PageContainer size={'xl'} disableGutters={false}>
      <PageHeader>
        <PageTitle icon={ForwardToInbox} title={'New Referral'} />
      </PageHeader>

      <PageContent spacing={1}>
        <FormProvider {...methods}>
          <CreateReferringPartnerForm
            groupsFetching={isFetching}
            referrersList={referrersList ?? []}
            groupListData={groupList ?? []}
          />
          <Divider />
          <CreateReferralForm files={files} onFilesChange={setFiles} />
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
