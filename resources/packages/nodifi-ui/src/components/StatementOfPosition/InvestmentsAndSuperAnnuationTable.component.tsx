import AddOutlined from '@mui/icons-material/AddOutlined';
import DeleteOutlineSharp from '@mui/icons-material/DeleteOutlineSharp';
import { Button, Table, TableBody, TableCell, TableHead, TableRow, TextField } from '@mui/material';
import { formatCurrency } from '@nodifi/utils';
import { useCallback } from 'react';
import { useFieldArray, useFormContext } from 'react-hook-form';
import { defaultStatementOfPositionItem } from '../../constants';
import { StatementOfPositionFormSchemaType } from '../../schemas';
import { CalculatorTableContainer } from '../common/CalculatorTableContainer.component';
import { CurrencyField } from '../Forms/CurrencyField.component';
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';
import { StatementOfPositionTableProps } from './StatementOfPositionForm.component';

export const InvestmentsAndSuperannuationTable = ({ totals }: StatementOfPositionTableProps) => {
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
    append(defaultStatementOfPositionItem, { shouldFocus: false });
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
              {totals?.assetTotal?.currency || formatCurrency(0)}
            </TableCell>
            <TableCell size="small" width={375}>
              Investment & Margin Loans
            </TableCell>
            <TableCell size="small" align="right">
              {totals?.liabilityTotal?.currency || formatCurrency(0)}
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
                  error={!!errors.input?.investment?.[index]?.asset?.description}
                  errorMessage={errors.input?.investment?.[index]?.asset?.description?.message}
                  disableHelperText
                  renderField={(error) => (
                    <TextField id="assets" {...register(`input.investment.${index}.asset.description`)} error={error} />
                  )}
                />
              </TableCell>
              <TableCell size="small">
                <FieldWrapper
                  fieldId="investmentsAndSuperannuation"
                  error={!!errors.input?.investment?.[index]?.asset?.amount}
                  errorMessage={errors.input?.investment?.[index]?.asset?.amount?.message}
                  disableHelperText
                  renderField={(error) => (
                    <CurrencyField
                      control={control}
                      id={`assets.asset.${index}.amount`}
                      name={`input.investment.${index}.asset.amount`}
                      decimalScale={0}
                      placeholder="0"
                      error={error}
                      sx={{ width: 145 }}
                    />
                  )}
                />
              </TableCell>
              <TableCell size="small" width={375}>
                <FieldWrapper
                  fieldId="investmentAndMarginLoans"
                  error={!!errors.input?.investment?.[index]?.liability?.description}
                  errorMessage={errors.input?.investment?.[index]?.liability?.description?.message}
                  disableHelperText
                  renderField={(error) => (
                    <TextField
                      id="assets"
                      {...register(`input.investment.${index}.liability.description`)}
                      error={error}
                    />
                  )}
                />
              </TableCell>
              <TableCell size="small">
                <FieldWrapper
                  fieldId="investmentAndMarginLoans"
                  error={!!errors.input?.investment?.[index]?.liability?.amount}
                  errorMessage={errors.input?.investment?.[index]?.liability?.amount?.message}
                  disableHelperText
                  renderField={(error) => (
                    <CurrencyField
                      control={control}
                      id={`liabilities.liability.${index}.amount`}
                      name={`input.investment.${index}.liability.amount`}
                      decimalScale={0}
                      placeholder="0"
                      error={error}
                      sx={{ width: 145 }}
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
