import { ApplicationInformationForm } from '@/components/ServiceabilityCalculator/ApplicationInformationForm';
import { ExpensesForm } from '@/components/ServiceabilityCalculator/ExpensesForm';
import { IncomeForm } from '@/components/ServiceabilityCalculator/IncomeForm';
import { LenderResults } from '@/components/ServiceabilityCalculator/LenderResults';
import { MonthlyCommitmentForm } from '@/components/ServiceabilityCalculator/MonthlyCommitmentForm';
import { useServiceabilityCalculator } from '@/hooks';
import {
  EnumsAuState,
  NodifiServiceabilityEnumRelationshipStatus,
  NodifiServiceabilityEnumResidentialStatus,
  TypeOfNodifiServiceabilityEnumRelationshipStatus,
  TypeOfNodifiServiceabilityEnumResidentialStatus,
} from '@/types/enums';
import { zodResolver } from '@hookform/resolvers/zod';
import { Box, Typography } from '@mui/material';
import { debounce } from 'lodash';
import { forwardRef, useEffect, useState } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { serviceabilityCalculatorFormWrapperSchema } from './ServiceabilityCalculator.schema';
import {
  ServiceabilityCalculatorFormWrapperHandle,
  ServiceabilityCalculatorFormWrapperProps,
} from './ServiceabilityCalculator.types';

export const ServiceabilityCalculatorFormWrapper = forwardRef<
  ServiceabilityCalculatorFormWrapperHandle,
  ServiceabilityCalculatorFormWrapperProps
>(() => {
  const methods = useForm({
    resolver: zodResolver(serviceabilityCalculatorFormWrapperSchema),
    defaultValues: {
      applicants: '1',
      relationshipStatus:
        NodifiServiceabilityEnumRelationshipStatus.Single as TypeOfNodifiServiceabilityEnumRelationshipStatus,
      dependantCount: '0',
      residentialStatus:
        NodifiServiceabilityEnumResidentialStatus.EmployerProvided as TypeOfNodifiServiceabilityEnumResidentialStatus,
      state: EnumsAuState.SA,
      ownerOccupiedMortgageBalance: '0',
      accommodationExpense: '0',
      creditCardLimit: '0',
      otherLiabilityExpenses: '0',
      generalLivingDeclared: '0',
      netMonthlyTotalIncomePrimaryApplicant: '0',
      netMonthlyTotalIncomeSecondaryApplicant: '0',
      netMonthlyTotalIncomeNonBorrowingSpouse: '0',
      newCommitmentMonthlyPayment: '0',
    },
    mode: 'onChange',
  });
  const { getValues, watch } = methods;

  const [hasChange, setHasChange] = useState(false);

  const {
    applicants,
    relationshipStatus,
    dependantCount,
    residentialStatus,
    state,
    accommodationExpense,
    ownerOccupiedMortgageBalance,
    creditCardLimit,
    otherLiabilityExpenses,
    generalLivingDeclared,
    netMonthlyTotalIncomePrimaryApplicant,
    netMonthlyTotalIncomeSecondaryApplicant,
    netMonthlyTotalIncomeNonBorrowingSpouse,
    newCommitmentMonthlyPayment,
  } = getValues();

  const { data } = useServiceabilityCalculator(
    {
      applicants,
      relationship_status: relationshipStatus,
      dependant_count: dependantCount,
      residential_status: residentialStatus,
      state,
      accommodation_expense: accommodationExpense,
      owner_occupied_mortgage_balance: ownerOccupiedMortgageBalance,
      credit_card_limit: creditCardLimit,
      other_liability_expenses: otherLiabilityExpenses,
      general_living_declared: generalLivingDeclared,
      net_monthly_total_income_primary_applicant: netMonthlyTotalIncomePrimaryApplicant || '0',
      net_monthly_total_income_secondary_applicant: netMonthlyTotalIncomeSecondaryApplicant || '0',
      net_monthly_total_income_non_borrowing_spouse: netMonthlyTotalIncomeNonBorrowingSpouse || '0',
      new_commitment_monthly_payment: newCommitmentMonthlyPayment,
    },
    hasChange
  );

  useEffect(() => {
    setHasChange(false);
  }, [data, setHasChange]);

  watch((data) => {
    debounce(() => {
      setHasChange(parseInt(data.netMonthlyTotalIncomePrimaryApplicant || '0') > 0);
    }, 500)();
  });

  const watchApplicants = watch('applicants');
  const watchResidentialStatus = watch('residentialStatus');
  const watchRelationshipStatus = watch('relationshipStatus');

  return (
    <FormProvider {...methods}>
      <Box display={'flex'} gap={4} sx={{ flexWrap: { xs: 'wrap', md: 'nowrap' } }}>
        <Box sx={{ flexBasis: { xs: '100%', md: '66.4%' } }}>
          <ApplicationInformationForm />

          <ExpensesForm
            isMortgage={watchResidentialStatus === NodifiServiceabilityEnumResidentialStatus.MortgageOwnerOccupied}
          />
          <IncomeForm
            hasSecondApplicant={watchApplicants === '2'}
            hasNonBorrowingSpouse={
              watchApplicants === '1' &&
              watchRelationshipStatus === NodifiServiceabilityEnumRelationshipStatus.Partnered
            }
          />
          <MonthlyCommitmentForm />

          <Typography variant="h6" component="h6">
            Disclaimer
          </Typography>
          <Typography variant="caption" component="span">
            The information provided on this website is provided for general education purposes, it should not be relied
            upon for the purpose of entering into any legal or financial commitments. While we have made every attempt
            to ensure that the information contained in this Site has been obtained from reliable sources, Nodifi is not
            responsible for any errors or omissions, or for the results obtained from the use of this information. All
            information in this Site is provided “as is”, with no guarantee of completeness, accuracy, timeliness or of
            the results obtained from the use of this information, and without warranty of any kind, express or implied,
            including, but not limited to warranties of performance, merchantability and fitness for a particular
            purpose. In no event will Nodifi, its related entities, agents or employees thereof be liable to you or
            anyone else for any decision made or action taken in reliance on the information in this Site or for any
            consequential, special or similar damages.
          </Typography>
        </Box>
        <Box sx={{ flexBasis: { xs: '100%', md: '33.3%' }, marginTop: { xs: 4, md: 0 } }}>
          <LenderResults lenders={data || []} />
        </Box>
      </Box>
    </FormProvider>
  );
});
