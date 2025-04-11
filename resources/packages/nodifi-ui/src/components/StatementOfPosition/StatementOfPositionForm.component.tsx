import {
  ApplicantAndDescription,
  BusinessInvestmentsTable,
  CashInBankTable,
  InvestmentsAndSuperannuationTable,
  OtherAssetsTable,
  PropertyTable,
  StatementOfPositionTotals,
  VehiclesAndEquipmentTable,
} from '@/components';
import { useDebounce, useGetCalculatorApplicants, useStatementOfPosition } from '@/hooks';
import { StatementOfPositionFormSchemaType } from '@/schemas';
import { CalculatorsEnumsCalculatorType } from '@nodifi/types';
import { useEffect, useState } from 'react';
import { useFormContext } from 'react-hook-form';
import { useParams } from 'react-router-dom';

export const StatementOfPositionForm = () => {
  const { application } = useParams();
  const [formState, setFormState] = useState<{ input: StatementOfPositionFormSchemaType }>();
  const { data: calculatorApplicants } = useGetCalculatorApplicants(
    application,
    CalculatorsEnumsCalculatorType.StatementOfPosition
  );
  const debouncedFormState = useDebounce(formState, 200);

  const { handleSubmit, watch } = useFormContext<{ input: StatementOfPositionFormSchemaType }>();

  const { data } = useStatementOfPosition(debouncedFormState);

  useEffect(() => {
    const formWatch = watch(() => {
      handleSubmit(
        (values) => {
          setFormState(values);
        },
        (errors) => console.error('Form errors: ', errors)
      )();
    });

    return () => formWatch.unsubscribe();
  }, [watch, handleSubmit]);

  return (
    <>
      <ApplicantAndDescription availableApplicants={calculatorApplicants?.availableApplicants} />

      <StatementOfPositionTotals
        netPosition={data?.netPosition.currency}
        assetsAmount={data?.assetsAmount.currency}
        liabilitiesAmount={data?.liabilitiesAmount.currency}
      />

      <CashInBankTable totals={data?.cash} />

      <PropertyTable totals={data?.property} />

      <InvestmentsAndSuperannuationTable totals={data?.investment} />

      <VehiclesAndEquipmentTable totals={data?.vehicle} />

      <BusinessInvestmentsTable totals={data?.business} />

      <OtherAssetsTable totals={data?.other} />
    </>
  );
};
