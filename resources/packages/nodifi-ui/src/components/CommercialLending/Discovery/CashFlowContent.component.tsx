import { Box, FormControlLabel, Stack, Table, TableBody, TableCell, TableContainer, Typography } from '@mui/material';
import { NodifiInsightsButton } from '@nodifi/insights';
import { AiEnumsFinancialAnalysisSection, CalculatorsFinancialScorecardsEnumsDataType } from '@nodifi/types';
import { formatCurrency } from '@nodifi/utils';
import { useMemo } from 'react';
import { Control, Controller, UseFormSetValue, useWatch } from 'react-hook-form';
import { useFinancialAnalysisCommentary } from '../../../hooks';
import { EditFinancialAnalysisSchemaType } from '../../../schemas';
import { FinancialAnalysisTableData } from '../../../types';
import { AnalysisTableHeader } from '../../Blocks/CommercialLending/Discovery/AnalysisTableHeader.component';
import { InventoryDays } from '../../Blocks/CommercialLending/Discovery/InventoryDays.component';
import { PayableDaysChart } from '../../Blocks/CommercialLending/Discovery/PayableDaysChart.component';
import { ReceivableDaysChart } from '../../Blocks/CommercialLending/Discovery/ReceivableDaysChart.component';
import { WorkingCapitalDaysChart } from '../../Blocks/CommercialLending/Discovery/WorkingCapitalDaysChart.component';
import { CheckboxField } from '../../Forms/CheckboxField.component';
import { TextEditorField } from '../../Forms/TextEditorField/TextEditorField.component';
import { StyledTableRow } from '../../Tables/StyledTableRow.component';

const EfficiencyAndCashRatiosTable = ({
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

const ProfitToCashFlowComparisonTable = ({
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

export const CashFlowContent = ({
  control,
  calculator,
  setValue,
}: {
  control: Control<EditFinancialAnalysisSchemaType>;
  calculator?: string;
  setValue: UseFormSetValue<EditFinancialAnalysisSchemaType>;
}) => {
  const {
    completion,
    financialAnalysis,
    featureIsEnabled,
    canGenerateCommentary,
    isGenerating,
    isAwaitingStream,
    showUndo,
    handleUndo,
    handleGenerate,
  } = useFinancialAnalysisCommentary({
    section: AiEnumsFinancialAnalysisSection.CashFlow,
    control,
    calculator,
    setValue,
  });

  const cashFlowCharts = useWatch({ control, name: 'cashFlowCharts' });

  return (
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

        {cashFlowCharts.workingCapitalDays && <WorkingCapitalDaysChart data={financialAnalysis.data?.cashRatioData} />}

        <ProfitToCashFlowComparisonTable data={financialAnalysis.data?.cashFlowData} />

        <Controller
          control={control}
          name={'cashFlowComments'}
          render={({ field }) => (
            <TextEditorField
              {...field}
              isLoading={isAwaitingStream}
              isStreaming={isGenerating}
              streamingValue={completion}
              toolbarAction={
                featureIsEnabled ? (
                  <NodifiInsightsButton
                    onClick={handleGenerate}
                    loading={isGenerating}
                    showUndo={showUndo}
                    onUndo={handleUndo}
                    disabled={!canGenerateCommentary}
                  />
                ) : undefined
              }
              sx={(theme) => ({
                minHeight: theme.spacing(25),
              })}
            />
          )}
        />
      </Stack>
    </Stack>
  );
};
