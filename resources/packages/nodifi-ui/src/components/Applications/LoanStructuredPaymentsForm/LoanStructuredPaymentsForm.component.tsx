import { zodResolver } from '@hookform/resolvers/zod';
import AddOutlined from '@mui/icons-material/AddOutlined';
import DeleteOutlined from '@mui/icons-material/DeleteOutlined';
import {
  Button,
  FormControlLabel,
  FormHelperText,
  IconButton,
  Stack,
  Table,
  TableBody,
  TableCell,
  TableContainer,
  TableHead,
} from '@mui/material';
import { NodifiEnumValuesFrequency, NodifiEnumValuesPaymentTerm } from '@nodifi/types';
import { dateInUtc } from '@nodifi/utils';
import { format, parse } from 'date-fns';
import { useCallback, useEffect, useState } from 'react';
import { Control, UseFormSetValue, UseFormWatch, useFieldArray, useForm } from 'react-hook-form';
import { AutocompleteField, CheckboxField, CurrencyField, StyledTableRow } from '../../../components';
import { DateFormat } from '../../../constants';
import { useStructuredPaymentPeriods } from '../../../hooks';
import { StructuredPaymentPeriodsRequest } from '../../../hooks/AmortisationCalculator/useStructuredPaymentPeriods';
import {
  EditLoanSpecificDetailsSchemaType,
  StructuredPaymentsFormSchemaType,
  structuredPaymentsFormSchema,
} from '../../../schemas';

interface LoanStructuredPaymentsFormProps {
  control: Control<EditLoanSpecificDetailsSchemaType>;
  watch: UseFormWatch<EditLoanSpecificDetailsSchemaType>;
  setValue: UseFormSetValue<EditLoanSpecificDetailsSchemaType>;
}

