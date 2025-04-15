import { Stack } from '@mui/material';
import {
  NodifiEnumKindsIncome,
  NodifiEnumValuesIncomeSituation,
  TypeOfNodifiEnumValuesIncomeSituation,
} from '@nodifi/types';
import { itemDoesNotExist, itemExists } from '../../../utils';
import { AdditionalCommentsRow } from './AdditionalCommentsRow.component';
import { AdditionalPackageRow } from './AdditionalPackageRow.component';
import { BaseSalaryWageDetailsRow } from './BaseSalaryWageDetailsRow.component';
import { BusinessDetailsRow } from './BusinessDetailsRow.component';
import { BusinessIncomeSituationRow } from './BusinessIncomeSituationRow.component';
import { ContactInformationRow } from './ContactInformationRow.component';
import { IncomeAmountAndPeriodRow } from './IncomeAmountAndPeriodRow.component';
import { IncomeSituationRow } from './IncomeSituationRow.component';
import { OnProbationRow } from './OnProbationRow.component';
import { OtherBenefitsRow } from './OtherBenefitsRow.component';
import { RentalIncomeRow } from './RentalIncomeRow.component';
import { SelfEmployedRow } from './SelfEmployedRow.component';

type IncomeTableCardProps = {
  row: App.ApplicationForms.Incomes.Data.Responses.IncomeData;
  kind: string;
  situation: TypeOfNodifiEnumValuesIncomeSituation | null;
};

export const IncomeTableDetails = ({ kind, situation, row }: IncomeTableCardProps) => {
  return (
    <Stack spacing={2} paddingY={3}>
      {itemExists([NodifiEnumKindsIncome.BusinessIncome], kind) ? (
        <BusinessIncomeSituationRow
          incomeSituation={row.situation}
          reportingPeriod={row.reportingPeriod}
          revenue={row.revenue?.currency}
          depreciation={row.depreciation?.currency}
          profitBeforeTax={row.annualProfitBeforeTax?.currency}
        />
      ) : (
        <IncomeSituationRow
          kind={kind}
          incomeSituation={row.situation}
          startDate={row.startDate}
          endDate={row.endDate}
          time={row.duration}
          noIncomeReason={row.noIncomeReason}
          employmentStatus={row.employmentStatus}
          jobTitle={row.jobTitle}
        />
      )}

      {itemExists(
        [
          NodifiEnumKindsIncome.CompanyDirector,
          NodifiEnumKindsIncome.PAYGEmployment,
          NodifiEnumKindsIncome.SelfEmployed,
        ],
        kind
      ) && (
        <BusinessDetailsRow
          kind={kind}
          businessName={row.businessName}
          employerName={row.employerName}
          abn={row.abn}
          address={row.address?.fullAddress}
        />
      )}

      {itemExists([NodifiEnumKindsIncome.SelfEmployed], kind) && (
        <SelfEmployedRow gstRegistered={row.gstRegisteredDate} natureOfBusiness={row.natureOfBusiness} />
      )}

      {itemExists([NodifiEnumKindsIncome.RentalIncome], kind) && (
        <RentalIncomeRow propertyAddress={row.address?.fullAddress} />
      )}

      {situation !== NodifiEnumValuesIncomeSituation.Previous &&
        itemDoesNotExist(
          [
            NodifiEnumKindsIncome.SelfEmployed,
            NodifiEnumKindsIncome.BusinessIncome,
            NodifiEnumKindsIncome.NoIncome,
            NodifiEnumKindsIncome.CompanyDirector,
            NodifiEnumKindsIncome.PAYGEmployment,
          ],
          kind
        ) && (
          <IncomeAmountAndPeriodRow
            amount={row.amount?.currency}
            period={row.period}
            kind={kind}
            netMonthlyAmount={row.monthlyAmount?.currency}
          />
        )}

      {itemExists([NodifiEnumKindsIncome.OtherBenefits], kind) && (
        <OtherBenefitsRow description={row.otherBenefitDescritpion || row.additionalComments} />
      )}

      {itemExists(
        [
          NodifiEnumKindsIncome.OtherInvestment,
          NodifiEnumKindsIncome.IncomeProtectionPayment,
          NodifiEnumKindsIncome.OtherIncome,
          NodifiEnumKindsIncome.WorkersCompensation,
          NodifiEnumKindsIncome.NoIncome,
        ],
        kind
      ) && <AdditionalCommentsRow additionalComments={row.additionalComments} />}

      {itemExists([NodifiEnumKindsIncome.PAYGEmployment], kind) &&
        situation !== NodifiEnumValuesIncomeSituation.Previous && <OnProbationRow onProbation={row.isOnProbation} />}

      {itemExists([NodifiEnumKindsIncome.PAYGEmployment, NodifiEnumKindsIncome.SelfEmployed], kind) &&
        situation !== NodifiEnumValuesIncomeSituation.Previous && (
          <>
            <ContactInformationRow
              contactName={row?.contactPersonName}
              contactMobile={row?.contactPersonMobile}
              contactLandline={row?.contactPersonLandline}
            />
            <BaseSalaryWageDetailsRow
              kind={kind}
              netStandardPay={row.netStandardPay?.currency}
              incomePeriod={row.period}
              grossAnnualIncome={row.grossAnnualIncome?.currency}
              netMonthlyAmount={row.monthlyAmount?.currency}
            />
          </>
        )}

      {itemExists([NodifiEnumKindsIncome.PAYGEmployment], kind) &&
        situation !== NodifiEnumValuesIncomeSituation.Previous && (
          <AdditionalPackageRow
            overtimePay={row.netMonthlyOvertimePay?.currency}
            bonus={row.netMonthlyBonuses?.currency}
            commission={row.netMonthlyComission?.currency}
            workAllowance={row.netMonthlyWorkAllowance?.currency}
          />
        )}
    </Stack>
  );
};
