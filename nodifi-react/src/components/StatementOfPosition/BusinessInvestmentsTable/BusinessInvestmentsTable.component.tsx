import { CalculatorTableContainer, CurrencyField, FieldWrapper, StatementOfPositionTableProps } from '@/components';
import { defaultStatementOfPositionItem } from '@/constants';
import { formatCurrency } from '@/utils';
import { AddOutlined, DeleteOutlineSharp } from '@mui/icons-material';
import { Button, Table, TableBody, TableCell, TableHead, TableRow, TextField } from '@mui/material';
import { useCallback } from 'react';
import { useFieldArray, useFormContext } from 'react-hook-form';
import { StatementOfPositionFormSchemaType } from '../StatementOfPosition.schema';

export const BusinessInvestmentsTable = ({ assetsTotals, liabilitiesTotals }: StatementOfPositionTableProps) => {
  const {
    control,
    register,
    formState: { errors },
  } = useFormContext<{ input: StatementOfPositionFormSchemaType }>();

  const { fields, append, remove } = useFieldArray({
    control,
    name: 'input.business',
  });

  const handleAppendField = useCallback(() => {
    append(
      {
        businessInvestments: defaultStatementOfPositionItem,
        businessLoans: defaultStatementOfPositionItem,
      },
      { shouldFocus: false }
    );
  }, [append]);

  const handleRemoveFieldArray = useCallback(
    (index: number) => {
      remove(index);
    },
    [remove]
  );

  return (
    <CalculatorTableContainer>
      <Table data-testid="businessInvestmentsTable">
        <TableHead>
          <TableRow>
            <TableCell size="small" width={375}>
              Business Investments
            </TableCell>
            <TableCell size="small" align="right">
              {assetsTotals || formatCurrency(0)}
            </TableCell>
            <TableCell size="small" width={375}>
              Business Loans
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
                  fieldId="businessInvestments"
                  error={!!errors.input?.business?.[index]?.businessInvestments?.description}
                  errorMessage={errors.input?.business?.[index]?.businessInvestments?.description?.message}
                  disableHelperText
                  renderField={(error) => (
                    <TextField
                      id="assets"
                      {...register(`input.business.${index}.businessInvestments.description`)}
                      error={error}
                    />
                  )}
                />
              </TableCell>
              <TableCell size="small">
                <FieldWrapper
                  fieldId="businessInvestments"
                  error={!!errors.input?.business?.[index]?.businessInvestments?.amount}
                  errorMessage={errors.input?.business?.[index]?.businessInvestments?.amount?.message}
                  disableHelperText
                  renderField={(error) => (
                    <CurrencyField
                      control={control}
                      id={`assets.businessInvestments.${index}.amount`}
                      name={`input.business.${index}.businessInvestments.amount`}
                      decimalScale={0}
                      placeholder="0"
                      error={error}
                    />
                  )}
                />
              </TableCell>
              <TableCell size="small" width={375}>
                <FieldWrapper
                  fieldId="businessLoans"
                  error={!!errors.input?.business?.[index]?.businessLoans?.description}
                  errorMessage={errors.input?.business?.[index]?.businessLoans?.description?.message}
                  disableHelperText
                  renderField={(error) => (
                    <TextField
                      id="assets"
                      {...register(`input.business.${index}.businessLoans.description`)}
                      error={error}
                    />
                  )}
                />
              </TableCell>
              <TableCell size="small">
                <FieldWrapper
                  fieldId="businessLoans"
                  error={!!errors.input?.business?.[index]?.businessLoans?.amount}
                  errorMessage={errors.input?.business?.[index]?.businessLoans?.amount?.message}
                  disableHelperText
                  renderField={(error) => (
                    <CurrencyField
                      control={control}
                      id={`liabilities.businessLoans.${index}.amount`}
                      name={`input.business.${index}.businessLoans.amount`}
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
