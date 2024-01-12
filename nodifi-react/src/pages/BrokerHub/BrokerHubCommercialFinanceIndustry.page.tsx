import { DataGroup, IndustryCards, LoanTypeSelector, PageContainer, PageTitle } from '@/components';
import { DEFAULT_INDEX } from '@/constants';
import { useBrokerHubContext } from '@/providers';
import { Stack, Typography } from '@mui/material';
import { useNavigate } from 'react-router-dom';

export const BrokerHubCommercialFinanceIndustryPage = () => {
  const navigate = useNavigate();
  const { parsedLenders, classification, industry } = useBrokerHubContext();

  if (!classification) {
    navigate('/broker-hub/lmg-commercial-finance-knowledge');
  }

  return (
    <PageContainer size={industry ? 'xl' : 'sm'}>
      <Stack sx={{ height: '100%' }}>
        <PageTitle title="LMG Commercial Finance Knowledge" />
        {!industry ? (
          <Stack direction="column" spacing={2} useFlexGap>
            <Typography variant="body1">Please select a loan to view:</Typography>

            <IndustryCards />
          </Stack>
        ) : (
          <Stack flexGrow="1">
            <DataGroup
              keys={Object.keys(parsedLenders[DEFAULT_INDEX]?.items || [])}
              data={parsedLenders}
              filter={LoanTypeSelector}
            />
          </Stack>
        )}
      </Stack>
    </PageContainer>
  );
};
