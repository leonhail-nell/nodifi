import HelpOutlineOutlinedIcon from '@mui/icons-material/HelpOutlineOutlined';
import {
  EditFinancialAnalysisSchemaType,
  FormulaDrawer,
  FundingAndDebtServicingContent,
  Modal,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  PageTitleProps,
  useModal,
  useNode,
  useNotifications,
  useRoleTree,
  useUpdateFinancialAnalysis,
  useValidatedParams,
} from '@nodifi/ui';
import { Dispatch, SetStateAction, useCallback, useEffect, useMemo } from 'react';
import { useFormContext } from 'react-hook-form';
import { useOutletContext } from 'react-router';

const FundingAndDebtServicing = () => {
  const { mutate: updateFinancialAnalysis, isPending: updateFinancialAnalysisIsLoading } = useUpdateFinancialAnalysis();
  const { application, node: nodeId } = useValidatedParams(['application', 'node']);
  const [openFormulas] = useModal(Modal.FormulaDrawer);
  const { data: roleTree } = useRoleTree(application);
  const { data: node } = useNode(application, nodeId);
  const notification = useNotifications();
  const pageActions = useMemo((): PageTitleProps['actions'] => {
    return [
      {
        label: 'View Formulas',
        onClick: openFormulas,
        icon: HelpOutlineOutlinedIcon,
        variant: 'text',
      },
    ];
  }, [openFormulas]);
  const calculator = useMemo(
    () => node?.meta?.financialScorecardId ?? roleTree?.financialScorecardId,
    [node?.meta?.financialScorecardId, roleTree?.financialScorecardId]
  );

  const [setCurrentTab] = useOutletContext<[Dispatch<SetStateAction<string | false>>]>();
  const { handleSubmit, control } = useFormContext<EditFinancialAnalysisSchemaType>();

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
              notification.addNotification({
                title: 'Successfully Saved',
                severity: 'success',
              }),
            onError: () =>
              notification.addNotification({
                title: 'Failed to update financial analysis',
                severity: 'error',
              }),
          }
        ),
      (errors) => console.error('Form errors: ', errors)
    )();
  }, [application, calculator, handleSubmit, notification, updateFinancialAnalysis]);

  useEffect(() => {
    setCurrentTab('funding-debt-servicing');
  }, [setCurrentTab]);

  return (
    <PageContainer size={'md'} disableGutters={false}>
      <PageHeader>
        <PageTitle title={'Funding and Debt Servicing'} actions={pageActions} />
      </PageHeader>

      <PageContent>
        <FundingAndDebtServicingContent control={control} calculator={calculator} />
      </PageContent>

      <FormulaDrawer />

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

export default FundingAndDebtServicing;
