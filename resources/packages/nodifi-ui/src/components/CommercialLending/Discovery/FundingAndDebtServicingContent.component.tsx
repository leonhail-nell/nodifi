import {
  Box,
  FormControlLabel,
  Stack,
  Table,
  TableBody,
  TableCell,
  TableContainer,
  TableRow,
  Typography,
} from '@mui/material';
import { NodifiInsightsButton } from '@nodifi/insights';
import { AiEnumsFinancialAnalysisSection } from '@nodifi/types';
import { useMemo } from 'react';
import { Control, Controller, UseFormSetValue, useWatch } from 'react-hook-form';
import { useFinancialAnalysisCommentary } from '../../../hooks';
import { EditFinancialAnalysisSchemaType } from '../../../schemas';
import { FinancialAnalysisTableData } from '../../../types';
import { AnalysisTableHeader } from '../../Blocks/CommercialLending/Discovery/AnalysisTableHeader.component';
import { DebtToAssetsChart } from '../../Blocks/CommercialLending/Discovery/DebtToAssetsChart.component';
import { DebtToEbitdaChart } from '../../Blocks/CommercialLending/Discovery/DebtToEbitdaChart.component';
import { DebtToEquityChart } from '../../Blocks/CommercialLending/Discovery/DebtToEquityChart.component';
import { InterestCoverChart } from '../../Blocks/CommercialLending/Discovery/InterestCoverChart.component';
import { CheckboxField } from '../../Forms/CheckboxField.component';
import { TextEditorField } from '../../Forms/TextEditorField/TextEditorField.component';
import { StyledTableRow } from '../../Tables/StyledTableRow.component';

const ExistingServicingRatiosTable = ({
  data,
}: {
  data?: App.Calculators.Data.FinancialAnalysisData['fundingAndServicing']['data'];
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
          label: 'Debt To Assets',
          values:
            data?.map((period) => ({
              year: period.year,
              value: String(period.debtToAssets),
            })) || [],
        },
        {
          label: 'Debt To Equity',
          values:
            data?.map((period) => ({
              year: period.year,
              value: String(period.debtToEquity),
            })) || [],
        },
        {
          label: 'Debt to EBITDA',
          values:
            data?.map((period) => ({
              year: period.year,
              value: String(period.debtToEbitda),
            })) || [],
        },
        {
          label: 'Interest Cover ("ICR")',
          values:
            data?.map((period) => ({
              year: period.year,
              value: String(period.interestCover),
            })) || [],
        },
      ],
    }),
    [data]
  );

  return (
    <TableContainer>
      <Table id="existing-service-ratios-table">
        <AnalysisTableHeader headers={transformedData.headers} />
        <TableBody>
          <TableRow>
            <TableCell colSpan={5}>
              <Typography variant="h6">Existing Servicing Ratios</Typography>
            </TableCell>
          </TableRow>

          {transformedData.rows.map((row, index) => (
            <StyledTableRow key={index} noHover noCursor>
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

export const FundingAndDebtServicingContent = ({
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
    section: AiEnumsFinancialAnalysisSection.FundingAndServicing,
    control,
    calculator,
    setValue,
  });

  const fundingAndServicingCharts = useWatch({ control, name: 'fundingAndServicingCharts' });

  return (
    <Stack spacing={2}>
      <ExistingServicingRatiosTable data={financialAnalysis.data?.fundingAndServicingData} />

      <Typography variant="h6">Charts</Typography>

      <Box>
        <FormControlLabel
          sx={{ marginRight: 3, marginLeft: 0 }}
          label={'Debt To Assets'}
          data-testid={'fundingAndServicingCharts.debtToAssets'}
          control={<CheckboxField control={control} name={'fundingAndServicingCharts.debtToAssets'} />}
        />

        <FormControlLabel
          sx={{ marginRight: 3, marginLeft: 0 }}
          label={'Debt to Equity'}
          data-testid={'fundingAndServicingCharts.debtToEquity'}
          control={<CheckboxField control={control} name={'fundingAndServicingCharts.debtToEquity'} />}
        />

        <FormControlLabel
          sx={{ marginRight: 3, marginLeft: 0 }}
          label={'Debt to EBITDA'}
          data-testid={'fundingAndServicingCharts.debtToEbitda'}
          control={<CheckboxField control={control} name={'fundingAndServicingCharts.debtToEbitda'} />}
        />

        <FormControlLabel
          sx={{ marginRight: 3, marginLeft: 0 }}
          label={'Interest Cover'}
          data-testid={'fundingAndServicingCharts.interestCover'}
          control={<CheckboxField control={control} name={'fundingAndServicingCharts.interestCover'} />}
        />
      </Box>

      {fundingAndServicingCharts.debtToAssets && (
        <DebtToAssetsChart data={financialAnalysis.data?.fundingAndServicingData} />
      )}

      {fundingAndServicingCharts.debtToEquity && (
        <DebtToEquityChart data={financialAnalysis.data?.fundingAndServicingData} />
      )}

      {fundingAndServicingCharts.debtToEbitda && (
        <DebtToEbitdaChart data={financialAnalysis.data?.fundingAndServicingData} />
      )}

      {fundingAndServicingCharts.interestCover && (
        <InterestCoverChart data={financialAnalysis.data?.fundingAndServicingData} />
      )}

      <Controller
        control={control}
        name={'fundingAndServicingComments'}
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
  );
};
