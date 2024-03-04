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

export const PropertyTable = ({ assetsTotals, liabilitiesTotals }: StatementOfPositionTableProps) => {
  const {
    watch,
    control,
    register,
    formState: { errors },
  } = useFormContext<StatementOfPositionFormSchemaType>();

  const {
    fields: assets,
    append: appendAssetsField,
    remove: removeAssetsField,
  } = useFieldArray({
    control,
    name: 'assets.property',
  });

  const {
    fields: liabilities,
    append: appendLiabilitiesField,
    remove: removeLiabilitiesField,
  } = useFieldArray({
    control,
    name: 'liabilities.mortgages',
  });

  const assetsFields = watch('assets.property');
  const liabilitiesFields = watch('liabilities.mortgages');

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
        appendAssetsField(
          {
            ...defaultStatementOfPositionItem,
            category: CalculatorsStatementOfPositionDataAssetCategory.Property,
          },
          { shouldFocus: false }
        );
        appendLiabilitiesField(
          {
            ...defaultStatementOfPositionItem,
            category: CalculatorsStatementOfPositionDataLiabilityCategory.Mortgages,
          },
          { shouldFocus: false }
        );
      }
    },
    [appendAssetsField, appendLiabilitiesField, shouldAppendField]
  );

  const handleRemoveFieldArray = useCallback(
    (index: number) => {
      removeAssetsField(index);
      removeLiabilitiesField(index);
    },
    [removeAssetsField, removeLiabilitiesField]
  );

  useEffect(() => {
    if (!assets.length && !liabilities.length) {
      appendAssetsField(
        {
          ...defaultStatementOfPositionItem,
          category: CalculatorsStatementOfPositionDataAssetCategory.Property,
        },
        { shouldFocus: false }
      );
      appendLiabilitiesField(
        {
          ...defaultStatementOfPositionItem,
          category: CalculatorsStatementOfPositionDataLiabilityCategory.Mortgages,
        },
        { shouldFocus: false }
      );
    }
  }, [appendAssetsField, appendLiabilitiesField, assets, liabilities]);

  return (
    <StatementOfPositionTableContainer sx={{ width: '100%' }}>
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
          {assets.map((field, index) => (
            <TableRow key={field.id}>
              <TableCell size="small" width={375}>
                <FieldWrapper
                  fieldId="property"
                  error={!!errors.assets?.property?.[index]?.description}
                  errorMessage={errors.assets?.property?.[index]?.description?.message}
                  onChange={() => handleAddFieldArray(index)}
                  disableHelperText
                  renderField={(error) => (
                    <TextField
                      id="property-description"
                      {...register(`assets.property.${index}.description`)}
                      error={error}
                    />
                  )}
                />
              </TableCell>
              <TableCell size="small">
                <FieldWrapper
                  fieldId="property"
                  error={!!errors.assets?.property?.[index]?.amount}
                  errorMessage={errors.assets?.property?.[index]?.amount?.message}
                  onChange={() => handleAddFieldArray(index)}
                  disableHelperText
                  renderField={(error) => (
                    <CurrencyField
                      control={control}
                      id={`assets.property.${index}.amount`}
                      name={`assets.property.${index}.amount`}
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
                  error={!!errors.liabilities?.mortgages?.[index]?.description}
                  errorMessage={errors.liabilities?.mortgages?.[index]?.description?.message}
                  onChange={() => handleAddFieldArray(index)}
                  disableHelperText
                  renderField={(error) => (
                    <TextField
                      id="property-description"
                      {...register(`liabilities.mortgages.${index}.description`)}
                      error={error}
                    />
                  )}
                />
              </TableCell>
              <TableCell size="small">
                <FieldWrapper
                  fieldId="mortgages"
                  error={!!errors.liabilities?.mortgages?.[index]?.amount}
                  errorMessage={errors.liabilities?.mortgages?.[index]?.amount?.message}
                  onChange={() => handleAddFieldArray(index)}
                  disableHelperText
                  renderField={(error) => (
                    <CurrencyField
                      control={control}
                      id={`liabilities.mortgages.${index}.amount`}
                      name={`liabilities.mortgages.${index}.amount`}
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
