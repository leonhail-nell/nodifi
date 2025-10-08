import { TableCell, Typography } from '@mui/material';
import { formatCurrency } from '@nodifi/utils';
import { useMemo } from 'react';
import { useFormContext } from 'react-hook-form';
import { StyledTableRow } from '../..';
import { BankStatementDataLivingExpensesSchemaType, ExpensesSchemaType } from '../../../schemas';
import { totalExpenses } from '../../../utils';
import { BankStatementDataTableRow } from './BankStatementDataTableRow.component';

type BankStatementDataUtilitiesAndCommunicationsSectionProps = {
  data: ExpensesSchemaType['utilitiesAndCommunications'];
  bankStatementLivingExpenses?: App.BankStatements.Data.Responses.MappedLivingExpenseData;
};

export const BankStatementDataUtilitiesAndCommunicationsSection = ({
  data,
  bankStatementLivingExpenses,
}: BankStatementDataUtilitiesAndCommunicationsSectionProps) => {
  const { control, watch } = useFormContext<BankStatementDataLivingExpensesSchemaType>();

  const utilitiesAndCommunicationsValues = watch([
    'utilitiesAndCommunications.electricity',
    'utilitiesAndCommunications.gas',
    'utilitiesAndCommunications.water',
    'utilitiesAndCommunications.phoneAndInternet',
    'utilitiesAndCommunications.payTvAndStreamingServices',
  ]);
  const utilitiesAndCommunicationsTotal = useMemo(
    () => totalExpenses(utilitiesAndCommunicationsValues),
    [utilitiesAndCommunicationsValues]
  );

  return (
    <>
      <StyledTableRow noCursor noHover>
        <TableCell colSpan={2}>
          <Typography variant={'body2'}>Utilities & Communications</Typography>
        </TableCell>
        <TableCell sx={{ pr: 3 }} align={'right'}>
          {formatCurrency(utilitiesAndCommunicationsTotal, 0)}
        </TableCell>
      </StyledTableRow>
      <BankStatementDataTableRow
        title={'Electricity'}
        control={control}
        name={'utilitiesAndCommunications.electricity'}
        toggleName={'utilitiesAndCommunications.electricityToggle'}
        currentValue={data.electricity}
        bankStatementValue={bankStatementLivingExpenses?.electricity.value}
      />
      <BankStatementDataTableRow
        title={'Gas'}
        control={control}
        name={'utilitiesAndCommunications.gas'}
        toggleName={'utilitiesAndCommunications.gasToggle'}
        currentValue={data.gas}
      />
      <BankStatementDataTableRow
        title={'Water'}
        control={control}
        name={'utilitiesAndCommunications.water'}
        toggleName={'utilitiesAndCommunications.waterToggle'}
        currentValue={data.water}
      />
      <BankStatementDataTableRow
        title={'Phone and Internet'}
        control={control}
        name={'utilitiesAndCommunications.phoneAndInternet'}
        toggleName={'utilitiesAndCommunications.phoneAndInternetToggle'}
        currentValue={data.phoneAndInternet}
        bankStatementValue={bankStatementLivingExpenses?.phoneAndInternet.value}
      />
      <BankStatementDataTableRow
        title={'PayTV and Streaming Services'}
        control={control}
        name={'utilitiesAndCommunications.payTvAndStreamingServices'}
        toggleName={'utilitiesAndCommunications.payTvAndStreamingServicesToggle'}
        currentValue={data.payTvAndStreamingServices}
        bankStatementValue={bankStatementLivingExpenses?.payTvAndStreamingServices.value}
      />
    </>
  );
};
