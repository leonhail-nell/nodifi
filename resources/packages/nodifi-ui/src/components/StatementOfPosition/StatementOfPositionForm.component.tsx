import { CalculatorsEnumsCalculatorType } from '@nodifi/types';
import debounce from 'lodash/debounce';
import { useEffect, useMemo, useState } from 'react';
import { useFormContext } from 'react-hook-form';
import { useParams } from 'react-router-dom';
import { useGetCalculatorApplicants, useStatementOfPosition } from '../../hooks';
import { StatementOfPositionFormSchemaType } from '../../schemas';
import { ApplicantAndDescription } from './ApplicantAndDescription.component';
import { BusinessInvestmentsTable } from './BusinessInvestmentsTable.component';
import { CashInBankTable } from './CashInBankTable.component';
import { InvestmentsAndSuperannuationTable } from './InvestmentsAndSuperAnnuationTable.component';
import { OtherAssetsTable } from './OtherAssetsTable.component';
import { PropertyTable } from './PropertyTable.component';
import { StatementOfPositionTotals } from './StatementOfPositionTotals.component';
import { VehiclesAndEquipmentTable } from './VehiclesAndEquipmentTable.component';

export interface StatementOfPositionTableProps {
  totals?: App.Calculators.StatementsOfPosition.Data.AssetLiabilityTotal;
}

export const StatementOfPositionForm = () => {
  const { application } = useParams();
  const [formState, setFormState] = useState<{ input: StatementOfPositionFormSchemaType }>();
  const { data: calculatorApplicants } = useGetCalculatorApplicants(
    application,
    CalculatorsEnumsCalculatorType.StatementOfPosition
  );

  const { handleSubmit, watch } = useFormContext<{ input: StatementOfPositionFormSchemaType }>();

  const { data } = useStatementOfPosition(formState);

  const debouncedHandleSubmit = useMemo(
    () =>
      debounce(() => {
        handleSubmit(
          (values) => {
            setFormState(values);
          },
          (errors) => console.error('Form errors: ', errors)
        )();
      }, 200),
    [handleSubmit, setFormState]
  );

  useEffect(() => {
    const formWatch = watch(() => {
      debouncedHandleSubmit();

      return;
    });

    return () => formWatch.unsubscribe();
  }, [watch, debouncedHandleSubmit]);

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
