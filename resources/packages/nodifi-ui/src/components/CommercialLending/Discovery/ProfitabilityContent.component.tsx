import { Box, FormControlLabel, Stack, Table, TableBody, TableCell, TableContainer, Typography } from '@mui/material';
import { NodifiInsightsButton } from '@nodifi/insights';
import { AiEnumsFinancialAnalysisSection, CalculatorsFinancialScorecardsEnumsDataType } from '@nodifi/types';
import { useMemo } from 'react';
import { Control, Controller, UseFormSetValue, useWatch } from 'react-hook-form';
import { useFinancialAnalysisCommentary } from '../../../hooks';
import { EditFinancialAnalysisSchemaType } from '../../../schemas';
import { FinancialAnalysisTableData } from '../../../types';
import { AnalysisTableHeader } from '../../Blocks/CommercialLending/Discovery/AnalysisTableHeader.component';
import { EbitdaChart } from '../../Blocks/CommercialLending/Discovery/EbitdaChart.component';
import { GrossProfitMarginChart } from '../../Blocks/CommercialLending/Discovery/GrossProfitMarginChart.component';
import { NetProfitMarginChart } from '../../Blocks/CommercialLending/Discovery/NetProfitMarginChart.component';
import { ReturnOnTotalAssetsChart } from '../../Blocks/CommercialLending/Discovery/ReturnOnTotalAssetsChart.component';
import { ReturnOnTotalEquityChart } from '../../Blocks/CommercialLending/Discovery/ReturnOnTotalEquityChart.component';
import { RevenueGrowthChart } from '../../Blocks/CommercialLending/Discovery/RevenueGrowthChart.component';
import { CheckboxField } from '../../Forms/CheckboxField.component';
import { TextEditorField } from '../../Forms/TextEditorField/TextEditorField.component';
import { StyledTableRow } from '../../Tables/StyledTableRow.component';

const ProfitabilityTable = ({
  data,
}: {
  data?: App.Calculators.Data.FinancialAnalysisData['profitability']['data'];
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
          label: 'Revenue Growth %',
          values:
            data?.map((period) => ({
              year: period.year,
              value: period.revenueGrowth !== null ? `${period.revenueGrowth}%` : '',
            })) || [],
        },
        {
          label: 'Gross Profit Margin %',
          values:
            data?.map((period) => ({
              year: period.year,
              value: `${period.grossProfitMarginPercentage}%`,
            })) || [],
        },
        {
          label: 'Net Profit Margin %',
          values:
            data?.map((period) => ({
              year: period.year,
              value: `${period.netProfitMarginPercentage}%`,
            })) || [],
        },
        {
          label: 'Return on Total Assets %',
          values:
            data?.map((period) => ({
              year: period.year,
              value: period.returnOnAssets !== null ? `${period.returnOnAssets}%` : '',
            })) || [],
        },
        {
          label: 'Return on Total Equity %',
          values:
            data?.map((period) => ({
              year: period.year,
              value: period.returnOnEquity !== null ? `${period.returnOnEquity}%` : '',
            })) || [],
        },
      ],
    }),
    [data]
  );

  return (
    <TableContainer>
      <Table aria-label="collapsible table" id="securities-table">
        <AnalysisTableHeader headers={transformedData.headers} />
        <TableBody>
          <StyledTableRow>
            <TableCell colSpan={5}>
              <Typography variant="h6">Profitability Ratios</Typography>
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

export const ProfitabilityContent = ({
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
    section: AiEnumsFinancialAnalysisSection.Profitability,
    control,
    calculator,
    setValue,
  });

  const profitabilityCharts = useWatch({ control, name: 'profitabilityCharts' });

  return (
    <Stack spacing={2}>
      <Typography variant="small">
        Overview of the Profitability and the trends over past financial periods. Images from financial spreading can be
        inserted as a summary. Commentary to highlight key trends that provide the context for any changes.
      </Typography>

      <ProfitabilityTable data={financialAnalysis.data?.profitabilityData} />

      <Stack spacing={2}>
        <Typography variant="h6">Charts</Typography>

        <Box>
          <FormControlLabel
            sx={{ marginRight: 3, marginLeft: 0 }}
            label={'Revenue Growth %'}
            data-testid={'profitabilityCharts.revenueGrowth'}
            control={<CheckboxField control={control} name={'profitabilityCharts.revenueGrowth'} />}
          />

          <FormControlLabel
            sx={{ marginRight: 3, marginLeft: 0 }}
            label={'Gross Profit Margin %'}
            data-testid={'profitabilityCharts.grossProfitMargin'}
            control={<CheckboxField control={control} name={'profitabilityCharts.grossProfitMargin'} />}
          />

          <FormControlLabel
            sx={{ marginRight: 3, marginLeft: 0 }}
            label={'Net Profit Margin %'}
            data-testid={'profitabilityCharts.netProfitMargin'}
            control={<CheckboxField control={control} name={'profitabilityCharts.netProfitMargin'} />}
          />

          <FormControlLabel
            sx={{ marginRight: 3, marginLeft: 0 }}
            label={'EBITDA'}
            data-testid={'profitabilityCharts.ebitda'}
            control={<CheckboxField control={control} name={'profitabilityCharts.ebitda'} />}
          />

          <FormControlLabel
            sx={{ marginRight: 3, marginLeft: 0 }}
            label={'Return on Total Assets %'}
            data-testid={'profitabilityCharts.returnOnTotalAssets'}
            control={<CheckboxField control={control} name={'profitabilityCharts.returnOnTotalAssets'} />}
          />

          <FormControlLabel
            sx={{ marginRight: 3, marginLeft: 0 }}
            label={'Return on Total Equity'}
            data-testid={'profitabilityCharts.returnOnTotalEquity'}
            control={<CheckboxField control={control} name={'profitabilityCharts.returnOnTotalEquity'} />}
          />
        </Box>

        {profitabilityCharts.revenueGrowth && (
          <RevenueGrowthChart
            data={financialAnalysis.data?.profitabilityData.filter((val) => val.revenueGrowth !== null)}
          />
        )}

        {profitabilityCharts.grossProfitMargin && (
          <GrossProfitMarginChart data={financialAnalysis.data?.profitabilityData} />
        )}

        {profitabilityCharts.netProfitMargin && (
          <NetProfitMarginChart data={financialAnalysis.data?.profitabilityData} />
        )}

        {profitabilityCharts.ebitda && <EbitdaChart data={financialAnalysis.data?.profitabilityData} />}

        {profitabilityCharts.returnOnTotalAssets && (
          <ReturnOnTotalAssetsChart
            data={financialAnalysis.data?.profitabilityData.filter((val) => val.returnOnAssets !== null)}
          />
        )}

        {profitabilityCharts.returnOnTotalEquity && (
          <ReturnOnTotalEquityChart
            data={financialAnalysis.data?.profitabilityData.filter((val) => val.returnOnEquity !== null)}
          />
        )}

        <Controller
          control={control}
          name={'profitabilityComments'}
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
