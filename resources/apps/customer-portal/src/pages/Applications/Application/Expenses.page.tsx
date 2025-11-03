import { NavigationBack } from '@/components/common/NavigationBack.component';
import { zodResolver } from '@hookform/resolvers/zod';
import { Stack, Typography } from '@mui/material';
import { customerPortalPaths as paths } from '@nodifi/paths/apps/customer-portal.paths';
import {
  expensesSchema,
  ExpensesSchemaType,
  MonthlyLivingExpenses,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  UnsavedChangesDialog,
  useEditMonthlyLivingExpenses,
  useMonthlyLivingExpenses,
  useNavigation,
  useNotifications,
  useValidatedParams,
} from '@nodifi/ui';
import { useCallback, useRef } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate } from 'react-router-dom';

const Expenses = () => {
  const ignoreValidationBlockRef = useRef(false);
  const navigate = useNavigate();
  const { application } = useValidatedParams('application');
  const { onBackNavigation, backNavigationLabel } = useNavigation({
    onNavigate: () => navigate(paths.applications.application.individual.href(application)),
    navigateLabel: 'Application',
  });

  const { addNotification } = useNotifications();
  const { data, isSuccess, isLoading: isMonthlyLivingExpensesLoading } = useMonthlyLivingExpenses(application);
  const { mutate: editMonthlyLivingExpenses } = useEditMonthlyLivingExpenses({
    onSuccess: () => addNotification({ severity: 'success', title: 'Saved living expenses.' }),
    onError: () => addNotification({ severity: 'error', title: 'Failed to save living expenses.' }),
  });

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
    mode: 'onBlur',
    resolver: zodResolver(expensesSchema),
    ...(isSuccess && { values: data }),
  });

  const {
    handleSubmit,
    formState: { isValid, isDirty },
  } = methods;

  const handleSave = useCallback(() => {
    handleSubmit(
      (data) => {
        if (!isDirty || ignoreValidationBlockRef.current) {
          return;
        }

        editMonthlyLivingExpenses({ application, data });
      },
      (errors) => console.error('Form errors: ', errors)
    )();
  }, [application, editMonthlyLivingExpenses, handleSubmit, isDirty]);

  return (
    <PageContainer size={'md'} disableGutters={false}>
      <UnsavedChangesDialog shouldBlock={() => !isValid && !ignoreValidationBlockRef.current} onNavigate={handleSave} />

      <PageHeader spacing={2}>
        <NavigationBack label={backNavigationLabel} onClick={onBackNavigation} />

        <PageTitle title={'Monthly Expenses'} />
      </PageHeader>

      <PageContent isLoading={isMonthlyLivingExpensesLoading} spacing={2}>
        <Typography>Please enter your average monthly living expenses for your household.</Typography>

        <Stack marginX={-2}>
          <FormProvider {...methods}>
            <MonthlyLivingExpenses displayableExpenses={data?.displayableExpenses} />
          </FormProvider>
        </Stack>
      </PageContent>

      <PageActions
        primaryAction={{
          text: 'Save',
          onClick: () => navigate(paths.applications.application.individual.href(application)),
        }}
        secondaryAction={{
          text: 'Cancel',
          onClick: () => {
            ignoreValidationBlockRef.current = true;
            navigate(paths.applications.application.individual.href(application));
          },
        }}
      />
    </PageContainer>
  );
};

export default Expenses;