export const LoanStructuredPaymentsForm = ({ control, watch, setValue }: LoanStructuredPaymentsFormProps) => {
  const [structuredPayments, setStructuredPayments] = useState<StructuredPaymentPeriodsRequest>();
  const { data: structuredPaymentPeriods } = useStructuredPaymentPeriods(structuredPayments);

  const {
    control: structuredPaymentsControl,
    handleSubmit: structuredPaymentsHandleSubmit,
    reset: structuredPaymentsReset,
    formState: { errors: structuredPaymentsErrors },
  } = useForm<StructuredPaymentsFormSchemaType>({
    resolver: zodResolver(structuredPaymentsFormSchema),
    mode: 'onBlur',
    defaultValues: {
      // Note: This is required to initialise the form fields in
      // and empty state. If we we use undefined we will throw an error
      // saying we are changing the component from uncontrolled to controlled
      from: null as unknown as undefined,
      to: null as unknown as undefined,
      paymentAmount: '',
      plusRegularPayment: false,
    },
  });

  const { fields, append, remove } = useFieldArray({
    control,
    name: 'structuredPayments',
  });

  const handleAppendStructuredPayment = useCallback(() => {
    structuredPaymentsHandleSubmit(
      (data) => {
        const periods = structuredPaymentPeriods?.slice(data.from.period - 1, data.to.period) ?? [];

        periods.forEach(({ period, formattedDate }) => {
          append({
            period,
            date: parse(formattedDate, DateFormat.DAY_MONTH_YEAR, new Date()),
            paymentAmount: data.paymentAmount,
            plusRegularPayment: data.plusRegularPayment,
          });
        });

        structuredPaymentsReset();
      },
      (errors) => console.error('form errors:', errors)
    )();
  }, [append, structuredPaymentPeriods, structuredPaymentsHandleSubmit, structuredPaymentsReset]);

  const handleRemoveStructuredPayment = useCallback(
    (index: number) => {
      remove(index);
    },
    [remove]
  );

  const [productType, settlementDate, paymentTerm, paymentTerms] = watch([
    'productType',
    'settlementDate',
    'paymentTerm',
    'paymentTerms',
  ]);

  useEffect(() => {
    if (!structuredPayments && productType) {
      setStructuredPayments({
        estimatedSettlementDate: settlementDate ?? new Date(),
        term: paymentTerm === undefined ? '60' : paymentTerm,
        paymentTerms: paymentTerms ?? NodifiEnumValuesPaymentTerm.InAdvance,
      });
    }
  }, [setStructuredPayments, structuredPayments, settlementDate, paymentTerm, paymentTerms, productType]);

  useEffect(() => {
    const formWatch = watch((values, { name, type }) => {
      if (
        type !== 'change' ||
        !['paymentFrequency', 'settlementDate', 'paymentTerm', 'paymentTerms'].includes(name ?? '')
      ) {
        return;
      }

      if (name === 'paymentFrequency') {
        setValue('structuredPayments', []);
      }

      if (values.paymentFrequency === NodifiEnumValuesFrequency.Structured) {
        setStructuredPayments({
          estimatedSettlementDate: dateInUtc(values.settlementDate ?? new Date()) as Date,
          term: values.paymentTerm === undefined ? '60' : values.paymentTerm,
          paymentTerms: values.paymentTerms ?? NodifiEnumValuesPaymentTerm.InAdvance,
        });
      }
    });

    return () => formWatch.unsubscribe();
  }, [setStructuredPayments, setValue, watch, structuredPayments]);

  return (
    <TableContainer>
      <Table
        sx={{
          tableLayout: 'fixed',
        }}
      >
        <TableHead>
          <StyledTableRow noCursor>
            <TableCell width={'120'}>Repayment</TableCell>
            <TableCell align={'left'}>Date</TableCell>
            <TableCell width={'200'} align={'right'}>
              Payment Amount
            </TableCell>
            <TableCell width={'260'}></TableCell>
            <TableCell width={'80'} align={'center'}></TableCell>
          </StyledTableRow>
        </TableHead>
        <TableBody>
          {fields.map((field, index) => (
            <StyledTableRow noHover noCursor key={field.id}>
              <TableCell>{field.period}</TableCell>
              <TableCell>{format(field.date, 'dd/MM/yyyy')}</TableCell>
              <TableCell>
                <CurrencyField
                  fullWidth
                  control={control}
                  placeholder={'0.00'}
                  decimalScale={2}
                  name={`structuredPayments.${index}.paymentAmount`}
                />
              </TableCell>
              <TableCell>
                <FormControlLabel
                  label={'Plus regular repayment'}
                  control={<CheckboxField control={control} name={`structuredPayments.${index}.plusRegularPayment`} />}
                />
              </TableCell>
              <TableCell align={'center'}>
                <IconButton onClick={() => handleRemoveStructuredPayment(index)}>
                  <DeleteOutlined color={'error'} />
                </IconButton>
              </TableCell>
            </StyledTableRow>
          ))}
          <StyledTableRow noHover noCursor>
            <TableCell align={'center'} colSpan={2}>
              <Stack spacing={1} direction={'row'} alignItems={'center'}>
                <AutocompleteField
                  id={'from'}
                  fullWidth
                  name={'from'}
                  control={structuredPaymentsControl}
                  error={!!structuredPaymentsErrors.from || !!structuredPaymentsErrors.to}
                  disableClearable
                  options={structuredPaymentPeriods ?? []}
                  getOptionLabel={(option) =>
                    typeof option === 'string' ? option : `${option.period} - ${option.formattedDate}`
                  }
                  isOptionEqualToValue={(option, value) => option.period === value.period}
                />
                -
                <AutocompleteField
                  id={'to'}
                  fullWidth
                  name={'to'}
                  control={structuredPaymentsControl}
                  error={!!structuredPaymentsErrors.from || !!structuredPaymentsErrors.to}
                  disableClearable
                  options={structuredPaymentPeriods ?? []}
                  getOptionLabel={(option) =>
                    typeof option === 'string' ? option : `${option.period} - ${option.formattedDate}`
                  }
                  isOptionEqualToValue={(option, value) => option.period === value.period}
                />
              </Stack>
            </TableCell>
            <TableCell align={'right'}>
              <CurrencyField
                fullWidth
                control={structuredPaymentsControl}
                name={'paymentAmount'}
                decimalScale={2}
                placeholder={'0.00'}
              />
            </TableCell>
            <TableCell>
              <FormControlLabel
                label={'Plus regular repayment'}
                control={<CheckboxField control={structuredPaymentsControl} name={'plusRegularPayment'} />}
              />
            </TableCell>
            <TableCell align={'center'} size={'small'}>
              <Button
                variant={'light'}
                onClick={handleAppendStructuredPayment}
                startIcon={<AddOutlined />}
                sx={{
                  minWidth: 0,
                  height: 40,
                  width: 40,
                  '& .MuiButton-startIcon': {
                    marginLeft: 0,
                    marginRight: 0,
                    paddingLeft: 1,
                    paddingRight: 1,
                  },
                }}
              />
            </TableCell>
          </StyledTableRow>

          <StyledTableRow noCursor noHover>
            <TableCell
              colSpan={5}
              sx={{
                paddingTop: 1,
              }}
            >
              <FormHelperText error={!!(structuredPaymentsErrors.from || structuredPaymentsErrors.to)}>
                {structuredPaymentsErrors.from?.message || structuredPaymentsErrors.to?.message}
              </FormHelperText>
            </TableCell>
          </StyledTableRow>
        </TableBody>
      </Table>
    </TableContainer>
  );
};
