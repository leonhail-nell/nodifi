import {
  CreditPaperAnnexures,
  CreditPaperBusinessAndFacilityDetails,
  CreditPaperDocumentSetup,
  NavigationBack,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  Steps,
} from '@/components';
import { useCompleteCreditPaper, useCreditPaper, useStepper } from '@/hooks';
import { useUpdateCreditPaper } from '@/hooks/CommercialLending/CreditPapers/useUpdateCreditPaper';
import { useNotifications } from '@/providers';
import { zodResolver } from '@hookform/resolvers/zod';
import { t } from 'i18next';
import { ReactElement, useCallback } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';
import { CreditPaperWizardSchemaType, creditPaperWizardSchema } from './CreditPaperWizard.schema';

export const CreditPaperWizard = (): ReactElement => {
  const navigate = useNavigate();
  const { application, creditPaper: creditPaperId } = useParams();
  const creditPaper = useCreditPaper(application, creditPaperId);
  const { mutate: completeCreditPaper, isLoading: completeCreditPaperIsLoading } = useCompleteCreditPaper();
  const { mutate: updateCreditPaper } = useUpdateCreditPaper();
  const { addNotification } = useNotifications();

  const methods = useForm<CreditPaperWizardSchemaType>({
    resolver: zodResolver(creditPaperWizardSchema),
    defaultValues: {
      documentSetup: {
        documentName: '',
        introduction: {
          enabled: true,
          text: '',
        },
        businessBackground: {
          enabled: true,
          text: '',
        },
        managementExperience: {
          enabled: true,
          text: '',
        },
      },
      businessAndFacilityDetails: {
        consolidatedGroup: {
          scorecard: true,
          annualisedDataComments: true,
          financialAnalysis: true,
        },
        roleTree: true,
        businessDetails: [
          {
            name: 'Business 1',
            details: true,
            financialScorecard: true,
            financialAnalysis: true,
          },
          {
            name: 'Business 2',
            details: true,
            financialScorecard: true,
            financialAnalysis: true,
          },
        ],
        includeScenario: true,
        scenario: '',
        servicing: true,
        commentary: true,
      },
      annexures: {
        businessFeasibilities: [],
        personFeasibilities: [],
        peopleDetails: [
          {
            personalDetails: true,
            idInformation: true,
            creditInformation: true,
            addressHistory: true,
            assetsAndLiabilities: true,
            generalExpenses: true,
          },
        ],
      },
    },
    ...(creditPaper.isSuccess && { values: creditPaper.data }),
  });
  const { handleSubmit, setError, getValues } = methods;

  type Step = {
    back?: () => void;
    subtitle: string;
    onNext?: () => void;
    nextLabel?: string;
  };

  const CreateCreditPaperSteps = {
    documentSetup: 'documentSetup',
    businessAndFacilityDetails: 'businessAndFacilityDetails',
    annexures: 'annexures',
  } as const;

  type CreateCreditPaperStepsType = keyof typeof CreateCreditPaperSteps;

  type CreateCreditPaperWizardStepper = {
    [Key in CreateCreditPaperStepsType]: Step;
  };

  const handleComplete = useCallback(() => {
    completeCreditPaper(
      { application, creditPaper: creditPaperId },
      {
        onSuccess: (data) => navigate(`../${data.id}`),
        onError: () =>
          addNotification({
            title: 'Failed to create credit paper PDF',
            severity: 'error',
          }),
      }
    );
  }, [application, completeCreditPaper, creditPaperId, navigate, addNotification]);

  const stepper = useStepper<CreateCreditPaperWizardStepper>({
    documentSetup: {
      subtitle: 'Document Setup',
      back: () => true,
    },
    businessAndFacilityDetails: {
      subtitle: 'Business and Facility Details',
      back: () => true,
    },
    annexures: {
      back: () => {},
      nextLabel: 'Generate PDF',
      subtitle: 'Annexures',
    },
  });

  const handleUpdateCreditPaper = useCallback(() => {
    handleSubmit((data) => {
      updateCreditPaper(
        {
          application: application ?? '',
          creditPaper: creditPaperId ?? '',
          data,
        },
        {
          onSuccess: () => navigate('../'),
          onError: () =>
            addNotification({
              title: 'Failed to update draft',
              severity: 'error',
            }),
        }
      );
    })();
  }, [application, creditPaperId, handleSubmit, navigate, addNotification, updateCreditPaper]);

  const handleBack = useCallback(() => {
    if (stepper.isFirst) {
      navigate('../');
    }

    stepper.goToPrevious();
  }, [navigate, stepper]);

  const isBusinessAndFacilityDetailsValid = useCallback(() => {
    const data = getValues('businessAndFacilityDetails');
    const isInvalid =
      stepper.isCurrent(CreateCreditPaperSteps.businessAndFacilityDetails) &&
      data.includeScenario &&
      (data.scenario === '' || !data.scenario);

    if (isInvalid) {
      setError(
        'businessAndFacilityDetails.scenario',
        { type: 'custom', message: t('autocomplete.scenario', { ns: 'fields' }) },
        { shouldFocus: true }
      );
    }

    return !isInvalid;
  }, [setError, stepper, CreateCreditPaperSteps.businessAndFacilityDetails, getValues]);

  const validate = useCallback(() => {
    return isBusinessAndFacilityDetailsValid();
  }, [isBusinessAndFacilityDetailsValid]);

  const handleNext = useCallback(() => {
    handleSubmit((data) => {
      if (validate()) {
        updateCreditPaper(
          {
            application: application ?? '',
            creditPaper: creditPaperId ?? '',
            data,
          },
          {
            onSuccess: stepper.goToNext,
            onError: () =>
              addNotification({
                title: 'Failed to update draft',
                severity: 'error',
              }),
          }
        );
      }
    })();
  }, [application, creditPaperId, handleSubmit, addNotification, stepper, validate, updateCreditPaper]);

  return (
    <PageContainer size="lg" disableGutters={false}>
      <PageHeader>
        <NavigationBack label="Papers" buttonProps={{ onClick: () => navigate('../') }} />

        <PageTitle
          title={'Add Paper'}
          subtitle={stepper.current.subtitle}
          subaction={<Steps index={stepper.index} steps={3} />}
        />
      </PageHeader>

      <PageContent>
        <FormProvider {...methods}>
          {stepper.isCurrent(CreateCreditPaperSteps.documentSetup) && <CreditPaperDocumentSetup />}

          {stepper.isCurrent(CreateCreditPaperSteps.businessAndFacilityDetails) && (
            <CreditPaperBusinessAndFacilityDetails />
          )}

          {stepper.isCurrent(CreateCreditPaperSteps.annexures) && <CreditPaperAnnexures />}
        </FormProvider>
      </PageContent>

      <PageActions
        primaryAction={{
          text: stepper.current.nextLabel ?? 'Next',
          onClick: stepper.isLast ? handleComplete : handleNext,
          buttonProps: {
            loading: stepper.isLast && completeCreditPaperIsLoading ? true : false,
          },
        }}
        {...(stepper.isLast && {
          secondaryAction: {
            text: 'Save Draft',
            buttonProps: {
              variant: 'light',
            },
            onClick: handleUpdateCreditPaper,
          },
        })}
        tertiaryAction={{
          text: 'Back',
          buttonProps: {
            variant: 'light',
          },
          onClick: handleBack,
        }}
      />
    </PageContainer>
  );
};
