import {
  ApplicationInformationForm,
  ExpensesForm,
  IncomeForm,
  LenderResults,
  MonthlyCommitmentForm,
  NavigationBack,
  PageContainer,
  PageHeader,
  PageLoader,
  PageTitle,
} from '@/components';
import { NodifiIntegrations } from '@/constants';
import { ServiceabilityCalculatorHandle, ServiceabilityCalculatorProps } from '@/features';
import { useEmbed, useServiceabilityCalculator } from '@/hooks';
import { serviceabilityCalculatorSchema } from '@/schemas';
import {
  EnumsAuState,
  NodifiServiceabilityEnumRelationshipStatus,
  NodifiServiceabilityEnumResidentialStatus,
  TypeOfNodifiServiceabilityEnumRelationshipStatus,
  TypeOfNodifiServiceabilityEnumResidentialStatus,
} from '@/types/enums';
import { zodResolver } from '@hookform/resolvers/zod';
import { Stack, Typography } from '@mui/material';
import { debounce } from 'lodash';
import { forwardRef, useEffect, useState } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate } from 'react-router-dom';

export const ServiceabilityCalculator = forwardRef<ServiceabilityCalculatorHandle, ServiceabilityCalculatorProps>(
  () => {
    const methods = useForm({
      resolver: zodResolver(serviceabilityCalculatorSchema),
      defaultValues: {
        applicants: '1',
        relationshipStatus:
          NodifiServiceabilityEnumRelationshipStatus.Single as TypeOfNodifiServiceabilityEnumRelationshipStatus,
        dependantCount: '1',
        residentialStatus:
          NodifiServiceabilityEnumResidentialStatus.EmployerProvided as TypeOfNodifiServiceabilityEnumResidentialStatus,
        state: EnumsAuState.SA,
        ownerOccupiedMortgageBalance: undefined,
        accommodationExpense: undefined,
        creditCardLimit: undefined,
        otherLiabilityExpenses: undefined,
        generalLivingDeclared: undefined,
        netMonthlyTotalIncomePrimaryApplicant: undefined,
        netMonthlyTotalIncomeSecondaryApplicant: undefined,
        netMonthlyTotalIncomeNonBorrowingSpouse: undefined,
        newCommitmentMonthlyPayment: undefined,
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

    const { data, isFetching } = useServiceabilityCalculator(
      {
        applicants,
        relationship_status: relationshipStatus,
        dependant_count: dependantCount || '0',
        residential_status: residentialStatus,
        state,
        accommodation_expense: accommodationExpense || '0',
        owner_occupied_mortgage_balance: ownerOccupiedMortgageBalance || '0',
        credit_card_limit: creditCardLimit || '0',
        other_liability_expenses: otherLiabilityExpenses || '0',
        general_living_declared: generalLivingDeclared || '0',
        net_monthly_total_income_primary_applicant: netMonthlyTotalIncomePrimaryApplicant || '0',
        net_monthly_total_income_secondary_applicant: netMonthlyTotalIncomeSecondaryApplicant || '0',
        net_monthly_total_income_non_borrowing_spouse: netMonthlyTotalIncomeNonBorrowingSpouse || '0',
        new_commitment_monthly_payment: newCommitmentMonthlyPayment || '0',
      },
      hasChange
    );

    const { isContext } = useEmbed();
    const navigate = useNavigate();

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
      <PageContainer size={'lg'}>
        <PageHeader>
          <NavigationBack
            label="Tools"
            buttonProps={{ onClick: () => navigate('/tools') }}
            hide={!isContext(NodifiIntegrations.mycrm)}
          />
          <PageTitle title="Servicing Calculator" />
        </PageHeader>

        <FormProvider {...methods}>
          <Stack
            direction="row"
            spacing={4}
            justifyContent="space-between"
            alignItems="start"
            flexWrap={{ xs: 'wrap', sm: 'nowrap' }}
            useFlexGap
          >
            <Stack direction="column" spacing={1} flex={1}>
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

              <Typography variant="h6" color={'text.secondary'}>
                Disclaimer
              </Typography>
              <Typography variant="caption" color={'text.secondary'}>
                The information provided on this website is provided for general education purposes, it should not be
                relied upon for the purpose of entering into any legal or financial commitments. While we have made
                every attempt to ensure that the information contained in this Site has been obtained from reliable
                sources, Nodifi is not responsible for any errors or omissions, or for the results obtained from the use
                of this information. All information in this Site is provided “as is”, with no guarantee of
                completeness, accuracy, timeliness or of the results obtained from the use of this information, and
                without warranty of any kind, express or implied, including, but not limited to warranties of
                performance, merchantability and fitness for a particular purpose. In no event will Nodifi, its related
                entities, agents or employees thereof be liable to you or anyone else for any decision made or action
                taken in reliance on the information in this Site or for any consequential, special or similar damages.
              </Typography>
            </Stack>
            {isFetching && <PageLoader isLoading={true} />}
            <Stack direction="column" spacing={1} flex={1}>
              <LenderResults lenders={data || []} />
            </Stack>
          </Stack>
        </FormProvider>
      </PageContainer>
    );
  }
);
