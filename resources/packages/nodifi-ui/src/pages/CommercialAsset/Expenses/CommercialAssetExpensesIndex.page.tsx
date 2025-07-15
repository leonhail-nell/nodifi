import { zodResolver } from '@hookform/resolvers/zod';
import Map from '@mui/icons-material/Map';
import { Button, Stack, Typography } from '@mui/material';
import { useCallback, useMemo, useState } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { Link, useNavigate, useParams } from 'react-router-dom';
import {
  AccommodationExpenses,
  BankStatementDataCard,
  BankStatementsLoader,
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
  useAccommodationExpensesForPerson,
  useEditMonthlyLivingExpensesForPerson,
  useModal,
  useMonthlyLivingExpensesForPerson,
  useNode,
} from '../../../hooks';
import { useNotifications } from '../../../providers';
import { ExpensesSchemaType, expensesSchema } from '../../../schemas';

type ButtonProps = {
  label?: string;
  to: string;
};

type ExpensesIndexProps = {
  backButtonProps: ButtonProps;
};

export const CommercialAssetExpensesIndex = ({ backButtonProps }: ExpensesIndexProps) => {
  const { application, node: nodeId } = useParams();
  const { data: node } = useNode(application, nodeId);
  const { addNotification } = useNotifications();
  const [open] = useModal(Modal.EditAccommodationExpenses);

  const [accommodationExpense, setAccommodationExpense] =
    useState<App.ApplicationForms.Expenses.Data.Responses.ExpenseData>();
  const {
    data,
    isSuccess,
    isLoading: isMonthlyLivingExpensesLoading,
  } = useMonthlyLivingExpensesForPerson(application, node?.entity.id);
  const { data: accommodationExpenses } = useAccommodationExpensesForPerson(application, node?.entity.id);
  const { mutate: editMonthlyLivingExpenses } = useEditMonthlyLivingExpensesForPerson({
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

  const monthlyLivingExpenses = methods.watch();

  const handleEditAccommodationExpense = useCallback(
    (data: App.ApplicationForms.Expenses.Data.Responses.ExpenseData) => {
      setAccommodationExpense(data);
      open();
    },
    [open]
  );

  const applicants = useMemo(() => {
    if (node) {
      return [node];
    }

    return [];
  }, [node]);

  const assignedTo = useMemo(() => {
    if (node?.entity.id) {
      return [node.entity.id];
    }

    return [];
  }, [node?.entity.id]);

  const handleSave = useCallback(() => {
    if (!application || !node?.entity.id) return;

    if (isDirty) {
      handleSubmit(
        (data) => {
          editMonthlyLivingExpenses({ application, person: node?.entity.id, data });
        },
        (errors) => console.error('Form errors: ', errors)
      )();
    }
  }, [application, editMonthlyLivingExpenses, handleSubmit, isDirty, node?.entity.id]);

  return (
    <PageContainer size={'lg'} disableGutters={false}>
      <PageHeader paddingX={{ xs: 2, sm: 0 }}>
        <PageTitle title="Expenses" />
      </PageHeader>

      <UnsavedChangesDialog shouldBlock={!isValid} onNavigate={handleSave} />

      <EditAccommodationExpensesDrawer applicants={applicants} assignedTo={assignedTo} expense={accommodationExpense} />

      <PageContent isLoading={isMonthlyLivingExpensesLoading}>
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

            <MonthlyLivingExpenses />
          </Stack>
        </FormProvider>
      </PageContent>

      <PageActions
        primaryAction={{
          text: 'Save',
          onClick: handleSave,
        }}
        tertiaryAction={{
          text: backButtonProps.label ?? 'Back',
          onClick: () => navigate(backButtonProps.to),
        }}
      />
    </PageContainer>
  );
};
