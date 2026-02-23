import { zodResolver } from '@hookform/resolvers/zod';
import ChevronLeft from '@mui/icons-material/ChevronLeft';
import ChevronRight from '@mui/icons-material/ChevronRight';
import ForwardToInbox from '@mui/icons-material/ForwardToInbox';
import Send from '@mui/icons-material/Send';
import { CrmLoaderData } from '@nodifi/loaders';
import { afxPaths } from '@nodifi/paths/apps/afx.paths';
import { nodifiPortalPaths as paths } from '@nodifi/paths/apps/nodifi-portal.paths';
import {
  EnumsReferralHubsReferralHubAgreementStatus,
  EnumsReferralHubsReferralHubLoanType,
  TypeOfEnumsReferralHubsReferralHubLoanType,
} from '@nodifi/types';
import {
  CreateReferralForm,
  CreateReferralSummaryForm,
  CreateReferralWizardSchemaType,
  NavigationBack,
  NoReferralPartners,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageLoader,
  PageTitleWithIcon,
  createReferralWizardSchema,
  useCreateReferral,
  useGetReferralHubs,
  useNotifications,
  usePlatformContext,
  useRouteLoaderData,
  useStepper,
} from '@nodifi/ui';
import { useCallback, useMemo, useState } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate } from 'react-router';

type Step = {
  stepName: CreateReferralWizardStepsType;
};

const CreateReferralWizardSteps = {
  createReferralForm: 'createReferralForm',
  createReferralSummaryForm: 'createReferralSummaryForm',
} as const;

type CreateReferralWizardStepsType = keyof typeof CreateReferralWizardSteps;

type CreateReferralWizardStepper = {
  [Key in CreateReferralWizardStepsType]: Step;
};

