import { CalculatorTableContainer, CurrencyField, FieldWrapper } from '@/components';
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
import { StatementOfPositionTableProps } from '../StatementOfPosition.types';

export const CashInBankTable = ({ assetsTotals, liabilitiesTotals }: StatementOfPositionTableProps) => {
  const {
    watch,
    control,
    register,
    formState: { errors },
  } = useFormContext<{ input: StatementOfPositionFormSchemaType }>();

  const {
    fields: assets,
    append: appendAssetField,
    remove: removeAssetField,
  } = useFieldArray({
    control,
    name: 'input.assets.cashInBank',
  });

  const {
    fields: liabilities,
    append: appendLiabilitiesField,
    remove: removeLiabilitiesField,
  } = useFieldArray({
    control,
    name: 'input.liabilities.creditCardsAndOverdrafts',
  });

  const assetsFields = watch('input.assets.cashInBank');
  const liabilitiesFields = watch('input.liabilities.creditCardsAndOverdrafts');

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
            category: CalculatorsStatementOfPositionDataAssetCategory.CashInBank,
          },
          { shouldFocus: false }
        );
        appendLiabilitiesField(
          {
            ...defaultStatementOfPositionItem,
            category: CalculatorsStatementOfPositionDataLiabilityCategory.CreditCardsAndOverdrafts,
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
          category: CalculatorsStatementOfPositionDataAssetCategory.CashInBank,
        },
        { shouldFocus: true }
      );
      appendLiabilitiesField(
        {
          ...defaultStatementOfPositionItem,
          category: CalculatorsStatementOfPositionDataLiabilityCategory.CreditCardsAndOverdrafts,
        },
        { shouldFocus: false }
      );
    }
  }, [assets, liabilities, appendAssetField, appendLiabilitiesField, watch]);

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
          {assets.map((field, index) => (
            <TableRow key={field.id}>
              <TableCell size="small" width={375}>
                <FieldWrapper
                  fieldId="cashInBank"
                  error={!!errors.input?.assets?.cashInBank?.[index]?.description}
                  errorMessage={errors.input?.assets?.cashInBank?.[index]?.description?.message}
                  onChange={() => handleAddFieldArray(index)}
                  disableHelperText
                  renderField={(error) => (
                    <TextField
                      id="assets"
                      {...register(`input.assets.cashInBank.${index}.description`)}
                      error={error}
                    />
                  )}
                />
              </TableCell>
              <TableCell size="small">
                <FieldWrapper
                  fieldId="cashInBank"
                  error={!!errors.input?.assets?.cashInBank?.[index]?.amount}
                  errorMessage={errors.input?.assets?.cashInBank?.[index]?.amount?.message}
                  onChange={() => handleAddFieldArray(index)}
                  disableHelperText
                  renderField={(error) => (
                    <CurrencyField
                      control={control}
                      id={`assets.cashInBank.${index}.amount`}
                      name={`input.assets.cashInBank.${index}.amount`}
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
                  error={!!errors.input?.liabilities?.creditCardsAndOverdrafts?.[index]?.description}
                  errorMessage={errors.input?.liabilities?.creditCardsAndOverdrafts?.[index]?.description?.message}
                  onChange={() => handleAddFieldArray(index)}
                  disableHelperText
                  renderField={(error) => (
                    <TextField
                      id="assets"
                      {...register(`input.liabilities.creditCardsAndOverdrafts.${index}.description`)}
                      error={error}
                    />
                  )}
                />
              </TableCell>
              <TableCell size="small">
                <FieldWrapper
                  fieldId="creditCardsAndOverdrafts"
                  error={!!errors.input?.liabilities?.creditCardsAndOverdrafts?.[index]?.amount}
                  errorMessage={errors.input?.liabilities?.creditCardsAndOverdrafts?.[index]?.amount?.message}
                  onChange={() => handleAddFieldArray(index)}
                  disableHelperText
                  renderField={(error) => (
                    <CurrencyField
                      control={control}
                      id={`liabilities.creditCardsAndOverdrafts.${index}.amount`}
                      name={`input.liabilities.creditCardsAndOverdrafts.${index}.amount`}
                      decimalScale={0}
                      placeholder="0"
                      error={error}
                    />
                  )}
                />
              </TableCell>
              <TableCell width={55}>
                {index + 1 !== assetsFields?.length && (
                  <Button variant="text" onClick={() => handleRemoveFieldArray(index)} sx={{ minWidth: 'auto', p: 0 }}>
                    <DeleteOutlineSharp fontSize="small" color="error" />
                  </Button>
                )}
              </TableCell>
            </TableRow>
          ))}
        </TableBody>
      </Table>
    </CalculatorTableContainer>
  );
};
