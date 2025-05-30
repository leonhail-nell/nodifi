import { NoReferralPartners } from '@/components/NoReferralPartners.component';
import { zodResolver } from '@hookform/resolvers/zod';
import ForwardToInboxOutlined from '@mui/icons-material/ForwardToInboxOutlined';
import { Typography } from '@mui/material';
import { EnumsReferralHubsReferralHubLoanType } from '@nodifi/types';
import {
  ApplicationLayoutEvent,
  createCoPilotApplicationSchema,
  CreateCoPilotApplicationSchemaType,
  CreateCoPilotForm,
  PageContainer,
  PageContent,
  PageHeader,
  PageLoader,
  PageTitleWithIcon,
  useCreateCoPilotApplication,
  useGetReferralHubs,
  useNotifications,
} from '@nodifi/ui';
import { useCallback, useMemo } from 'react';
import { useForm } from 'react-hook-form';
import { useNavigate } from 'react-router-dom';

const CreateCoPilotPage = () => {
  const { addNotification } = useNotifications();
  const navigate = useNavigate();
  const { mutate: createCoPilot, isLoading } = useCreateCoPilotApplication();
  const { data: referralHubsData, isLoading: isLoadingReferralHubs } = useGetReferralHubs({
    perPage: 6,
    hasAgreement: true,
    loanType: EnumsReferralHubsReferralHubLoanType.CommercialAssetCopilot,
  });

  const noAvailableHubs = useMemo(() => (referralHubsData?.pages?.at(0)?.data?.length ?? 0) === 0, [referralHubsData]);

  const methods = useForm<CreateCoPilotApplicationSchemaType>({
    defaultValues: {
      applicantType: undefined,
      productType: undefined,
      firstName: '',
      lastName: '',
      legalEntityName: '',
    },
    resolver: zodResolver(createCoPilotApplicationSchema),
    mode: 'onBlur',
  });

  const { control, handleSubmit, register } = methods;

  const handleCreateCoPilot = useCallback(() => {
    handleSubmit(
      (data) => {
        createCoPilot(data, {
          onSuccess: (data) => {
            dispatchEvent(new Event(ApplicationLayoutEvent.HideNavigation));
            navigate(`/v2/applications/${data.applicationGuid}`);
          },
          onError: () =>
            addNotification({
              title: 'Failed to create co-pilot application',
              severity: 'error',
            }),
        });
      },
      (errors) => console.error('Form errors: ', errors)
    )();
  }, [handleSubmit, createCoPilot, navigate, addNotification]);

  if (isLoadingReferralHubs) {
    return <PageLoader isLoading />;
  }

  if (noAvailableHubs) {
    return (
      <NoReferralPartners
        description={
          'There are no partners with an active agreement who support co-pilot applications, please view the marketplace and create an agreement with hub who does support this loan type.'
        }
      />
    );
  }

  return (
    <PageContainer size={'sm'} disableGutters={false} sx={{ pt: '3vh' }}>
      <PageHeader>
        <PageTitleWithIcon title={'New Co-Pilot Application'} icon={ForwardToInboxOutlined} />
        <Typography color={'text.secondary'}>Setup a new co-pilot application for business use only.</Typography>
      </PageHeader>
      <PageContent spacing={1}>
        <CreateCoPilotForm control={control} onCreate={handleCreateCoPilot} isLoading={isLoading} register={register} />
      </PageContent>
    </PageContainer>
  );
};

export default CreateCoPilotPage;
