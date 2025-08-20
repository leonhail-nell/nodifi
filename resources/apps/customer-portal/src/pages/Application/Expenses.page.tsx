import { paths } from '@/routes/paths';
import { zodResolver } from '@hookform/resolvers/zod';
import { Typography } from '@mui/material';
import {
  expensesSchema,
  ExpensesSchemaType,
  MonthlyLivingExpenses,
  NavigationBack,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  useEditMonthlyLivingExpenses,
  useMonthlyLivingExpenses,
  useNotifications,
} from '@nodifi/ui';
import { useCallback } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';

const Expenses = () => {
  const { applicationId } = useParams();
  const { addNotification } = useNotifications();
  const navigate = useNavigate();

  const { data, isSuccess, isLoading: isMonthlyLivingExpensesLoading } = useMonthlyLivingExpenses(applicationId);
  const { mutate: editMonthlyLivingExpenses, isPending: updateLivingExpensesIsLoading } = useEditMonthlyLivingExpenses({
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
    formState: { isDirty },
  } = methods;

  const handleSave = useCallback(() => {
    if (!applicationId) {
      console.error('No application ID found');
      return;
    }

    if (isDirty) {
      handleSubmit(
        (data) => {
          editMonthlyLivingExpenses({ application: applicationId, data });
        },
        (errors) => console.error('Form errors: ', errors)
      )();
    }
  }, [applicationId, editMonthlyLivingExpenses, handleSubmit, isDirty]);

  if (!applicationId) {
    return null;
  }

  return (
    <PageContainer size={'lg'} disableGutters={false}>
      <PageHeader>
        <NavigationBack to={paths.applications.application.href(applicationId)} />

        <PageTitle title={'Monthly Expenses'} />
      </PageHeader>

      <PageContent isLoading={isMonthlyLivingExpensesLoading} spacing={2}>
        <Typography>Please enter your average monthly living expenses for your household.</Typography>

        <FormProvider {...methods}>
          <MonthlyLivingExpenses />
        </FormProvider>
      </PageContent>

      <PageActions
        primaryAction={{
          text: 'Save',
          onClick: handleSave,
          buttonProps: { loading: updateLivingExpensesIsLoading },
        }}
        secondaryAction={{
          text: 'Cancel',
          onClick: () => navigate(paths.applications.application.href(applicationId)),
        }}
      />
    </PageContainer>
  );
};

export default Expenses;
