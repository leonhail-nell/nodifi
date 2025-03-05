import {
  CreateReferralForm,
  CreateReferralSummaryForm,
  NavigationBack,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitleWithIcon,
} from '@/components';
import { NodifiIntegrations } from '@/constants';
import { useCreateReferral, useEmbed, useGetReferralHubs, useStepper } from '@/hooks';
import { useNotifications } from '@/providers';
import { CreateReferralWizardSchemaType, createReferralWizardSchema } from '@/schemas';
import {
  EnumsReferralHubsReferralHubAgreementStatus,
  EnumsReferralHubsReferralHubLoanType,
  TypeOfEnumsReferralHubsReferralHubLoanType,
  TypeOfEnumsReferralType,
} from '@/types/enums';
import { zodResolver } from '@hookform/resolvers/zod';
import ChevronLeft from '@mui/icons-material/ChevronLeft';
import ChevronRight from '@mui/icons-material/ChevronRight';
import ForwardToInbox from '@mui/icons-material/ForwardToInbox';
import Send from '@mui/icons-material/Send';
import { t } from 'i18next';
import { useCallback, useMemo, useState } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate } from 'react-router-dom';

export const CreateReferralWizard = () => {
  const createReferral = useCreateReferral();
  const { addNotification } = useNotifications();
  const [loanType, setLoanType] = useState<TypeOfEnumsReferralHubsReferralHubLoanType | undefined>();
  const { items: referralHubs } = useGetReferralHubs({ perPage: 6, loanType });
  const navigate = useNavigate();
  const { isContext } = useEmbed();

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
        referralType: null,
      },
    },
    resolver: zodResolver(createReferralWizardSchema),
    mode: 'onBlur',
  });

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

  const { handleSubmit, trigger, watch, setError } = methods;

  const { isForBusiness, isNovatedLease, loanPurpose } = watch('createReferralForm');
  const { referralHubId, referralType } = watch('createReferralFormSummary');

  const selectedReferralHub = useMemo(
    () => referralHubs.find((referralHub) => referralHub.id === referralHubId),
    [referralHubId, referralHubs]
  );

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

  const isReferralTypeRequired = useCallback(
    (isForBusiness: boolean, referralType: TypeOfEnumsReferralType | null) => {
      if (isForBusiness && selectedReferralHub?.supportsCoPilot && !referralType) {
        setError(
          'createReferralFormSummary.referralType',
          {
            message: t('common.required', { ns: 'fields', field: 'A Referral Type' }),
          },
          { shouldFocus: true }
        );
        return true;
      }

      return false;
    },
    [selectedReferralHub?.supportsCoPilot, setError]
  );

  const handleSubmitWizard = useCallback(async () => {
    handleSubmit(
      (data) => {
        const { isForBusiness } = data.createReferralForm;
        const { referralType } = data.createReferralFormSummary;

        if (isReferralTypeRequired(isForBusiness, referralType)) {
          return;
        }

        createReferral.mutate(
          { ...data.createReferralForm, ...data.createReferralFormSummary },
          {
            onSuccess: (data) => (window.location.href = `/dashboard/referrals/${data.applicationGuid}`),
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
  }, [addNotification, createReferral, handleSubmit, isReferralTypeRequired]);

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
    return (
      stepper.isLast &&
      (!selectedReferralHub || (selectedReferralHub?.supportsCoPilot && isForBusiness && !referralType))
    );
  }, [isForBusiness, referralType, selectedReferralHub, stepper.isLast]);

  return (
    <PageContainer size={'lg'} disableGutters={false}>
      <PageHeader>
        {isContext(NodifiIntegrations.salesforce) && (
          <NavigationBack label="Back" buttonProps={{ onClick: () => navigate(-1) }} />
        )}
        <PageTitleWithIcon title={'New Referral'} icon={ForwardToInbox} />
      </PageHeader>

      <PageContent>
        <FormProvider {...methods}>
          {stepper.isCurrent(CreateReferralWizardSteps.createReferralForm) && <CreateReferralForm />}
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
            loading: false,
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
