import HelpOutlineOutlinedIcon from '@mui/icons-material/HelpOutlineOutlined';
import {
  ActionButtons,
  EditFinancialAnalysisSchemaType,
  FormulaDrawer,
  Modal,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  PageTitleActionButtons,
  ProfitabilityContent,
  useModal,
  useNode,
  useNotifications,
  useRoleTree,
  useUpdateFinancialAnalysis,
} from '@nodifi/ui';
import { Dispatch, SetStateAction, useCallback, useEffect, useMemo } from 'react';
import { useFormContext } from 'react-hook-form';
import { useOutletContext, useParams } from 'react-router';

const Profitability = () => {
  const { addNotification } = useNotifications();
  const { application, node: nodeId } = useParams();
  const { data: roleTree } = useRoleTree(application);
  const { data: node } = useNode(application, nodeId);
  const { handleSubmit, control, setValue } = useFormContext<EditFinancialAnalysisSchemaType>();
  const { mutate: updateFinancialAnalysis, isPending: updateFinancialAnalysisIsLoading } = useUpdateFinancialAnalysis();
  const [openFormulas] = useModal(Modal.FormulaDrawer);
  const [setCurrentTab] = useOutletContext<[Dispatch<SetStateAction<string | false>>]>();

  const pageActions = useMemo((): ActionButtons[] => {
    return [
      {
        label: 'View Formulas',
        onClick: openFormulas,
        startIcon: HelpOutlineOutlinedIcon,
        variant: 'text',
      },
    ];
  }, [openFormulas]);

  const calculator = useMemo(
    () => node?.meta?.financialScorecardId ?? roleTree?.financialScorecardId,
    [node?.meta?.financialScorecardId, roleTree?.financialScorecardId]
  );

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
    setCurrentTab('profitability');
  }, [setCurrentTab]);

  return (
    <PageContainer size={'md'} disableGutters={false}>
      <PageHeader>
        <PageTitle title={'Profitability'} endAdornment={<PageTitleActionButtons actions={pageActions} />} />
      </PageHeader>

      <PageContent>
        <ProfitabilityContent control={control} calculator={calculator} setValue={setValue} />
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

export default Profitability;
