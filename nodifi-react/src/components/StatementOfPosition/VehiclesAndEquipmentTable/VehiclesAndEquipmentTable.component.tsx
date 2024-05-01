import { CalculatorTableContainer, CurrencyField, FieldWrapper, StatementOfPositionTableProps } from '@/components';
import { defaultStatementOfPositionItem } from '@/constants';
import { formatCurrency } from '@/utils';
import { AddOutlined, DeleteOutlineSharp } from '@mui/icons-material';
import { Button, Table, TableBody, TableCell, TableHead, TableRow, TextField } from '@mui/material';
import { useCallback } from 'react';
import { useFieldArray, useFormContext } from 'react-hook-form';
import { StatementOfPositionFormSchemaType } from '../StatementOfPosition.schema';

export const VehiclesAndEquipmentTable = ({ assetsTotals, liabilitiesTotals }: StatementOfPositionTableProps) => {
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
    append({
      vehiclesAndEquipment: defaultStatementOfPositionItem,
      vehiclesAndEquipmentLoans: defaultStatementOfPositionItem,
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
      <Table data-testid="vehiclesAndEquipmentTable">
        <TableHead>
          <TableRow>
            <TableCell size="small" width={375}>
              Vehicles & Equipment
            </TableCell>
            <TableCell size="small" align="right">
              {assetsTotals || formatCurrency(0)}
            </TableCell>
            <TableCell size="small" width={375}>
              Vehicle & Equipment Loans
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
                  fieldId="vehiclesAndEquipment"
                  error={!!errors.input?.vehicle?.[index]?.vehiclesAndEquipment?.description}
                  errorMessage={errors.input?.vehicle?.[index]?.vehiclesAndEquipment?.description?.message}
                  disableHelperText
                  renderField={(error) => (
                    <TextField
                      id="assets"
                      {...register(`input.vehicle.${index}.vehiclesAndEquipment.description`)}
                      error={error}
                    />
                  )}
                />
              </TableCell>
              <TableCell size="small">
                <FieldWrapper
                  fieldId="vehiclesAndEquipment"
                  error={!!errors.input?.vehicle?.[index]?.vehiclesAndEquipment?.amount}
                  errorMessage={errors.input?.vehicle?.[index]?.vehiclesAndEquipment?.amount?.message}
                  disableHelperText
                  renderField={(error) => (
                    <CurrencyField
                      control={control}
                      id={`assets.vehiclesAndEquipment.${index}.amount`}
                      name={`input.vehicle.${index}.vehiclesAndEquipment.amount`}
                      decimalScale={0}
                      placeholder="0"
                      error={error}
                    />
                  )}
                />
              </TableCell>
              <TableCell size="small" width={375}>
                <FieldWrapper
                  fieldId="vehicleAndEquipmentLoans"
                  error={!!errors.input?.vehicle?.[index]?.vehiclesAndEquipmentLoans?.description}
                  errorMessage={errors.input?.vehicle?.[index]?.vehiclesAndEquipmentLoans?.description?.message}
                  disableHelperText
                  renderField={(error) => (
                    <TextField
                      id="assets"
                      {...register(`input.vehicle.${index}.vehiclesAndEquipmentLoans.description`)}
                      error={error}
                    />
                  )}
                />
              </TableCell>
              <TableCell size="small">
                <FieldWrapper
                  fieldId="vehicleAndEquipmentLoans"
                  error={!!errors.input?.vehicle?.[index]?.vehiclesAndEquipmentLoans?.amount}
                  errorMessage={errors.input?.vehicle?.[index]?.vehiclesAndEquipmentLoans?.amount?.message}
                  disableHelperText
                  renderField={(error) => (
                    <CurrencyField
                      control={control}
                      id={`liabilities.vehicleAndEquipmentLoans.${index}.amount`}
                      name={`input.vehicle.${index}.vehiclesAndEquipmentLoans.amount`}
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
