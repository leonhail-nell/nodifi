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

export const VehiclesAndEquipmentTable = ({ totals }: StatementOfPositionTableProps) => {
  const {
    control,
    register,
    formState: { errors },
  } = useFormContext<{ input: StatementOfPositionFormSchemaType }>();

  const { fields, append, remove } = useFieldArray({
    control,
    name: 'input.vehicle',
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
      <Table data-testid="vehiclesAndEquipmentTable">
        <TableHead>
          <TableRow>
            <TableCell size="small" width={375}>
              Vehicles & Equipment
            </TableCell>
            <TableCell size="small" align="right">
              {totals?.assetTotal?.currency || formatCurrency(0)}
            </TableCell>
            <TableCell size="small" width={375}>
              Vehicle & Equipment Loans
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
                  fieldId="vehiclesAndEquipment"
                  error={!!errors.input?.vehicle?.[index]?.asset?.description}
                  errorMessage={errors.input?.vehicle?.[index]?.asset?.description?.message}
                  disableHelperText
                  renderField={(error) => (
                    <TextField id="assets" {...register(`input.vehicle.${index}.asset.description`)} error={error} />
                  )}
                />
              </TableCell>
              <TableCell size="small">
                <FieldWrapper
                  fieldId="vehiclesAndEquipment"
                  error={!!errors.input?.vehicle?.[index]?.asset?.amount}
                  errorMessage={errors.input?.vehicle?.[index]?.asset?.amount?.message}
                  disableHelperText
                  renderField={(error) => (
                    <CurrencyField
                      control={control}
                      id={`assets.asset.${index}.amount`}
                      name={`input.vehicle.${index}.asset.amount`}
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
                  fieldId="vehicleAndEquipmentLoans"
                  error={!!errors.input?.vehicle?.[index]?.liability?.description}
                  errorMessage={errors.input?.vehicle?.[index]?.liability?.description?.message}
                  disableHelperText
                  renderField={(error) => (
                    <TextField
                      id="assets"
                      {...register(`input.vehicle.${index}.liability.description`)}
                      error={error}
                    />
                  )}
                />
              </TableCell>
              <TableCell size="small">
                <FieldWrapper
                  fieldId="vehicleAndEquipmentLoans"
                  error={!!errors.input?.vehicle?.[index]?.liability?.amount}
                  errorMessage={errors.input?.vehicle?.[index]?.liability?.amount?.message}
                  disableHelperText
                  renderField={(error) => (
                    <CurrencyField
                      control={control}
                      id={`liabilities.vehicleAndEquipmentLoans.${index}.amount`}
                      name={`input.vehicle.${index}.liability.amount`}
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
