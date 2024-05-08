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
import {
  CalculatorsEnumsCalculatorType,
  CalculatorsStatementsOfPositionDataAssetCategory,
  CalculatorsStatementsOfPositionDataLiabilityCategory,
} from '@/types/enums';
import { useEffect, useState } from 'react';
import { useFormContext } from 'react-hook-form';
import { useParams } from 'react-router-dom';
import { StatementOfPositionFormSchemaType } from './StatementOfPosition.schema';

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
      handleSubmit((values) => {
        setFormState(values);
      })();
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

      <CashInBankTable
        assetsTotals={
          data?.assetTotals.find(
            (item) => item.category === CalculatorsStatementsOfPositionDataAssetCategory.CashInBank
          )?.amount.currency
        }
        liabilitiesTotals={
          data?.liabilityTotals.find(
            (item) => item.category === CalculatorsStatementsOfPositionDataLiabilityCategory.CreditCardsAndOverdrafts
          )?.amount.currency
        }
      />

      <PropertyTable
        assetsTotals={
          data?.assetTotals.find((item) => item.category === CalculatorsStatementsOfPositionDataAssetCategory.Property)
            ?.amount.currency
        }
        liabilitiesTotals={
          data?.liabilityTotals.find(
            (item) => item.category === CalculatorsStatementsOfPositionDataLiabilityCategory.Mortgages
          )?.amount.currency
        }
      />

      <InvestmentsAndSuperannuationTable
        assetsTotals={
          data?.assetTotals.find(
            (item) => item.category === CalculatorsStatementsOfPositionDataAssetCategory.InvestmentsAndSuper
          )?.amount.currency
        }
        liabilitiesTotals={
          data?.liabilityTotals.find(
            (item) => item.category === CalculatorsStatementsOfPositionDataLiabilityCategory.InvesementAndMarginLoans
          )?.amount.currency
        }
      />

      <VehiclesAndEquipmentTable
        assetsTotals={
          data?.assetTotals.find(
            (item) => item.category === CalculatorsStatementsOfPositionDataAssetCategory.VehiclesAndEquipment
          )?.amount.currency
        }
        liabilitiesTotals={
          data?.liabilityTotals.find(
            (item) => item.category === CalculatorsStatementsOfPositionDataLiabilityCategory.VehicleAndEquipmentLoans
          )?.amount.currency
        }
      />

      <BusinessInvestmentsTable
        assetsTotals={
          data?.assetTotals.find(
            (item) => item.category === CalculatorsStatementsOfPositionDataAssetCategory.BusinessInvestments
          )?.amount.currency
        }
        liabilitiesTotals={
          data?.liabilityTotals.find(
            (item) => item.category === CalculatorsStatementsOfPositionDataLiabilityCategory.BusinessLoans
          )?.amount.currency
        }
      />

      <OtherAssetsTable
        assetsTotals={
          data?.assetTotals.find(
            (item) => item.category === CalculatorsStatementsOfPositionDataAssetCategory.OtherAssets
          )?.amount.currency
        }
        liabilitiesTotals={
          data?.liabilityTotals.find(
            (item) => item.category === CalculatorsStatementsOfPositionDataLiabilityCategory.OtherLoans
          )?.amount.currency
        }
      />
    </>
  );
};
