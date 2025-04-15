import HelpOutlineOutlinedIcon from '@mui/icons-material/HelpOutlineOutlined';
import { Box, FormControlLabel, Stack, Table, TableBody, TableCell, TableContainer, Typography } from '@mui/material';
import { CalculatorsFinancialScorecardsEnumsDataType } from '@nodifi/types';
import { Dispatch, SetStateAction, useCallback, useEffect, useMemo } from 'react';
import { Controller, useFormContext } from 'react-hook-form';
import { useOutletContext, useParams } from 'react-router-dom';
import {
  AnalysisTableHeader,
  CheckboxField,
  FormulaDrawer,
  InventoryDays,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  PageTitleProps,
  PayableDaysChart,
  ReceivableDaysChart,
  StyledTableRow,
  TextEditorField,
  WorkingCapitalDaysChart,
} from '../../../../components';
import { Modal } from '../../../../constants';
import {
  useBusiness,
  useFinancialAnalysis,
  useModal,
  useNode,
  useRoleTree,
  useUpdateFinancialAnalysis,
} from '../../../../hooks';
import { useNotifications } from '../../../../providers';
import { EditFinancialAnalysisSchemaType } from '../../../../schemas';
import { FinancialAnalysisTableData } from '../../../../types';
import { formatCurrency } from '../../../../utils';

export const EfficiencyAndCashRatiosTable = ({
  data,
}: {
  data?: App.Calculators.Data.FinancialAnalysisData['cashFlow']['cashRatioData'];
}) => {
  const transformedData: FinancialAnalysisTableData = useMemo(
    () => ({
      headers:
        data?.map((period) => ({
          title: period.year,
          isAnnualised: period.isAnnualised,
        })) || [],
      rows: [
        {
          label: 'Receivable Days',
          values:
            data?.map((period) => ({
              year: period.year,
              value: String(period.receivableDays),
            })) || [],
        },
        {
          label: 'Inventory Days',
          values:
            data?.map((period) => ({
              year: period.year,
              value: String(period.inventoryDays),
            })) || [],
        },
        {
          label: 'Payables Days',
          values:
            data?.map((period) => ({
              year: period.year,
              value: String(period.payablesDays),
            })) || [],
        },
        {
          label: 'Working Capital Days',
          values:
            data?.map((period) => ({
              year: period.year,
              value: String(period.workingCapitalDays),
            })) || [],
        },
      ],
    }),
    [data]
  );

  return (
    <TableContainer>
      <Table id="efficiency-cash-ratios-table">
        <AnalysisTableHeader headers={transformedData.headers} />
        <TableBody>
          <StyledTableRow>
            <TableCell colSpan={5}>
              <Typography variant="h6">Efficiency & Cash Ratios</Typography>
            </TableCell>
          </StyledTableRow>

          {transformedData.rows.map((row, index) => (
            <StyledTableRow key={index}>
              <TableCell>
                <Typography>{row.label}</Typography>
              </TableCell>
              {row.values.map((value, index) => (
                <TableCell key={index} align="right">
                  {Number(value.value).toFixed(2)}
                </TableCell>
              ))}
            </StyledTableRow>
          ))}
        </TableBody>
      </Table>
    </TableContainer>
  );
};

export const ProfitToCashFlowComparisonTable = ({
  data,
}: {
  data?: App.Calculators.Data.FinancialAnalysisData['cashFlow']['cashFlowData'];
}) => {
  const transformedData: FinancialAnalysisTableData = useMemo(
    () => ({
      headers:
        data?.map((period) => ({
          title: period.year,
          isAnnualised: period?.period2?.dataType === CalculatorsFinancialScorecardsEnumsDataType.Annualised,
        })) || [],
      rows: [
        {
          label: 'Cash Received from Customers',
          values:
            data?.map((period) => ({
              year: period.year,
              value: period?.cashReceivedFromCustomers?.value || '',
            })) || [],
        },
        {
          label: 'Cash Paid to Suppliers',
          values:
            data?.map((period) => ({
              year: period.year,
              value: period?.cashPaidToSuppliers?.value || '',
            })) || [],
        },
        {
          label: 'Gross Cash Margin',
          values:
            data?.map((period) => ({
              year: period.year,
              value: period?.grossCashMargin?.value || '',
            })) || [],
        },
        {
          label: 'Net Cash Profit',
          values:
            data?.map((period) => ({
              year: period.year,
              value: period?.netCashProfit?.value || '',
            })) || [],
        },
        {
          label: 'Difference Between EBITDA & Profit',
          values:
            data?.map((period) => ({
              year: period.year,
              value: period?.differenceBetweenEbitdaAndProfit?.value || '',
            })) || [],
        },
      ],
    }),
    [data]
  );

  return (
    <TableContainer>
      <Table id="profit-to-cash-flow-comparison-table">
        <AnalysisTableHeader headers={transformedData.headers} />
        <TableBody>
          <StyledTableRow>
            <TableCell colSpan={5}>
              <Typography variant="h6">Profit to Cash Flow Comparison</Typography>
            </TableCell>
          </StyledTableRow>

          {transformedData.rows.map((row, index) => (
            <StyledTableRow key={index}>
              <TableCell>
                <Typography>{row.label}</Typography>
              </TableCell>
              {row.values.map((value, index) => (
                <TableCell key={index} align="right">
                  {value.value !== '' ? formatCurrency(value.value, 0) : value.value}
                </TableCell>
              ))}
            </StyledTableRow>
          ))}
        </TableBody>
      </Table>
    </TableContainer>
  );
};

