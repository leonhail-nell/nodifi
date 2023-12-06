import { WageCalculatorForm, wageCalculatorFormSchema, type WageCalculatorFormSchemaType } from '@/components';
import { wageCalculatorHeader } from '@/constants';
import { useWageCalculator } from '@/hooks';
import { CalculatorsEnumFrequency, CalculatorsEnumType } from '@/types/enums';
import { zodResolver } from '@hookform/resolvers/zod';
import {
  Box,
  Container,
  Table,
  TableBody,
  TableCell,
  TableContainer,
  TableHead,
  TableRow,
  Typography,
} from '@mui/material';
import currency from 'currency.js';
import { ReactElement, useCallback, useState } from 'react';
import { FormProvider, useForm } from 'react-hook-form';

export const WageCalculator = (): ReactElement => {
  const [wageCalculatorForm, setWageCalculatorForm] = useState<WageCalculatorFormSchemaType>();

  const { data: wageCalculatorData, isFetching: wageCalculatorFetching } = useWageCalculator(wageCalculatorForm);

  const methods = useForm<WageCalculatorFormSchemaType>({
    resolver: zodResolver(wageCalculatorFormSchema),
    defaultValues: {
      financialYearStart: new Date().getFullYear().toString(),
      paidToDate: undefined,
      payFrequency: CalculatorsEnumFrequency.Monthly,
      income: '',
      type: CalculatorsEnumType.Gross,
    },
    mode: 'onChange',
  });

  const {
    handleSubmit,
    formState: { isDirty },
    reset,
    getValues,
  } = methods;

  const onSubmit = useCallback(
    (data: WageCalculatorFormSchemaType) => {
      setWageCalculatorForm(data);
      reset(
        {
          financialYearStart: getValues('financialYearStart'),
          paidToDate: getValues('paidToDate'),
          payFrequency: getValues('payFrequency'),
          income: getValues('income'),
          type: getValues('type'),
        },
        { keepValues: true }
      );
    },
    [reset, getValues]
  );

  const handleCalculate = useCallback(() => {
    handleSubmit(onSubmit)();
  }, [handleSubmit, onSubmit]);

  return (
    <Container maxWidth="md">
      <Box sx={{ my: 3 }}>
        <Typography variant="h1">Year to Date Pay Calculator</Typography>
      </Box>
      <Box sx={{ mb: 2 }}>
        <Typography variant="body1">
          This calculator allows you to calculate the gross or net income for an individual based on a single payslip.
        </Typography>
      </Box>
      <FormProvider {...methods}>
        <WageCalculatorForm onCalculate={handleCalculate} loading={wageCalculatorFetching} />
      </FormProvider>

      {wageCalculatorData && (
        <TableContainer>
          <Box sx={{ mt: 3, mb: 2 }}>
            <Typography variant="h4">Annualised Results</Typography>
          </Box>
          <Table aria-label="simple table">
            <TableHead sx={(theme) => ({ backgroundColor: theme.palette.grey['100'] })}>
              <TableRow>
                <TableCell align="right" colSpan={12}>
                  <Typography variant="body2">Gross</Typography>
                </TableCell>
              </TableRow>
            </TableHead>
            <TableBody>
              {wageCalculatorHeader.map((header, index) => (
                <TableRow key={index}>
                  <TableCell align="left">
                    <Typography variant="body2">{header.text}</Typography>
                  </TableCell>
                  <TableCell align="right">
                    <Typography variant="body1">
                      {!isDirty ? currency(wageCalculatorData.data[header.field]).format() : '-'}
                    </Typography>
                  </TableCell>
                </TableRow>
              ))}
            </TableBody>
          </Table>
        </TableContainer>
      )}
    </Container>
  );
};
