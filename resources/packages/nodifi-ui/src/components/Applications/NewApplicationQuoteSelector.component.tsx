import Calculate from '@mui/icons-material/Calculate';
import Compare from '@mui/icons-material/Compare';
import { Stack, Typography } from '@mui/material';
import { applications as paths } from '@nodifi/paths/shared/applications.paths';
import {
  EnumsApplicationsProductType,
  EnumsQuoteSourceType,
  NodifiEnumValuesAppLoanType,
  TypeOfEnumsQuoteSourceType,
} from '@nodifi/types';
import { useCallback } from 'react';
import { useNavigate, useParams } from 'react-router';
import { useApplication, useCreateApplicationQuote, useFeatureAccess } from '../../hooks';
import { useNotifications } from '../../providers';
import { NavigationCard } from '../Cards/NavigationCard.component';
import { PageLoader } from '../common/Page/PageLoader';
import { UnorderedList, UnorderedListItem } from '../common/UnorderedList.component';

export const NewApplicationQuoteSelector = () => {
  const { application } = useParams();
  const { data: applicationData } = useApplication(application);
  const { isAccessible } = useFeatureAccess();
  const { mutate: createApplicationQuote, isPending } = useCreateApplicationQuote();
  const { addNotification } = useNotifications();

  const navigate = useNavigate();

  const handleCreateApplicationQuote = useCallback(
    (type: TypeOfEnumsQuoteSourceType) => {
      if (!application) {
        addNotification({
          severity: 'error',
          title: 'Failed to create quote.',
        });

        return;
      }

      createApplicationQuote(
        {
          application,
          data: { type },
        },
        {
          onSuccess: (applicationQuote) =>
            navigate(paths.applications.application.quotes.quote.href(application, applicationQuote.id)),
          onError: () =>
            addNotification({
              severity: 'error',
              title: 'Failed to create quote.',
            }),
        }
      );
    },
    [navigate, createApplicationQuote, addNotification, application]
  );

  return (
    <Stack spacing={2}>
      <NavigationCard
        sx={{ position: 'relative' }}
        onClick={() => handleCreateApplicationQuote(EnumsQuoteSourceType.LoanCalculator)}
        type="vertical"
        title={'Loan Calculator'}
        description={
          <>
            <PageLoader isLoading={isPending} />
            <Typography>Enter specific loan details for a lender. Supports the following types of product:</Typography>
            <UnorderedList>
              <UnorderedListItem>Chattel Mortgage / SSA</UnorderedListItem>
              <UnorderedListItem>Consumer Asset Finance</UnorderedListItem>
              <UnorderedListItem>Consumer Personal Loan</UnorderedListItem>
              <UnorderedListItem>Lease / Novated Lease</UnorderedListItem>
              <UnorderedListItem>Rental / Operating Lease</UnorderedListItem>
              <UnorderedListItem>Insurance Premium Funding</UnorderedListItem>
              {isAccessible('commercialInvestmentProduct') && (
                <UnorderedListItem>Investment - Commercial Property</UnorderedListItem>
              )}
            </UnorderedList>
          </>
        }
        variant="outlined"
        icon={Calculate}
      />

      {applicationData?.type !== NodifiEnumValuesAppLoanType.BusinessFunding &&
        applicationData?.type !== NodifiEnumValuesAppLoanType.PersonalLoan &&
        applicationData?.productType !== EnumsApplicationsProductType.InvestmentCommercialProperty && (
          <NavigationCard
            sx={{ position: 'relative' }}
            onClick={() => handleCreateApplicationQuote(EnumsQuoteSourceType.LenderComparison)}
            type="vertical"
            title={'Lender Comparison'}
            description={
              <>
                <PageLoader isLoading={isPending} />
                <Typography>
                  Quickly compare offerings from multiple lenders. Supports the following types of product:
                </Typography>
                <UnorderedList>
                  <UnorderedListItem>Consumer Secured Loan</UnorderedListItem>
                  <UnorderedListItem>Commercial Secured Loan</UnorderedListItem>
                </UnorderedList>
              </>
            }
            variant="outlined"
            icon={Compare}
          />
        )}
    </Stack>
  );
};
