import { DataGroup, IndustryCards, LoanTypeSelector } from '@/components';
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
    <Stack maxWidth={!industry ? 'sm' : undefined} m={!industry ? 'auto' : undefined} flexGrow="1">
      <Stack direction="column" spacing={2} flexGrow={1}>
        <Typography variant="h1" sx={{ fontWeight: 700, letterSpacing: -1.5 }}>
          LMG Commercial Finance Knowledge
        </Typography>
        {!industry ? (
          <Stack direction="column" spacing={2} useFlexGap paddingTop={3}>
            <Typography variant="body1">Please select a loan to view:</Typography>

            <IndustryCards />
          </Stack>
        ) : (
          <DataGroup
            keys={Object.keys(parsedLenders[DEFAULT_INDEX]?.items || [])}
            data={parsedLenders}
            filter={LoanTypeSelector}
          />
        )}
      </Stack>
    </Stack>
  );
};
