import { zodResolver } from '@hookform/resolvers/zod';
import { applications as paths } from '@nodifi/paths/shared/applications.paths';
import {
  CommercialAssetExpensesFormDefaults,
  CommercialAssetExpensesIndexContent,
  ExpensesSchemaType,
  Modal,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  UnsavedChangesDialog,
  expensesSchema,
  useAccommodationExpensesForPerson,
  useApplicationType,
  useEditMonthlyLivingExpensesForPerson,
  useModal,
  useMonthlyLivingExpensesForPerson,
  useNode,
  useNotifications,
} from '@nodifi/ui';
import { useCallback, useMemo, useState } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';

const CommercialAssetExpensesIndex = () => {
  const { application, structure, node: nodeId } = useParams();
  const { isCommercial, isIndividualForBusiness } = useApplicationType();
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

  const { back } = useMemo(() => {
    if (isCommercial) {
      return {
        back: paths.applications.application.commercial.discovery.roleTree.structure.node.assetsAndLiabilities.href(
          application,
          structure,
          nodeId
        ),
      };
    }

    if (isIndividualForBusiness) {
      return {
        back: paths.applications.application.individual.guarantor.roleTree.structure.node.assetsAndLiabilities.href(
          application,
          structure,
          nodeId
        ),
      };
    }

    return {
      back: paths.applications.application.business.entityStructure.roleTree.structure.node.assetsAndLiabilities.href(
        application,
        structure,
        nodeId
      ),
    };
  }, [structure, application, nodeId, isCommercial, isIndividualForBusiness]);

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
    <PageContainer size={'xl'} disableGutters={false}>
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
          onClick: () => navigate(back),
        }}
      />
    </PageContainer>
  );
};

export default CommercialAssetExpensesIndex;
