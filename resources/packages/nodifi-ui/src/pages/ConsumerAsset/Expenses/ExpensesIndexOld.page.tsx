import { zodResolver } from '@hookform/resolvers/zod';
import { Stack, Typography } from '@mui/material';
import { useCallback, useState } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';
import {
  AccommodationExpenses,
  BankStatementDataCard,
  EditAccommodationExpensesDrawer,
  MonthlyLivingExpensesOld,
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
  useEditMonthlyLivingExpensesOld,
  useFeatureAccess,
  useModal,
  useMonthlyLivingExpensesOld,
} from '../../../hooks';
import { useNotifications } from '../../../providers';
import { MonthlyLivingExpensesOldFormSchemaType, monthlyLivingExpensesOldFormSchema } from '../../../schemas';
import { ApplicationFormNavigationButtonProps } from '../../../types';

type ExpensesIndexProps = {
  backButtonProps: ApplicationFormNavigationButtonProps;
  nextButtonProps?: ApplicationFormNavigationButtonProps;
};

export const ExpensesIndexOld = ({ backButtonProps, nextButtonProps }: ExpensesIndexProps) => {
  const { application } = useParams();
  const { addNotification } = useNotifications();
  const [open] = useModal(Modal.EditAccommodationExpenses);
  const { currentUser } = useFeatureAccess();
  const [accommodationExpense, setAccommodationExpense] =
    useState<App.ApplicationForms.Expenses.Data.Responses.ExpenseData>();
  const { data: applicants, isLoading: isApplicantsLoading } = useApplicants(application);
  const { data, isSuccess, isLoading: isMonthlyLivingExpensesLoading } = useMonthlyLivingExpensesOld(application);
  const { data: accommodationExpenses, isLoading: isAccommodationExpensesLoading } =
    useAccommodationExpenses(application);
  const { mutate: editMonthlyLivingExpenses } = useEditMonthlyLivingExpensesOld({
    onSuccess: () => addNotification({ severity: 'success', title: 'Saved living expenses.' }),
    onError: () => addNotification({ severity: 'error', title: 'Failed to save living expenses.' }),
  });
  const navigate = useNavigate();

  const methods = useForm<MonthlyLivingExpensesOldFormSchemaType>({
    defaultValues: {
      foodAndClothing: '',
      transport: '',
      utilitiesAndRates: '',
      lifestyle: '',
      tvAndCommunication: '',
      childCareFees: '',
      familyMaintenance: '',
      insurance: '',
      education: '',
      otherLivingExpenses: '',
    },
    mode: 'onBlur',
    resolver: zodResolver(monthlyLivingExpensesOldFormSchema),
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

      <EditAccommodationExpensesDrawer applicants={applicants} assignedTo={[]} expense={accommodationExpense} />

      <PageContent isLoading={isMonthlyLivingExpensesLoading || isAccommodationExpensesLoading || isApplicantsLoading}>
        <FormProvider {...methods}>
          <Stack spacing={2}>
            <Stack spacing={2}>
              <Typography variant="h4">Accommodation Expenses</Typography>

              <AccommodationExpenses expenses={accommodationExpenses} onClickEditRow={handleEditAccommodationExpense} />
            </Stack>

            <Stack direction={'row'} justifyContent={'space-between'} alignItems={'center'}>
              <Typography variant="h4">Monthly Household Living Expenses</Typography>
            </Stack>

            {currentUser?.user?.features?.bankStatements && <BankStatementDataCard />}

            <MonthlyLivingExpensesOld />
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
