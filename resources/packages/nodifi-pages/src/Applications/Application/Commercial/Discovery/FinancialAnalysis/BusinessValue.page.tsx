import HelpOutlineOutlinedIcon from '@mui/icons-material/HelpOutlineOutlined';
import {
  ActionButtons,
  BusinessValueContent,
  EditFinancialAnalysisSchemaType,
  FormulaDrawer,
  Modal,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  PageTitleActionButtons,
  useIndicativeValuation,
  useModal,
  useNode,
  useNotifications,
  useRoleTree,
  useUpdateFinancialAnalysis,
} from '@nodifi/ui';
import debounce from 'lodash/debounce';
import { Dispatch, SetStateAction, useCallback, useEffect, useMemo } from 'react';
import { useFormContext } from 'react-hook-form';
import { useOutletContext, useParams } from 'react-router';

const BusinessValue = () => {
  const { mutate: updateFinancialAnalysis, isPending: updateFinancialAnalysisIsLoading } = useUpdateFinancialAnalysis();
  const { application, node: nodeId } = useParams();
  const [openFormulas] = useModal(Modal.FormulaDrawer);
  const { data: roleTree } = useRoleTree(application);
  const { data: node } = useNode(application, nodeId);
  const { addNotification } = useNotifications();
  const { mutate: updateIndicativeValuation, isPending: updateIndicativeValuationIsLoading } = useIndicativeValuation();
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

  const debounceMutation = debounce(updateIndicativeValuation, 500);

  const [setCurrentTab] = useOutletContext<[Dispatch<SetStateAction<string | false>>]>();
  const { control, handleSubmit, watch, setValue, setFocus } = useFormContext<EditFinancialAnalysisSchemaType>();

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
  }, [application, calculator, handleSubmit, addNotification, updateFinancialAnalysis]);

  useEffect(() => {
    setCurrentTab('business-value');
  }, [setCurrentTab]);

  useEffect(() => {
    const subscription = watch((value, { name, type }) => {
      if (
        (name === 'indicativeValuation.0.ebitdaMultiplier' ||
          name === 'indicativeValuation.1.ebitdaMultiplier' ||
          name === 'indicativeValuation.2.ebitdaMultiplier' ||
          name === 'indicativeValuation.3.ebitdaMultiplier') &&
        type === 'change'
      ) {
        debounceMutation(
          {
            application,
            calculator,
            data: value.indicativeValuation?.map((period) => ({
              year: period?.year || '',
              ebitdaMultiplier: period?.ebitdaMultiplier || '0',
            })),
          },
          {
            onSuccess: (response) => {
              setValue(
                'indicativeValuation',
                response.data.map((period) => ({
                  year: period.year,
                  ebitdaMultiplier: String(period.ebitdaMultiplier),
                  indicativeValuation: period.indicativeValuation.value,
                  indicativeValuationAverageEbitda: response.indicativeValuationAveEbitda.value,
                }))
              );

              setTimeout(() => setFocus(name), 0);
            },
            onError: () =>
              addNotification({
                title: 'Failed to refresh indicative valuation values',
                severity: 'error',
              }),
          }
        );
      }
    });

    return () => subscription.unsubscribe();
  }, [
    application,
    calculator,
    debounceMutation,
    addNotification,
    setFocus,
    setValue,
    updateIndicativeValuation,
    watch,
  ]);

  return (
    <PageContainer size={'md'} disableGutters={false}>
      <PageHeader>
        <PageTitle title={'Business Value'} endAdornment={<PageTitleActionButtons actions={pageActions} />} />
      </PageHeader>

      <PageContent>
        <BusinessValueContent
          control={control}
          calculator={calculator}
          isLoading={updateIndicativeValuationIsLoading}
          setValue={setValue}
        />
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

export default BusinessValue;