export const CashFlow = () => {
  const { mutate: updateFinancialAnalysis, isLoading: updateFinancialAnalysisIsLoading } = useUpdateFinancialAnalysis();
  const { application, node: nodeId } = useParams();
  const [openFormulas] = useModal(Modal.FormulaDrawer);
  const roleTree = useRoleTree(application);
  const node = useNode(application, nodeId);
  const business = useBusiness(application, node.data?.entity.id);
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
    () => business.data?.financialScorecardId ?? roleTree?.data?.financialScorecardId,
    [business.data?.financialScorecardId, roleTree?.data?.financialScorecardId]
  );
  const financialAnalysis = useFinancialAnalysis(application, calculator);

  const [setCurrentTab] = useOutletContext<[Dispatch<SetStateAction<string | false>>]>();
  const { control, handleSubmit, watch } = useFormContext<EditFinancialAnalysisSchemaType>();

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

  const cashFlowCharts = watch('cashFlowCharts');

  useEffect(() => {
    setCurrentTab('cash-flow');
  }, [setCurrentTab]);

  return (
    <PageContainer size={'md'} disableGutters={false}>
      <PageHeader>
        <PageTitle title={'Cash Flow'} actions={pageActions} />
      </PageHeader>

      <PageContent>
        <Stack spacing={2}>
          <EfficiencyAndCashRatiosTable data={financialAnalysis.data?.cashRatioData} />

          <Stack spacing={2}>
            <Typography variant="h6">Charts</Typography>

            <Box>
              <FormControlLabel
                sx={{ marginRight: 3, marginLeft: 0 }}
                label={'Receivable Days'}
                data-testid={'cashFlowCharts.receivableDays'}
                control={<CheckboxField control={control} name={'cashFlowCharts.receivableDays'} />}
              />

              <FormControlLabel
                sx={{ marginRight: 3, marginLeft: 0 }}
                label={'Inventory Days'}
                data-testid={'cashFlowCharts.inventoryDays'}
                control={<CheckboxField control={control} name={'cashFlowCharts.inventoryDays'} />}
              />

              <FormControlLabel
                sx={{ marginRight: 3, marginLeft: 0 }}
                label={'Payable Days'}
                data-testid={'cashFlowCharts.payableDays'}
                control={<CheckboxField control={control} name={'cashFlowCharts.payableDays'} />}
              />

              <FormControlLabel
                sx={{ marginRight: 3, marginLeft: 0 }}
                label={'Working Capital Days'}
                data-testid={'cashFlowCharts.workingCapitalDays'}
                control={<CheckboxField control={control} name={'cashFlowCharts.workingCapitalDays'} />}
              />
            </Box>

            {cashFlowCharts.receivableDays && <ReceivableDaysChart data={financialAnalysis.data?.cashRatioData} />}

            {cashFlowCharts.inventoryDays && <InventoryDays data={financialAnalysis.data?.cashRatioData} />}

            {cashFlowCharts.payableDays && <PayableDaysChart data={financialAnalysis.data?.cashRatioData} />}

            {cashFlowCharts.workingCapitalDays && (
              <WorkingCapitalDaysChart data={financialAnalysis.data?.cashRatioData} />
            )}

            <ProfitToCashFlowComparisonTable data={financialAnalysis.data?.cashFlowData} />

            <Controller
              control={control}
              name={'cashFlowComments'}
              render={({ field }) => (
                <TextEditorField
                  {...field}
                  editable={true}
                  sx={(theme) => ({
                    minHeight: theme.spacing(25),
                  })}
                />
              )}
            />
          </Stack>
        </Stack>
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
