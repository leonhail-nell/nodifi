import { Stack, Table, TableBody, TableCell, TableContainer, TableRow, Typography } from '@mui/material';
import { NodifiInsightsButton } from '@nodifi/insights';
import { AiEnumsFinancialAnalysisSection } from '@nodifi/types';
import { formatCurrency } from '@nodifi/utils';
import { useMemo } from 'react';
import { Control, Controller, UseFormSetValue, useFieldArray, useFormContext } from 'react-hook-form';
import { useFinancialAnalysisCommentary } from '../../../hooks';
import { EditFinancialAnalysisSchemaType } from '../../../schemas';
import { FinancialAnalysisTableData } from '../../../types';
import { AnalysisTableHeader } from '../../Blocks/CommercialLending/Discovery/AnalysisTableHeader.component';
import { MaskedNumberField } from '../../Forms/MaskedNumberField.component';
import { TextEditorField } from '../../Forms/TextEditorField/TextEditorField.component';
import { StyledTableRow } from '../../Tables/StyledTableRow.component';

const BusinessValueTable = ({
  data,
  isLoading = false,
}: {
  isLoading: boolean;
  data?: App.Calculators.Data.FinancialAnalysisData['businessValue']['data'];
}) => {
  const { control } = useFormContext<EditFinancialAnalysisSchemaType>();

  const { fields } = useFieldArray({
    name: 'indicativeValuation',
    control,
  });

  const transformedData: FinancialAnalysisTableData = useMemo(
    () => ({
      headers:
        data?.map((period) => ({
          title: period.year,
          isAnnualised: period.isAnnualised,
        })) || [],
      rows: [
        {
          label: 'EBITDA',
          values:
            data?.map((period) => ({
              year: period.year,
              value: period.ebitda.value,
            })) || [],
        },
      ],
    }),
    [data]
  );

  return (
    <TableContainer>
      <Table id="business-valuation-table">
        <AnalysisTableHeader headers={transformedData.headers} />
        <TableBody>
          <TableRow>
            <TableCell colSpan={5}>
              <Typography variant="h6">Business Valuation</Typography>
            </TableCell>
          </TableRow>

          {transformedData.rows.map((row, index) => (
            <StyledTableRow key={index}>
              <TableCell>
                <Typography>{row.label}</Typography>
              </TableCell>

              {row.values.map((value, index) => {
                return (
                  <TableCell key={index} align="right">
                    {formatCurrency(value.value, 0)}
                  </TableCell>
                );
              })}
            </StyledTableRow>
          ))}

          <StyledTableRow>
            <TableCell>
              <Typography>EBITDA Multiplier</Typography>
            </TableCell>

            {fields.map((field, index) => (
              <TableCell key={field.id} align="right">
                <MaskedNumberField
                  disabled={isLoading}
                  key={field.id}
                  id={`ebitdaMultiplier-${index}`}
                  control={control}
                  name={`indicativeValuation.${index}.ebitdaMultiplier`}
                  thousandSeparator={false}
                  decimalScale={2}
                  value={field.ebitdaMultiplier}
                  maxValue={1000}
                />
              </TableCell>
            ))}
          </StyledTableRow>

          <StyledTableRow>
            <TableCell>
              <Typography>Indicative Valuation</Typography>
            </TableCell>

            {fields.map((field) => (
              <TableCell key={field.id} align={'right'}>
                <Typography>{formatCurrency(field.indicativeValuation, 0)}</Typography>
              </TableCell>
            ))}
          </StyledTableRow>

          <StyledTableRow>
            <TableCell>
              <Typography>Indicative Valuation - Ave. EBITDA</Typography>
            </TableCell>

            {fields.map((field, index) => {
              const lastColumn = index === fields.length - 1;

              return lastColumn ? (
                <TableCell key={field.id} align={'right'}>
                  <Typography>{formatCurrency(field.indicativeValuationAverageEbitda, 0)}</Typography>
                </TableCell>
              ) : (
                <TableCell key={field.id} align={'right'}></TableCell>
              );
            })}
          </StyledTableRow>
        </TableBody>
      </Table>
    </TableContainer>
  );
};

export const BusinessValueContent = ({
  control,
  calculator,
  isLoading = false,
  setValue,
}: {
  control: Control<EditFinancialAnalysisSchemaType>;
  calculator?: string;
  isLoading?: boolean;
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
    section: AiEnumsFinancialAnalysisSection.BusinessValue,
    control,
    calculator,
    setValue,
  });

  return (
    <Stack spacing={2}>
      <BusinessValueTable data={financialAnalysis.data?.businessValueData} isLoading={isLoading} />

      <Controller
        control={control}
        name={'businessValue'}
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
