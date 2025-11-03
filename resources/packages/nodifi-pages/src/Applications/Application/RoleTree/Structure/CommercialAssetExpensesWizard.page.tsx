import { zodResolver } from '@hookform/resolvers/zod';
import { Box, Stack, Typography } from '@mui/material';
import { applications as paths } from '@nodifi/paths/shared/applications.paths';
import {
  CommercialAssetExpensesFormDefaults,
  EducationExpenses,
  ExpenseHeading,
  ExpenseStep,
  ExpensesSchemaType,
  ExpensesWizardStepper,
  ExpensesWizardSteps,
  InsuranceExpenses,
  NavigationBack,
  OtherGeneralLivingExpenses,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  PropertyExpenses,
  Steps,
  UnsavedChangesDialog,
  UtilitiesAndCommunicationExpenses,
  VehicleRunningCostExpenses,
  expensesSchema,
  useApplicationType,
  useEditMonthlyLivingExpensesForPerson,
  useMonthlyLivingExpensesForPerson,
  useNode,
  useNotifications,
  useStepper,
} from '@nodifi/ui';
import { useCallback, useEffect, useMemo, useState } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';

const CommercialAssetExpensesWizard = ({ consumer = false }: { consumer?: boolean }) => {
  const { application, structure, node: nodeId } = useParams();
  const { isIndividualForBusiness } = useApplicationType();
  const { data: node } = useNode(application, nodeId);
  const [queryEnabled, setQueryEnabled] = useState(true);
  const { data, isSuccess } = useMonthlyLivingExpensesForPerson(application, node?.entity.id, {
    enabled: queryEnabled,
  });

  const { mutate: editMonthlyLivingExpenses, isLoading: isMutationLoading } = useEditMonthlyLivingExpensesForPerson({
    onSuccess: () => addNotification({ severity: 'success', title: 'Saved living expenses.' }),
    onError: () => addNotification({ severity: 'error', title: 'Failed to save living expenses.' }),
  });
  const navigate = useNavigate();
  const { addNotification } = useNotifications();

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
    [data?.displayableExpenses]
  );

  const stepper = useStepper(stepperConfig);
  const stepCount = useMemo(
    () => Object.values(stepperConfig).filter((step) => !step.shouldSkip).length,
    [stepperConfig]
  );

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

  const { back } = useMemo(() => {
    if (isIndividualForBusiness) {
      return {
        back: paths.applications.application.individual.guarantor.roleTree.structure.node.expenses.href(
          application,
          structure,
          nodeId
        ),
      };
    }
    return {
      back: paths.applications.application.business.entityStructure.roleTree.structure.node.expenses.href(
        application,
        structure,
        nodeId
      ),
    };
  }, [application, isIndividualForBusiness, structure, nodeId]);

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
      navigate(back);

      return;
    }

    stepper.goToNext(handleFocusFirstInput);
  }, [handleFocusFirstInput, navigate, stepper, back]);

  const handleNext = useCallback(async () => {
    if (!application || !node?.entity.id) return;

    if (!isDirty) {
      return handleNextStep();
    }

    handleSubmit(
      (data) =>
        editMonthlyLivingExpenses(
          { application, person: node?.entity.id, data },
          {
            onSuccess: handleNextStep,
          }
        ),
      (errors) => console.error('Form errors: ', errors)
    )();
  }, [application, node?.entity.id, editMonthlyLivingExpenses, handleNextStep, handleSubmit, isDirty]);

  const handleSave = useCallback(() => {
    if (!application || !node?.entity.id) return;

    if (isDirty) {
      handleSubmit(
        (data) => editMonthlyLivingExpenses({ application, person: node?.entity.id, data }),
        (errors) => console.error('Form errors: ', errors)
      )();
    }
  }, [application, node?.entity.id, editMonthlyLivingExpenses, handleSubmit, isDirty]);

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
    <PageContainer size={consumer ? 'md' : 'xl'} disableGutters={false}>
      <PageHeader paddingX={{ xs: 2, sm: 0 }}>
        <NavigationBack to={back} />

        <PageTitle
          title="Living Expenses"
          subtitle={stepper.current?.subtitle}
          subaction={<Steps index={stepper.index} steps={stepCount} />}
        />
      </PageHeader>

      <UnsavedChangesDialog shouldBlock={!isValid} onNavigate={handleSave} />

      <PageContent>
        <Stack spacing={3}>
          {consumer && (
            <Box paddingX={{ xs: 2, sm: 0 }}>
              <Typography variant="body2">Enter the amount you would spend on the following per month.</Typography>
            </Box>
          )}

          <Box>
            {!consumer && <ExpenseHeading title={'Type'} value={'Monthly Total'} background />}
            <FormProvider {...methods}>
              {stepper.isCurrent(ExpensesWizardSteps.propertyExpenses) && <PropertyExpenses footerTotal />}
              {stepper.isCurrent(ExpensesWizardSteps.utilitiesAndCommunications) && (
                <UtilitiesAndCommunicationExpenses footerTotal />
              )}
              {stepper.isCurrent(ExpensesWizardSteps.insurances) && <InsuranceExpenses footerTotal />}
              {stepper.isCurrent(ExpensesWizardSteps.education) && <EducationExpenses footerTotal />}
              {stepper.isCurrent(ExpensesWizardSteps.vehicleRunningCosts) && <VehicleRunningCostExpenses footerTotal />}
              {stepper.isCurrent(ExpensesWizardSteps.otherGeneralLiving) && <OtherGeneralLivingExpenses footerTotal />}
            </FormProvider>
          </Box>
        </Stack>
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

export default CommercialAssetExpensesWizard;
