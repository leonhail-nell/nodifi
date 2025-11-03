import { zodResolver } from '@hookform/resolvers/zod';
import { useCallback, useState } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';
import {
  CommercialAssetExpensesIndexContent,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  UnsavedChangesDialog,
} from '../../../../../components';
import { CommercialAssetExpensesFormDefaults, Modal } from '../../../../../constants';
import {
  useAccommodationExpensesForPerson,
  useEditMonthlyLivingExpensesForPerson,
  useModal,
  useMonthlyLivingExpensesForPerson,
  useNode,
} from '../../../../../hooks';
import { useNotifications } from '../../../../../providers';
import { ExpensesSchemaType, expensesSchema } from '../../../../../schemas';

const CommercialAssetExpensesIndex = () => {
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
    defaultValues: CommercialAssetExpensesFormDefaults,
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

      <PageContent isLoading={isMonthlyLivingExpensesLoading}>
        <UnsavedChangesDialog shouldBlock={!isValid} onNavigate={handleSave} />
        <FormProvider {...methods}>
          <CommercialAssetExpensesIndexContent
            monthlyLivingExpenses={monthlyLivingExpenses}
            accommodationExpenses={accommodationExpenses}
            accommodationExpense={accommodationExpense}
            onEditAccommodationExpense={handleEditAccommodationExpense}
            displayableExpenses={data?.displayableExpenses}
          />
        </FormProvider>
      </PageContent>

      <PageActions
        primaryAction={{
          text: 'Save',
          onClick: handleSave,
        }}
        tertiaryAction={{
          text: 'Back',
          onClick: () => navigate('../assets-and-liabilities'),
        }}
      />
    </PageContainer>
  );
};
export default CommercialAssetExpensesIndex;
