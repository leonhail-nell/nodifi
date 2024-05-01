import { CalculatorTableContainer, CurrencyField, FieldWrapper, StatementOfPositionTableProps } from '@/components';
import { formatCurrency } from '@/utils';
import { AddOutlined, DeleteOutlineSharp } from '@mui/icons-material';
import { Button, Table, TableBody, TableCell, TableHead, TableRow, TextField } from '@mui/material';
import { useCallback } from 'react';
import { useFieldArray, useFormContext } from 'react-hook-form';
import { StatementOfPositionFormSchemaType } from '../StatementOfPosition.schema';

export const PropertyTable = ({ assetsTotals, liabilitiesTotals }: StatementOfPositionTableProps) => {
  const {
    control,
    register,
    formState: { errors },
  } = useFormContext<{ input: StatementOfPositionFormSchemaType }>();

  const { fields, append, remove } = useFieldArray({
    control,
    name: 'input.property',
  });

  const handleAppendField = useCallback(() => {
    append({
      property: {
        amount: '',
        description: '',
      },
      mortgages: {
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
    <CalculatorTableContainer sx={{ width: '100%' }}>
      <Table data-testid="propertyTable">
        <TableHead>
          <TableRow>
            <TableCell size="small" width={375}>
              Property
            </TableCell>
            <TableCell size="small" align="right">
              {assetsTotals || formatCurrency(0)}
            </TableCell>
            <TableCell size="small" width={375}>
              Mortgages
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
                  fieldId="property"
                  error={!!errors.input?.property?.[index]?.property?.description}
                  errorMessage={errors.input?.property?.[index]?.property?.description?.message}
                  disableHelperText
                  renderField={(error) => (
                    <TextField
                      id="property-description"
                      {...register(`input.property.${index}.property.description`)}
                      error={error}
                    />
                  )}
                />
              </TableCell>
              <TableCell size="small">
                <FieldWrapper
                  fieldId="property"
                  error={!!errors.input?.property?.[index]?.property?.amount}
                  errorMessage={errors.input?.property?.[index]?.property?.amount?.message}
                  disableHelperText
                  renderField={(error) => (
                    <CurrencyField
                      control={control}
                      id={`assets.property.${index}.amount`}
                      name={`input.property.${index}.property.amount`}
                      decimalScale={0}
                      placeholder="0"
                      error={error}
                    />
                  )}
                />
              </TableCell>
              <TableCell size="small" width={375}>
                <FieldWrapper
                  fieldId="mortgages"
                  error={!!errors.input?.property?.[index]?.mortgages?.description}
                  errorMessage={errors.input?.property?.[index]?.mortgages?.description?.message}
                  disableHelperText
                  renderField={(error) => (
                    <TextField
                      id="property-description"
                      {...register(`input.property.${index}.mortgages.description`)}
                      error={error}
                    />
                  )}
                />
              </TableCell>
              <TableCell size="small">
                <FieldWrapper
                  fieldId="mortgages"
                  error={!!errors.input?.property?.[index]?.mortgages?.amount}
                  errorMessage={errors.input?.property?.[index]?.mortgages?.amount?.message}
                  disableHelperText
                  renderField={(error) => (
                    <CurrencyField
                      control={control}
                      id={`liabilities.mortgages.${index}.amount`}
                      name={`input.property.${index}.mortgages.amount`}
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
