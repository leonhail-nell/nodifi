import { CalculatorTableContainer, CurrencyField, FieldWrapper, StatementOfPositionTableProps } from '@/components';
import { defaultStatementOfPositionItem } from '@/constants';
import { formatCurrency } from '@/utils';
import { AddOutlined, DeleteOutlineSharp } from '@mui/icons-material';
import { Button, Table, TableBody, TableCell, TableHead, TableRow, TextField } from '@mui/material';
import { useCallback } from 'react';
import { useFieldArray, useFormContext } from 'react-hook-form';
import { StatementOfPositionFormSchemaType } from '../StatementOfPosition.schema';

export const OtherAssetsTable = ({ assetsTotals, liabilitiesTotals }: StatementOfPositionTableProps) => {
  const {
    control,
    register,
    formState: { errors },
  } = useFormContext<{ input: StatementOfPositionFormSchemaType }>();

  const { fields, append, remove } = useFieldArray({
    control,
    name: 'input.other',
  });

  const handleAppendField = useCallback(() => {
    append({
      otherAssets: defaultStatementOfPositionItem,
      otherLoans: defaultStatementOfPositionItem,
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
      <Table data-testid="otherAssetsTable">
        <TableHead>
          <TableRow>
            <TableCell size="small" width={375}>
              Other Assets
            </TableCell>
            <TableCell size="small" align="right">
              {assetsTotals || formatCurrency(0)}
            </TableCell>
            <TableCell size="small" width={375}>
              Other Loans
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
                  fieldId="otherAssets"
                  error={!!errors.input?.other?.[index]?.otherAssets?.description}
                  errorMessage={errors.input?.other?.[index]?.otherAssets?.description?.message}
                  disableHelperText
                  renderField={(error) => (
                    <TextField
                      id="assets"
                      {...register(`input.other.${index}.otherAssets.description`)}
                      error={error}
                    />
                  )}
                />
              </TableCell>
              <TableCell size="small">
                <FieldWrapper
                  fieldId="otherAssets"
                  error={!!errors.input?.other?.[index]?.otherAssets?.amount}
                  errorMessage={errors.input?.other?.[index]?.otherAssets?.amount?.message}
                  disableHelperText
                  renderField={(error) => (
                    <CurrencyField
                      control={control}
                      id={`assets.otherAssets.${index}.amount`}
                      name={`input.other.${index}.otherAssets.amount`}
                      decimalScale={0}
                      placeholder="0"
                      error={error}
                    />
                  )}
                />
              </TableCell>
              <TableCell size="small" width={375}>
                <FieldWrapper
                  fieldId="otherLoans"
                  error={!!errors.input?.other?.[index]?.otherLoans?.description}
                  errorMessage={errors.input?.other?.[index]?.otherLoans?.description?.message}
                  disableHelperText
                  renderField={(error) => (
                    <TextField id="assets" {...register(`input.other.${index}.otherLoans.description`)} error={error} />
                  )}
                />
              </TableCell>
              <TableCell size="small">
                <FieldWrapper
                  fieldId="otherLoans"
                  error={!!errors.input?.other?.[index]?.otherLoans?.amount}
                  errorMessage={errors.input?.other?.[index]?.otherLoans?.amount?.message}
                  disableHelperText
                  renderField={(error) => (
                    <CurrencyField
                      control={control}
                      id={`liabilities.otherLoans.${index}.amount`}
                      name={`input.other.${index}.otherLoans.amount`}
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
