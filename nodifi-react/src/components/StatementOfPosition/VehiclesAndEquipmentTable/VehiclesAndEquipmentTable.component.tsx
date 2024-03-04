import {
  CurrencyField,
  FieldWrapper,
  StatementOfPositionTableContainer,
  StatementOfPositionTableProps,
} from '@/components';
import { defaultStatementOfPositionItem } from '@/constants';
import {
  CalculatorsStatementOfPositionDataAssetCategory,
  CalculatorsStatementOfPositionDataLiabilityCategory,
} from '@/types/enums';
import { formatCurrency } from '@/utils';
import { DeleteOutlineSharp } from '@mui/icons-material';
import { Button, Table, TableBody, TableCell, TableHead, TableRow, TextField } from '@mui/material';
import { useCallback, useEffect } from 'react';
import { useFieldArray, useFormContext } from 'react-hook-form';
import { StatementOfPositionFormSchemaType } from '../StatementOfPosition.schema';

export const VehiclesAndEquipmentTable = ({ assetsTotals, liabilitiesTotals }: StatementOfPositionTableProps) => {
  const {
    watch,
    control,
    register,
    formState: { errors },
  } = useFormContext<StatementOfPositionFormSchemaType>();

  const {
    fields: assets,
    append: appendAssetField,
    remove: removeAssetField,
  } = useFieldArray({
    control,
    name: 'assets.vehiclesAndEquipment',
  });

  const {
    fields: liabilities,
    append: appendLiabilitiesField,
    remove: removeLiabilitiesField,
  } = useFieldArray({
    control,
    name: 'liabilities.vehicleAndEquipmentLoans',
  });

  const assetsFields = watch('assets.vehiclesAndEquipment');
  const liabilitiesFields = watch('liabilities.vehicleAndEquipmentLoans');

  const shouldAppendField = useCallback(
    (index: number) => {
      return (
        (!assetsFields[index + 1] && (assetsFields[index]?.amount || assetsFields[index]?.description)) ||
        (!liabilitiesFields[index + 1] && (liabilitiesFields[index]?.amount || liabilitiesFields[index]?.description))
      );
    },
    [assetsFields, liabilitiesFields]
  );

  const handleAddFieldArray = useCallback(
    (index: number) => {
      if (shouldAppendField(index)) {
        appendAssetField(
          {
            ...defaultStatementOfPositionItem,
            category: CalculatorsStatementOfPositionDataAssetCategory.VehiclesAndEquipment,
          },
          { shouldFocus: false }
        );
        appendLiabilitiesField(
          {
            ...defaultStatementOfPositionItem,
            category: CalculatorsStatementOfPositionDataLiabilityCategory.VehicleAndEquipmentLoans,
          },
          { shouldFocus: false }
        );
      }
    },
    [appendAssetField, appendLiabilitiesField, shouldAppendField]
  );

  const handleRemoveFieldArray = useCallback(
    (index: number) => {
      removeAssetField(index);
      removeLiabilitiesField(index);
    },
    [removeAssetField, removeLiabilitiesField]
  );

  useEffect(() => {
    if (!assets.length && !liabilities.length) {
      appendAssetField(
        {
          ...defaultStatementOfPositionItem,
          category: CalculatorsStatementOfPositionDataAssetCategory.VehiclesAndEquipment,
        },
        { shouldFocus: true }
      );
      appendLiabilitiesField(
        {
          ...defaultStatementOfPositionItem,
          category: CalculatorsStatementOfPositionDataLiabilityCategory.VehicleAndEquipmentLoans,
        },
        { shouldFocus: false }
      );
    }
  }, [assets, liabilities, appendAssetField, appendLiabilitiesField]);

  return (
    <StatementOfPositionTableContainer>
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
          {assets.map((field, index) => (
            <TableRow key={field.id}>
              <TableCell size="small" width={375}>
                <FieldWrapper
                  fieldId="vehiclesAndEquipment"
                  error={!!errors.assets?.vehiclesAndEquipment?.[index]?.description}
                  errorMessage={errors.assets?.vehiclesAndEquipment?.[index]?.description?.message}
                  onChange={() => handleAddFieldArray(index)}
                  disableHelperText
                  renderField={(error) => (
                    <TextField
                      id="assets"
                      {...register(`assets.vehiclesAndEquipment.${index}.description`)}
                      error={error}
                    />
                  )}
                />
              </TableCell>
              <TableCell size="small">
                <FieldWrapper
                  fieldId="vehiclesAndEquipment"
                  error={!!errors.assets?.vehiclesAndEquipment?.[index]?.amount}
                  errorMessage={errors.assets?.vehiclesAndEquipment?.[index]?.amount?.message}
                  onChange={() => handleAddFieldArray(index)}
                  disableHelperText
                  renderField={(error) => (
                    <CurrencyField
                      control={control}
                      id={`assets.vehiclesAndEquipment.${index}.amount`}
                      name={`assets.vehiclesAndEquipment.${index}.amount`}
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
                  error={!!errors.liabilities?.vehicleAndEquipmentLoans?.[index]?.description}
                  errorMessage={errors.liabilities?.vehicleAndEquipmentLoans?.[index]?.description?.message}
                  onChange={() => handleAddFieldArray(index)}
                  disableHelperText
                  renderField={(error) => (
                    <TextField
                      id="assets"
                      {...register(`liabilities.vehicleAndEquipmentLoans.${index}.description`)}
                      error={error}
                    />
                  )}
                />
              </TableCell>
              <TableCell size="small">
                <FieldWrapper
                  fieldId="vehicleAndEquipmentLoans"
                  error={!!errors.liabilities?.vehicleAndEquipmentLoans?.[index]?.amount}
                  errorMessage={errors.liabilities?.vehicleAndEquipmentLoans?.[index]?.amount?.message}
                  onChange={() => handleAddFieldArray(index)}
                  disableHelperText
                  renderField={(error) => (
                    <CurrencyField
                      control={control}
                      id={`liabilities.vehicleAndEquipmentLoans.${index}.amount`}
                      name={`liabilities.vehicleAndEquipmentLoans.${index}.amount`}
                      decimalScale={0}
                      placeholder="0"
                      error={error}
                    />
                  )}
                />
              </TableCell>
              <TableCell width={55}>
                {index + 1 !== assetsFields.length && (
                  <Button variant="text" onClick={() => handleRemoveFieldArray(index)} sx={{ minWidth: 'auto', p: 0 }}>
                    <DeleteOutlineSharp fontSize="small" color="error" />
                  </Button>
                )}
              </TableCell>
            </TableRow>
          ))}
        </TableBody>
      </Table>
    </StatementOfPositionTableContainer>
  );
};
