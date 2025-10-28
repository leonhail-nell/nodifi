import { zodResolver } from '@hookform/resolvers/zod';
import ForwardToInboxOutlined from '@mui/icons-material/ForwardToInboxOutlined';
import Send from '@mui/icons-material/Send';
import { introducerPortalPaths as paths } from '@nodifi/paths/apps/introducer-portal.paths';
import {
  CreateReferralForm,
  createReferralFormSchema,
  CreateReferralFormSchemaType,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitleWithIcon,
  useCreateReferral,
  useNotifications,
} from '@nodifi/ui';
import { useCallback } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate } from 'react-router-dom';
import { z } from 'zod';

const formSchema = z.object({
  createReferralForm: createReferralFormSchema,
});

const CreateReferral = () => {
  const { mutate: createReferral, isLoading } = useCreateReferral();
  const navigate = useNavigate();
  const { addNotification } = useNotifications();
  const methods = useForm<{ createReferralForm: CreateReferralFormSchemaType }>({
    defaultValues: {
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
    resolver: zodResolver(formSchema),
    mode: 'onBlur',
  });
  const { handleSubmit } = methods;

  const handleSubmitForm = useCallback(async () => {
    handleSubmit((data) => {
      createReferral(data.createReferralForm, {
        onSuccess: (response: App.PartnerPortal.Referrals.Data.Responses.ReferralData) => {
          navigate(paths.dashboard.referralId.href(response.applicationGuid));
        },
        onError: () =>
          addNotification({
            title: 'Failed to create referral',
            severity: 'error',
          }),
      });
    })();
  }, [addNotification, createReferral, handleSubmit, navigate]);

  return (
    <PageContainer disableGutters={false} size={'lg'} sx={{ paddingTop: 4, height: 'auto' }}>
      <PageHeader marginBottom={4}>
        <PageTitleWithIcon title={'New Tick n Flick Referral'} icon={ForwardToInboxOutlined} />
      </PageHeader>

      <PageContent>
        <FormProvider {...methods}>
          <CreateReferralForm disableNovatedLease />
        </FormProvider>
      </PageContent>

      <PageActions
        primaryAction={{
          text: 'Submit Referral',
          onClick: handleSubmitForm,
          buttonProps: {
            loading: isLoading,
            startIcon: <Send />,
          },
        }}
      />
    </PageContainer>
  );
};

export default CreateReferral;
