import { CalculatorTableContainer, CurrencyField, FieldWrapper } from '@/components';
import { FinanceAmountDefault } from '@/constants';
import { ReferralFeePricingFormSchemaType } from '@/schemas';
import { TypeOfEnumsReferralHubsReferralHubLoanType } from '@/types/enums';
import { AddOutlined } from '@mui/icons-material';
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
import { useEffect } from 'react';
import { useFieldArray, useFormContext } from 'react-hook-form';

export const FinanceAmountTable = ({
  referralHubLoanType,
}: {
  referralHubLoanType: Exclude<TypeOfEnumsReferralHubsReferralHubLoanType, 'Novated Lease'>;
}) => {
  const {
    control,
    watch,
    setValue,
    formState: { errors },
  } = useFormContext<{ referralFeePricing: ReferralFeePricingFormSchemaType }>();

  const { fields, append } = useFieldArray({
    control,
    name: `referralFeePricing.${referralHubLoanType}.financeAmount`,
  });

  useEffect(() => {
    const formWatch = watch(({ referralFeePricing }, { type }) => {
      if (type === 'change') {
        const financeAmounts = referralFeePricing?.[referralHubLoanType]?.financeAmount;

        if (financeAmounts) {
          financeAmounts.forEach((value, index) => {
            if (value?.amountTo)
              setValue(
                `referralFeePricing.${referralHubLoanType}.financeAmount.${index + 1}.amountFrom`,
                (parseFloat(value.amountTo) + 1).toString()
              );
          });
        }
      }
    });

    return () => formWatch.unsubscribe();
  }, [watch, setValue, referralHubLoanType]);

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
                    fieldId="amountFrom"
                    error={!!errors?.referralFeePricing?.[referralHubLoanType]?.financeAmount?.[index]?.amountFrom}
                    disableHelperText
                    renderField={(error, id) => (
                      <CurrencyField
                        control={control}
                        id={id}
                        name={`referralFeePricing.${referralHubLoanType}.financeAmount.${index}.amountFrom`}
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
                      fieldId="amountTo"
                      error={!!errors?.referralFeePricing?.[referralHubLoanType]?.financeAmount?.[index]?.amountTo}
                      disableHelperText
                      renderField={(error, id) => (
                        <CurrencyField
                          control={control}
                          id={id}
                          name={`referralFeePricing.${referralHubLoanType}.financeAmount.${index}.amountTo`}
                          decimalScale={0}
                          placeholder="0"
                          error={error}
                        />
                      )}
                    />
                  )}
                </Stack>
                {errors?.referralFeePricing?.[referralHubLoanType]?.financeAmount?.[index]?.amountTo && (
                  <FormHelperText error>
                    {errors?.referralFeePricing?.[referralHubLoanType]?.financeAmount?.[index]?.amountTo?.message}
                  </FormHelperText>
                )}
              </TableCell>
              <TableCell size="small">
                <FieldWrapper
                  fieldId="feePaid"
                  error={!!errors?.referralFeePricing?.[referralHubLoanType]?.financeAmount?.[index]?.feePaid}
                  disableHelperText
                  renderField={(error, id) => (
                    <CurrencyField
                      control={control}
                      id={id}
                      name={`referralFeePricing.${referralHubLoanType}.financeAmount.${index}.feePaid`}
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
              <Button
                variant={'light'}
                size={'small'}
                startIcon={<AddOutlined />}
                onClick={() => append(FinanceAmountDefault)}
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
