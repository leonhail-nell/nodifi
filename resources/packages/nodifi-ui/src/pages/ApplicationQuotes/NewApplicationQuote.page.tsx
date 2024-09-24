import {
  NavigationBack,
  NavigationCard,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  UnorderedList,
  UnorderedListItem,
} from '@/components';
import { Calculate, Compare } from '@mui/icons-material';
import { Stack, Typography } from '@mui/material';
import { useCallback } from 'react';
import { useNavigate } from 'react-router-dom';

export const NewApplicationQuote = () => {
  const navigate = useNavigate();

  const handleCreateLoanCalculator = useCallback(() => {
    // TODO: Create application quote and navigate to it.
    const quote = 'unknown';

    navigate(`../${quote}`);
  }, [navigate]);

  const handleCreateLenderComparison = useCallback(() => {
    // TODO: Create application quote and navigate to it.
    const quote = 'unknown';

    navigate(`../${quote}`);
  }, [navigate]);

  return (
    <>
      <PageContainer size={'sm'} disableGutters={false}>
        <PageHeader>
          <NavigationBack to=".." />

          <PageTitle title="Add Quote"></PageTitle>
        </PageHeader>

        <PageContent>
          <Stack spacing={2}>
            <NavigationCard
              onClick={handleCreateLoanCalculator}
              type="vertical"
              title={'Loan Calculator'}
              description={
                <>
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

            <NavigationCard
              onClick={handleCreateLenderComparison}
              type="vertical"
              title={'Lender Comparison'}
              description={
                <>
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
          </Stack>
        </PageContent>
      </PageContainer>
    </>
  );
};
