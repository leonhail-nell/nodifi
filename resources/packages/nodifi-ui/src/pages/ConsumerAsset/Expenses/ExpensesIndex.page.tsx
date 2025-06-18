import { zodResolver } from '@hookform/resolvers/zod';
import Map from '@mui/icons-material/Map';
import { Button, Stack, Typography } from '@mui/material';
import { useCallback, useState } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { Link, useNavigate, useParams } from 'react-router-dom';
import {
  AccommodationExpenses,
  BankStatementDataCard,
  EditAccommodationExpensesDrawer,
  MonthlyLivingExpenses,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  UnsavedChangesDialog,
} from '../../../components';
import { Modal } from '../../../constants';
import {
  useAccommodationExpenses,
  useApplicants,
  useEditMonthlyLivingExpenses,
  useFeatureAccess,
  useModal,
  useMonthlyLivingExpenses,
} from '../../../hooks';
import { useNotifications } from '../../../providers';
import { ExpensesSchemaType, expensesSchema } from '../../../schemas';
import { ApplicationFormNavigationButtonProps } from '../../../types';

type ExpensesIndexProps = {
  backButtonProps: ApplicationFormNavigationButtonProps;
  nextButtonProps?: ApplicationFormNavigationButtonProps;
};

export const ExpensesIndex = ({ backButtonProps, nextButtonProps }: ExpensesIndexProps) => {
  const { application } = useParams();
  const { addNotification } = useNotifications();
  const [open] = useModal(Modal.EditAccommodationExpenses);
  const { currentUser } = useFeatureAccess();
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
  const navigate = useNavigate();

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

  return (
    <PageContainer size={'lg'} disableGutters={false}>
      <PageHeader paddingX={{ xs: 2, sm: 0 }}>
        <PageTitle title="Expenses" />
      </PageHeader>

      <UnsavedChangesDialog shouldBlock={!isValid} onNavigate={handleSave} />

      <EditAccommodationExpensesDrawer applicants={applicants} expense={accommodationExpense} />

      <PageContent isLoading={isMonthlyLivingExpensesLoading || isAccommodationExpensesLoading || isApplicantsLoading}>
        <FormProvider {...methods}>
          <Stack spacing={2}>
            {!!accommodationExpenses?.length && (
              <Stack spacing={2}>
                <Typography variant="h4">Accommodation Expenses</Typography>

                <AccommodationExpenses
                  expenses={accommodationExpenses}
                  onClickEditRow={handleEditAccommodationExpense}
                />
              </Stack>
            )}

            <Stack direction={'row'} justifyContent={'space-between'} alignItems={'center'}>
              <Typography variant="h4">Monthly Household Living Expenses</Typography>

              <Link to={'./edit'}>
                <Button variant="light" startIcon={<Map />}>
                  Guided Form
                </Button>
              </Link>
            </Stack>

            {currentUser?.user?.features?.bankStatements && <BankStatementDataCard />}

            <MonthlyLivingExpenses />
          </Stack>
        </FormProvider>
      </PageContent>

      <PageActions
        primaryAction={
          nextButtonProps && {
            text: nextButtonProps.label ?? 'Next',
            onClick: () => navigate(nextButtonProps.to),
          }
        }
        tertiaryAction={{
          text: backButtonProps.label ?? 'Back',
          onClick: () => navigate(backButtonProps.to),
        }}
      />
    </PageContainer>
  );
};
