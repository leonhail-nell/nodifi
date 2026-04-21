import { Autocomplete, Stack, Table, TableBody, TableCell, TableHead, TableRow, TextField } from '@mui/material';
import { CalculatorsFinancialScorecardsEnumsDataType } from '@nodifi/types';
import { ContentLoader, FinancialScorecardReadOnly } from '@nodifi/ui/src/components';
import { generateYearOptions } from '@nodifi/utils';
import { format } from 'date-fns';
import { Control, Controller, UseFormSetValue, useWatch } from 'react-hook-form';
import { DEFAULT_COLUMN_WIDTH, DEFAULT_START_YEAR } from '../../constants/';
import { FinancialDocumentImportFormSchemaType } from '../../schemas';

const availableYears = generateYearOptions(DEFAULT_START_YEAR);

interface FinancialScorecardImportYearFormProps {
  control: Control<FinancialDocumentImportFormSchemaType>;
  setValue: UseFormSetValue<FinancialDocumentImportFormSchemaType>;
  index: number;
  scorecard?: App.Calculators.FinancialScorecards.Data.Scorecard;
  isLoading: boolean;
}

export const FinancialScorecardImportYearForm = ({
  control,
  setValue,
  index,
  scorecard,
  isLoading,
}: FinancialScorecardImportYearFormProps) => {
  const dataType = useWatch({
    name: `years.${index}.mappedDataType`,
    control,
  });

  return (
    <>
      <Table
        data-testid="financial-scorecard-table"
        sx={(theme) => ({
          '& .MuiTableRow-root': { cursor: 'auto', '&:hover': { background: 'transparent' } },
          '& .MuiInputBase-root:not(.Mui-disabled)': {
            backgroundColor: theme.palette.common.white,
          },
        })}
      >
        <TableHead>
          <TableRow>
            <TableCell width={500}>Financial Period</TableCell>
            <TableCell width={500} align="right">
              <Controller
                control={control}
                name={`years.${index}.mappedYear`}
                render={({ field: { value, onChange, ref, ...field } }) => (
                  <Autocomplete
                    id={`years.${index}.mappedYear`}
                    defaultValue={format(new Date(), 'yyyy')}
                    onChange={(_, selected) => onChange(selected)}
                    value={availableYears.find((year) => year === value)}
                    options={availableYears}
                    renderInput={(params) => <TextField {...params} {...field} inputRef={ref} />}
                    disableClearable
                  />
                )}
              />
            </TableCell>
          </TableRow>
        </TableHead>

        <TableBody>
          <TableRow>
            <TableCell>Data Type</TableCell>
            <TableCell width={DEFAULT_COLUMN_WIDTH}>
              <Controller
                control={control}
                name={`years.${index}.mappedDataType`}
                render={({ field: { ref, onChange, value, ...field } }) => (
                  <Autocomplete
                    id={`years.${index}.mappedDataType`}
                    onChange={(_, data) => {
                      if (
                        data === CalculatorsFinancialScorecardsEnumsDataType.Annualised ||
                        data === CalculatorsFinancialScorecardsEnumsDataType.Finalised
                      ) {
                        setValue(`years.${index}.mappedNumberOfMonths`, '12');
                      }

                      onChange(data);
                    }}
                    value={value}
                    options={Object.values(CalculatorsFinancialScorecardsEnumsDataType).filter(
                      (type) => type !== CalculatorsFinancialScorecardsEnumsDataType.Annualised
                    )}
                    disableClearable
                    renderInput={(params) => <TextField {...params} {...field} inputRef={ref} />}
                  />
                )}
              />
            </TableCell>
          </TableRow>

          <TableRow>
            <TableCell>Number of Months</TableCell>
            <TableCell width={DEFAULT_COLUMN_WIDTH}>
              <Controller
                control={control}
                name={`years.${index}.mappedNumberOfMonths`}
                render={({ field: { ref, onChange, value, ...field } }) => (
                  <Autocomplete
                    id={`years.${index}.mappedNumberOfMonths`}
                    onChange={(_, data) => onChange(data)}
                    value={value}
                    options={['1', '2', '3', '4', '5', '6', '7', '8', '9', '10', '11', '12']}
                    disableClearable
                    disabled={
                      dataType === CalculatorsFinancialScorecardsEnumsDataType.Annualised ||
                      dataType === CalculatorsFinancialScorecardsEnumsDataType.Finalised
                    }
                    renderInput={(params) => <TextField {...params} {...field} inputRef={ref} />}
                  />
                )}
              />
            </TableCell>
          </TableRow>
        </TableBody>
      </Table>

      {isLoading ? (
        <Stack mt={2}>
          <ContentLoader isLoading />
        </Stack>
      ) : (
        <FinancialScorecardReadOnly scorecardData={scorecard} hideHeader hideDataType hideNumberOfMonths />
      )}
    </>
  );
};
