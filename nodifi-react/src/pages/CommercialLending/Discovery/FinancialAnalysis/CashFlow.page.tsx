import {
  CheckboxField,
  InventoryDays,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  PayableDaysChart,
  ReceivableDaysChart,
  StyledTableRow,
  TextEditorField,
  WorkingDaysChart,
} from '@/components';
import { useBusiness, useFinancialAnalysis, useNode, useRoleTree, useUpdateFinancialAnalysis } from '@/hooks';
import { useNotifications } from '@/providers';
import { FinancialAnalysisTableData } from '@/types';
import {
  Box,
  FormControlLabel,
  Stack,
  Table,
  TableBody,
  TableCell,
  TableContainer,
  TableHead,
  TableRow,
  Typography,
} from '@mui/material';
import { Dispatch, SetStateAction, useCallback, useEffect, useMemo } from 'react';
import { Controller, useFormContext } from 'react-hook-form';
import { useNavigate, useOutletContext, useParams } from 'react-router-dom';
import { EditFinancialAnalysisSchemaType } from '../../../../components/Blocks/CommercialLending/Discovery/FinancialAnalysis/Profitability/EditFinancialAnalysis.schema';

export const EfficiencyAndCashRatiosTable = ({
  data,
}: {
  data?: App.Calculators.Data.FinancialAnalysisData['cashFlow']['cashRatioData'];
}) => {
  const transformedData: FinancialAnalysisTableData = useMemo(
    () => ({
      headers: data?.map((period) => period.year) || [],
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
        <TableHead>
          <TableRow sx={{ cursor: 'auto' }}>
            <TableCell width={250}>&nbsp;</TableCell>
            {transformedData.headers.map((header, index) => (
              <TableCell key={index} align={'right'}>
                {header}
              </TableCell>
            ))}
          </TableRow>
        </TableHead>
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
      headers: data?.map((period) => period.year) || [],
      rows: [
        {
          label: 'Cash Received from Customers',
          values:
            data?.map((period) => ({
              year: period.year,
              value: period?.cashReceivedFromCustomers?.currency || '',
            })) || [],
        },
        {
          label: 'Cash Paid to Suppliers',
          values:
            data?.map((period) => ({
              year: period.year,
              value: period?.cashPaidToSuppliers?.currency || '',
            })) || [],
        },
        {
          label: 'Gross Cash Margin',
          values:
            data?.map((period) => ({
              year: period.year,
              value: period?.grossCashMargin?.currency || '',
            })) || [],
        },
        {
          label: 'Net Cash Profit',
          values:
            data?.map((period) => ({
              year: period.year,
              value: period?.netCashProfit?.currency || '',
            })) || [],
        },
        {
          label: 'Difference Between EBITDAO & Profit',
          values:
            data?.map((period) => ({
              year: period.year,
              value: period?.differenceBetweenEbitdaoAndProfit?.currency || '',
            })) || [],
        },
      ],
    }),
    [data]
  );

  return (
    <TableContainer>
      <Table id="profit-to-cash-flow-comparison-table">
        <TableHead>
          <TableRow sx={{ cursor: 'auto' }}>
            <TableCell width={250}>&nbsp;</TableCell>
            {transformedData.headers.map((header, index) => (
              <TableCell key={index} align={'right'}>
                {header}
              </TableCell>
            ))}
          </TableRow>
        </TableHead>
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
                  {value.value}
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
  const { mutate: updateFinancialAnalysis } = useUpdateFinancialAnalysis();
  const { application, node: nodeId } = useParams();
  const roleTree = useRoleTree(application);
  const node = useNode(application, nodeId);
  const business = useBusiness(application, node.data?.entity.id);
  const notification = useNotifications();
  const navigate = useNavigate();
  const financialAnalysis = useFinancialAnalysis(
    application,
    business.data?.financialScorecardId ?? roleTree?.data?.financialScorecardId
  );

  const [setCurrentTab] = useOutletContext<[Dispatch<SetStateAction<string | false>>]>();
  const { control, handleSubmit, watch } = useFormContext<EditFinancialAnalysisSchemaType>();

  const handleSave = useCallback(() => {
    handleSubmit(
      (data) =>
        updateFinancialAnalysis(
          { application, calculator: business.data?.financialScorecardId, data },
          {
            onSuccess: () => navigate('../funding-debt-servicing'),
            onError: () =>
              notification.addNotification({
                title: 'Failed to update financial analysis',
                severity: 'error',
              }),
          }
        ),
      // TODO: Remove after integration
      (errors) => console.log('Financial analysis, profitability', errors)
    )();
  }, [application, business, handleSubmit, navigate, notification, updateFinancialAnalysis]);

  const cashFlowCharts = watch('cashFlowCharts');

  useEffect(() => {
    setCurrentTab('cash-flow');
  }, [setCurrentTab]);

  return (
    <PageContainer size={'md'} disableGutters={false}>
      <PageHeader>
        <PageTitle title={'Cash Flow'} />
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
                control={<CheckboxField control={control} name={'cashFlowCharts.receivableDays'} />}
              />

              <FormControlLabel
                sx={{ marginRight: 3, marginLeft: 0 }}
                label={'Inventory Days'}
                control={<CheckboxField control={control} name={'cashFlowCharts.inventoryDays'} />}
              />

              <FormControlLabel
                sx={{ marginRight: 3, marginLeft: 0 }}
                label={'Payable Days'}
                control={<CheckboxField control={control} name={'cashFlowCharts.payableDays'} />}
              />

              <FormControlLabel
                sx={{ marginRight: 3, marginLeft: 0 }}
                label={'Working Capital Days'}
                control={<CheckboxField control={control} name={'cashFlowCharts.workingCapitalDays'} />}
              />
            </Box>

            {cashFlowCharts.receivableDays && <ReceivableDaysChart data={financialAnalysis.data?.cashRatioData} />}

            {cashFlowCharts.inventoryDays && <InventoryDays data={financialAnalysis.data?.cashRatioData} />}

            {cashFlowCharts.payableDays && <PayableDaysChart data={financialAnalysis.data?.cashRatioData} />}

            {cashFlowCharts.workingCapitalDays && <WorkingDaysChart data={financialAnalysis.data?.cashRatioData} />}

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

      <PageActions
        primaryAction={{
          text: 'Save',
          onClick: handleSave,
        }}
      />
    </PageContainer>
  );
};
