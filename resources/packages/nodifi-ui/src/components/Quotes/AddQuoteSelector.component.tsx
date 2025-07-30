import Calculate from '@mui/icons-material/Calculate';
import Compare from '@mui/icons-material/Compare';
import { Stack, Typography } from '@mui/material';
import { useNavigate } from 'react-router-dom';
import { NavigationCard } from '../Cards/NavigationCard.component';
import { UnorderedList, UnorderedListItem } from '../common/UnorderedList.component';

export const AddQuoteSelector = () => {
  const navigate = useNavigate();

  return (
    <Stack spacing={2}>
      <NavigationCard
        sx={{ position: 'relative' }}
        onClick={() => navigate(`../loan-calculators`)}
        type="vertical"
        title={'Loan Calculator'}
        data-testid={'loanCalculatorQuote'}
        description={
          <>
            <Typography>Enter specific loan details for a lender. Supports the following types of product:</Typography>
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
        sx={{ position: 'relative' }}
        onClick={() => navigate('../create')}
        type="vertical"
        title={'Lender Comparison'}
        data-testid={'lenderComparisonQuote'}
        description={
          <>
            <Typography>
              Quickly compare offerings from multiple lenders. Supports the following types of product:
            </Typography>
            <UnorderedList>
              <UnorderedListItem>Consumer Asset Finance</UnorderedListItem>
              <UnorderedListItem>Chattel Mortgage / SSA</UnorderedListItem>
            </UnorderedList>
          </>
        }
        variant="outlined"
        icon={Compare}
      />
    </Stack>
  );
};
