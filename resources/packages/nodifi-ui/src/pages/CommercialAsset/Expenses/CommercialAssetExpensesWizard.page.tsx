import { zodResolver } from '@hookform/resolvers/zod';
import { Box, Stack, Typography } from '@mui/material';
import { useCallback, useEffect } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';
import {
  EducationExpenses,
  ExpenseHeading,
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
} from '../../../components';
import {
  useEditMonthlyLivingExpensesForPerson,
  useMonthlyLivingExpensesForPerson,
  useNode,
  useStepper,
} from '../../../hooks';
import { useNotifications } from '../../../providers';
import { ExpensesSchemaType, expensesSchema } from '../../../schemas';

type Step = {
  stepName: ExpensesWizardStepsType;
  subtitle: string;
};

export const ExpensesWizardSteps = {
  propertyExpenses: 'propertyExpenses',
  utilitiesAndCommunications: 'utilitiesAndCommunications',
  insurances: 'insurances',
  education: 'education',
  vehicleRunningCosts: 'vehicleRunningCosts',
  otherGeneralLiving: 'otherGeneralLiving',
} as const;

export type ExpensesWizardStepsType = keyof typeof ExpensesWizardSteps;

export type ExpensesWizardStepper = {
  [Key in ExpensesWizardStepsType]: Step;
};

export const CommercialAssetExpensesWizard = ({ consumer = false }: { consumer?: boolean }) => {
  const { application, node: nodeId } = useParams();
  const { data: node } = useNode(application, nodeId);
  const { data, isSuccess } = useMonthlyLivingExpensesForPerson(application, node?.entity.id);
  const { mutate: editMonthlyLivingExpenses, isLoading: isMutationLoading } = useEditMonthlyLivingExpensesForPerson({
    onSuccess: () => addNotification({ severity: 'success', title: 'Saved living expenses.' }),
    onError: () => addNotification({ severity: 'error', title: 'Failed to save living expenses.' }),
  });
  const navigate = useNavigate();
  const { addNotification } = useNotifications();

  const methods = useForm<ExpensesSchemaType>({
    defaultValues: {
      total: '',
      propertyExpenses: {
        ownerOccupiedPropertyMaintenance: '',
        ownerOccupiedCouncilRates: '',
        investmentPropertyMaintenance: '',
        investmentPropertyCouncilRates: '',
        bodyCorporateStrataLandTax: '',
      },
      utilitiesAndCommunications: {
        electricity: '',
        gas: '',
        water: '',
        phoneAndInternet: '',
        payTvAndStreamingServices: '',
      },
      insurances: {
        homeAndContentsInsurance: '',
        motorVehicleInsurance: '',
        otherVehicleInsurance: '',
        healthInsurance: '',
        sicknessAccidentIncomeLifeInsurance: '',
        otherInsurance: '',
      },
      education: {
        earlyChildhoodEducation: '',
        publicSchooling: '',
        privateSchooling: '',
        higherEducationAndCourses: '',
      },
      vehicleRunningCosts: {
        motorVehicleRegistration: '',
        motorVehicleMaintenance: '',
        motorVehicleFuel: '',
        otherVehicleRegistration: '',
        otherVehicleMaintenance: '',
        otherVehicleFuel: '',
      },
      otherGeneralLiving: {
        groceriesFoodAndAlcohol: '',
        clothingAndPersonalCare: '',
        medicalAndHealth: '',
        recreationAndEntertainment: '',
        holidaysAndTravel: '',
        gambling: '',
        publicTransportAndParking: '',
        petCare: '',
        familyMaintenance: '',
        otherGeneralLiving: '',
      },
    },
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
      navigate('../');

      return;
    }

    stepper.goToNext(handleFocusFirstInput);
  }, [handleFocusFirstInput, navigate, stepper]);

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

    return () => clearTimeout(initialFocusTimeout);
  }, [setFocus]);

  return (
    <PageContainer size={consumer ? 'md' : 'lg'} disableGutters={false}>
      <PageHeader paddingX={{ xs: 2, sm: 0 }}>
        <NavigationBack buttonProps={{ onClick: () => navigate('../') }} />

        <PageTitle
          title="Living Expenses"
          subtitle={stepper.current.subtitle}
          subaction={<Steps index={stepper.index} steps={6} />}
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
