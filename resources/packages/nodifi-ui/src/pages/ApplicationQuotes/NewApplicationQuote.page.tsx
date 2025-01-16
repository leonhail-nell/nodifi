import {
  NavigationBack,
  NavigationCard,
  PageContainer,
  PageContent,
  PageHeader,
  PageLoader,
  PageTitle,
  UnorderedList,
  UnorderedListItem,
} from '@/components';
import { useApplication, useCreateApplicationQuote } from '@/hooks';
import { useNotifications } from '@/providers';
import {
  EnablementQuotesEnumsApplicationQuoteType,
  NodifiEnumValuesAppLoanType,
  TypeOfEnablementQuotesEnumsApplicationQuoteType,
} from '@/types/enums';
import Calculate from '@mui/icons-material/Calculate';
import Compare from '@mui/icons-material/Compare';
import { Stack, Typography } from '@mui/material';
import { useCallback } from 'react';
import { useNavigate, useParams } from 'react-router-dom';

export const NewApplicationQuote = () => {
  const { application } = useParams();
  const { data: applicationData } = useApplication(application);
  const { mutate: createApplicationQuote, isLoading } = useCreateApplicationQuote();
  const { addNotification } = useNotifications();

  const navigate = useNavigate();

  const handleCreateApplicationQuote = useCallback(
    (type: TypeOfEnablementQuotesEnumsApplicationQuoteType) => {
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
          onSuccess: (applicationQuote) => navigate(`../${applicationQuote.id}`),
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
    <PageContainer size={'sm'} disableGutters={false}>
      <PageHeader>
        <NavigationBack to="../" />

        <PageTitle title="Add Quote"></PageTitle>
      </PageHeader>

      <PageContent>
        <Stack spacing={2}>
          <NavigationCard
            sx={{ position: 'relative' }}
            onClick={() => handleCreateApplicationQuote(EnablementQuotesEnumsApplicationQuoteType.LoanCalculator)}
            type="vertical"
            title={'Loan Calculator'}
            description={
              <>
                <PageLoader isLoading={isLoading} />
                <Typography>
                  Enter specific loan details for a lender. Supports the following types of product:
                </Typography>
                <UnorderedList>
                  <UnorderedListItem>Chattel Mortgage / SSA</UnorderedListItem>
                  <UnorderedListItem>Consumer Loan</UnorderedListItem>
                  <UnorderedListItem>Personal Loan</UnorderedListItem>
                  <UnorderedListItem>Lease / Novated Lease</UnorderedListItem>
                  <UnorderedListItem>Rental / Operating Lease</UnorderedListItem>
                  <UnorderedListItem>Insurance Premium Funding</UnorderedListItem>
                </UnorderedList>
              </>
            }
            variant="outlined"
            icon={Calculate}
          />

          {applicationData?.type !== NodifiEnumValuesAppLoanType.BusinessFunding &&
            applicationData?.type !== NodifiEnumValuesAppLoanType.PersonalLoan && (
              <NavigationCard
                sx={{ position: 'relative' }}
                onClick={() => handleCreateApplicationQuote(EnablementQuotesEnumsApplicationQuoteType.LenderComparison)}
                type="vertical"
                title={'Lender Comparison'}
                description={
                  <>
                    <PageLoader isLoading={isLoading} />
                    <Typography>
                      Quickly compare offerings from multiple lenders. Supports the following types of product:
                    </Typography>
                    <UnorderedList>
                      <UnorderedListItem>Consumer Secured Loan</UnorderedListItem>
                      <UnorderedListItem>Consumer Unsecured Loan</UnorderedListItem>
                      <UnorderedListItem>Commercial Secured Loan</UnorderedListItem>
                    </UnorderedList>
                  </>
                }
                variant="outlined"
                icon={Compare}
              />
            )}
        </Stack>
      </PageContent>
    </PageContainer>
  );
};
