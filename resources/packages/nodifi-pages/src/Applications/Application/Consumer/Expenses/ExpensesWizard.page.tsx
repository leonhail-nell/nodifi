import { zodResolver } from '@hookform/resolvers/zod';
import { applications as paths } from '@nodifi/paths/shared/applications.paths';
import {
  CommercialAssetExpensesFormDefaults,
  ExpenseStep,
  ExpensesSchemaType,
  ExpensesWizardContent,
  ExpensesWizardStepper,
  ExpensesWizardSteps,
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
import { useCallback, useEffect, useMemo, useState } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';

const ExpensesWizard = ({ consumer = false }: { consumer?: boolean }) => {
  const { application } = useParams();
  const [queryEnabled, setQueryEnabled] = useState(true);
  const { data, isSuccess } = useMonthlyLivingExpenses(application, { enabled: queryEnabled });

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

  const stepperConfig: ExpensesWizardStepper = useMemo(
    () => ({
      propertyExpenses: {
        stepName: ExpensesWizardSteps.propertyExpenses,
        subtitle: 'Property Expenses',
        shouldSkip: !data?.displayableExpenses?.propertyExpenses,
      },
      utilitiesAndCommunications: {
        stepName: ExpensesWizardSteps.utilitiesAndCommunications,
        subtitle: 'Utilities & Communications',
        shouldSkip: false,
      },
      insurances: {
        stepName: ExpensesWizardSteps.insurances,
        subtitle: 'Insurances',
        shouldSkip: false,
      },
      education: {
        stepName: ExpensesWizardSteps.education,
        subtitle: 'Education',
        shouldSkip: false,
      },
      vehicleRunningCosts: {
        stepName: ExpensesWizardSteps.vehicleRunningCosts,
        subtitle: 'Vehicle Running Costs',
        shouldSkip: !data?.displayableExpenses?.anyVehicleExpenses,
      },
      otherGeneralLiving: {
        stepName: ExpensesWizardSteps.otherGeneralLiving,
        subtitle: 'Other General Living',
        shouldSkip: false,
      },
    }),
    [data?.displayableExpenses?.anyVehicleExpenses, data?.displayableExpenses?.propertyExpenses]
  );

  const stepper = useStepper(stepperConfig);
  const stepCount = useMemo(
    () => Object.values(stepperConfig).filter((step) => !step.shouldSkip).length,
    [stepperConfig]
  );

  const handleFocusFirstInput = useCallback(
    (step?: ExpenseStep) => {
      if (!step) return;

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

    // Prevent refetching after initial load to maintain stepper initial state
    // Ensures zeroing out values which are hidden otherwise won't be overwritten by a refetch
    if (isSuccess) {
      setQueryEnabled(false);
    }

    return () => clearTimeout(initialFocusTimeout);
  }, [isSuccess, setFocus]);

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
          subtitle={stepper.current?.subtitle}
          subaction={<Steps index={stepper.index} steps={stepCount} />}
        />
      </PageHeader>

      <UnsavedChangesDialog shouldBlock={!isValid} onNavigate={handleSave} />

      <PageContent>
        <FormProvider {...methods}>
          <ExpensesWizardContent
            consumer={consumer}
            stepper={stepper}
            displayableExpenses={data?.displayableExpenses}
          />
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