const NewReferralWizard = () => {
  const [loanType, setLoanType] = useState<TypeOfEnumsReferralHubsReferralHubLoanType | undefined>();
  const [files, setFiles] = useState<File[]>([]);
  const { mutate: createReferral, isPending } = useCreateReferral();
  const { addNotification } = useNotifications();
  const {
    data: referralHubsData,
    items: referralHubs,
    isLoading: isLoadingReferralHubs,
    isSuccess: isReferralHubsSuccess,
  } = useGetReferralHubs({ perPage: 6, hasAgreement: true, loanType });
  const { isNodifiCRM } = useRouteLoaderData<CrmLoaderData>(paths.newReferral.path);
  const { isAfx } = usePlatformContext();
  const navigate = useNavigate();

  const methods = useForm<CreateReferralWizardSchemaType>({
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
      createReferralFormSummary: {
        referralHubId: '',
      },
    },
    resolver: zodResolver(createReferralWizardSchema),
    mode: 'onBlur',
  });

  const { handleSubmit, trigger, watch } = methods;

  const { isForBusiness, isNovatedLease, loanPurpose } = watch('createReferralForm');
  const { referralHubId } = watch('createReferralFormSummary');

  const selectedReferralHub = useMemo(
    () => referralHubs.find((referralHub) => referralHub.id === referralHubId),
    [referralHubId, referralHubs]
  );

  const noAvailableHubs = useMemo(() => (referralHubsData?.pages?.at(0)?.data?.length ?? 0) === 0, [referralHubsData]);

  const availableReferralHubs = useMemo(
    () =>
      referralHubs.filter(
        (referralHub) => referralHub?.agreementStatus === EnumsReferralHubsReferralHubAgreementStatus.AgreementActive
      ),
    [referralHubs]
  );

  const otherReferralHubs = useMemo(
    () =>
      referralHubs.filter(
        (referralHub) =>
          referralHub?.agreementStatus === undefined ||
          referralHub?.agreementStatus !== EnumsReferralHubsReferralHubAgreementStatus.AgreementActive
      ),
    [referralHubs]
  );

  const handleSubmitWizard = useCallback(() => {
    handleSubmit(
      (data) => {
        createReferral(
          { ...data.createReferralForm, ...data.createReferralFormSummary, ...(files.length > 0 && { files }) },
          {
            onSuccess: (data) =>
              isAfx
                ? (window.location.href = afxPaths.dashboard.referrals.referral.href(data.applicationGuid))
                : (window.location.href = paths.afxReferrals.referrals.referral.href(data.applicationGuid)),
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
  }, [addNotification, createReferral, handleSubmit, isAfx, files]);

  const stepper = useStepper<CreateReferralWizardStepper>({
    createReferralForm: {
      stepName: CreateReferralWizardSteps.createReferralForm,
    },
    createReferralSummaryForm: {
      stepName: CreateReferralWizardSteps.createReferralSummaryForm,
    },
  });

  const updateLoanType = useCallback(() => {
    switch (true) {
      case isNovatedLease:
        setLoanType(EnumsReferralHubsReferralHubLoanType.NovatedLease);
        break;
      case isForBusiness && loanPurpose !== '':
        setLoanType(EnumsReferralHubsReferralHubLoanType.CommercialAsset);
        break;
      case isForBusiness:
        setLoanType(EnumsReferralHubsReferralHubLoanType.BusinessFunding);
        break;
      case loanPurpose !== '':
        setLoanType(EnumsReferralHubsReferralHubLoanType.ConsumerAsset);
        break;
      default:
        setLoanType(EnumsReferralHubsReferralHubLoanType.PersonalLoan);
        break;
    }
  }, [isForBusiness, isNovatedLease, loanPurpose]);

  const handleNextStep = useCallback(async () => {
    if (stepper.isLast) {
      handleSubmitWizard();
      return;
    }

    if (await trigger('createReferralForm')) {
      updateLoanType();
      stepper.goToNext();
    }
  }, [handleSubmitWizard, stepper, trigger, updateLoanType]);

  const disableSubmitButton = useMemo(() => {
    return stepper.isLast && !selectedReferralHub;
  }, [selectedReferralHub, stepper.isLast]);

  if (isLoadingReferralHubs) {
    return <PageLoader isLoading />;
  }

  if (isReferralHubsSuccess && noAvailableHubs) {
    return <NoReferralPartners />;
  }

  return (
    <PageContainer size={'lg'} disableGutters={false} sx={{ pt: isAfx ? '3vh' : '' }}>
      <PageHeader>
        {isNodifiCRM && <NavigationBack label="Back" buttonProps={{ onClick: () => navigate(-1) }} />}
        <PageTitleWithIcon title={'New Tick n Flick Referral'} icon={ForwardToInbox} />
      </PageHeader>

      <PageContent>
        <FormProvider {...methods}>
          {stepper.isCurrent(CreateReferralWizardSteps.createReferralForm) && (
            <CreateReferralForm files={files} onFilesChange={setFiles} />
          )}
          {stepper.isCurrent(CreateReferralWizardSteps.createReferralSummaryForm) && (
            <CreateReferralSummaryForm
              selectedReferralHub={selectedReferralHub}
              referralHubsList={availableReferralHubs ?? []}
              otherReferralHubsList={otherReferralHubs ?? []}
            />
          )}
        </FormProvider>
      </PageContent>

      <PageActions
        primaryAction={{
          text: stepper.isLast ? 'Submit Referral' : 'Next',
          onClick: handleNextStep,
          buttonProps: {
            disabled: disableSubmitButton,
            loading: isPending,
            endIcon: stepper.isFirst && <ChevronRight />,
            startIcon: stepper.isLast && <Send />,
          },
        }}
        {...(!stepper.isFirst && {
          tertiaryAction: {
            text: 'Back',
            onClick: () => stepper.goToPrevious(),
            buttonProps: {
              startIcon: <ChevronLeft />,
            },
          },
        })}
      />
    </PageContainer>
  );
};

export default NewReferralWizard;
