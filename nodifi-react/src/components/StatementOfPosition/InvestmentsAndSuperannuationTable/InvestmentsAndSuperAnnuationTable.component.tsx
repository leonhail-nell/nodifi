import { CalculatorTableContainer, CurrencyField, FieldWrapper, StatementOfPositionTableProps } from '@/components';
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

export const InvestmentsAndSuperannuationTable = ({
  assetsTotals,
  liabilitiesTotals,
}: StatementOfPositionTableProps) => {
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
    name: 'input.assets.investmentsAndSuperannuation',
  });

  const {
    fields: liabilities,
    append: appendLiabilitiesField,
    remove: removeLiabilitiesField,
  } = useFieldArray({
    control,
    name: 'input.liabilities.investmentAndMarginLoans',
  });

  const assetsFields = watch('input.assets.investmentsAndSuperannuation');
  const liabilitiesFields = watch('input.liabilities.investmentAndMarginLoans');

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
            category: CalculatorsStatementOfPositionDataAssetCategory.InvestmentsAndSuper,
          },
          { shouldFocus: false }
        );
        appendLiabilitiesField(
          {
            ...defaultStatementOfPositionItem,
            category: CalculatorsStatementOfPositionDataLiabilityCategory.InvesementAndMarginLoans,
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
          category: CalculatorsStatementOfPositionDataAssetCategory.InvestmentsAndSuper,
        },
        { shouldFocus: true }
      );
      appendLiabilitiesField(
        {
          ...defaultStatementOfPositionItem,
          category: CalculatorsStatementOfPositionDataLiabilityCategory.InvesementAndMarginLoans,
        },
        { shouldFocus: false }
      );
    }
  }, [assets, liabilities, appendAssetField, appendLiabilitiesField]);

  return (
    <CalculatorTableContainer>
      <Table data-testid="investmentsAndSuperannuationTable">
        <TableHead>
          <TableRow>
            <TableCell size="small" width={375}>
              Investment & Superannuation
            </TableCell>
            <TableCell size="small" align="right">
              {assetsTotals || formatCurrency(0)}
            </TableCell>
            <TableCell size="small" width={375}>
              Investment & Margin Loans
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
                  fieldId="investmentsAndSuperannuation"
                  error={!!errors.input?.assets?.investmentsAndSuperannuation?.[index]?.description}
                  errorMessage={errors.input?.assets?.investmentsAndSuperannuation?.[index]?.description?.message}
                  onChange={() => handleAddFieldArray(index)}
                  disableHelperText
                  renderField={(error) => (
                    <TextField
                      id="assets"
                      {...register(`input.assets.investmentsAndSuperannuation.${index}.description`)}
                      error={error}
                    />
                  )}
                />
              </TableCell>
              <TableCell size="small">
                <FieldWrapper
                  fieldId="investmentsAndSuperannuation"
                  error={!!errors.input?.assets?.investmentsAndSuperannuation?.[index]?.amount}
                  errorMessage={errors.input?.assets?.investmentsAndSuperannuation?.[index]?.amount?.message}
                  onChange={() => handleAddFieldArray(index)}
                  disableHelperText
                  renderField={(error) => (
                    <CurrencyField
                      control={control}
                      id={`assets.inestmentsAndSuperannuation.${index}.amount`}
                      name={`input.assets.investmentsAndSuperannuation.${index}.amount`}
                      decimalScale={0}
                      placeholder="0"
                      error={error}
                    />
                  )}
                />
              </TableCell>
              <TableCell size="small" width={375}>
                <FieldWrapper
                  fieldId="investmentAndMarginLoans"
                  error={!!errors.input?.liabilities?.investmentAndMarginLoans?.[index]?.description}
                  errorMessage={errors.input?.liabilities?.investmentAndMarginLoans?.[index]?.description?.message}
                  onChange={() => handleAddFieldArray(index)}
                  disableHelperText
                  renderField={(error) => (
                    <TextField
                      id="assets"
                      {...register(`input.liabilities.investmentAndMarginLoans.${index}.description`)}
                      error={error}
                    />
                  )}
                />
              </TableCell>
              <TableCell size="small">
                <FieldWrapper
                  fieldId="investmentAndMarginLoans"
                  error={!!errors.input?.liabilities?.investmentAndMarginLoans?.[index]?.amount}
                  errorMessage={errors.input?.liabilities?.investmentAndMarginLoans?.[index]?.amount?.message}
                  onChange={() => handleAddFieldArray(index)}
                  disableHelperText
                  renderField={(error) => (
                    <CurrencyField
                      control={control}
                      id={`liabilities.investmentAndMarginLoans.${index}.amount`}
                      name={`input.liabilities.investmentAndMarginLoans.${index}.amount`}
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
