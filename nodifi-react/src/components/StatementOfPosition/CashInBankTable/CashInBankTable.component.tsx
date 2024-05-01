import { CalculatorTableContainer, CurrencyField, FieldWrapper } from '@/components';
import { formatCurrency } from '@/utils';
import { AddOutlined, DeleteOutlineSharp } from '@mui/icons-material';
import { Button, Table, TableBody, TableCell, TableHead, TableRow, TextField } from '@mui/material';
import { useCallback } from 'react';
import { useFieldArray, useFormContext } from 'react-hook-form';
import { StatementOfPositionFormSchemaType } from '../StatementOfPosition.schema';
import { StatementOfPositionTableProps } from '../StatementOfPosition.types';

export const CashInBankTable = ({ assetsTotals, liabilitiesTotals }: StatementOfPositionTableProps) => {
  const {
    control,
    register,
    formState: { errors },
  } = useFormContext<{ input: StatementOfPositionFormSchemaType }>();

  const { fields, append, remove } = useFieldArray({
    control,
    name: 'input.cash',
  });

  const handleAppendField = useCallback(() => {
    append({
      cashInBank: {
        amount: '',
        description: '',
      },
      creditCardsAndOverdrafts: {
        amount: '',
        description: '',
      },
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
      <Table data-testid="cashInBankTable">
        <TableHead>
          <TableRow>
            <TableCell size="small" width={375}>
              Cash in Bank
            </TableCell>
            <TableCell size="small" align="right">
              {assetsTotals || formatCurrency(0)}
            </TableCell>
            <TableCell size="small" width={375}>
              Credit Cards & Overdrafts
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
                  fieldId="cashInBank"
                  error={!!errors.input?.cash?.[index]?.cashInBank?.description}
                  errorMessage={errors.input?.cash?.[index]?.cashInBank?.description?.message}
                  disableHelperText
                  renderField={(error) => (
                    <TextField id="assets" {...register(`input.cash.${index}.cashInBank.description`)} error={error} />
                  )}
                />
              </TableCell>
              <TableCell size="small">
                <FieldWrapper
                  fieldId="cashInBank"
                  error={!!errors.input?.cash?.[index]?.cashInBank?.amount}
                  errorMessage={errors.input?.cash?.[index]?.cashInBank?.amount?.message}
                  disableHelperText
                  renderField={(error) => (
                    <CurrencyField
                      control={control}
                      id={`assets.cashInBank.${index}.amount`}
                      name={`input.cash.${index}.cashInBank.amount`}
                      decimalScale={0}
                      placeholder="0"
                      error={error}
                    />
                  )}
                />
              </TableCell>
              <TableCell size="small" width={375}>
                <FieldWrapper
                  fieldId="creditCardsAndOverdrafts"
                  error={!!errors.input?.cash?.[index]?.creditCardsAndOverdrafts?.description}
                  errorMessage={errors.input?.cash?.[index]?.creditCardsAndOverdrafts?.description?.message}
                  disableHelperText
                  renderField={(error) => (
                    <TextField
                      id="assets"
                      {...register(`input.cash.${index}.creditCardsAndOverdrafts.description`)}
                      error={error}
                    />
                  )}
                />
              </TableCell>
              <TableCell size="small">
                <FieldWrapper
                  fieldId="creditCardsAndOverdrafts"
                  error={!!errors.input?.cash?.[index]?.creditCardsAndOverdrafts?.amount}
                  errorMessage={errors.input?.cash?.[index]?.creditCardsAndOverdrafts?.amount?.message}
                  disableHelperText
                  renderField={(error) => (
                    <CurrencyField
                      control={control}
                      id={`liabilities.creditCardsAndOverdrafts.${index}.amount`}
                      name={`input.cash.${index}.creditCardsAndOverdrafts.amount`}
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
