import {
  ApplicantAndDescription,
  BusinessInvestmentsTable,
  CashInBankTable,
  InvestmentsAndSuperannuationTable,
  OtherAssetsTable,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  PageTitleProps,
  PropertyTable,
  StatementOfPositionFormSchemaType,
  StatementOfPositionTotals,
  VehiclesAndEquipmentTable,
  statementOfPositionFormSchema,
} from '@/components';
import { useDebounce, useStatementOfPosition } from '@/hooks';
import {
  CalculatorsStatementOfPositionDataAssetCategory,
  CalculatorsStatementOfPositionDataLiabilityCategory,
} from '@/types/enums';
import { zodResolver } from '@hookform/resolvers/zod';
import { useEffect, useMemo, useState } from 'react';
import { FormProvider, useForm } from 'react-hook-form';

export const StatementOfPosition = () => {
  const [formState, setFormState] = useState<StatementOfPositionFormSchemaType>();

  const debouncedFormState = useDebounce(formState, 100);

  const methods = useForm<StatementOfPositionFormSchemaType>({
    resolver: zodResolver(statementOfPositionFormSchema),
    defaultValues: {
      nameOfApplicant: '',
      description: '',
      assets: {
        cashInBank: [],
        property: [],
        investmentsAndSuperannuation: [],
        vehiclesAndEquipment: [],
        businessInvestments: [],
        otherAssets: [],
      },
      liabilities: {
        creditCardsAndOverdrafts: [],
        mortgages: [],
        investmentAndMarginLoans: [],
        vehicleAndEquipmentLoans: [],
        businessLoans: [],
        otherLoans: [],
      },
    },
    mode: 'onChange',
  });

  const { watch, handleSubmit } = methods;

  const { data } = useStatementOfPosition(debouncedFormState);

  const pageActions = useMemo((): PageTitleProps['actions'] => {
    return [
      {
        label: 'Export',
        variant: 'light',
        onClick: () => {
          /* TODO: Implement export functionality */
        },
      },
    ];
  }, []);

  useEffect(() => {
    const formWatch = watch(() => {
      handleSubmit((values) => {
        setFormState(values);
      })();
    });

    return () => formWatch.unsubscribe();
  }, [watch, handleSubmit]);

  return (
    <PageContainer size="lg">
      <PageHeader>
        <PageTitle title="Statement of Position" actions={pageActions} />
      </PageHeader>
      <PageContent>
        <FormProvider {...methods}>
          <ApplicantAndDescription />

          <StatementOfPositionTotals
            netPosition={data?.netPosition.currency}
            assetsAmount={data?.assetsAmount.currency}
            liabilitiesAmount={data?.liabilitiesAmount.currency}
          />

          <CashInBankTable
            assetsTotals={
              data?.assetTotals.find(
                (item) => item.category === CalculatorsStatementOfPositionDataAssetCategory.CashInBank
              )?.amount.currency
            }
            liabilitiesTotals={
              data?.liabilityTotals.find(
                (item) => item.category === CalculatorsStatementOfPositionDataLiabilityCategory.CreditCardsAndOverdrafts
              )?.amount.currency
            }
          />

          <PropertyTable
            assetsTotals={
              data?.assetTotals.find(
                (item) => item.category === CalculatorsStatementOfPositionDataAssetCategory.Property
              )?.amount.currency
            }
            liabilitiesTotals={
              data?.liabilityTotals.find(
                (item) => item.category === CalculatorsStatementOfPositionDataLiabilityCategory.Mortgages
              )?.amount.currency
            }
          />

          <InvestmentsAndSuperannuationTable
            assetsTotals={
              data?.assetTotals.find(
                (item) => item.category === CalculatorsStatementOfPositionDataAssetCategory.InvestmentsAndSuper
              )?.amount.currency
            }
            liabilitiesTotals={
              data?.liabilityTotals.find(
                (item) => item.category === CalculatorsStatementOfPositionDataLiabilityCategory.InvesementAndMarginLoans
              )?.amount.currency
            }
          />

          <VehiclesAndEquipmentTable
            assetsTotals={
              data?.assetTotals.find(
                (item) => item.category === CalculatorsStatementOfPositionDataAssetCategory.VehiclesAndEquipment
              )?.amount.currency
            }
            liabilitiesTotals={
              data?.liabilityTotals.find(
                (item) => item.category === CalculatorsStatementOfPositionDataLiabilityCategory.VehicleAndEquipmentLoans
              )?.amount.currency
            }
          />

          <BusinessInvestmentsTable
            assetsTotals={
              data?.assetTotals.find(
                (item) => item.category === CalculatorsStatementOfPositionDataAssetCategory.BusinessInvestments
              )?.amount.currency
            }
            liabilitiesTotals={
              data?.liabilityTotals.find(
                (item) => item.category === CalculatorsStatementOfPositionDataLiabilityCategory.BusinessLoans
              )?.amount.currency
            }
          />

          <OtherAssetsTable
            assetsTotals={
              data?.assetTotals.find(
                (item) => item.category === CalculatorsStatementOfPositionDataAssetCategory.OtherAssets
              )?.amount.currency
            }
            liabilitiesTotals={
              data?.liabilityTotals.find(
                (item) => item.category === CalculatorsStatementOfPositionDataLiabilityCategory.OtherLoans
              )?.amount.currency
            }
          />
        </FormProvider>
      </PageContent>
    </PageContainer>
  );
};
