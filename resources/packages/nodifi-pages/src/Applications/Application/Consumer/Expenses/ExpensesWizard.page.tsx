import { zodResolver } from '@hookform/resolvers/zod';
import { applications as paths } from '@nodifi/paths/shared/applications.paths';
import {
  CommercialAssetExpensesFormDefaults,
  ExpensesSchemaType,
  ExpensesWizardContent,
  NavigationBack,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  Steps,
  UnsavedChangesDialog,
  expensesSchema,
  useEditMonthlyLivingExpenses,
  useMonthlyLivingExpenses,
  useNotifications,
  useStepper,
} from '@nodifi/ui';
import { useCallback, useEffect } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';

type Step = {
  stepName: ExpensesWizardStepsType;
  subtitle: string;
};

const ExpensesWizardSteps = {
  propertyExpenses: 'propertyExpenses',
  utilitiesAndCommunications: 'utilitiesAndCommunications',
  insurances: 'insurances',
  education: 'education',
  vehicleRunningCosts: 'vehicleRunningCosts',
  otherGeneralLiving: 'otherGeneralLiving',
} as const;

type ExpensesWizardStepsType = keyof typeof ExpensesWizardSteps;

type ExpensesWizardStepper = {
  [Key in ExpensesWizardStepsType]: Step;
};

const ExpensesWizard = ({ consumer = false }: { consumer?: boolean }) => {
  const { application } = useParams();
  const { data, isSuccess } = useMonthlyLivingExpenses(application);
  const { mutate: editMonthlyLivingExpenses, isLoading: isMutationLoading } = useEditMonthlyLivingExpenses({
    onSuccess: () => addNotification({ severity: 'success', title: 'Saved living expenses.' }),
    onError: () => addNotification({ severity: 'error', title: 'Failed to save living expenses.' }),
  });
  const navigate = useNavigate();
  const { addNotification } = useNotifications();

  const methods = useForm<ExpensesSchemaType>({
    defaultValues: CommercialAssetExpensesFormDefaults,
    resolver: zodResolver(expensesSchema),
    mode: 'onBlur',
    ...(isSuccess && { values: data }),
  });
  const {
    handleSubmit,
    setFocus,
    formState: { isDirty, isValid },
  } = methods;

  const stepper = useStepper<ExpensesWizardStepper>({
    propertyExpenses: {
      stepName: ExpensesWizardSteps.propertyExpenses,
      subtitle: 'Property Expenses',
    },
    utilitiesAndCommunications: {
      stepName: ExpensesWizardSteps.utilitiesAndCommunications,
      subtitle: 'Utilities & Communications',
    },
    insurances: {
      stepName: ExpensesWizardSteps.insurances,
      subtitle: 'Insurances',
    },
    education: {
      stepName: ExpensesWizardSteps.education,
      subtitle: 'Education',
    },
    vehicleRunningCosts: {
      stepName: ExpensesWizardSteps.vehicleRunningCosts,
      subtitle: 'Vehicle Running Costs',
    },
    otherGeneralLiving: {
      stepName: ExpensesWizardSteps.otherGeneralLiving,
      subtitle: 'Other General Living',
    },
  });

  const handleFocusFirstInput = useCallback(
    (step: Step) => {
      if (step.stepName === ExpensesWizardSteps.propertyExpenses) {
        setTimeout(() => {
          setFocus('propertyExpenses.ownerOccupiedPropertyMaintenance');
        }, 100);
      }

      if (step.stepName === ExpensesWizardSteps.utilitiesAndCommunications) {
        setTimeout(() => {
          setFocus('utilitiesAndCommunications.electricity');
        }, 100);
      }

      if (step.stepName === ExpensesWizardSteps.insurances) {
        setTimeout(() => {
          setFocus('insurances.homeAndContentsInsurance');
        }, 100);
      }

      if (step.stepName === ExpensesWizardSteps.education) {
        setTimeout(() => {
          setFocus('education.earlyChildhoodEducation');
        }, 100);
      }

      if (step.stepName === ExpensesWizardSteps.vehicleRunningCosts) {
        setTimeout(() => {
          setFocus('vehicleRunningCosts.motorVehicleRegistration');
        }, 100);
      }

      if (step.stepName === ExpensesWizardSteps.otherGeneralLiving) {
        setTimeout(() => {
          setFocus('otherGeneralLiving.groceriesFoodAndAlcohol');
        }, 100);
      }
    },
    [setFocus]
  );

  const handleNextStep = useCallback(() => {
    if (stepper.isLast) {
      navigate(paths.applications.application.individual.expenses.href(application));

      return;
    }

    stepper.goToNext(handleFocusFirstInput);
  }, [handleFocusFirstInput, navigate, stepper, application]);

  const handleNext = useCallback(async () => {
    if (!application) return;

    if (!isDirty) {
      return handleNextStep();
    }

    handleSubmit(
      (data) =>
        editMonthlyLivingExpenses(
          { application, data },
          {
            onSuccess: handleNextStep,
          }
        ),
      (errors) => console.error('Form errors: ', errors)
    )();
  }, [application, editMonthlyLivingExpenses, handleNextStep, handleSubmit, isDirty]);

  const handleSave = useCallback(() => {
    if (!application) return;

    if (isDirty) {
      handleSubmit(
        (data) => editMonthlyLivingExpenses({ application, data }),
        (errors) => console.error('Form errors: ', errors)
      )();
    }
  }, [application, editMonthlyLivingExpenses, handleSubmit, isDirty]);

  useEffect(() => {
    const initialFocusTimeout = setTimeout(() => {
      setFocus('propertyExpenses.ownerOccupiedPropertyMaintenance');
    }, 100);

    return () => clearTimeout(initialFocusTimeout);
  }, [setFocus]);

  return (
    <PageContainer size={consumer ? 'md' : 'lg'} disableGutters={false}>
      <PageHeader paddingX={{ xs: 2, sm: 0 }}>
        <NavigationBack
          buttonProps={{
            onClick: () => navigate(paths.applications.application.individual.expenses.href(application)),
          }}
        />

        <PageTitle
          title="Living Expenses"
          subtitle={stepper.current.subtitle}
          subaction={<Steps index={stepper.index} steps={6} />}
        />
      </PageHeader>

      <UnsavedChangesDialog shouldBlock={!isValid} onNavigate={handleSave} />

      <PageContent>
        <FormProvider {...methods}>
          <ExpensesWizardContent consumer={consumer} stepper={stepper} />
        </FormProvider>
      </PageContent>

      <PageActions
        primaryAction={{
          text: 'Next',
          onClick: handleNext,
          buttonProps: {
            loading: isMutationLoading,
          },
        }}
        {...(!stepper.isFirst && {
          tertiaryAction: {
            text: 'Back',
            onClick: () => stepper.goToPrevious(handleFocusFirstInput),
          },
        })}
      />
    </PageContainer>
  );
};

export default ExpensesWizard;
