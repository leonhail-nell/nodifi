import { zodResolver } from '@hookform/resolvers/zod';
import { Stack, Typography } from '@mui/material';
import { useCallback, useMemo, useState } from 'react';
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
  useAccommodationExpensesForPerson,
  useApplicationType,
  useEditMonthlyLivingExpensesForPerson,
  useFeatureAccess,
  useModal,
  useMonthlyLivingExpensesForPerson,
  useNode,
} from '../../../hooks';
import { useNotifications } from '../../../providers';
import { MonthlyLivingExpensesOldFormSchemaType, monthlyLivingExpensesOldFormSchema } from '../../../schemas';

type ButtonProps = {
  label?: string;
  to: string;
};

type ExpensesIndexProps = {
  backButtonProps: ButtonProps;
  nextButtonProps?: ButtonProps;
};

export const CommercialAssetExpensesIndex = ({ backButtonProps, nextButtonProps }: ExpensesIndexProps) => {
  const { application, node: nodeId } = useParams();
  const { isCommercial } = useApplicationType();
  const { data: node } = useNode(application, nodeId);
  const { currentUser } = useFeatureAccess();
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
            </Stack>

            {currentUser?.user?.features?.bankStatements && !isCommercial && <BankStatementDataCard />}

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
