import HelpOutlineOutlinedIcon from '@mui/icons-material/HelpOutlineOutlined';
import debounce from 'lodash/debounce';
import { Dispatch, SetStateAction, useCallback, useEffect, useMemo } from 'react';
import { useFormContext } from 'react-hook-form';
import { useOutletContext, useParams } from 'react-router-dom';
import {
  BusinessValueContent,
  FormulaDrawer,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  PageTitleProps,
} from '../../../../components';
import { Modal } from '../../../../constants';
import {
  useBusiness,
  useIndicativeValuation,
  useModal,
  useNode,
  useRoleTree,
  useUpdateFinancialAnalysis,
} from '../../../../hooks';
import { useNotifications } from '../../../../providers';
import { EditFinancialAnalysisSchemaType } from '../../../../schemas';

export const BusinessValue = () => {
  const { mutate: updateFinancialAnalysis, isLoading: updateFinancialAnalysisIsLoading } = useUpdateFinancialAnalysis();
  const { application, node: nodeId } = useParams();
  const [openFormulas] = useModal(Modal.FormulaDrawer);
  const roleTree = useRoleTree(application);
  const node = useNode(application, nodeId);
  const business = useBusiness(application, node.data?.entity.id);
  const notification = useNotifications();
  const { mutate: updateIndicativeValuation, isLoading } = useIndicativeValuation();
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
    () => business.data?.financialScorecardId ?? roleTree?.data?.financialScorecardId,
    [business.data?.financialScorecardId, roleTree?.data?.financialScorecardId]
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
              notification.addNotification({
                title: 'Failed to refresh indicative valuation values',
                severity: 'error',
              }),
          }
        );
      }
    });

    return () => subscription.unsubscribe();
  }, [application, calculator, debounceMutation, notification, setFocus, setValue, updateIndicativeValuation, watch]);

  return (
    <PageContainer size={'md'} disableGutters={false}>
      <PageHeader>
        <PageTitle title={'Business Value'} actions={pageActions} />
      </PageHeader>

      <PageContent>
        <BusinessValueContent control={control} calculator={calculator} isLoading={isLoading} />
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
