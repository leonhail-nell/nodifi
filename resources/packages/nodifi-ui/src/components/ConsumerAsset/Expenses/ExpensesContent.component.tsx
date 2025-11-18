import { zodResolver } from '@hookform/resolvers/zod';
import Map from '@mui/icons-material/Map';
import { Button, Stack, Typography } from '@mui/material';
import { useCallback, useState } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { Link, useParams } from 'react-router-dom';
import { Modal } from '../../../constants';
import {
  useAccommodationExpenses,
  useApplicants,
  useEditMonthlyLivingExpenses,
  useModal,
  useMonthlyLivingExpenses,
} from '../../../hooks';
import { useNotifications } from '../../../providers';
import { expensesSchema, ExpensesSchemaType } from '../../../schemas';
import { BankStatementsLoader } from '../../BankStatements/BankStatementsLoader.component';
import { AccommodationExpenses } from '../../Blocks/Expenses/AccommodationExpenses.component';
import { EditAccommodationExpensesDrawer } from '../../Blocks/Expenses/EditAccommodationExpensesDrawer.component';
import { MonthlyLivingExpenses } from '../../Blocks/Expenses/MonthlyLivingExpenses.component';
import { BankStatementDataCard } from '../../Cards/BankStatementDataCard.component';
import { PageLoader } from '../../common/Page/PageLoader';
import { UnsavedChangesDialog } from '../../FinancialScorecard/UnsavedChangesDialog.component';

export const ExpensesContent = () => {
  const { application } = useParams();
  const { addNotification } = useNotifications();
  const [open] = useModal(Modal.EditAccommodationExpenses);
  const [accommodationExpense, setAccommodationExpense] =
    useState<App.ApplicationForms.Expenses.Data.Responses.ExpenseData>();
  const { data: applicants, isLoading: isApplicantsLoading } = useApplicants(application);
  const { data, isSuccess, isLoading: isMonthlyLivingExpensesLoading } = useMonthlyLivingExpenses(application);
  const { data: accommodationExpenses, isLoading: isAccommodationExpensesLoading } =
    useAccommodationExpenses(application);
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
    watch,
    formState: { isValid, isDirty },
  } = methods;

  const monthlyLivingExpenses = watch();

  const handleEditAccommodationExpense = useCallback(
    (data: App.ApplicationForms.Expenses.Data.Responses.ExpenseData) => {
      setAccommodationExpense(data);
      open();
    },
    [open]
  );

  const handleSave = useCallback(() => {
    if (!application) return;

    if (isDirty) {
      handleSubmit(
        (data) => {
          editMonthlyLivingExpenses({ application, data });
        },
        (errors) => console.error('Form errors: ', errors)
      )();
    }
  }, [application, editMonthlyLivingExpenses, handleSubmit, isDirty]);

  if (isMonthlyLivingExpensesLoading || isAccommodationExpensesLoading || isApplicantsLoading) {
    return <PageLoader isLoading />;
  }

  return (
    <Stack>
      <UnsavedChangesDialog shouldBlock={!isValid && isDirty} onNavigate={handleSave} />

      <EditAccommodationExpensesDrawer applicants={applicants} expense={accommodationExpense} />
      <FormProvider {...methods}>
        <Stack spacing={2}>
          <Stack spacing={2}>
            <Typography variant="h4">Accommodation Expenses</Typography>

            <AccommodationExpenses expenses={accommodationExpenses} onClickEditRow={handleEditAccommodationExpense} />
          </Stack>

          <Stack direction={'row'} justifyContent={'space-between'} alignItems={'center'}>
            <Typography variant="h4">Monthly Household Living Expenses</Typography>

            <Link to={'./edit'}>
              <Button variant="light" startIcon={<Map />}>
                Guided Form
              </Button>
            </Link>
          </Stack>

          <BankStatementsLoader>
            <BankStatementDataCard monthlyLivingExpenses={monthlyLivingExpenses} />
          </BankStatementsLoader>

          <MonthlyLivingExpenses displayableExpenses={data?.displayableExpenses} />
        </Stack>
      </FormProvider>
    </Stack>
  );
};
