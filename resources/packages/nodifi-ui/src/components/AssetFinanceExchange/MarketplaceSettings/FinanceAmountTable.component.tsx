import { CalculatorTableContainer, CurrencyField, FieldWrapper } from '@/components';
import { FinanceAmountDefault } from '@/constants';
import { ReferralFeePricingFormSchemaType } from '@/schemas';
import { AddOutlined, RemoveOutlined } from '@mui/icons-material';
import {
  Button,
  FormHelperText,
  Stack,
  Table,
  TableBody,
  TableCell,
  TableHead,
  TableRow,
  Typography,
} from '@mui/material';
import { isEmpty } from 'lodash';
import { useEffect } from 'react';
import { useFieldArray, useFormContext } from 'react-hook-form';

export const FinanceAmountTable = ({ parentIndex }: { parentIndex: number }) => {
  const {
    control,
    watch,
    setValue,
    formState: { errors },
  } = useFormContext<{ referralFeePricing: ReferralFeePricingFormSchemaType }>();

  const { fields, append, remove } = useFieldArray({
    control,
    name: `referralFeePricing.${parentIndex}.flatFee`,
  });

  useEffect(() => {
    const formWatch = watch(({ referralFeePricing }, { type }) => {
      const flatFees = referralFeePricing?.[parentIndex]?.flatFee;

      flatFees?.forEach((field, index) => {
        if (field?.maximumNaf === null && index !== flatFees.length - 1) {
          setValue(`referralFeePricing.${parentIndex}.flatFee.${index}.maximumNaf`, '');
        }
      });

      if (type === 'change' && flatFees) {
        flatFees.forEach((value, index) => {
          const maximumNaf = value?.maximumNaf;

          if (maximumNaf === '' || maximumNaf) {
            setValue(
              `referralFeePricing.${parentIndex}.flatFee.${index + 1}.minimumNaf`,
              (isEmpty(maximumNaf) ? maximumNaf : parseFloat(maximumNaf) + 1).toString()
            );
          }
        });
      }
    });

    return () => formWatch.unsubscribe();
  }, [watch, setValue, parentIndex]);

  return (
    <CalculatorTableContainer>
      <Table data-testid="financeAmountTable">
        <TableHead>
          <TableRow>
            <TableCell size="small" width={400}>
              Financed Amount
            </TableCell>
            <TableCell size="small" width={180}>
              Fee Paid
            </TableCell>
          </TableRow>
        </TableHead>
        <TableBody>
          {fields.map((field, index) => (
            <TableRow key={field.id}>
              <TableCell size="small">
                <Stack direction={'row'} spacing={2} alignItems={'center'}>
                  <FieldWrapper
                    fieldId="minimumNaf"
                    error={!!errors?.referralFeePricing?.[parentIndex]?.flatFee?.[index]?.minimumNaf}
                    disableHelperText
                    renderField={(error, id) => (
                      <CurrencyField
                        control={control}
                        id={id}
                        name={`referralFeePricing.${parentIndex}.flatFee.${index}.minimumNaf`}
                        disabled
                        decimalScale={0}
                        placeholder="0"
                        error={error}
                      />
                    )}
                  />
                  <Typography>to</Typography>
                  {index + 1 === fields.length ? (
                    <Typography width={'100%'}>∞</Typography>
                  ) : (
                    <FieldWrapper
                      fieldId="maximumNaf"
                      error={!!errors?.referralFeePricing?.[parentIndex]?.flatFee?.[index]?.maximumNaf}
                      disableHelperText
                      renderField={(error, id) => (
                        <CurrencyField
                          control={control}
                          id={id}
                          name={`referralFeePricing.${parentIndex}.flatFee.${index}.maximumNaf`}
                          decimalScale={0}
                          placeholder="0"
                          error={error}
                        />
                      )}
                    />
                  )}
                </Stack>
                {errors?.referralFeePricing?.[parentIndex]?.flatFee?.[index]?.maximumNaf && (
                  <FormHelperText error>
                    {errors?.referralFeePricing?.[parentIndex]?.flatFee?.[index]?.maximumNaf?.message}
                  </FormHelperText>
                )}
              </TableCell>
              <TableCell size="small">
                <FieldWrapper
                  fieldId="feePaid"
                  error={!!errors?.referralFeePricing?.[parentIndex]?.flatFee?.[index]?.feePaid}
                  disableHelperText
                  sx={{
                    marginBottom: errors?.referralFeePricing?.[parentIndex]?.flatFee?.[index]?.maximumNaf && 2,
                  }}
                  renderField={(error, id) => (
                    <CurrencyField
                      control={control}
                      id={id}
                      name={`referralFeePricing.${parentIndex}.flatFee.${index}.feePaid`}
                      decimalScale={0}
                      placeholder="0"
                      error={error}
                    />
                  )}
                />
              </TableCell>
            </TableRow>
          ))}
          <TableRow>
            <TableCell colSpan={5} align={'right'}>
              {fields.length > 1 && (
                <Button
                  variant={'light'}
                  size={'small'}
                  startIcon={<RemoveOutlined />}
                  onClick={() => remove(fields.length - 1)}
                  sx={{ marginRight: 1 }}
                >
                  Tier
                </Button>
              )}
              <Button
                variant={'light'}
                size={'small'}
                startIcon={<AddOutlined />}
                onClick={() =>
                  append({
                    ...FinanceAmountDefault,
                    minimumNaf:
                      fields.length > 0 && fields[fields.length - 1]?.maximumNaf
                        ? String(parseInt(fields[fields.length - 1]?.maximumNaf || '0') + 1)
                        : '0',
                  })
                }
              >
                Tier
              </Button>
            </TableCell>
          </TableRow>
        </TableBody>
      </Table>
    </CalculatorTableContainer>
  );
};
