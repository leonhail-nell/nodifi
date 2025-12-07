import {
  EditFinancialAnalysisSchemaType,
  ObservationsContent,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  useNode,
  useNotifications,
  useRoleTree,
  useUpdateFinancialAnalysis,
} from '@nodifi/ui';
import { Dispatch, SetStateAction, useCallback, useEffect, useMemo } from 'react';
import { useFormContext } from 'react-hook-form';
import { useOutletContext, useParams } from 'react-router';

const Observations = () => {
  const { mutate: updateFinancialAnalysis, isLoading: updateFinancialAnalysisIsLoading } = useUpdateFinancialAnalysis();
  const { application, node: nodeId } = useParams();
  const { data: roleTree } = useRoleTree(application);
  const { data: node } = useNode(application, nodeId);
  const { addNotification } = useNotifications();

  const calculator = useMemo(
    () => node?.meta?.financialScorecardId ?? roleTree?.financialScorecardId,
    [node?.meta?.financialScorecardId, roleTree?.financialScorecardId]
  );

  const [setCurrentTab] = useOutletContext<[Dispatch<SetStateAction<string | false>>]>();
  const { control, handleSubmit } = useFormContext<EditFinancialAnalysisSchemaType>();

  const handleSave = useCallback(() => {
    handleSubmit(
      (data) =>
        updateFinancialAnalysis(
          {
            application,
            calculator,
            data,
          },
          {
            onSuccess: () =>
              addNotification({
                title: 'Successfully Saved',
                severity: 'success',
              }),
            onError: () =>
              addNotification({
                title: 'Failed to update financial analysis',
                severity: 'error',
              }),
          }
        ),
      (errors) => console.error('Form errors: ', errors)
    )();
  }, [addNotification, application, calculator, handleSubmit, updateFinancialAnalysis]);

  useEffect(() => {
    setCurrentTab('observations');
  }, [setCurrentTab]);

  return (
    <PageContainer size={'md'} disableGutters={false}>
      <PageHeader>
        <PageTitle title={'Observations'} />
      </PageHeader>

      <PageContent>
        <ObservationsContent control={control} />
      </PageContent>

      <PageActions
        primaryAction={{
          text: 'Save',
          onClick: handleSave,
          buttonProps: {
            loading: updateFinancialAnalysisIsLoading,
          },
        }}
      />
    </PageContainer>
  );
};

export default Observations;
