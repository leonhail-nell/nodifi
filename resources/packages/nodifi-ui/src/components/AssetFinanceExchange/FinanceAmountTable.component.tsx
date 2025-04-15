import AddOutlined from '@mui/icons-material/AddOutlined';
import RemoveOutlined from '@mui/icons-material/RemoveOutlined';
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
import { useCallback } from 'react';
import { useFieldArray, useFormContext } from 'react-hook-form';
import { ReferralFeePricingFormSchemaType } from '../../schemas';
import { CalculatorTableContainer } from '../common/CalculatorTableContainer.component';
import { CurrencyField } from '../Forms/CurrencyField.component';
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';

export const FinanceAmountTable = ({ parentIndex }: { parentIndex: number }) => {
  const {
    control,
    setValue,
    formState: { errors },
  } = useFormContext<{ referralFeePricing: ReferralFeePricingFormSchemaType }>();

  const { fields, append, remove } = useFieldArray({
    control,
    name: `referralFeePricing.${parentIndex}.flatFee`,
  });

  const handleAppend = useCallback(() => {
    const minimumNaf = parseFloat(fields[fields.length - 1]?.maximumNaf ?? '0') + 1;

    append({ minimumNaf: minimumNaf.toString(), maximumNaf: '', feePaid: '' });
  }, [append, fields]);

  const handleMinimumNafChange = useCallback(
    (maximumNaf: string, index: number) => {
      const minimumNaf = parseFloat(maximumNaf) + 1;

      setValue(`referralFeePricing.${parentIndex}.flatFee.${index + 1}.minimumNaf`, minimumNaf.toString());
    },
    [parentIndex, setValue]
  );

  const errorMessage = useCallback(
    (index: number) => {
      return (
        errors?.referralFeePricing?.[parentIndex]?.flatFee?.[index]?.minimumNaf?.message ||
        errors?.referralFeePricing?.[parentIndex]?.flatFee?.[index]?.maximumNaf?.message ||
        errors?.referralFeePricing?.[parentIndex]?.flatFee?.[index]?.feePaid?.message
      );
    },
    [errors, parentIndex]
  );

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
              <TableCell size="small" colSpan={5}>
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
                          onChange={(val) => handleMinimumNafChange(val, index)}
                          error={error}
                        />
                      )}
                    />
                  )}
                  <FieldWrapper
                    fieldId="feePaid"
                    error={!!errors?.referralFeePricing?.[parentIndex]?.flatFee?.[index]?.feePaid}
                    disableHelperText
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
                </Stack>
                {errorMessage(index) && (
                  <FormHelperText error sx={{ marginTop: 0.5, mx: 0 }}>
                    {errorMessage(index)}
                  </FormHelperText>
                )}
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
              <Button variant={'light'} size={'small'} startIcon={<AddOutlined />} onClick={handleAppend}>
                Tier
              </Button>
            </TableCell>
          </TableRow>
        </TableBody>
      </Table>
    </CalculatorTableContainer>
  );
};
