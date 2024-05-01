import { CalculatorTableContainer, CurrencyField, FieldWrapper, StatementOfPositionTableProps } from '@/components';
import { defaultStatementOfPositionItem } from '@/constants';
import { formatCurrency } from '@/utils';
import { AddOutlined, DeleteOutlineSharp } from '@mui/icons-material';
import { Button, Table, TableBody, TableCell, TableHead, TableRow, TextField } from '@mui/material';
import { useCallback } from 'react';
import { useFieldArray, useFormContext } from 'react-hook-form';
import { StatementOfPositionFormSchemaType } from '../StatementOfPosition.schema';

export const InvestmentsAndSuperannuationTable = ({
  assetsTotals,
  liabilitiesTotals,
}: StatementOfPositionTableProps) => {
  const {
    control,
    register,
    formState: { errors },
  } = useFormContext<{ input: StatementOfPositionFormSchemaType }>();

  const { fields, append, remove } = useFieldArray({
    control,
    name: 'input.investment',
  });

  const handleAppendField = useCallback(() => {
    append({
      investmentAndMarginLoans: defaultStatementOfPositionItem,
      investmentsAndSuperannuation: defaultStatementOfPositionItem,
    });
  }, [append]);

  const handleRemoveFieldArray = useCallback(
    (index: number) => {
      remove(index);
    },
    [remove]
  );

  return (
    <CalculatorTableContainer>
      <Table data-testid="investmentsAndSuperannuationTable">
        <TableHead>
          <TableRow>
            <TableCell size="small" width={375}>
              Investment & Superannuation
            </TableCell>
            <TableCell size="small" align="right">
              {assetsTotals || formatCurrency(0)}
            </TableCell>
            <TableCell size="small" width={375}>
              Investment & Margin Loans
            </TableCell>
            <TableCell size="small" align="right">
              {liabilitiesTotals || formatCurrency(0)}
            </TableCell>
            <TableCell />
          </TableRow>
        </TableHead>
        <TableBody>
          {fields.map((field, index) => (
            <TableRow key={field.id}>
              <TableCell size="small" width={375}>
                <FieldWrapper
                  fieldId="investmentsAndSuperannuation"
                  error={!!errors.input?.investment?.[index]?.investmentsAndSuperannuation?.description}
                  errorMessage={errors.input?.investment?.[index]?.investmentsAndSuperannuation?.description?.message}
                  disableHelperText
                  renderField={(error) => (
                    <TextField
                      id="assets"
                      {...register(`input.investment.${index}.investmentsAndSuperannuation.description`)}
                      error={error}
                    />
                  )}
                />
              </TableCell>
              <TableCell size="small">
                <FieldWrapper
                  fieldId="investmentsAndSuperannuation"
                  error={!!errors.input?.investment?.[index]?.investmentsAndSuperannuation?.amount}
                  errorMessage={errors.input?.investment?.[index]?.investmentsAndSuperannuation?.amount?.message}
                  disableHelperText
                  renderField={(error) => (
                    <CurrencyField
                      control={control}
                      id={`assets.investmentsAndSuperannuation.${index}.amount`}
                      name={`input.investment.${index}.investmentsAndSuperannuation.amount`}
                      decimalScale={0}
                      placeholder="0"
                      error={error}
                    />
                  )}
                />
              </TableCell>
              <TableCell size="small" width={375}>
                <FieldWrapper
                  fieldId="investmentAndMarginLoans"
                  error={!!errors.input?.investment?.[index]?.investmentAndMarginLoans?.description}
                  errorMessage={errors.input?.investment?.[index]?.investmentAndMarginLoans?.description?.message}
                  disableHelperText
                  renderField={(error) => (
                    <TextField
                      id="assets"
                      {...register(`input.investment.${index}.investmentAndMarginLoans.description`)}
                      error={error}
                    />
                  )}
                />
              </TableCell>
              <TableCell size="small">
                <FieldWrapper
                  fieldId="investmentAndMarginLoans"
                  error={!!errors.input?.investment?.[index]?.investmentAndMarginLoans?.amount}
                  errorMessage={errors.input?.investment?.[index]?.investmentAndMarginLoans?.amount?.message}
                  disableHelperText
                  renderField={(error) => (
                    <CurrencyField
                      control={control}
                      id={`liabilities.investmentAndMarginLoans.${index}.amount`}
                      name={`input.investment.${index}.investmentAndMarginLoans.amount`}
                      decimalScale={0}
                      placeholder="0"
                      error={error}
                    />
                  )}
                />
              </TableCell>
              <TableCell width={55}>
                <Button variant="text" onClick={() => handleRemoveFieldArray(index)} sx={{ minWidth: 'auto', p: 0 }}>
                  <DeleteOutlineSharp fontSize="small" color="error" />
                </Button>
              </TableCell>
            </TableRow>
          ))}
          <TableRow>
            <TableCell colSpan={5} align={'right'}>
              <Button variant={'light'} startIcon={<AddOutlined />} onClick={handleAppendField}>
                Add
              </Button>
            </TableCell>
          </TableRow>
        </TableBody>
      </Table>
    </CalculatorTableContainer>
  );
};
